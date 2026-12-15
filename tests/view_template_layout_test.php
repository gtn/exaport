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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace block_exaport;

defined('MOODLE_INTERNAL') || die();

/**
 * Layout defaults and distribution use ordinary, editable portfolio views.
 *
 * @package block_exaport
 * @copyright 2026 GTN - Global Training Network GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class view_template_layout_test extends \advanced_testcase {
    /**
     * Provide the default and all layouts offered by the existing view editor.
     *
     * @return array Layout inputs and expected distributed layouts
     */
    public static function layout_cases(): array {
        $cases = ['unset' => [null, 2]];
        foreach (range(1, 10) as $layout) {
            $cases['layout ' . $layout] = [$layout, $layout];
        }
        return $cases;
    }

    /**
     * Distribute the default or selected template layout.
     *
     * @param int|null $layout Selected layout, or null for the default
     * @param int $expected Expected distributed layout
     * @dataProvider layout_cases
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('layout_cases')]
    public function test_distribution_uses_optional_template_layout(?int $layout, int $expected): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $templateid = view_template::add_view($course->id, 'Portfolio', 'Original description');
        if ($layout !== null) {
            view_template::update_layout($templateid, $layout);
        }

        $result = view_distributor::distribute_to_user($student->id, view_template::get_course_template($course->id));

        $this->assertSame(['created' => 1, 'skipped' => 0], $result);
        $this->assertEquals($expected, $DB->get_field('block_exaportview', 'layout', ['userid' => $student->id]));
        $this->assertSame('Original description', $DB->get_field('block_exaportview', 'description', ['userid' => $student->id]));
    }

    public function test_manual_and_enrolment_distribution_preserve_student_edits(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $templateid = view_template::add_view($course->id, 'Starter title');
        view_template::update_layout($templateid, 5);
        view_template::update_title_and_description($templateid, 'Portfolio', 'Description for the first distribution');
        $generator->enrol_user($student->id, $course->id, 'student');

        $result = view_distributor::distribute_to_course($course->id);
        $this->assertSame(1, $result['created']);
        $view = $DB->get_record('block_exaportview', ['userid' => $student->id], '*', MUST_EXIST);
        $this->assertEquals(5, $view->layout);
        $this->assertSame('Portfolio', $view->name);
        $this->assertSame('Description for the first distribution', $view->description);
        $view->layout = 1;
        $view->description = 'Student content';
        $DB->update_record('block_exaportview', $view);

        view_template::update_title_and_description($templateid, 'Portfolio', '');
        view_distributor::update_settings($course->id, true);
        $newstudent = $generator->create_user();
        $generator->enrol_user($newstudent->id, $course->id, 'student');
        ob_start();
        try {
            $this->runAdhocTasks('block_exaport\\task\\distribute_to_user_task');
        } finally {
            ob_end_clean();
        }
        $this->assertEquals(5, $DB->get_field('block_exaportview', 'layout', ['userid' => $newstudent->id]));
        $this->assertSame('', (string)$DB->get_field('block_exaportview', 'description', ['userid' => $newstudent->id]));

        view_template::update_layout($templateid, 10);
        $result = view_distributor::distribute_to_course($course->id);
        $this->assertSame(0, $result['created']);
        $this->assertSame(2, $result['skipped']);
        $this->assertEquals($view, $DB->get_record('block_exaportview', ['id' => $view->id]));
    }

    public function test_invalid_layout_does_not_change_the_template(): void {
        global $DB;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $templateid = view_template::add_view($course->id, 'Portfolio');
        view_template::update_layout($templateid, 5);
        $before = $DB->get_record('block_exaport_view_templ', ['id' => $templateid]);
        foreach ([-1, 0, 11] as $layout) {
            try {
                view_template::update_layout($templateid, $layout);
                $this->fail('Invalid layouts must be rejected.');
            } catch (\invalid_parameter_exception $exception) {
                $this->assertEquals($before, $DB->get_record('block_exaport_view_templ', ['id' => $templateid]));
            }
        }
    }

    public function test_upgrade_preserves_existing_template_with_default_layout(): void {
        global $DB, $CFG;
        $this->resetAfterTest();
        require_once($CFG->libdir . '/upgradelib.php');
        require_once(__DIR__ . '/../db/upgrade.php');
        $course = $this->getDataGenerator()->create_course();
        $templateid = view_template::add_view($course->id, 'Existing template');
        $DB->get_manager()->drop_field(new \xmldb_table('block_exaport_view_templ'), new \xmldb_field('layout'));
        set_config('version', 2026102900, 'block_exaport');

        $this->assertTrue(\xmldb_block_exaport_upgrade(2026102900));

        $view = $DB->get_record('block_exaport_view_templ', ['id' => $templateid], '*', MUST_EXIST);
        $this->assertSame('Existing template', $view->name);
        $this->assertNull($view->layout);
    }
}
