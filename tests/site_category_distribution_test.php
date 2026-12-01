<?php
// This file is part of Exabis Eportfolio (extension for Moodle).
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace block_exaport;

defined('MOODLE_INTERNAL') || die();

/**
 * Site-wide Category distribution respects course participation and existing portfolios.
 *
 * @package block_exaport
 * @copyright 2026 GTN - Global Training Network GmbH <office@gtn-solutions.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class site_category_distribution_test extends \advanced_testcase {
    /** Preview and distribution count roots and preserve an existing root's entire subtree. */
    public function test_distribution_creates_missing_private_subtrees_per_eligible_student(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $firstcourse = $generator->create_course();
        $secondcourse = $generator->create_course();
        $inheritedcourse = $generator->create_course();
        $firstcontext = \context_course::instance($firstcourse->id);
        $secondcontext = \context_course::instance($secondcourse->id);
        $generator->create_block('exaport', ['parentcontextid' => $firstcontext->id]);
        $generator->create_block('exaport', ['parentcontextid' => $firstcontext->id]);
        $generator->create_block('exaport', ['parentcontextid' => $secondcontext->id]);
        $generator->create_block('exaport', [
            'parentcontextid' => \context_system::instance()->id,
            'showinsubcontexts' => 1,
            'pagetypepattern' => 'course-view-*',
        ]);

        $multicoursestudent = $generator->create_user();
        $studentwithroot = $generator->create_user();
        $studentwithchild = $generator->create_user();
        $generator->enrol_user($multicoursestudent->id, $firstcourse->id, 'student');
        $generator->enrol_user($multicoursestudent->id, $secondcourse->id, 'student');
        $generator->enrol_user($studentwithroot->id, $firstcourse->id, 'student');
        $generator->enrol_user($studentwithchild->id, $secondcourse->id, 'student');
        $generator->enrol_user($generator->create_user()->id, $inheritedcourse->id, 'student');
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $firstcourse->id, 'teacher');
        $generator->enrol_user($generator->create_user()->id, $secondcourse->id, 'student',
            'manual', 0, 0, ENROL_USER_SUSPENDED);
        $generator->enrol_user($generator->create_user(['suspended' => 1])->id, $firstcourse->id, 'student');
        $deletedstudent = $generator->create_user();
        $generator->enrol_user($deletedstudent->id, $firstcourse->id, 'student');
        // A remaining enrolment cannot make a deleted user eligible.
        $DB->set_field('user', 'deleted', 1, ['id' => $deletedstudent->id]);

        $name = 'Portfolio notes';
        $secondname = 'Review materials';
        $childname = 'Reflection guides';
        $grandchildname = 'Weekly reflection';
        $tree = [
            [
                'name' => $name,
                'share_to_teachers' => 1,
                'children' => [[
                    'name' => $childname,
                    'share_to_teachers' => 1,
                    'children' => [['name' => $grandchildname, 'share_to_teachers' => 1]],
                ]],
            ],
            ['name' => $secondname, 'share_to_teachers' => 1],
        ];
        $rootid = $DB->insert_record('block_exaportcate', [
            'userid' => $studentwithroot->id, 'pid' => 0, 'name' => $name, 'courseid' => $inheritedcourse->id,
            'timemodified' => 123, 'internshare' => 1,
        ]);
        $DB->insert_record('block_exaportcatshar', ['catid' => $rootid, 'userid' => $teacher->id]);
        $protectedchildid = $DB->insert_record('block_exaportcate', [
            'userid' => $studentwithroot->id, 'pid' => $rootid,
            'name' => $childname, 'courseid' => $inheritedcourse->id,
        ]);
        $duplicaterootid = $DB->insert_record('block_exaportcate', [
            'userid' => $studentwithroot->id, 'pid' => 0, 'name' => $name,
        ]);
        $parentid = $DB->insert_record('block_exaportcate', [
            'userid' => $studentwithchild->id, 'pid' => 0, 'name' => 'My learning', 'courseid' => $secondcourse->id,
        ]);
        $DB->insert_record('block_exaportcate', [
            'userid' => $studentwithchild->id, 'pid' => $parentid, 'name' => $name, 'courseid' => $secondcourse->id,
        ]);
        $before = $DB->get_records('block_exaportcate');
        $sharesbefore = $DB->get_records('block_exaportcatshar');

        $this->assertSame(['courses' => 2, 'students' => 3, 'tocreate' => 5, 'skipped' => 1],
            category_distributor::preview_site_category($tree));
        $this->assertEquals($before, $DB->get_records('block_exaportcate'));
        $this->assertSame(['created' => 5, 'skipped' => 1, 'failed' => 0],
            category_distributor::distribute_site_category($tree));

        $firstroots = $DB->get_records('block_exaportcate', ['pid' => 0, 'name' => $name], 'userid');
        $secondroots = $DB->get_records('block_exaportcate', ['pid' => 0, 'name' => $secondname], 'userid');
        $this->assertSame([(int)$multicoursestudent->id, (int)$studentwithroot->id, (int)$studentwithroot->id,
            (int)$studentwithchild->id], array_map('intval', array_column($firstroots, 'userid')));
        $this->assertSame([(int)$multicoursestudent->id, (int)$studentwithroot->id, (int)$studentwithchild->id],
            array_map('intval', array_column($secondroots, 'userid')));
        $this->assertFalse($DB->record_exists('block_exaportcate', ['pid' => $protectedchildid]));
        $this->assertFalse($DB->record_exists('block_exaportcate', ['pid' => $duplicaterootid]));

        unset($firstroots[$rootid], $firstroots[$duplicaterootid]);
        foreach ($firstroots as $root) {
            $child = $DB->get_record('block_exaportcate', [
                'userid' => $root->userid, 'pid' => $root->id, 'name' => $childname,
            ], '*', MUST_EXIST);
            $this->assertTrue($DB->record_exists('block_exaportcate', [
                'userid' => $root->userid, 'pid' => $child->id, 'name' => $grandchildname,
            ]));
        }

        $after = $DB->get_records('block_exaportcate');
        $this->assertEquals($before, array_intersect_key($after, $before));
        $newcategories = array_diff_key($after, $before);
        $this->assertCount(9, $newcategories);
        foreach ($newcategories as $category) {
            $this->assertSame(0, (int)$category->courseid);
            $this->assertSame(0, (int)$category->internshare);
            $this->assertSame(0, (int)$category->shareall);
            $this->assertSame(0, (int)$category->externaccess);
        }
        $this->assertEquals($sharesbefore, $DB->get_records('block_exaportcatshar'));
        $this->assertSame(['courses' => 2, 'students' => 3, 'tocreate' => 0, 'skipped' => 6],
            category_distributor::preview_site_category($tree));
        $this->assertSame(['created' => 0, 'skipped' => 6, 'failed' => 0],
            category_distributor::distribute_site_category($tree));
        $this->assertEquals($after, $DB->get_records('block_exaportcate'));
    }
}
