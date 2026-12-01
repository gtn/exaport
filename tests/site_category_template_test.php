<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport;

use PHPUnit\Framework\Attributes\DataProvider;

defined('MOODLE_INTERNAL') || die();

/**
 * Tests for site-wide Category template editing.
 * @package block_exaport
 * @copyright 2026 GTN - Global Training Network GmbH <office@gtn-solutions.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class site_category_template_test extends \advanced_testcase {
    /** Nested changes survive saving and removed IDs remain reserved. */
    public function test_nested_edits_keep_node_ids(): void {
        $this->resetAfterTest();

        $template = new site_category_template();
        $template->add('  Portfolio ', 0);
        $root = $template->get_tree()[0];
        $template->add('Evidence', $root['id']);
        $template->add('Reflection', 0);
        $tree = $template->get_tree();
        $childid = $tree[0]['children'][0]['id'];
        $otherid = $tree[1]['id'];
        $template->rename($childid, 'Examples');
        $template->move($childid, $otherid);
        $template->save();

        $reloaded = new site_category_template();
        $this->assertSame([
            ['id' => $root['id'], 'name' => 'Portfolio', 'children' => []],
            ['id' => $otherid, 'name' => 'Reflection', 'children' => [
                ['id' => $childid, 'name' => 'Examples', 'children' => []],
            ]],
        ], $reloaded->get_tree());

        $reloaded->remove($otherid);
        $reloaded->save();
        $reloaded = new site_category_template();
        $this->assertSame([$root], $reloaded->get_tree());
        $reloaded->add('Other', 0);
        $this->assertGreaterThan($otherid, $reloaded->get_tree()[1]['id']);
    }

    /** Loading a starter copies Category names as text and leaves its sharing options behind. */
    public function test_starter_load_replaces_the_tree_with_private_nodes(): void {
        $this->resetAfterTest();
        set_config('starter_templates', json_encode([[
            'name' => 'Starter',
            'tree' => ['name' => '<em>Portfolio</em>', 'share_to_teachers' => 1, 'children' => [
                ['name' => '<em>Evidence</em>', 'share_to_teachers' => 1],
            ]],
        ]], JSON_THROW_ON_ERROR | JSON_HEX_TAG), 'block_exaport');

        $template = new site_category_template();
        $template->add('Existing', 0);
        $originalid = $template->get_tree()[0]['id'];
        $template->load_starter('Starter');
        $template->save();
        $tree = (new site_category_template())->get_tree();

        $this->assertCount(1, $tree);
        $this->assertGreaterThan($originalid, $tree[0]['id']);
        $this->assertSame([
            'id' => $tree[0]['id'],
            'name' => 'Portfolio',
            'children' => [['id' => $tree[0]['children'][0]['id'], 'name' => 'Evidence', 'children' => []]],
        ], $tree[0]);
    }

    /** Template siblings follow the same equality as stored portfolio Category names. */
    public function test_accented_siblings_follow_the_database_category_name_lookup(): void {
        global $DB;

        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $categoryid = $DB->insert_record('block_exaportcate', ['userid' => $user->id, 'name' => 'Cafe']);
        $equalnames = $DB->record_exists('block_exaportcate', ['id' => $categoryid, 'name' => 'Café']);
        $template = new site_category_template();
        $template->add('Cafe', 0);

        if ($equalnames) {
            try {
                $template->add('Café', 0);
                $this->fail('The template accepted siblings the portfolio lookup considers equal');
            } catch (\moodle_exception $exception) {
                $this->assertSame('site_category_template_duplicate_name', $exception->errorcode);
            }
            $this->assertSame(['Cafe'], array_column($template->get_tree(), 'name'));
        } else {
            $template->add('Café', 0);
            $this->assertSame(['Cafe', 'Café'], array_column($template->get_tree(), 'name'));
            site_category_template::validate_tree_names($template->get_tree());
        }
    }

    /** Requests that would create ambiguous paths or orphan nodes are rejected. */
    public static function invalid_edit_provider(): array {
        return [
            'duplicate sibling' => ['add', [' Evidence ', 1], 'site_category_template_duplicate_name'],
            'move below a descendant' => ['move', [1, 2], 'site_category_template_invalid_move'],
            'move below itself' => ['move', [1, 1], 'site_category_template_invalid_move'],
            'unknown parent' => ['move', [1, 123], 'invalidcategoryid'],
            'blank name' => ['add', [' ', 0], 'category_name_required'],
            'long name' => ['add', [str_repeat('é', 256), 0], 'maximumchars'],
        ];
    }

    #[DataProvider('invalid_edit_provider')]
    public function test_invalid_edits_leave_the_tree_intact(string $method, array $arguments, string $code): void {
        $this->resetAfterTest();

        $template = new site_category_template();
        $template->add('Portfolio', 0);
        $template->add('Evidence', 1);
        $tree = $template->get_tree();

        try {
            $template->{$method}(...$arguments);
            $this->fail('Invalid edit was accepted');
        } catch (\moodle_exception $exception) {
            $this->assertSame($code, $exception->errorcode);
        }
        $this->assertSame($tree, $template->get_tree());
    }

    /** Saved conflicts can affect whole roots or siblings beneath the same parent. */
    public static function saved_conflict_parents(): array {
        return [
            'conflicting roots' => [0],
            'conflicting children' => [1],
        ];
    }

    #[DataProvider('saved_conflict_parents')]
    public function test_saved_name_conflicts_block_preview_and_distribution(int $parentid): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $generator->create_block('exaport', ['parentcontextid' => \context_course::instance($course->id)->id]);
        $user = $generator->create_user();
        $generator->enrol_user($user->id, $course->id, 'student');

        set_config('site_category_template', json_encode(['nextid' => 4, 'nodes' => [
            ['id' => 1, 'pid' => 0, 'name' => 'Portfolio'],
            ['id' => 2, 'pid' => $parentid, 'name' => 'Evidence'],
            ['id' => 3, 'pid' => $parentid, 'name' => 'Evidence'],
        ]], JSON_THROW_ON_ERROR), 'block_exaport');
        $tree = (new site_category_template())->get_tree();

        foreach (['preview_site_category', 'distribute_site_category'] as $method) {
            try {
                category_distributor::$method($tree);
                $this->fail('A saved name conflict passed ' . $method);
            } catch (\moodle_exception $exception) {
                $this->assertSame('site_category_template_conflicting_names', $exception->errorcode);
            }
            $this->assertFalse($DB->record_exists('block_exaportcate', ['userid' => $user->id]));
        }
    }
}
