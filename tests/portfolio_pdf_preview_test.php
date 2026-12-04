<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport;

use block_exaport\external\get_portfolio_pdf_preview;
use block_exaport\local\portfolio_pdf_export;
use block_exaport\tests\exaport_test_helpers_trait;
use context_user;
use moodle_exception;
use stdClass;
use stored_file;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/pdflib.php');
require_once($CFG->dirroot . '/repository/lib.php');
require_once(__DIR__ . '/../lib/item_content_helpers.php');
require_once(__DIR__ . '/fixtures/exaport_test_helpers_trait.php');

/**
 * Tests for previewing and merging PDF attachments from selected Portfolio Pages.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class portfolio_pdf_preview_test extends \advanced_testcase {

    use exaport_test_helpers_trait;

    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        set_config('allow_portfolio_pdf_export', 1, 'block_exaport');
    }

    public function test_my_portfolio_preview_lists_pdf_attachments_in_selected_page_and_block_order(): void {
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $firstpage = $this->create_page($owner, 'First Page');
        $secondpage = $this->create_page($owner, 'Second Page');

        $laterblock = block_exaport_create_file_content_block($secondpage, '', ['sortorder' => 3]);
        $earlierblock = block_exaport_create_file_content_block($secondpage, '', ['sortorder' => 1]);
        $textblock = block_exaport_create_content_block($secondpage, 'text', '', '', ['content' => 'Text content']);
        block_exaport_create_link_content_block($secondpage, 'Link', 'https://example.test/linked.pdf');
        $firstpageblock = block_exaport_create_file_content_block($firstpage, '');

        $this->store_file($owner, $laterblock->id, 'later.pdf');
        $this->store_file($owner, $earlierblock->id, 'second.pdf');
        $this->store_file($owner, $earlierblock->id, 'first.pdf');
        $this->store_file($owner, $earlierblock->id, 'notes.txt', content: 'Plain text');
        $this->store_file($owner, $textblock->id, 'inline.pdf', 'item_content_text');
        $this->store_file($owner, $firstpageblock->id, 'appendix.pdf');

        $result = get_portfolio_pdf_preview::execute(SITEID, 'mine', 0, 0, 'flat', false, [$secondpage, $firstpage]);

        $this->assertSame([
            ['filename' => 'first.pdf', 'pagetitle' => 'Second Page'],
            ['filename' => 'second.pdf', 'pagetitle' => 'Second Page'],
            ['filename' => 'later.pdf', 'pagetitle' => 'Second Page'],
            ['filename' => 'appendix.pdf', 'pagetitle' => 'First Page'],
        ], $result['files']);
        $this->assertFalse($result['hasunavailable']);
    }

    public function test_shared_category_preview_respects_selection_scope_and_revoked_access(): void {
        global $DB;

        $owner = $this->getDataGenerator()->create_user();
        $viewer = $this->getDataGenerator()->create_user();
        $sharedcategory = $this->create_category($owner, 'Shared Category', internshare: 1);
        $revocablecategory = $this->create_category($owner, 'Other Shared Category', internshare: 1);
        $privatecategory = $this->create_category($owner, 'Private Category');
        foreach ([$sharedcategory, $revocablecategory] as $categoryid) {
            $DB->insert_record('block_exaportcatshar', ['catid' => $categoryid, 'userid' => $viewer->id]);
        }

        $sharedpage = $this->create_page($owner, 'Shared Page', $sharedcategory);
        $revocablepage = $this->create_page($owner, 'Revocable Page', $revocablecategory);
        $privatepage = $this->create_page($owner, 'Private Page', $privatecategory);
        $this->store_file($owner, block_exaport_create_file_content_block($sharedpage, '')->id, 'shared.pdf');
        $this->store_file($owner, block_exaport_create_file_content_block($revocablepage, '')->id, 'revocable.pdf');
        $this->store_file($owner, block_exaport_create_file_content_block($privatepage, '')->id, 'private.pdf');

        $this->setUser($viewer);
        $ownerid = (int)$owner->id;
        $sharedfile = ['filename' => 'shared.pdf', 'pagetitle' => 'Shared Page'];
        $folder = get_portfolio_pdf_preview::execute(
            SITEID, 'shared', $ownerid, $sharedcategory, 'folder', true, [$sharedpage, $revocablepage]
        );
        $this->assertSame([$sharedfile], $folder['files']);
        $this->assertTrue($folder['hasunavailable']);

        $selection = [$sharedpage, $revocablepage, $privatepage];
        $flat = get_portfolio_pdf_preview::execute(SITEID, 'shared', $ownerid, $sharedcategory, 'flat', true, $selection);
        $this->assertSame([$sharedfile, ['filename' => 'revocable.pdf', 'pagetitle' => 'Revocable Page']], $flat['files']);
        $this->assertTrue($flat['hasunavailable']);

        $DB->delete_records('block_exaportcatshar', ['catid' => $revocablecategory, 'userid' => $viewer->id]);
        $afterrevocation = get_portfolio_pdf_preview::execute(
            SITEID, 'shared', $ownerid, $sharedcategory, 'flat', true, [$sharedpage, $revocablepage]
        );
        $this->assertSame([$sharedfile], $afterrevocation['files']);
        $this->assertTrue($afterrevocation['hasunavailable']);
        $download = portfolio_pdf_export::resolve_files(
            SITEID, 'shared', $ownerid, $sharedcategory, 'flat', true, [$sharedpage, $revocablepage]
        );
        $this->assertNotSame($flat['fingerprint'], $afterrevocation['fingerprint']);
        $this->assert_merge_error('portfolio_pdf_selection_changed', $download['files'], $flat['fingerprint']);
    }

    public function test_preview_does_not_disclose_a_contributed_page_the_viewer_cannot_open(): void {
        global $DB;

        $owner = $this->getDataGenerator()->create_user();
        $contributor = $this->getDataGenerator()->create_user();
        $viewer = $this->getDataGenerator()->create_user();
        $root = $this->create_category($owner, 'Shared Category', internshare: 1);
        $child = $this->create_category($owner, 'Child', pid: $root);
        $leaf = $this->create_category($owner, 'Leaf', pid: $child);
        $DB->insert_record('block_exaportcatshar', ['catid' => $root, 'userid' => $viewer->id]);
        $ownerpage = $this->create_page($owner, 'Owner Page', $leaf);
        $contribution = $this->create_page($contributor, 'Contributed Page', $leaf);
        $this->store_file($owner, block_exaport_create_file_content_block($ownerpage, '')->id, 'owner.pdf');
        $this->store_file($contributor, block_exaport_create_file_content_block($contribution, '')->id, 'contribution.pdf');

        $this->setUser($viewer);
        $result = get_portfolio_pdf_preview::execute(
            SITEID, 'shared', (int)$owner->id, $leaf, 'folder', true, [$ownerpage, $contribution]
        );
        $this->assertSame([['filename' => 'owner.pdf', 'pagetitle' => 'Owner Page']], $result['files']);
        $this->assertTrue($result['hasunavailable']);
    }

    public function test_disabled_export_setting_blocks_the_preview(): void {
        $this->setUser($this->getDataGenerator()->create_user());
        set_config('allow_portfolio_pdf_export', 0, 'block_exaport');

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('nopermissions', 'error'));
        get_portfolio_pdf_preview::execute(SITEID, 'mine', 0, 0, 'flat', false, []);
    }

    public function test_disabled_export_setting_prevents_reading_the_download_selection(): void {
        $this->setUser($this->getDataGenerator()->create_user());
        set_config('allow_portfolio_pdf_export', 0, 'block_exaport');

        $this->expectException(moodle_exception::class);
        $this->expectExceptionMessage(get_string('nopermissions', 'error'));
        portfolio_pdf_export::resolve_files(SITEID, 'mine', 0, 0, 'flat', false, function (): array {
            $this->fail('The selection was read before export permission was checked.');
        });
    }

    public function test_preview_excludes_pdf_repository_references(): void {
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $pageid = $this->create_page($owner, 'Page');
        $block = block_exaport_create_file_content_block($pageid, '');
        $contextid = context_user::instance($owner->id)->id;
        $storage = get_file_storage();
        $repositories = \repository::get_instances(['type' => 'user']);
        $repository = reset($repositories);
        $original = [
            'contextid' => $contextid, 'component' => 'user', 'filearea' => 'private',
            'itemid' => 0, 'filepath' => '/', 'filename' => 'original.pdf',
        ];
        $storage->create_file_from_string($original, $this->make_pdf([[105, 150]]));
        $reference = $storage->create_file_from_reference([
            'contextid' => $contextid, 'component' => 'block_exaport', 'filearea' => 'item_content_file',
            'itemid' => $block->id, 'filepath' => '/', 'filename' => 'alias.pdf', 'mimetype' => 'application/pdf',
        ], $repository->id, $storage->pack_reference($original));
        $this->assertTrue($reference->is_external_file());

        $preview = get_portfolio_pdf_preview::execute(SITEID, 'mine', 0, 0, 'flat', false, [$pageid]);
        $this->assertSame([], $preview['files']);
        $this->assertTrue($preview['hasunavailable']);
    }

    public function test_merge_preserves_preview_order_and_each_pdf_page_size(): void {
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $firstpage = $this->create_page($owner, 'First Page');
        $secondpage = $this->create_page($owner, 'Second Page');
        $firstblock = block_exaport_create_file_content_block($firstpage, '');
        $secondblock = block_exaport_create_file_content_block($secondpage, '');
        $this->store_file($owner, $firstblock->id, 'first.pdf', content: $this->make_pdf([[105, 150]]));
        $this->store_file($owner, $secondblock->id, 'second.pdf', content: $this->make_pdf([[200, 125], [120, 180]]));
        $selection = [$secondpage, $firstpage];

        $preview = get_portfolio_pdf_preview::execute(SITEID, 'mine', 0, 0, 'flat', false, $selection);
        $this->assertSame(['second.pdf', 'first.pdf'], array_column($preview['files'], 'filename'));
        $files = portfolio_pdf_export::resolve_files(SITEID, 'mine', 0, 0, 'flat', false, $selection)['files'];
        $this->assertSame($preview['fingerprint'], portfolio_pdf_export::get_selection_fingerprint($files));
        $this->assertNotSame($preview['fingerprint'], portfolio_pdf_export::get_selection_fingerprint(array_reverse($files)));

        $path = portfolio_pdf_export::merge_files($files, $preview['fingerprint']);
        $reader = new \assignfeedback_editpdf\pdf('P', 'mm');
        try {
            $this->assertSame(3, $reader->setSourceFile($path));
            foreach ([[200, 125], [120, 180], [105, 150]] as $index => [$width, $height]) {
                $size = $reader->getTemplateSize($reader->importPage($index + 1));
                $this->assertEqualsWithDelta($width, $size['width'], 0.01);
                $this->assertEqualsWithDelta($height, $size['height'], 0.01);
            }
        } finally {
            $reader->cleanUp();
            unlink($path);
        }
    }

    public function test_merge_rejects_changed_or_removed_attachments_since_preview(): void {
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $pageid = $this->create_page($owner, 'Page');
        $block = block_exaport_create_file_content_block($pageid, '');
        $original = $this->store_file($owner, $block->id, 'report.pdf', content: $this->make_pdf([[105, 150]]));
        $preview = get_portfolio_pdf_preview::execute(SITEID, 'mine', 0, 0, 'flat', false, [$pageid]);

        // The replacement preserves the record and filename but must not be read as a PDF after a stale preview.
        $replacement = $this->store_file($owner, $block->id, 'replacement.pdf', 'item_content_text');
        $original->replace_file_with($replacement);
        $files = portfolio_pdf_export::resolve_files(SITEID, 'mine', 0, 0, 'flat', false, [$pageid])['files'];
        $this->assertSame((int)$original->get_id(), (int)$files[0]['file']->get_id());
        $this->assert_merge_error('portfolio_pdf_selection_changed', $files, $preview['fingerprint']);

        $original->delete();
        $files = portfolio_pdf_export::resolve_files(SITEID, 'mine', 0, 0, 'flat', false, [$pageid])['files'];
        $this->assertSame([], $files);
        $this->assert_merge_error('portfolio_pdf_selection_changed', $files, $preview['fingerprint']);
    }

    public function test_merge_fails_if_one_selected_pdf_cannot_be_read(): void {
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $pageid = $this->create_page($owner, 'Page');
        $block = block_exaport_create_file_content_block($pageid, '');
        $this->store_file($owner, $block->id, 'first.pdf', content: $this->make_pdf([[105, 150]]));
        $this->store_file($owner, $block->id, 'unreadable.pdf');
        $files = portfolio_pdf_export::resolve_files(SITEID, 'mine', 0, 0, 'flat', false, [$pageid])['files'];
        $this->assertCount(2, $files);

        $error = $this->assert_merge_error(
            'portfolio_pdf_merge_failed', $files, portfolio_pdf_export::get_selection_fingerprint($files)
        );
        $this->assertSame('Could not open a source PDF.', $error->debuginfo);
    }

    /** Generate a benign PDF with distinct page dimensions in millimetres. */
    private function make_pdf(array $pagesizes): string {
        $pdf = new \pdf('P', 'mm');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetFont('helvetica', '', 12);
        foreach ($pagesizes as $index => [$width, $height]) {
            $pdf->AddPage($width > $height ? 'L' : 'P', [$width, $height]);
            $pdf->Write(0, 'Test page ' . ($index + 1));
        }
        return $pdf->Output('', 'S');
    }

    /** Check the whole selection fails with the expected Moodle error. */
    private function assert_merge_error(string $errorcode, array $files, string $fingerprint): moodle_exception {
        try {
            $path = portfolio_pdf_export::merge_files($files, $fingerprint);
        } catch (moodle_exception $exception) {
            $this->assertSame($errorcode, $exception->errorcode);
            return $exception;
        }
        unlink($path);
        $this->fail('The PDF export was expected to fail.');
    }

    /** Create an ordinary Page and optionally assign it to a Category. */
    private function create_page(stdClass $owner, string $title, int $categoryid = 0): int {
        global $DB;

        $id = (int)$DB->insert_record('block_exaportitem', [
            'userid' => $owner->id,
            'name' => $title,
            'type' => 'mixed',
            'courseid' => SITEID,
        ]);
        if ($categoryid > 0) {
            $DB->insert_record('block_exaportitemcate', ['itemid' => $id, 'cateid' => $categoryid]);
        }
        return $id;
    }

    /** Store a file in its Page owner's block file area. */
    private function store_file(
        stdClass $owner,
        int $blockid,
        string $filename,
        string $filearea = 'item_content_file',
        string $content = "%PDF-1.4\n%%EOF\n"
    ): stored_file {
        return get_file_storage()->create_file_from_string([
            'contextid' => context_user::instance($owner->id)->id,
            'component' => 'block_exaport',
            'filearea' => $filearea,
            'itemid' => $blockid,
            'filepath' => '/',
            'filename' => $filename,
        ], $content);
    }
}
