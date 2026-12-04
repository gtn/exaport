<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport\external;

use block_exaport\local\portfolio_pdf_export;
use context_course;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use moodle_exception;

defined('MOODLE_INTERNAL') || die();

/**
 * Preview the selected PDFs without downloading them.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class get_portfolio_pdf_preview extends external_api {
    /** Describe the current Portfolio scope and ordered Page selection. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Navigation course ID'),
            'type' => new external_value(PARAM_ALPHA, 'Portfolio type, mine or shared'),
            'userid' => new external_value(PARAM_INT, 'Shared Category owner ID, or 0 for My Portfolio'),
            'categoryid' => new external_value(PARAM_INT, 'Current Category ID'),
            'layout' => new external_value(PARAM_ALPHA, 'Portfolio layout, folder or flat'),
            'showotherusers' => new external_value(PARAM_BOOL, 'Whether My Portfolio displays contributed Pages'),
            'pageids' => new external_multiple_structure(new external_value(PARAM_INT, 'Page ID')),
        ]);
    }

    /**
     * Return authorized filenames and titles in the caller's Page order.
     *
     * @param int $courseid Portfolio navigation course.
     * @param string $type Own Portfolio or shared Category.
     * @param int $userid Shared Category owner.
     * @param int $categoryid Current Category, or 0 for the root of My Portfolio.
     * @param string $layout Portfolio layout.
     * @param bool $showotherusers Include contributions in My Portfolio.
     * @param int[] $pageids Selected Pages in display order.
     * @return array Preview rows and whether any selections became unavailable.
     */
    public static function execute(int $courseid, string $type, int $userid, int $categoryid, string $layout,
            bool $showotherusers, array $pageids): array {
        // Core AJAX enforces the browser login and sesskey. Even a custom external service must not allow tokens here.
        if (WS_SERVER) {
            throw new moodle_exception('nopermissions', 'error');
        }
        $params = self::validate_parameters(self::execute_parameters(),
            compact('courseid', 'type', 'userid', 'categoryid', 'layout', 'showotherusers', 'pageids'));
        self::validate_context(context_course::instance($params['courseid']));
        $preview = portfolio_pdf_export::resolve_files(...$params);
        $preview['fingerprint'] = portfolio_pdf_export::get_selection_fingerprint($preview['files']);
        $preview['files'] = array_map(static function(array $entry): array {
            return ['filename' => $entry['file']->get_filename(), 'pagetitle' => $entry['pagetitle']];
        }, $preview['files']);
        return $preview;
    }

    /** Describe the authorized metadata returned to the dialog. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'files' => new external_multiple_structure(new external_single_structure([
                'filename' => new external_value(PARAM_RAW, 'Stored PDF filename'),
                'pagetitle' => new external_value(PARAM_RAW, 'Page title as plain text'),
            ])),
            'hasunavailable' => new external_value(PARAM_BOOL, 'Some selections became unavailable'),
            'fingerprint' => new external_value(PARAM_ALPHANUM, 'Fingerprint of the ordered preview files'),
        ]);
    }
}
