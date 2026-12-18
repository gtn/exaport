<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport;

use block_exaport\form\collection_pdf_settings;
use block_exaport\local\collection_pdf;
use PHPUnit\Framework\Attributes\DataProvider;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once(__DIR__ . '/../lib.php');
require_once(__DIR__ . '/../lib/pdf_helpers.php');
require_once(__DIR__ . '/fixtures/exaport_test_helpers_trait.php');

/**
 * PDF generation must never supply the viewer's identity to file access checks.
 *
 * @package block_exaport
 * @copyright 2026 gtn gmbh
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class pdf_file_access_test extends \advanced_testcase {
    use \block_exaport\tests\exaport_test_helpers_trait;

    private array $originalget;

    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
        $this->originalget = $_GET;
        set_config('block_exaport_teachercanseeartifactsofstudents', 0);
        set_config('block_exaport_enable_interaction_competences', 0);
    }

    protected function tearDown(): void {
        $_GET = $this->originalget;
        parent::tearDown();
    }

    public function test_legacy_pdf_arguments_cannot_impersonate_a_private_collection_owner(): void {
        $owner = $this->getDataGenerator()->create_user();
        $outsider = $this->getDataGenerator()->create_user();
        $viewid = $this->create_view($owner);
        $this->setUser($outsider);

        // Older callers supplied a claimed owner after the access string. Those
        // arguments must not change the identity of the authenticated viewer.
        $this->assertEmpty(block_exaport_get_view_from_access('id/' . $owner->id . '-' . $viewid, true, $owner->id));
    }

    /** @return array Legitimate sharing channels, file areas and URL formats. */
    public static function shared_images(): array {
        $cases = [];
        foreach (['users', 'groups', 'everyone', 'public', 'email', 'category_public', 'category_groups'] as $channel) {
            foreach (['item_content_file', 'item_content_text', 'view', 'view_content'] as $area) {
                foreach ([true, false] as $slasharguments) {
                    $cases[$channel . '/' . $area . '/' . (int)$slasharguments] = [$channel, $area, $slasharguments];
                }
            }
        }
        return $cases;
    }

    /** Build an image in a shared Collection's description, text block or one of its Pages. */
    private function fixture(string $channel = 'public', string $area = 'item_content_file', bool $slasharguments = true): \stdClass {
        global $DB, $CFG, $OUTPUT;
        $owner = $this->getDataGenerator()->create_user();
        $recipient = $this->getDataGenerator()->create_user();
        $this->setUser($owner);
        set_config('slasharguments', (int)$slasharguments);
        foreach (['shareall', 'sharegroups', 'externaccess', 'shareemails'] as $key) {
            set_config('block_exaport_disable_' . $key, 0);
        }
        $viewid = $this->create_view($owner, $channel === 'everyone' ? 1 : 0, $channel === 'public' ? 1 : 0);
        $view = $DB->get_record('block_exaportview', ['id' => $viewid]);
        $access = 'id/' . $owner->id . '-' . $viewid;
        $setting = '';
        if ($channel === 'users') {
            $DB->insert_record('block_exaportviewshar', ['viewid' => $viewid, 'userid' => $recipient->id]);
        } else if ($channel === 'everyone') {
            $setting = 'block_exaport_disable_shareall';
        } else if ($channel === 'public') {
            $access = 'hash/' . $owner->id . '-' . $view->hash;
            $setting = 'block_exaport_disable_externaccess';
        } else if ($channel === 'email') {
            $DB->set_field('block_exaportview', 'sharedemails', 1, ['id' => $viewid]);
            $DB->insert_record('block_exaportviewemailshar', ['viewid' => $viewid, 'hash' => 'ab12cd34']);
            $access = 'email/' . $view->hash . '-ab12cd34';
            $setting = 'block_exaport_disable_shareemails';
        }
        if (str_starts_with($channel, 'category_')) {
            $categoryid = $this->create_category($owner, internshare: 1, externaccess: 1);
            $childid = $this->create_category($owner, pid: $categoryid);
            $DB->insert_record('block_exaportviewcate', ['viewid' => $viewid, 'cateid' => $childid]);
            if ($channel === 'category_public') {
                $hash = $DB->get_field('block_exaportcate', 'hash', ['id' => $categoryid]);
                $access = 'category/hash/' . $owner->id . '-' . $hash;
                $_GET['viewid'] = $viewid;
                $setting = 'block_exaport_disable_externaccess';
            }
        }
        if (in_array($channel, ['groups', 'category_groups'], true)) {
            $cohort = $this->getDataGenerator()->create_cohort();
            cohort_add_member($cohort->id, $owner->id);
            cohort_add_member($cohort->id, $recipient->id);
            if ($channel === 'groups') {
                $DB->set_field('block_exaportview', 'shareall', 2, ['id' => $viewid]);
                $DB->insert_record('block_exaportviewgroupshar', ['viewid' => $viewid, 'groupid' => $cohort->id]);
            } else {
                $DB->set_field('block_exaportcate', 'shareall', 2, ['id' => $categoryid]);
                $DB->insert_record('block_exaportcatgroupshar', ['catid' => $categoryid, 'groupid' => $cohort->id]);
            }
            $setting = 'block_exaport_disable_sharegroups';
        }
        $itemid = (int)$DB->insert_record('block_exaportitem', [
            'userid' => $owner->id, 'name' => 'PDF image', 'type' => 'file', 'courseid' => SITEID,
        ]);
        $DB->insert_record('block_exaportviewblock', ['viewid' => $viewid, 'itemid' => $itemid, 'type' => 'item']);
        $block = block_exaport_create_content_block($itemid, $area === 'item_content_text' ? 'text' : 'file');
        $context = \context_user::instance($owner->id);
        $image = imagecreatetruecolor(2, 2);
        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        $collectionfile = in_array($area, ['view', 'view_content'], true);
        $file = get_file_storage()->create_file_from_string([
            'contextid' => $context->id, 'component' => 'block_exaport', 'filearea' => $area,
            'itemid' => $collectionfile ? $viewid : $block->id, 'filepath' => '/nested/', 'filename' => 'image space.png',
        ], $png);
        if ($collectionfile || $area === 'item_content_text') {
            $text = '<p>Reflection</p><img src="@@PLUGINFILE@@/nested/image%20space.png" alt="Photo">';
            if ($area === 'item_content_text') {
                $block->content = $text;
                $block->contentformat = FORMAT_HTML;
                $content = new \block_exaport\output\item_content_blocks([$block], null, $owner->id, false, false,
                    'view/' . $access);
                $html = $content->export_for_template($OUTPUT)['blocks'][0]['content'];
            } else if ($area === 'view') {
                $view->description = $text;
                $DB->set_field('block_exaportview', 'description', $text, ['id' => $viewid]);
                $html = view_helper::format_description($view, $access);
            } else {
                $DB->insert_record('block_exaportviewblock', [
                    'viewid' => $viewid, 'type' => 'text', 'positionx' => 1, 'text' => $text,
                ]);
                $html = view_helper::format_editor_text($view, $access, $text, $area);
            }
            $this->assertSame(1, preg_match('~<img [^>]*src="([^"]+)"~', $html, $matches));
            $url = html_entity_decode($matches[1]);
            if ($channel === 'category_public') {
                $this->assertSame((int)$viewid, (int)(new \moodle_url($url))->get_param('viewid'));
            }
        } else {
            $path = '/' . $context->id . '/block_exaport/' . $area . '/view/' . $access .
                '/itemid/' . $itemid . '/blockid/' . $block->id . '/nested/image space.png';
            $url = \moodle_url::make_file_url($CFG->wwwroot . '/pluginfile.php', $path)->out(false);
        }
        if (in_array($channel, ['public', 'email', 'category_public'], true)) {
            $this->setGuestUser();
        } else {
            $this->setUser($recipient);
        }
        return (object)compact('owner', 'recipient', 'viewid', 'itemid', 'block', 'context', 'file', 'url', 'setting', 'png', 'access');
    }

    public function test_settings_preserve_legacy_choices_and_limit_custom_fonts_and_personal_details(): void {
        $settings = collection_pdf_settings::normalise([
            'fontfamily' => 'Times New Roman', 'fontsize' => '18', 'pagesize' => 'a3', 'pageorient' => 'Landscape',
            'showmetadata' => 1, 'showuseremail' => 1,
        ]);
        $this->assertSame('times', $settings['fontfamily']);
        $this->assertSame(18, $settings['fontsize']);
        $this->assertSame('A3', $settings['pagesize']);
        $this->assertSame('landscape', $settings['pageorient']);
        $this->assertSame(1, $settings['showuseremail']);

        $settings = collection_pdf_settings::normalise([
            'fontfamily' => 123, 'fontsize' => 100, 'pagesize' => 'unknown', 'showmetadata' => 0, 'showuseremail' => 1,
        ]);
        $this->assertSame('freesans', $settings['fontfamily']);
        $this->assertSame(20, $settings['fontsize']);
        $this->assertSame('A4', $settings['pagesize']);
        $this->assertSame(0, $settings['showuseremail']);
    }

    public function test_collection_metadata_respects_the_viewers_profile_permissions(): void {
        $fixture = $this->fixture('public');
        $owner = $fixture->owner;
        $owner->maildisplay = 0;
        $settings = collection_pdf_settings::normalise(['showmetadata' => 1, 'showuseremail' => 1]);
        $pdf = new collection_pdf($settings, $fixture->access);

        $this->setUser($owner);
        $document = $pdf->prepare('Cover', '', [[]], [100], $owner);
        $this->assertStringContainsString($owner->email, $document['headerhtml']);
        $this->setGuestUser();
        $document = $pdf->prepare('Cover', '', [[]], [100], $owner);
        $this->assertStringNotContainsString($owner->email, $document['headerhtml']);
    }

    public function test_repository_references_are_not_embedded_in_print_html(): void {
        $fixture = $this->fixture('public');
        $this->setUser($fixture->owner);
        $fs = get_file_storage();
        $repositories = \repository::get_instances(['type' => 'user']);
        $repository = reset($repositories);
        $original = [
            'contextid' => $fixture->context->id, 'component' => 'user', 'filearea' => 'private',
            'itemid' => 0, 'filepath' => '/', 'filename' => 'original.png',
        ];
        $fs->create_file_from_string($original, $fixture->png);
        $fs->create_file_from_reference([
            'contextid' => $fixture->context->id, 'component' => 'block_exaport', 'filearea' => 'item_content_file',
            'itemid' => $fixture->block->id, 'filepath' => '/nested/', 'filename' => 'alias.png', 'mimetype' => 'image/png',
        ], $repository->id, $fs->pack_reference($original));

        $this->setGuestUser();
        $url = str_replace('image%20space.png', 'alias.png', $fixture->url);
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $fixture->access));
    }

    public function test_collection_document_uses_file_permissions_and_removes_share_urls(): void {
        $fixture = $this->fixture('public');
        $settings = collection_pdf_settings::normalise([]);
        $export = new collection_pdf($settings, $fixture->access);
        $photo = \html_writer::empty_tag('img', ['src' => $fixture->url, 'alt' => 'Portfolio photo']);
        $block = \html_writer::tag('figure', '<h4>Photo label</h4>' . $photo, ['class' => 'exaport-item-content-pdf']);
        $block .= \html_writer::link($fixture->url, 'Attachment label');
        $block .= \html_writer::link($fixture->url, s($fixture->url));
        $block .= '<a href="https://example.org/?%61ccess=hidden">Link label</a>';
        $block .= '<a href="https://example.org/?sesskey=hidden">https://example.org/?sesskey=hidden</a>';
        $block .= '<img src="https://example.invalid/photo.png" onerror="alert(1)" alt="External photo">';
        $block .= '<a href="https://example.org/reflection">Reading reference</a>';
        $block .= '<tcpdf method="AddPage"></tcpdf><style>body { color: red; }</style>';

        $document = $export->prepare('Cover', '<p>Description</p>', [[['html' => $block]]], [100], $fixture->owner);
        $content = $document['headerhtml'] . $document['columns'][0]['blocks'][0]['html'];
        $this->assertStringContainsString('data:image/png;base64,', $content);
        $this->assertStringContainsString('nobr="true"', $content);
        $this->assertStringContainsString('Photo label', $content);
        $this->assertStringContainsString('Attachment label', $content);
        $this->assertStringContainsString('href="https://example.org/reflection"', $content);
        $this->assertStringContainsString('Link label', $content);
        $this->assertStringNotContainsString('hidden', $content);
        $this->assertStringNotContainsString($fixture->access, $content);
        $this->assertStringNotContainsString('example.invalid', $content);
        $this->assertStringNotContainsString('onerror', $content);
        $this->assertStringNotContainsString('<tcpdf', $content);
        $this->assertStringNotContainsString('<style', $content);

        set_config('block_exaport_disable_externaccess', 1);
        $document = $export->prepare('Cover', '', [[['html' => $block]]], [100], $fixture->owner);
        $content = $document['headerhtml'] . $document['columns'][0]['blocks'][0]['html'];
        $this->assertStringNotContainsString('data:image/', $content);
        $this->assertStringContainsString('Portfolio photo', $content);
    }

    /** @return array Share channel, Moodle slash arguments and whether attachments should be clickable. */
    public static function attachment_links(): array {
        return [
            'internal' => ['users', true, true],
            'internal without slash arguments' => ['users', false, true],
            'internal via Category' => ['category_groups', true, true],
            'public' => ['public', true, false],
            'public via Category' => ['category_public', false, false],
            'email' => ['email', true, false],
        ];
    }

    /** @dataProvider attachment_links */
    #[DataProvider('attachment_links')]
    public function test_pdf_only_links_internal_attachments(string $channel, bool $slasharguments, bool $clickable): void {
        global $CFG, $DB, $OUTPUT;
        $f = $this->fixture($channel, 'item_content_file', $slasharguments);
        $name = 'Übung #1 + Bericht.pdf';
        $file = get_file_storage()->create_file_from_string([
            'contextid' => $f->context->id, 'component' => 'block_exaport', 'filearea' => 'item_content_file',
            'itemid' => $f->block->id, 'filepath' => '/nested/', 'filename' => $name,
        ], 'Document');
        $content = new \block_exaport\output\item_content_blocks(
            [$f->block], null, $f->owner->id, false, false, 'view/' . $f->access
        );
        $pdf = new collection_pdf(collection_pdf_settings::normalise([]), $f->access);
        $block = $content->render_for_pdf($OUTPUT, attachmentlink: $pdf->attachment_link(...));
        // A pasted URL to a different file in the same Collection must stay unlinked.
        $block .= \html_writer::link($f->url, 'Pasted file');
        $document = $pdf->prepare('Cover', '', [[['html' => $block]]], [100], $f->owner);
        $html = $document['columns'][0]['blocks'][0]['html'];
        $this->assertStringContainsString(s($name), $html);
        $this->assertStringNotContainsString('contenthash', $html);
        if (!$clickable) {
            $this->assertStringNotContainsString('pluginfile.php', $html);
            $this->assertStringNotContainsString($f->access, $html);
            return;
        }

        $args = ['view', 'id', $f->owner->id . '-' . $f->viewid, 'itemid', $f->itemid,
            'blockid', $f->block->id, 'nested', $name];
        $path = '/' . $f->context->id . '/block_exaport/item_content_file/' . implode('/', $args);
        $url = \moodle_url::make_file_url($CFG->wwwroot . '/pluginfile.php', $path, true);
        $this->assertSame(1, substr_count($html, 'href='));
        $this->assertStringContainsString('href="' . $url->out() . '"', $html);
        $resolved = block_exaport_get_authorized_file($f->context, 'item_content_file', $args);
        $this->assertEquals($file->get_id(), $resolved->get_id());
        $DB->delete_records('block_exaportviewblock', ['viewid' => $f->viewid]);
        $this->assertFalse(block_exaport_get_authorized_file($f->context, 'item_content_file', $args));
    }

    public function test_thin_image_does_not_prevent_the_other_content_from_rendering(): void {
        $fixture = $this->fixture('public');
        $image = imagecreatetruecolor(4000, 1);
        ob_start();
        imagepng($image);
        $bytes = ob_get_clean();
        get_file_storage()->create_file_from_string([
            'contextid' => $fixture->context->id, 'component' => 'block_exaport', 'filearea' => 'item_content_file',
            'itemid' => $fixture->block->id, 'filepath' => '/nested/', 'filename' => 'line.png',
        ], $bytes);

        $url = substr($fixture->url, 0, strrpos($fixture->url, '/') + 1) . 'line.png';
        $block = \html_writer::empty_tag('img', ['src' => $url, 'alt' => 'Divider']) . '<p>Reflection</p>';
        $settings = collection_pdf_settings::normalise([]);
        $export = new collection_pdf($settings, $fixture->access);
        $document = $export->prepare('Cover', '', [[['html' => $block]]], [100], $fixture->owner);
        $this->assertStringContainsString('>Cover</h1>', $document['headerhtml']);
        $this->assertSame('Divider<p>Reflection</p>', $document['columns'][0]['blocks'][0]['html']);
    }

    public function test_collection_document_preserves_columns_and_relative_widths(): void {
        global $OUTPUT;
        $fixture = $this->fixture('public');
        $settings = collection_pdf_settings::normalise([]);
        $export = new collection_pdf($settings, $fixture->access);
        $columns = [
            [['html' => '<h2>Left</h2>', 'headline' => true], ['html' => '<h3>First card</h3>']],
            [],
            [['html' => '<h3>Right</h3>']],
        ];
        $document = $export->prepare('Cover', '', $columns, view_layout::column_weights(6), $fixture->owner);

        $widths = array_column($document['columns'], 'width');
        $this->assertEquals($widths[0] * 2, $widths[1]);
        $this->assertEquals($widths[0], $widths[2]);
        $this->assertEqualsWithDelta($document['width'], array_sum($widths) + 2 * $document['inset'], 0.001);
        $this->assertSame([], $document['columns'][1]['blocks']);

        $preview = $OUTPUT->render_from_template('block_exaport/collection_pdf_preview', [
            'document' => $document,
            'paper' => $export->preview_paper(),
            'collectionurl' => '#collection',
            'downloadurl' => '#download',
            'settingsform' => '',
        ]);
        $this->assertSame(3, substr_count($preview, 'class="exaport-collection-pdf-column"'));
        $this->assertSame(2, substr_count($preview, 'class="exaport-collection-pdf-card"'));
        $this->assertMatchesRegularExpression('/>Cover<.*>Left<.*>First card<.*>Right</s', $preview);
        $this->assertSame('210.000mm', $export->preview_paper()['width']);
    }

    /** @dataProvider shared_images */
    #[DataProvider('shared_images')]
    public function test_pdf_images_follow_sharing_and_policy_revocation(string $channel, string $area, bool $slasharguments): void {
        global $DB, $USER;
        $f = $this->fixture($channel, $area, $slasharguments);
        $viewerid = $USER->id;
        $this->assertSame($f->file->get_contenthash(), block_exaport_get_pdf_image_file($f->url, $f->access)->get_contenthash());
        $this->assertSame($viewerid, $USER->id);
        if ($f->setting !== '') {
            set_config($f->setting, 1);
        } else {
            $DB->delete_records('block_exaportviewshar', ['viewid' => $f->viewid]);
        }
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, $f->access));
        if ($f->setting !== '') {
            set_config($f->setting, 0);
        } else {
            $DB->insert_record('block_exaportviewshar', ['viewid' => $f->viewid, 'userid' => $f->recipient->id]);
        }
        $this->assertSame($f->file->get_contenthash(), block_exaport_get_pdf_image_file($f->url, $f->access)->get_contenthash());
    }

    public function test_description_images_require_the_current_collection_and_an_embedded_image(): void {
        global $DB;
        $f = $this->fixture('public', 'view');
        $args = [...explode('/', $f->access), 'nested', 'image space.png'];
        $file = block_exaport_get_authorized_file($f->context, 'view', $args);
        $this->assertSame($f->file->get_contenthash(), $file->get_contenthash());
        $this->assertFalse(block_exaport_get_authorized_file(\context_user::instance($f->recipient->id), 'view', $args));
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, 'id/' . $f->owner->id . '-' . $f->viewid));

        // The file is still in storage, but neither a similar name nor plain text grants access.
        $description = '<img src="@@PLUGINFILE@@/nested/image%20space.png.bak"> <p>@@PLUGINFILE@@/nested/image%20space.png</p>';
        $DB->set_field('block_exaportview', 'description', $description, ['id' => $f->viewid]);
        $this->assertFalse(block_exaport_get_authorized_file($f->context, 'view', $args));
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, $f->access));
    }

    public function test_reopening_a_text_block_uses_the_collections_current_draft(): void {
        global $DB;
        $f = $this->fixture('users', 'view_content');
        $this->setUser($f->owner);
        $id = $DB->get_field('block_exaportviewblock', 'id', ['viewid' => $f->viewid, 'type' => 'text']);
        $draftid = file_get_unused_draft_itemid();
        $form = blockedit::load_form($id, 'text', $draftid);
        $this->assertStringContainsString('/user/draft/' . $draftid . '/nested/image%20space.png', $form->html);
    }

    public function test_block_file_requires_a_visible_reference_in_the_correct_area(): void {
        global $DB;
        $f = $this->fixture('category_public', 'view_content');
        $args = [...explode('/', $f->access), 'nested', 'image space.png'];
        $conditions = ['viewid' => $f->viewid, 'type' => 'text'];
        $other = new \moodle_url($f->url, ['viewid' => $f->viewid + 1]);
        $this->assertFalse(block_exaport_get_pdf_image_file($other->out(false), $f->access));
        $this->assertFalse(block_exaport_get_authorized_file(\context_user::instance($f->recipient->id), 'view_content', $args));

        $DB->set_field('block_exaportviewblock', 'positionx', 3, $conditions);
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, $f->access));
        $DB->set_field('block_exaportviewblock', 'positionx', 1, $conditions);
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($f->url, $f->access));

        // A description image with the same name must not keep the deleted block's file accessible.
        $text = $DB->get_field('block_exaportviewblock', 'text', $conditions);
        $DB->set_field('block_exaportview', 'description', $text, ['id' => $f->viewid]);
        $DB->delete_records('block_exaportviewblock', $conditions);
        $this->assertFalse(block_exaport_get_authorized_file($f->context, 'view_content', $args));
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, $f->access));
    }

    public function test_existing_block_file_links_require_an_explicit_reference(): void {
        global $DB;
        $f = $this->fixture('email', 'view_content');
        $args = [...explode('/', $f->access), 'handout.pdf'];
        $file = get_file_storage()->create_file_from_string([
            'contextid' => $f->context->id, 'component' => 'block_exaport', 'filearea' => 'view_content',
            'itemid' => $f->viewid, 'filepath' => '/', 'filename' => 'handout.pdf',
        ], 'Handout');
        $conditions = ['viewid' => $f->viewid, 'type' => 'text'];
        $text = '<a href="@@PLUGINFILE@@/handout.pdf">Read</a>';
        $DB->set_field('block_exaportviewblock', 'text', $text, $conditions);
        $result = block_exaport_get_authorized_file($f->context, 'view_content', $args);
        $this->assertSame($file->get_contenthash(), $result->get_contenthash());

        $DB->set_field('block_exaportviewblock', 'text', '<img src="@@PLUGINFILE@@/handout.pdf">', $conditions);
        $this->assertFalse(block_exaport_get_authorized_file($f->context, 'view_content', $args));
    }

    public function test_page_text_only_adds_the_share_link_to_local_images(): void {
        $context = \context_user::instance($this->getDataGenerator()->create_user()->id);
        $url = 'https://example.org/@@PLUGINFILE@@/test.png';
        $text = '<img src="' . $url . '"><img src="@@PLUGINFILE@@/photo.png">' .
            '<a href="@@PLUGINFILE@@/notes.pdf?forcedownload=1#page=3">Notes</a>';
        $html = view_helper::rewrite_editor_files($text, $context, 'item_content_text', 'view/hash/private/itemid/3/blockid/4');
        $this->assertStringContainsString('src="' . $url . '"', $html);
        $this->assertStringContainsString('forcedownload=1#page=3', $html);
        $this->assertSame(2, substr_count($html, 'private'));
    }

    public function test_description_does_not_send_the_grant_to_other_sites_or_the_printed_document(): void {
        global $DB;
        $f = $this->fixture('email', 'view');
        $view = $DB->get_record('block_exaportview', ['id' => $f->viewid]);
        $view->description .= '<img src="https://example.org/other.png" alt="External">' .
            '<a href="https://example.org/link">Read more</a>';
        $html = view_helper::format_description($view, $f->access);
        $this->assertStringContainsString('src="https://example.org/other.png"', $html);
        $this->assertStringContainsString('href="https://example.org/link"', $html);

        $pdf = new collection_pdf(collection_pdf_settings::normalise(['showmetadata' => 0]), $f->access);
        $document = $pdf->prepare('Cover', $html, [[]], [100], $f->owner);
        $this->assertStringContainsString('data:image/png;base64,', $document['headerhtml']);
        $this->assertStringNotContainsString($f->access, $document['headerhtml']);
        $this->assertStringNotContainsString('other.png', $document['headerhtml']);
    }

    public function test_category_description_image_belongs_to_the_open_collection(): void {
        $f = $this->fixture('category_public', 'view');
        $other = new \moodle_url($f->url, ['viewid' => $f->viewid + 1]);
        $this->assertFalse(block_exaport_get_pdf_image_file($other->out(false), $f->access));
        unset($_GET['viewid']);
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, $f->access));
    }

    public function test_known_collection_hash_cannot_authorise_another_owners_file(): void {
        global $DB;
        $f = $this->fixture();
        $other = $this->getDataGenerator()->create_user();
        $privateviewid = $this->create_view($other);
        $itemid = (int)$DB->insert_record('block_exaportitem', [
            'userid' => $other->id, 'name' => 'Private document', 'type' => 'file', 'courseid' => SITEID,
        ]);
        $block = block_exaport_create_content_block($itemid, 'file');
        $DB->insert_record('block_exaportviewblock', ['viewid' => $privateviewid, 'itemid' => $itemid, 'type' => 'item']);
        $context = \context_user::instance($other->id);
        $file = get_file_storage()->create_file_from_string([
            'contextid' => $context->id, 'component' => 'block_exaport', 'filearea' => 'item_content_file',
            'itemid' => $block->id, 'filepath' => '/', 'filename' => 'document.pdf',
        ], '%PDF-1.4 private document');
        $args = ['view', 'id', $other->id . '-' . $privateviewid, 'itemid', $itemid,
            'blockid', $block->id, 'document.pdf'];
        $legacyargs = array_merge($args, ['forPdf',
            $DB->get_field('block_exaportview', 'hash', ['id' => $f->viewid]), $f->viewid, $other->id]);
        $this->assertFalse(block_exaport_pluginfile(null, null, $context, 'item_content_file', $legacyargs, false));
        $this->assertFalse(block_exaport_get_authorized_file($f->context, 'item_content_file', ['forPdf']));
        $this->setUser($f->owner);
        $this->assertFalse(block_exaport_get_authorized_file($context, 'item_content_file', $args));
        $this->setUser($other);
        $authorised = block_exaport_get_authorized_file($context, 'item_content_file', $args);
        $this->assertSame($file->get_content(), $authorised->get_content());
    }

    public function test_collection_images_require_item_inclusion_and_borrowed_item_shares(): void {
        global $DB;
        $f = $this->fixture();
        $DB->delete_records('block_exaportviewblock', ['viewid' => $f->viewid]);
        $this->assertFalse(block_exaport_get_pdf_image_file($f->url, $f->access));
        $DB->insert_record('block_exaportviewblock', ['viewid' => $f->viewid, 'itemid' => $f->itemid, 'type' => 'item']);

        $other = $this->getDataGenerator()->create_user();
        $DB->set_field('block_exaportitem', 'userid', $other->id, ['id' => $f->itemid]);
        $DB->insert_record('block_exaportitemshar', ['itemid' => $f->itemid, 'userid' => $f->owner->id]);
        $context = \context_user::instance($other->id);
        get_file_storage()->create_file_from_storedfile(['contextid' => $context->id], $f->file);
        $url = str_replace('/' . $f->context->id . '/block_exaport/', '/' . $context->id . '/block_exaport/', $f->url);
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($url, $f->access));
        $DB->delete_records('block_exaportitemshar', ['itemid' => $f->itemid]);
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
    }

    public function test_only_local_pluginfile_images_can_be_embedded(): void {
        global $CFG;
        $f = $this->fixture();
        foreach (['https://other.example.test/image.png', 'file:///etc/passwd',
                str_replace($CFG->wwwroot, 'https://other.example.test', $f->url),
                str_replace('/block_exaport/', '/user/', $f->url),
                str_replace('/item_content_file/', '/unknown_area/', $f->url),
                $CFG->wwwroot . '/pluginfile.php?file[]=invalid'] as $url) {
            $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
        }
        $fileinfo = ['contextid' => $f->context->id, 'component' => 'block_exaport', 'filearea' => 'item_content_file',
            'itemid' => $f->block->id, 'filepath' => '/nested/', 'filename' => 'private.txt'];
        get_file_storage()->create_file_from_string($fileinfo, 'Not an image');
        $this->assertFalse(block_exaport_get_pdf_image_file(str_replace('image%20space.png', 'private.txt', $f->url), $f->access));
    }

    public function test_cv_images_require_ownership_or_the_exact_shared_section(): void {
        global $DB, $CFG;
        $f = $this->fixture();
        $resumeid = $DB->insert_record('block_exaportresume', ['user_id' => $f->owner->id]);
        foreach (['cover', 'goalspersonal'] as $section) {
            get_file_storage()->create_file_from_storedfile([
                'filearea' => 'resume_editor_' . $section, 'itemid' => $resumeid, 'filepath' => '/', 'filename' => 'cv.png',
            ], $f->file);
        }
        $DB->insert_record('block_exaportviewblock', [
            'viewid' => $f->viewid, 'type' => 'cv_group', 'resume_itemtype' => 'cover',
        ]);
        $_GET['access'] = $f->access;
        $base = $CFG->wwwroot . '/pluginfile.php/' . $f->context->id . '/block_exaport/';
        $cover = $base . 'resume_editor_cover/' . $resumeid . '/cv.png';
        $goals = $base . 'resume_editor_goalspersonal/' . $resumeid . '/cv.png';
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($cover, $f->access));
        $this->assertFalse(block_exaport_get_pdf_image_file($goals, $f->access));
        $_GET['access'] = 'resume/' . $resumeid . '/' . $f->owner->id;
        $this->setUser($f->recipient);
        $this->assertFalse(block_exaport_get_pdf_image_file($cover, $f->access));
        $this->setUser($f->owner);
        $this->assertNotEmpty(block_exaport_get_authorized_file($f->context, 'resume_editor_cover', [$resumeid, 'cv.png']));
        $this->assertNotEmpty(block_exaport_get_authorized_file($f->context, 'resume_editor_goalspersonal', [$resumeid, 'cv.png']));
        $this->assertFalse(block_exaport_get_pdf_image_file($cover, $f->access));
    }

    public function test_image_must_belong_to_the_collection_being_exported(): void {
        $other = $this->fixture('public');
        $current = $this->fixture('public');

        // The guest can open either Collection, but one PDF must not pull images from the other.
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($other->url, $other->access));
        $this->assertFalse(block_exaport_get_pdf_image_file($other->url, $current->access));
    }

    public function test_collection_text_and_profile_images_follow_their_sharing_boundaries(): void {
        global $DB, $CFG;
        $f = $this->fixture();
        $base = $CFG->wwwroot . '/pluginfile.php/' . $f->context->id . '/block_exaport/';
        get_file_storage()->create_file_from_storedfile([
            'filearea' => 'view_content', 'itemid' => $f->viewid, 'filepath' => '/', 'filename' => 'view.png',
        ], $f->file);
        $url = $base . 'view_content/' . $f->access . '/view.png';
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
        $DB->insert_record('block_exaportviewblock', [
            'viewid' => $f->viewid, 'type' => 'text', 'positionx' => 1, 'text' => '<img src="@@PLUGINFILE@@/view.png">',
        ]);
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($url, $f->access));
        set_config('block_exaport_disable_externaccess', 1);
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
        set_config('block_exaport_disable_externaccess', 0);

        get_file_storage()->create_file_from_storedfile([
            'filearea' => 'personal_information', 'itemid' => $f->owner->id, 'filepath' => '/', 'filename' => 'profile.png',
        ], $f->file);
        $url = $base . 'personal_information_view/' . $f->access . '/profile.png';
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
        $DB->insert_record('block_exaportviewblock', ['viewid' => $f->viewid, 'type' => 'personal_information']);
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($url, $f->access));
        $DB->delete_records('block_exaportviewblock', ['viewid' => $f->viewid, 'type' => 'personal_information']);
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
    }

    public function test_legacy_item_images_and_custom_icons_require_collection_inclusion(): void {
        global $DB, $CFG;
        $f = $this->fixture();
        $urls = [];
        foreach (['item_file', 'item_iconfile', 'item_content'] as $area) {
            get_file_storage()->create_file_from_storedfile([
                'filearea' => $area, 'itemid' => $f->itemid, 'filepath' => '/', 'filename' => 'legacy.png',
            ], $f->file);
            $url = $CFG->wwwroot . '/pluginfile.php/' . $f->context->id . '/block_exaport/' . $area .
                '/view/' . $f->access . '/itemid/' . $f->itemid . '/legacy.png';
            $this->assertNotEmpty(block_exaport_get_pdf_image_file($url, $f->access));
            $urls[] = $url;
        }
        $DB->delete_records('block_exaportviewblock', ['viewid' => $f->viewid]);
        foreach ($urls as $url) {
            $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
        }
    }

    public function test_linked_cv_images_are_embedded_only_while_explicitly_selected(): void {
        global $DB, $CFG;
        $f = $this->fixture();
        $resumeid = $DB->insert_record('block_exaportresume', [
            'user_id' => $f->owner->id, 'cover' => '<img src="@@PLUGINFILE@@/linked.png">',
        ]);
        $file = get_file_storage()->create_file_from_storedfile([
            'filearea' => 'resume_editor_cover', 'itemid' => $resumeid, 'filepath' => '/', 'filename' => 'linked.png',
        ], $f->file);
        $block = block_exaport_create_content_block($f->itemid, 'personal', '', '', [
            'content' => \block_exaport\local\item_linked_content::configuration('personal', $f->owner->id, ['cover']),
        ]);
        $url = $CFG->wwwroot . '/pluginfile.php/' . $f->context->id . '/block_exaport/item_content_linked/view/' .
            $f->access . '/itemid/' . $f->itemid . '/blockid/' . $block->id . '/' . $file->get_id() . '/linked.png';
        $this->assertNotEmpty(block_exaport_get_pdf_image_file($url, $f->access));
        $DB->set_field('block_exaportresume', 'cover', '<p>Image removed</p>', ['id' => $resumeid]);
        $this->assertFalse(block_exaport_get_pdf_image_file($url, $f->access));
    }
}
