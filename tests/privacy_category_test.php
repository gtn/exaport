<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport;

use block_exaport\privacy\provider;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use PHPUnit\Framework\Attributes\DataProvider;

defined('MOODLE_INTERNAL') || die();

/**
 * User-context privacy requests erase only the owner's course-independent Categories.
 *
 * @package block_exaport
 * @copyright 2026 GTN - Global Training Network GmbH <office@gtn-solutions.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class privacy_category_test extends \advanced_testcase {
    /** Privacy API entry points that can erase data approved in a user context. */
    public static function deletion_methods(): array {
        return [
            'approved contexts for a user' => ['individual'],
            'approved users in a context' => ['approved'],
            'all users in a context' => ['all'],
        ];
    }

    #[DataProvider('deletion_methods')]
    public function test_erasure_removes_only_the_owners_course_independent_categories(string $method): void {
        global $DB;

        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $owner = $generator->create_user();
        $other = $generator->create_user();
        $course = $generator->create_course();
        $context = \context_user::instance($owner->id);
        $globalid = $DB->insert_record('block_exaportcate', [
            'userid' => $owner->id, 'name' => 'Distributed category', 'courseid' => 0,
        ]);
        $sitecategoryid = $DB->insert_record('block_exaportcate', [
            'userid' => $owner->id, 'name' => 'Site category', 'courseid' => SITEID,
        ]);
        $coursecategoryid = $DB->insert_record('block_exaportcate', [
            'userid' => $owner->id, 'name' => 'Course category', 'courseid' => $course->id, 'pid' => $globalid,
        ]);
        $othercategoryid = $DB->insert_record('block_exaportcate', [
            'userid' => $other->id, 'name' => 'Another user category', 'courseid' => 0,
        ]);
        $itemid = $DB->insert_record('block_exaportitem', [
            'userid' => $owner->id, 'name' => 'Page', 'url' => '', 'attachment' => '', 'courseid' => $course->id,
        ]);
        $viewid = $DB->insert_record('block_exaportview', ['userid' => $owner->id, 'name' => 'Collection']);
        $storagedata = ['contextid' => $context->id, 'component' => 'block_exaport', 'filearea' => 'category_icon',
            'filepath' => '/', 'filename' => 'thumbnail.png', 'userid' => $owner->id];
        $file = get_file_storage();
        $expected = [$globalid => false, $sitecategoryid => true, $coursecategoryid => true];
        foreach (array_keys($expected) as $categoryid) {
            $DB->insert_record('block_exaportcatshar', ['catid' => $categoryid, 'userid' => $other->id]);
            $DB->insert_record('block_exaportitemcate', ['cateid' => $categoryid, 'itemid' => $itemid]);
            $DB->insert_record('block_exaportviewcate', ['cateid' => $categoryid, 'viewid' => $viewid]);
            $file->create_file_from_string($storagedata + ['itemid' => $categoryid], 'thumbnail');
        }

        $users = new userlist($context, 'block_exaport');
        provider::get_users_in_context($users);
        $this->assertSame([(int)$owner->id], array_map('intval', $users->get_userids()));

        match ($method) {
            'individual' => provider::delete_data_for_user(
                new approved_contextlist($owner, 'block_exaport', [$context->id])),
            'approved' => provider::delete_data_for_users(
                new approved_userlist($context, 'block_exaport', [$owner->id, $other->id])),
            'all' => provider::delete_data_for_all_users_in_context($context),
        };

        foreach ($expected as $categoryid => $survives) {
            $this->assertSame($survives, $DB->record_exists('block_exaportcate', ['id' => $categoryid]));
            $this->assertSame($survives, $DB->record_exists('block_exaportcatshar', ['catid' => $categoryid]));
            $this->assertSame($survives, $DB->record_exists('block_exaportitemcate', ['cateid' => $categoryid]));
            $this->assertSame($survives, $DB->record_exists('block_exaportviewcate', ['cateid' => $categoryid]));
            $this->assertSame($survives, $file->file_exists($context->id, 'block_exaport', 'category_icon',
                $categoryid, '/', 'thumbnail.png'));
        }
        $this->assertTrue($DB->record_exists('block_exaportcate', ['id' => $othercategoryid, 'userid' => $other->id]));
        $this->assertTrue($DB->record_exists('block_exaportcate', ['id' => $coursecategoryid, 'courseid' => $course->id, 'pid' => 0]));
        $this->assertTrue($DB->record_exists('block_exaportitem', ['id' => $itemid]));
        $this->assertTrue($DB->record_exists('block_exaportview', ['id' => $viewid]));

        $remainingusers = new userlist($context, 'block_exaport');
        provider::get_users_in_context($remainingusers);
        $this->assertSame([], $remainingusers->get_userids());
    }
}
