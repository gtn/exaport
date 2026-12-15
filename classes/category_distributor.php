<?php
// This file is part of Exabis Eportfolio (extension for Moodle)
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
// (c) 2016 GTN - Global Training Network GmbH <office@gtn-solutions.com>.

namespace block_exaport;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../lib/lib.php');

/**
 * Category distribution class
 *
 * Handles distribution of category templates to students
 */
class category_distributor {

    /**
     * Check if a category exists at a specific path for a user
     *
     * @param int $userid User ID
     * @param string $name Category name
     * @param int $pid Parent category ID
     * @return int|false Category ID if exists, false otherwise
     */
    private static function category_exists_at_path($userid, $name, $pid) {
        global $DB;

        $existing = $DB->get_record('block_exaportcate', array(
            'userid' => $userid,
            'name' => $name,
            'pid' => $pid,
            // ignore the courseid... when updating anything in a category (e.g. sharing) a courseid of the current is added... but we dont want the same named category multiple times
            // 'courseid' => 0,
        ), 'id', IGNORE_MULTIPLE);

        return $existing ? $existing->id : false;
    }

    /**
     * Create a category for a user if it doesn't exist
     *
     * @param int $userid User ID
     * @param string $name Category name
     * @param int $pid Parent category ID
     * @param int $courseid Course ID to store on the Category and use for teacher sharing
     * @param bool $share_to_teachers Whether to share to course teachers if newly created
     * @param bool $notifyteachers Whether to enable notifications on the new teacher shares
     * @return array ['created' => bool, 'categoryid' => int]
     */
    private static function create_category_if_not_exists(
        $userid,
        $name,
        $pid,
        $courseid = 0,
        $share_to_teachers = false,
        bool $notifyteachers = false
    ) {
        global $DB, $USER;

        // Check if exists.
        $existing = self::category_exists_at_path($userid, $name, $pid);
        if ($existing) {
            return array('created' => false, 'categoryid' => $existing);
        }

        // Create new category.
        $category = new \stdClass();
        $category->userid = $userid;
        $category->name = $name;
        $category->pid = $pid;
        // Courseid it will get overwritten just when updating the sharing for example... so we use a courseid also here, but we ignore it for the check if the category already exists
        $category->courseid = $courseid;
        $category->timemodified = time();
        $category->creatorid = !empty($USER->id) ? $USER->id : 0;

        $categoryid = $DB->insert_record('block_exaportcate', $category);

        // Share to course teachers if requested (ONLY for newly created categories).
        if ($share_to_teachers && $courseid > 0) {
            self::share_new_category_to_teachers($categoryid, $courseid, $notifyteachers);
        }

        return array('created' => true, 'categoryid' => $categoryid);
    }

    /**
     * Share a NEWLY created category to all teachers in a course.
     *
     * IMPORTANT: This method must only ever be called for categories that were
     * just created by this distributor (no side effects for existing categories).
     *
     * @param int $categoryid Category ID (must be newly created)
     * @param int $courseid Course ID
     * @param bool $notifyteachers Whether the template enables notifications for teachers
     * @return void
     */
    private static function share_new_category_to_teachers($categoryid, $courseid, bool $notifyteachers) {
        global $DB;

        // Get teachers by role shortname using the existing function.
        $teacherids = block_exaport_get_course_teachers_by_courseid($courseid, false);

        foreach ($teacherids as $teacherid) {
            // Create share record if missing.
            if (!$DB->record_exists('block_exaportcatshar', array('catid' => $categoryid, 'userid' => $teacherid))) {
                $share = new \stdClass();
                $share->catid = $categoryid;
                $share->userid = $teacherid;
                $share->notify = (int)$notifyteachers;
                $DB->insert_record('block_exaportcatshar', $share);
            }
        }

        // Mark category as internally shared.
        $DB->set_field('block_exaportcate', 'internshare', 1, array('id' => $categoryid));
    }

    /**
     * Distribute template categories to a single user
     *
     * @param int $userid User ID
     * @param array $tree Template tree structure
     * @param int $parent_catid Parent category ID in user's categories
     * @param int $courseid Course ID to store on new Categories and use for teacher sharing
     * @return array Statistics ['created' => int, 'skipped' => int]
     */
    public static function distribute_to_user($userid, $tree, $parent_catid = 0, $courseid = 0) {
        $stats = array('created' => 0, 'skipped' => 0);

        foreach ($tree as $node) {
            $share_to_teachers = isset($node['share_to_teachers']) ? $node['share_to_teachers'] : 0;
            $result = self::create_category_if_not_exists(
                $userid, $node['name'], $parent_catid, $courseid, $share_to_teachers, !empty($node['notify_teachers'])
            );

            if ($result['created']) {
                $stats['created']++;
            } else {
                $stats['skipped']++;
            }

            // Process children.
            if (!empty($node['children'])) {
                $child_stats = self::distribute_to_user($userid, $node['children'], $result['categoryid'], $courseid);
                $stats['created'] += $child_stats['created'];
                $stats['skipped'] += $child_stats['skipped'];
            }
        }

        return $stats;
    }

    /**
     * Distribute template to all enrolled students in a course
     *
     * @param int $courseid Course ID
     * @return array Statistics ['created' => int, 'skipped' => int, 'students' => int]
     */
    public static function distribute_to_course($courseid) {
        $template = category_template::get_course_template($courseid);
        if (empty($template)) {
            return array('created' => 0, 'skipped' => 0, 'students' => 0, 'error' => 'no_template');
        }

        // Get enrolled students by role shortname using the existing function.
        $studentids = block_exaport_get_course_students_by_courseid($courseid);

        $total_stats = array('created' => 0, 'skipped' => 0, 'students' => 0);

        foreach ($studentids as $studentid) {
            $stats = self::distribute_to_user($studentid, $template, 0, $courseid);
            $total_stats['created'] += $stats['created'];
            $total_stats['skipped'] += $stats['skipped'];
            $total_stats['students']++;
        }

        return $total_stats;
    }

    /**
     * Preview a Category tree distribution to distinct students across Exaport courses.
     *
     * @param array $tree Template tree with unique root names.
     * @return array Counts of courses, students, and root branches to create or skip.
     */
    public static function preview_site_category(array $tree): array {
        global $DB;

        site_category_template::validate_tree_names($tree);
        $courseids = block_exaport_get_course_ids_with_block();
        $studentids = self::get_site_student_ids($courseids);
        $studentbatches = array_chunk($studentids, 1000);
        $rootnames = array_column($tree, 'name');
        $skipped = 0;
        foreach (array_chunk($rootnames, 1000) as $names) {
            [$namesql, $nameparams] = $DB->get_in_or_equal($names);
            foreach ($studentbatches as $ids) {
                [$usersql, $userparams] = $DB->get_in_or_equal($ids);
                $skipped += $DB->count_records_sql("SELECT COUNT(*)
                    FROM (SELECT userid, name
                            FROM {block_exaportcate}
                           WHERE pid = 0 AND userid $usersql AND name $namesql
                        GROUP BY userid, name) existingroots", array_merge($userparams, $nameparams));
            }
        }

        return [
            'courses' => count($courseids),
            'students' => count($studentids),
            'tocreate' => count($studentids) * count($rootnames) - $skipped,
            'skipped' => $skipped,
        ];
    }

    /**
     * Distribute private Category trees to current eligible students.
     *
     * @param array $tree Template tree with unique root names.
     * @return array|null Counts of created, skipped and failed root branches, or null if another run holds the lock.
     */
    public static function distribute_site_category(array $tree): ?array {
        global $DB;

        site_category_template::validate_tree_names($tree);
        $lock = \core\lock\lock_config::get_lock_factory('block_exaport')->get_lock('sitecategorydistribution', 0);
        if (!$lock) {
            return null;
        }

        try {
            $stats = ['created' => 0, 'skipped' => 0, 'failed' => 0];
            $studentids = self::get_site_student_ids(block_exaport_get_course_ids_with_block());
            foreach ($studentids as $studentid) {
                foreach ($tree as $node) {
                    try {
                        $created = self::distribute_site_root($studentid, $node);
                        $stats[$created ? 'created' : 'skipped']++;
                    } catch (\dml_exception $exception) {
                        // Moodle cannot continue inside an outer transaction after a nested rollback.
                        if ($DB->is_transaction_started()) {
                            throw $exception;
                        }
                        $stats['failed']++;
                        debugging($exception->getMessage(), DEBUG_DEVELOPER);
                    }
                }
            }
            return $stats;
        } finally {
            $lock->release();
        }
    }

    /**
     * Create one complete root tree, leaving a matching existing root alone.
     *
     * @param int $userid Student ID.
     * @param array $node Root Category template entry.
     * @return bool Whether a new root branch was created.
     */
    private static function distribute_site_root(int $userid, array $node): bool {
        global $DB;

        $transaction = $DB->start_delegated_transaction();
        try {
            $root = self::create_category_if_not_exists($userid, $node['name'], 0);
            if ($root['created'] && !empty($node['children'])) {
                // The default course ID is 0, so no Categories are shared with course teachers.
                self::distribute_to_user($userid, $node['children'], $root['categoryid']);
            }
        } catch (\Throwable $exception) {
            $transaction->rollback($exception);
        }
        $transaction->allow_commit();

        return $root['created'];
    }

    /**
     * Get distinct active students from the eligible courses.
     *
     * @param int[] $courseids Courses with a direct Exaport block.
     * @return int[] Student IDs.
     */
    private static function get_site_student_ids(array $courseids): array {
        $studentids = [];
        foreach ($courseids as $courseid) {
            foreach (block_exaport_get_course_students_by_courseid($courseid, true) as $studentid) {
                $studentids[$studentid] = true;
            }
        }
        return array_keys($studentids);
    }

    /**
     * Get distribution settings for a course
     *
     * @param int $courseid Course ID
     * @return object Settings object
     */
    public static function get_settings($courseid) {
        global $DB;

        $settings = $DB->get_record('block_exaport_templ_dist', array('courseid' => $courseid));

        if (!$settings) {
            // Create default settings.
            $settings = new \stdClass();
            $settings->courseid = $courseid;
            $settings->auto_distribute = 0;
            $settings->timemodified = time();
            $settings->id = $DB->insert_record('block_exaport_templ_dist', $settings);
        }

        return $settings;
    }

    /**
     * Update distribution settings for a course
     *
     * @param int $courseid Course ID
     * @param bool $auto_distribute Auto-distribute on enrolment
     * @return bool Success
     */
    public static function update_settings($courseid, $auto_distribute) {
        global $DB;

        $settings = self::get_settings($courseid);
        return $DB->update_record('block_exaport_templ_dist', (object)[
            'id' => $settings->id,
            'auto_distribute' => $auto_distribute ? 1 : 0,
            'timemodified' => time(),
        ]);
    }

    /**
     * Store the course's opt-in for future copies without changing its current template.
     * The settings page checks the course capability and sesskey before calling this method.
     *
     * @param int $courseid Course ID.
     * @param bool $enabled Whether future copies should rename their first template root.
     * @return bool Success.
     */
    public static function update_copy_naming(int $courseid, bool $enabled): bool {
        global $DB;

        $settings = self::get_settings($courseid);
        return $DB->update_record('block_exaport_templ_dist', (object)[
            'id' => $settings->id,
            'rename_root_on_copy' => (int)$enabled,
            'timemodified' => time(),
        ]);
    }
}
