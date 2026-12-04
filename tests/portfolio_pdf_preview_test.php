<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport;

use block_exaport\external\get_portfolio_pdf_preview;
use block_exaport\tests\exaport_test_helpers_trait;
use context_user;
use stdClass;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once(__DIR__ . '/../lib/item_content_helpers.php');
require_once(__DIR__ . '/fixtures/exaport_test_helpers_trait.php');

/**
 * Tests for the PDF metadata preview of selected Portfolio Pages.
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
    ): void {
        get_file_storage()->create_file_from_string([
            'contextid' => context_user::instance($owner->id)->id,
            'component' => 'block_exaport',
            'filearea' => $filearea,
            'itemid' => $blockid,
            'filepath' => '/',
            'filename' => $filename,
        ], $content);
    }
}
