<?php
// This file is part of Exabis Eportfolio (extension for Moodle)

namespace block_exaport;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/blocks/exaport/lib/item_content_helpers.php');
require_once(__DIR__ . '/fixtures/exaport_test_helpers_trait.php');

/**
 * Tests the structured-content external response projection.
 *
 * @package block_exaport
 * @copyright 2026 gtn gmbh
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
final class externallib_test extends \advanced_testcase {
    use \block_exaport\tests\exaport_test_helpers_trait;

    /** Create a stored structured or residual file. */
    private function create_file(int $userid, string $area, int $itemid, string $path, string $name): void {
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($userid)->id,
            'component' => 'block_exaport',
            'filearea' => $area,
            'itemid' => $itemid,
            'filepath' => $path,
            'filename' => $name,
        ], $name);
    }

    public function test_deleting_a_collection_removes_only_its_editor_files(): void {
        $this->resetAfterTest(true);
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $viewid = $this->create_view($owner);
        $otherid = $this->create_view($owner);
        $areas = ['view', 'view_content'];
        foreach ($areas as $area) {
            $this->create_file($owner->id, $area, $viewid, '/', 'cover.png');
            $this->create_file($owner->id, $area, $otherid, '/', 'cover.png');
        }

        \block_exaport\externallib\externallib::view_delete($viewid);
        $contextid = \context_user::instance($owner->id)->id;
        foreach ($areas as $area) {
            $this->assertFalse(get_file_storage()->file_exists($contextid, 'block_exaport', $area, $viewid, '/', 'cover.png'));
            $this->assertTrue(get_file_storage()->file_exists($contextid, 'block_exaport', $area, $otherid, '/', 'cover.png'));
        }
    }

    public function test_response_ignores_residual_parent_content_and_returns_structured_content(): void {
        global $DB;

        $this->resetAfterTest(true);
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $item = (object)[
            'userid' => $owner->id, 'type' => 'file', 'categoryid' => 0, 'name' => 'Mixed item',
            'url' => 'https://legacy.example/', 'intro' => 'Description', 'attachment' => 'legacy.pdf',
            'timecreated' => time(), 'timemodified' => time(), 'courseid' => 0,
        ];
        $item->id = (int)$DB->insert_record('block_exaportitem', $item);
        $block = block_exaport_create_file_content_block($item->id, 'Structured file');
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($owner->id)->id, 'component' => 'block_exaport',
            'filearea' => 'item_file', 'itemid' => $item->id, 'filepath' => '/', 'filename' => 'legacy.pdf',
        ], 'legacy');
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($owner->id)->id, 'component' => 'block_exaport',
            'filearea' => 'item_content_file', 'itemid' => $block->id, 'filepath' => '/',
            'filename' => 'structured.pdf',
        ], 'structured');

        $method = new \ReflectionMethod(\block_exaport\externallib\externallib::class, 'make_item_result');
        $response = $method->invoke(null, $item);

        $this->assertSame('', $response->url);
        $this->assertSame('structured.pdf', $response->files[0]['filename']);
        $this->assertCount(1, $response->contentblocks);
        $this->assertSame('file', $response->contentblocks[0]->type);
        $this->assertSame('structured.pdf', $response->contentblocks[0]->files[0]['filename']);
        $this->assertStringNotContainsString('item_file', $response->contentblocks[0]->files[0]['url']);
        $this->assertStringContainsString('item_content_file', $response->contentblocks[0]->files[0]['url']);
    }

    public function test_webservice_projection_preserves_order_and_uses_structured_content_only(): void {
        global $DB;

        $this->resetAfterTest(true);
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        $item = (object)[
            'userid' => $owner->id, 'type' => 'note', 'categoryid' => 0, 'name' => 'Ordered item',
            'url' => 'https://legacy.example/', 'intro' => 'Description', 'attachment' => 'legacy.txt',
            'timecreated' => time(), 'timemodified' => time(), 'courseid' => 0,
        ];
        $item->id = (int)$DB->insert_record('block_exaportitem', $item);
        $emptylink = block_exaport_create_link_content_block($item->id, 'Empty', '', ['sortorder' => 1]);
        $firstlink = block_exaport_create_link_content_block(
            $item->id, 'First', 'https://first.example/', ['sortorder' => 2]
        );
        $secondlink = block_exaport_create_link_content_block(
            $item->id, 'Second', 'https://second.example/', ['sortorder' => 3]
        );
        block_exaport_create_content_block($item->id, 'text', 'Text', '', [
            'sortorder' => 4, 'content' => 'Structured text', 'contentformat' => FORMAT_PLAIN,
        ]);
        $filesone = block_exaport_create_file_content_block($item->id, 'Files one', ['sortorder' => 5]);
        $filestwo = block_exaport_create_file_content_block($item->id, 'Files two', ['sortorder' => 6]);
        $this->create_file($owner->id, 'item_content_file', $filesone->id, '/z/', 'b.txt');
        $this->create_file($owner->id, 'item_content_file', $filesone->id, '/a/', 'z.txt');
        $this->create_file($owner->id, 'item_content_file', $filestwo->id, '/', 'c.txt');
        $this->create_file($owner->id, 'item_file', $item->id, '/', 'legacy.txt');

        $response = block_exaport_get_item_content_webservice_data($item, 'token123');

        $this->assertSame('https://first.example/', $response['url']);
        $this->assertSame([$emptylink->id, $firstlink->id, $secondlink->id], array_map(
            static fn($block) => $block->id,
            array_slice($response['contentblocks'], 0, 3)
        ));
        $this->assertSame(['https://first.example/', 'https://second.example/'], [
            $response['contentblocks'][1]->url, $response['contentblocks'][2]->url,
        ]);
        $this->assertSame('Structured text', $response['contentblocks'][3]->content);
        $this->assertSame(['z.txt', 'b.txt', 'c.txt'], array_column($response['files'], 'filename'));
        $this->assertCount(3, array_unique(array_column($response['files'], 'id')));
        $this->assertSame([false, false, false], array_column($response['files'], 'isimage'));
        $this->assertSame($response['contentblocks'][4]->files[0], $response['files'][0]);
        foreach ($response['files'] as $index => $file) {
            $blockid = $index < 2 ? $filesone->id : $filestwo->id;
            $this->assertStringContainsString('/webservice/pluginfile.php/', $file['url']);
            $this->assertStringContainsString('/item_content_file/webservice/' . $owner->id . '/itemid/' . $item->id .
                '/blockid/' . $blockid . '/', $file['url']);
            parse_str(parse_url($file['url'], PHP_URL_QUERY), $query);
            $this->assertSame('1', $query['forcedownload']);
            $this->assertSame('token123', $query['token'] ?? null);
            $this->assertStringNotContainsString('portfoliofile.php', $file['url']);
            $this->assertStringNotContainsString('/item_file/', $file['url']);
        }
        $this->assertNotContains('legacy.txt', array_column($response['files'], 'filename'));
        $this->assertNotSame($item->url, $response['url']);
    }

    public function test_listing_returns_download_url_with_independent_token_parameter(): void {
        global $DB;

        $this->resetAfterTest(true);
        $owner = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        // Uncategorized/root items have no block_exaportitemcate row. The normal item form
        // and legacy category backfill do not create cateid=0 relationships; that anomalous
        // association would hide the item from the root listing before the URL checks run.
        // The old parent categoryid column is not used to represent category membership.
        $itemid = (int)$DB->insert_record('block_exaportitem', (object)[
            'userid' => $owner->id, 'type' => 'file', 'name' => 'Download',
            'url' => '', 'intro' => '', 'attachment' => '', 'timecreated' => time(),
            'timemodified' => time(), 'courseid' => 0,
        ]);
        $block = block_exaport_create_file_content_block($itemid, 'Attachment');
        $this->create_file($owner->id, 'item_content_file', $block->id, '/nested/', 'report & notes.txt');
        $storedfile = block_exaport_get_item_content_files($owner->id, $block->id)[0];

        $savedpost = $_POST;
        $_POST['wstoken'] = 'downloadtoken123';
        try {
            $response = \block_exaport\externallib\externallib::get_all_user_items();
            $response = \core_external\external_api::clean_returnvalue(
                \block_exaport\externallib\externallib::get_all_user_items_returns(), $response
            );
        } finally {
            $_POST = $savedpost;
        }

        $this->assertCount(1, $response[0]['items']);
        $item = $response[0]['items'][0];
        $this->assertSame($itemid, $item['id']);
        $file = $item['files'][0];
        $this->assertSame($file, $item['contentblocks'][0]['files'][0]);
        parse_str(parse_url($file['url'], PHP_URL_QUERY), $query);
        $this->assertSame('1', $query['forcedownload']);
        $this->assertSame('downloadtoken123', $query['token'] ?? null);
        $this->assertSame($storedfile->get_contenthash(), $query['contenthash'] ?? null);
        $this->assertStringContainsString('/webservice/pluginfile.php/', $file['url']);
        $this->assertStringEndsWith($storedfile->get_filepath() . $storedfile->get_filename(),
            rawurldecode(parse_url($file['url'], PHP_URL_PATH)));
    }

    public function test_image_projection_exposes_stored_file_identity_and_metadata(): void {
        global $DB;

        $this->resetAfterTest(true);
        $owner = $this->getDataGenerator()->create_user();
        $item = (object)['userid' => $owner->id, 'type' => 'file', 'categoryid' => 0, 'name' => 'Image',
            'url' => '', 'intro' => '', 'attachment' => '', 'timecreated' => time(),
            'timemodified' => time(), 'courseid' => 0];
        $item->id = (int)$DB->insert_record('block_exaportitem', $item);
        $block = block_exaport_create_file_content_block($item->id, 'Picture');
        $this->create_file($owner->id, 'item_content_file', $block->id, '/nested/', 'picture.png');

        $storedfile = block_exaport_get_item_content_files($owner->id, $block->id)[0];
        $response = block_exaport_get_item_content_webservice_data($item);

        $this->assertSame((int)$storedfile->get_id(), $response['files'][0]['id']);
        $this->assertTrue($response['files'][0]['isimage']);
        $this->assertStringContainsString('/nested/picture.png', $response['files'][0]['url']);
    }

    /** @return array Slash-argument modes supported by Moodle. */
    public static function slash_argument_modes(): array {
        return ['slash arguments' => [true], 'query arguments' => [false]];
    }

    /** @dataProvider slash_argument_modes */
    public function test_replacing_file_contents_changes_url_version_without_changing_path(bool $slasharguments): void {
        global $CFG, $DB;

        $this->resetAfterTest(true);
        $CFG->slasharguments = $slasharguments;
        $owner = $this->getDataGenerator()->create_user();
        $item = (object)['userid' => $owner->id, 'name' => 'Versioned attachment', 'type' => 'file'];
        $item->id = (int)$DB->insert_record('block_exaportitem', $item);
        $block = block_exaport_create_file_content_block($item->id, 'Attachment');
        $record = [
            'contextid' => \context_user::instance($owner->id)->id,
            'component' => 'block_exaport', 'filearea' => 'item_content_file', 'itemid' => $block->id,
            'filepath' => '/nested/', 'filename' => 'report & notes.txt',
        ];
        $file = get_file_storage()->create_file_from_string($record, 'First version');
        $before = block_exaport_get_item_content_webservice_data($item, 'token123');
        $file->delete();
        $replacement = get_file_storage()->create_file_from_string($record, 'Second version');
        $after = block_exaport_get_item_content_webservice_data($item, 'token123');

        $beforeurl = $before['files'][0]['url'];
        $afterurl = $after['files'][0]['url'];
        $this->assertNotSame($beforeurl, $afterurl);
        $this->assertSame(parse_url($beforeurl, PHP_URL_PATH), parse_url($afterurl, PHP_URL_PATH));
        parse_str(parse_url($beforeurl, PHP_URL_QUERY), $beforequery);
        parse_str(parse_url($afterurl, PHP_URL_QUERY), $afterquery);
        $this->assertSame(sha1('First version'), $beforequery['contenthash']);
        $this->assertSame($replacement->get_contenthash(), $afterquery['contenthash']);
        $this->assertSame('token123', $afterquery['token']);
        $this->assertSame('1', $afterquery['forcedownload']);
        if (!$slasharguments) {
            $this->assertSame($beforequery['file'], $afterquery['file']);
            $this->assertStringEndsWith($replacement->get_filepath() . $replacement->get_filename(), $afterquery['file']);
        }
        $this->assertSame($after['files'][0], $after['contentblocks'][0]->files[0]);
        $sessionresponse = block_exaport_get_item_content_webservice_data($item);
        parse_str(parse_url($sessionresponse['files'][0]['url'], PHP_URL_QUERY), $sessionquery);
        $this->assertSame($replacement->get_contenthash(), $sessionquery['contenthash']);
        $this->assertArrayNotHasKey('token', $sessionquery);
    }

    public function test_text_only_projection_has_no_fabricated_legacy_values(): void {
        global $DB;

        $this->resetAfterTest(true);
        $owner = $this->getDataGenerator()->create_user();
        $item = (object)['userid' => $owner->id, 'type' => 'note', 'categoryid' => 0, 'name' => 'Text',
            'url' => 'https://legacy.example/', 'intro' => '', 'attachment' => 'legacy.txt',
            'timecreated' => time(), 'timemodified' => time(), 'courseid' => 0];
        $item->id = (int)$DB->insert_record('block_exaportitem', $item);
        block_exaport_create_content_block($item->id, 'text', '', '', ['content' => 'Only text']);

        $response = block_exaport_get_item_content_webservice_data($item);
        $this->assertSame('', $response['url']);
        $this->assertSame([], $response['files']);
        $this->assertSame('Only text', $response['contentblocks'][0]->content);
    }
}
