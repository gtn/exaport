<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport\local;

use assignfeedback_editpdf\pdf;
use block_exaport\category_helper;
use Closure;
use context_system;
use context_user;
use invalid_parameter_exception;
use moodle_exception;
use RuntimeException;
use stdClass;
use stored_file;
use Throwable;

defined('MOODLE_INTERNAL') || die();

/**
 * Resolves and merges the current viewer's selected Portfolio PDF files.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class portfolio_pdf_export {
    /**
     * Resolve eligible file records in selection order without reading file content.
     *
     * @param int $courseid Portfolio navigation course.
     * @param string $type Own Portfolio or shared Category.
     * @param int $userid Category owner's user ID in shared mode.
     * @param int $categoryid Current Category, or 0 for the root of My Portfolio.
     * @param string $layout Portfolio layout.
     * @param bool $showotherusers Include contributions in My Portfolio.
     * @param int[]|Closure $pageids Ordered Page IDs or a reader called after export permission checks.
     * @return array{files: array<array{file: stored_file, pagetitle: string}>, hasunavailable: bool}
     */
    public static function resolve_files(int $courseid, string $type, int $userid, int $categoryid, string $layout,
            bool $showotherusers, array|Closure $pageids): array {
        global $CFG, $USER;

        require_once($CFG->dirroot . '/blocks/exaport/lib.php');

        block_exaport_require_login($courseid);
        $context = context_system::instance();
        if (isguestuser() || !get_config('block_exaport', 'allow_portfolio_pdf_export')) {
            throw new moodle_exception('nopermissions', 'error');
        }
        require_capability('block/exaport:export', $context);
        if ($pageids instanceof Closure) {
            $pageids = $pageids();
        }

        if (!in_array($type, ['mine', 'shared'], true) || !in_array($layout, ['folder', 'flat'], true) || $categoryid < 0) {
            throw new invalid_parameter_exception('Invalid Portfolio scope');
        }
        if (!block_exaport_item_list_layout_changes_allowed() && $layout !== block_exaport_get_default_layout()) {
            throw new moodle_exception('nopermissions', 'error');
        }

        $ownportfolio = $type === 'mine';
        $viewerid = (int)$USER->id;
        if ($ownportfolio && $userid !== 0 && $userid !== $viewerid) {
            throw new moodle_exception('nopermissions', 'error');
        }
        $ownerid = $ownportfolio ? $viewerid : $userid;
        $categories = self::get_scope_categories($ownerid, $categoryid, $ownportfolio);
        $withshared = !$ownportfolio || $showotherusers;
        $categoryfilter = $categoryid;
        if ($layout === 'flat') {
            $categoryfilter = $withshared && $categories ? array_keys($categories) : null;
        }

        $pageids = array_values(array_unique($pageids));
        $result = ['files' => [], 'hasunavailable' => false];
        foreach (array_chunk($pageids, 100) as $batch) {
            $pages = block_exaport_get_items_by_category_and_user($ownerid, $categoryfilter, '',
                $withshared, itemids: $batch);
            if ($ownportfolio && is_array($categoryfilter)) {
                // Flat My Portfolio also lists the viewer's uncategorized Pages.
                $pages += block_exaport_get_items_by_category_and_user($ownerid, 0, itemids: $batch);
            }

            foreach ($batch as $pageid) {
                $page = $pages[$pageid] ?? null;
                if (!$page || $page->userid <= 0) {
                    $result['hasunavailable'] = true;
                    continue;
                }
                // Category visibility alone does not grant access to every contributed Page.
                $access = 'portfolio/id/' . $page->userid;
                $readable = block_exaport_get_item($pageid, $access);
                if (!$readable || (int)$readable->userid !== (int)$page->userid) {
                    $result['hasunavailable'] = true;
                    continue;
                }
                self::add_page_files($readable, $access, $result);
            }
        }
        return $result;
    }

    /**
     * Identify the exact, ordered versions of the authorized files.
     *
     * @param array $files Files from resolve_files().
     * @return string Fingerprint to compare when the viewer downloads the selection.
     */
    public static function get_selection_fingerprint(array $files): string {
        $selection = [];
        foreach ($files as $entry) {
            $file = $entry['file'];
            $selection[] = [(int)$file->get_id(), $file->get_contenthash(), $file->get_filename()];
        }
        return hash('sha256', serialize($selection));
    }

    /**
     * Merge the reauthorized PDFs if they still match the preview.
     *
     * @param array $files Files from a fresh resolve_files() call.
     * @param string $fingerprint Fingerprint returned by the preview.
     * @return string Path to the combined PDF in Moodle's request directory.
     */
    public static function merge_files(array $files, string $fingerprint): string {
        if (!hash_equals(self::get_selection_fingerprint($files), $fingerprint)) {
            throw new moodle_exception('portfolio_pdf_selection_changed', 'block_exaport');
        }
        if (!$files) {
            throw new moodle_exception('portfolio_pdf_preview_empty', 'block_exaport');
        }

        $diagnostic = 'Could not prepare the PDF export.';
        $reporting = error_reporting();
        try {
            // Keep storage and parser warnings out of the download response.
            error_reporting(0);
            raise_memory_limit(MEMORY_EXTRA);
            $directory = make_request_directory();
            $output = $directory . '/portfolio.pdf';
            $pdf = new pdf();
            $inputs = [];
            $pages = 0;
            foreach ($files as $entry) {
                $diagnostic = 'Could not copy a source PDF.';
                $input = $directory . '/source-' . count($inputs) . '.pdf';
                if (!$entry['file']->copy_content_to($input)) {
                    throw new RuntimeException($diagnostic);
                }
                // Open each source so the core merger cannot silently skip a zero-page PDF.
                $diagnostic = 'Could not open a source PDF.';
                $count = $pdf->setSourceFile($input);
                if (!is_int($count) || $count < 1) {
                    throw new RuntimeException($diagnostic);
                }
                $pages += $count;
                $inputs[] = $input;
            }
            $diagnostic = 'Could not combine the PDFs.';
            $mergedpagecount = $pdf->combine_pdfs($inputs, $output);
            $diagnostic = 'The combined PDF failed validation.';
            if ($mergedpagecount !== $pages || !is_readable($output) || (new pdf())->setSourceFile($output) !== $pages) {
                throw new RuntimeException($diagnostic);
            }
        } catch (Throwable) {
            // File and parser exceptions can contain paths. Expose only the fixed stage label.
            throw new moodle_exception('portfolio_pdf_merge_failed', 'block_exaport', '', null, $diagnostic);
        } finally {
            error_reporting($reporting);
        }
        return $output;
    }

    /**
     * Rebuild the current viewer's Category scope before accepting any selection.
     *
     * @param int $ownerid Portfolio or shared Category owner.
     * @param int $categoryid Requested Category.
     * @param bool $ownportfolio Whether this is the current viewer's Portfolio.
     * @return stdClass[] Categories keyed by ID.
     */
    private static function get_scope_categories(int $ownerid, int $categoryid, bool $ownportfolio): array {
        global $DB, $USER;

        if (!$ownportfolio) {
            $selecteduser = \block_exaport\get_categories_shared_to_user($USER->id)[$ownerid] ?? null;
            if (!$categoryid || !$selecteduser) {
                throw new moodle_exception('nopermissions', 'error');
            }
        }
        $categories = $DB->get_records('block_exaportcate', ['userid' => $ownerid], '', 'id, userid, pid');
        if (!$ownportfolio) {
            $categories = category_helper::filter_shared_categories($selecteduser, $categories);
        }
        if ($categoryid && !isset($categories[$categoryid])) {
            throw new moodle_exception('nopermissions', 'error');
        }
        return $categories;
    }

    /**
     * Add the Page's current authorized PDFs in saved file-block and file order.
     *
     * @param stdClass $page Authorized Page.
     * @param string $access The same access path as the Page reader.
     * @param array $result Files and availability returned to the caller.
     */
    private static function add_page_files(stdClass $page, string $access, array &$result): void {
        $context = context_user::instance((int)$page->userid);
        $pagetitle = block_exaport_get_title_text($page->name);
        foreach (block_exaport_get_item_content_blocks((int)$page->id) as $block) {
            if ($block->type !== 'file') {
                continue;
            }
            foreach (block_exaport_get_item_content_files((int)$page->userid, (int)$block->id) as $candidate) {
                if ($candidate->get_mimetype() !== 'application/pdf') {
                    continue;
                }
                // A repository reference can synchronize external bytes when its content hash is read.
                if ($candidate->is_external_file()) {
                    $result['hasunavailable'] = true;
                    continue;
                }
                $path = trim($candidate->get_filepath(), '/');
                $args = array_merge(
                    explode('/', $access),
                    ['itemid', $page->id, 'blockid', $block->id],
                    $path === '' ? [] : explode('/', $path),
                    [$candidate->get_filename()],
                );
                $file = block_exaport_get_authorized_file($context, 'item_content_file', $args);
                if (!$file || (int)$file->get_id() !== (int)$candidate->get_id()
                        || $file->get_mimetype() !== 'application/pdf' || $file->is_external_file()) {
                    $result['hasunavailable'] = true;
                    continue;
                }
                $result['files'][] = ['file' => $file, 'pagetitle' => $pagetitle];
            }
        }
    }
}
