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

use block_exaport\globals as g;

defined('MOODLE_INTERNAL') || die();

class category_helper {

    /**
     * Keep Categories reachable through this owner's shared Category tree.
     *
     * @param \stdClass $selecteduser Category owner and their shared Category grants.
     * @param array $categories Categories keyed by ID.
     * @return array Authorized Categories, with original keys and order.
     */
    public static function filter_shared_categories(\stdClass $selecteduser, array $categories): array {
        return array_filter($categories, static function($category) use ($selecteduser, $categories) {
            $visited = [];
            while ($category && (int)$category->userid === (int)$selecteduser->id && !isset($visited[$category->id])) {
                if (isset($selecteduser->categories[$category->id])) {
                    return true;
                }
                $visited[$category->id] = true;
                $category = $category->pid ? ($categories[$category->pid] ?? null) : null;
            }
            return false;
        });
    }

    /**
     * Check thumbnail access using the same shared roots as category navigation.
     * Display visibility is handled separately; this method checks permission to read a file.
     *
     * @param \stdClass $category Category loaded from the database.
     * @param string $access External category hash, or empty for internal access.
     * @return bool Whether the current viewer may read the image.
     */
    public static function can_access_thumbnail(\stdClass $category, string $access = ''): bool {
        global $DB, $USER;

        $ownerid = (int)$category->userid;
        $root = null;
        if ($access !== '') {
            $root = block_exaport_get_category_from_access($access);
            if (!$root || (int)$root->userid !== $ownerid) {
                return false;
            }
        } else {
            if (!isloggedin() || isguestuser()) {
                return false;
            }
            if ($ownerid === (int)$USER->id) {
                return true;
            }
            if (block_exaport_user_can_see_artifacts_of_students()
                    && isset(block_exaport_get_students_for_teacher()[$ownerid])) {
                return true;
            }
        }

        $visited = [];
        // Check only this owner's ancestor chain. Listing builders may contain inconsistent
        // cross-owner links and also resolve unrelated thumbnails, so they cannot authorize files.
        while ($category && !isset($visited[$category->id])) {
            $visited[$category->id] = true;
            if ($root) {
                if ((int)$category->id === (int)$root->id) {
                    return true;
                }
            } else if ($DB->record_exists_sql("SELECT c.id
                      FROM {block_exaportcate} c
                      JOIN {user} u ON u.id = c.userid AND u.deleted = 0
                     WHERE c.id = :categoryid AND c.userid = :ownerid AND c.internshare = 1
                       AND ((c.shareall = 1 AND :shareall = 1)
                            OR EXISTS (SELECT 1 FROM {block_exaportcatshar} s
                                        WHERE s.catid = c.id AND s.userid = :userid)
                            OR (:sharegroups = 1 AND EXISTS (SELECT 1 FROM {block_exaportcatgroupshar} s
                                         JOIN {cohort_members} cm ON cm.cohortid = s.groupid
                                        WHERE s.catid = c.id AND cm.userid = :cohortuserid)))", [
                    'categoryid' => $category->id, 'ownerid' => $ownerid,
                    'shareall' => (int)block_exaport_shareall_enabled(),
                    'sharegroups' => (int)block_exaport_sharegroups_enabled(),
                    'userid' => $USER->id, 'cohortuserid' => $USER->id,
                ])) {
                return true;
            }
            $category = $category->pid
                ? $DB->get_record('block_exaportcate', ['id' => $category->pid, 'userid' => $ownerid]) : false;
        }
        return false;
    }

    /**
     * Build the single-select options used for category parents.
     *
     * @param int $userid Category owner.
     * @param string $rootlabel Label for the root option.
     * @return array
     */
    public static function build_parent_options(int $userid, string $rootlabel): array {
        $categories = self::load_owner_categories($userid);
        $byid = [];
        foreach ($categories as $category) {
            $byid[(int)$category->id] = $category;
        }

        $options = [0 => $rootlabel];
        foreach ($byid as $categoryid => $category) {
            $path = str_replace(' / ', ' &rarr; ', self::full_path_name($categoryid, $byid));
            // Orphaned legacy records remain selectable, while still being distinguishable.
            $options[$categoryid] = format_string($path !== '' ? $path : $category->name);
        }
        uasort($options, static function($left, $right) {
            return strnatcasecmp((string)$left, (string)$right);
        });
        // Root must always be the first option, regardless of its translated label.
        return [0 => $rootlabel] + $options;
    }

    /**
     * Check that a parent belongs to the user and cannot create an edit cycle.
     *
     * @param int $parentid Proposed parent, where 0 means root.
     * @param int $userid Owner of the category being created/edited.
     * @param int $categoryid Existing category id, or 0 for a new category.
     * @return bool
     */
    public static function is_valid_parent(int $parentid, int $userid, int $categoryid = 0): bool {
        global $DB;

        if ($parentid === 0) {
            return true;
        }
        if (!$DB->record_exists('block_exaportcate', ['id' => $parentid, 'userid' => $userid])) {
            return false;
        }
        if ($categoryid === 0) {
            return true;
        }

        $visited = [];
        $currentid = $parentid;
        while ($currentid) {
            if ($currentid === $categoryid || isset($visited[$currentid])) {
                return false;
            }
            $visited[$currentid] = true;
            $currentid = (int)$DB->get_field('block_exaportcate', 'pid',
                ['id' => $currentid, 'userid' => $userid]);
        }
        return true;
    }

    /**
     * Resolve the URL parent used only as the add-form initial value.
     *
     * @param int $candidatepid URL-provided parent.
     * @param int $userid Category owner.
     * @return int Valid parent id, or 0 for root.
     */
    public static function initial_parent_id(int $candidatepid, int $userid): int {
        return self::is_valid_parent($candidatepid, $userid) ? $candidatepid : 0;
    }

    /**
     * Build a category tree keyed by parent id.
     *
     * @param array $categories
     * @return array
     */
    public static function build_by_parent(array $categories): array {
        $categoriesbyparent = [];
        foreach ($categories as $category) {
            if (!isset($categoriesbyparent[$category->pid])) {
                $categoriesbyparent[$category->pid] = [];
            }
            $categoriesbyparent[$category->pid][] = $category;
        }

        return $categoriesbyparent;
    }

    /**
     * Build a \block_exaport\share_info object for a category.
     *
     * Resolves user fullnames and group/cohort names from the category's sharing
     * records. This uses the same tables as the existing sharing UI.
     *
     * @param \stdClass $category Category record (must have ->id, ->internshare, ->shareall, ->externaccess).
     * @return \block_exaport\share_info
     */
    public static function build_share_info(\stdClass $category): \block_exaport\share_info {
        return \block_exaport\share_info::resolve('category', $category);
    }

    /**
     * Build the full hierarchical path name for a category, e.g. "haustiere / hunde".
     *
     * @param int $categoryid The category id.
     * @param array $categories Associative array of all categories keyed by id (must have ->name and ->pid).
     * @return string The full path name with " / " separators.
     */
    public static function full_path_name(int $categoryid, array $categories): string {
        $parts = [];
        $id = $categoryid;
        $visited = [];
        while ($id && isset($categories[$id])) {
            if (isset($visited[$id])) {
                break; // Prevent infinite loop on circular references.
            }
            $visited[$id] = true;
            $parts[] = $categories[$id]->name;
            $id = $categories[$id]->pid ?? 0;
        }
        $parts = array_reverse($parts);
        return implode(' / ', $parts);
    }

    /**
     * Load all items for flat mode and attach flatcategories to each item.
     *
     * @param int $userid The user whose items to load.
     * @param array $categories All categories keyed by id (for path name resolution).
     * @param string $sqlsort SQL ORDER BY clause.
     * @param array|null $allowedcategoryids Category filter behavior:
     *     - null: load all categories for the viewed user in flat mode; this is all categories for your own items, or only that
     *       other user's own categories when viewing someone else's items.
     *     - empty array: return no items.
     *     - non-empty array: only include these category IDs and remove items with no matching categories.
     * @param bool $owneronly When true (used by the external hash shared-category view), restrict items and their
     *     attached categories to $userid so only that owner's content inside the shared subtree is exposed; when
     *     false, the non-empty category filter also includes other users' items shared into those categories.
     * @return array The items array with ->flatcategories populated.
     */
    public static function load_flat_items(int $userid, array $categories, string $sqlsort,
                                           ?array $allowedcategoryids = null, bool $owneronly = false): array {
        global $DB, $USER;

        if ($allowedcategoryids !== null && empty($allowedcategoryids)) {
            // Keep the shared flat-mode behavior while avoiding an empty IN() SQL clause.
            return [];
        }
        if ($allowedcategoryids !== null) {
            // owneronly => withShared=false so the query restricts items to $userid only.
            $items = block_exaport_get_items_by_category_and_user($userid, $allowedcategoryids, $sqlsort, !$owneronly);
        } else {
            // this gets ALL the items of that user... e.g. unshared ones as well. As a teacher, this loads all the students items
            // but they get filtered a few lines later with the unset()
            $items = block_exaport_get_items_by_category_and_user($userid, null, $sqlsort);
        }

        if (!$items) {
            return [];
        }

        $itemids = array_keys($items);
        [$iteminsql, $iteminparams] = $DB->get_in_or_equal($itemids, SQL_PARAMS_QM);

        // Belt-and-suspenders: restrict attached categories to $userid's own when we view someone
        // else's items (other-user flat mode) or the external owner-only view, even though items are
        // already scoped by userid.
        $restricttoownercategories = ($allowedcategoryids === null && (int)$userid !== (int)$USER->id) || $owneronly;

        $sql = "SELECT ic.id AS icid, ic.itemid, c.id, c.name, c.pid
                FROM {block_exaportitemcate} ic
                JOIN {block_exaportcate} c ON c.id = ic.cateid
                WHERE ic.itemid $iteminsql";
        $params = $iteminparams;

        if ($restricttoownercategories) {
            $sql .= " AND c.userid = ?";
            $params[] = $userid;
        }

        if ($allowedcategoryids !== null) {
            [$catinsql, $catinparams] = $DB->get_in_or_equal($allowedcategoryids, SQL_PARAMS_QM);
            $sql .= " AND c.id $catinsql";
            $params = array_merge($params, $catinparams);
        }

        $sql .= " ORDER BY c.name ASC";
        $itemcategories = $DB->get_records_sql($sql, $params);

        $categoriesbyitem = [];
        foreach ($itemcategories as $itemcategory) {
            $itemcategory->name = self::full_path_name($itemcategory->id, $categories);
            if (!isset($categoriesbyitem[$itemcategory->itemid])) {
                $categoriesbyitem[$itemcategory->itemid] = [];
            }
            $categoriesbyitem[$itemcategory->itemid][] = $itemcategory;
        }

        foreach ($items as $itemid => $item) {
            $item->flatcategories = $categoriesbyitem[$item->id] ?? [];
            if ($allowedcategoryids !== null && !$item->flatcategories) {
                unset($items[$itemid]); // this is crucial! This unsets all items that should not be displayed
            }
        }

        return $items;
    }


    /**
     * Load all categories (with item counts) for one owner.
     *
     * @param int $userid
     * @return array
     */
    public static function load_owner_categories(int $userid): array {
        global $DB;

        $categorycolumns = g::$DB->get_column_names_prefixed('block_exaportcate', 'c');
        return $DB->get_records_sql("
            SELECT
                {$categorycolumns}
                , COUNT(DISTINCT i.id) AS item_cnt
            FROM {block_exaportcate} c
            LEFT JOIN {block_exaportitemcate} ic ON ic.cateid = c.id
            LEFT JOIN {block_exaportitem} i ON (
                i.id = ic.itemid
            ) AND " . block_exaport_get_item_where() . "
            WHERE c.userid = ?
            GROUP BY
                {$categorycolumns}
            ORDER BY c.name ASC
        ", [$userid]);
    }

    /**
     * Load items for one owner and one category.
     *
     * @param int $userid
     * @param int $categoryid
     * @param string $sqlsort
     * @return array
     */
    public static function load_owner_category_items(int $userid, int $categoryid, string $sqlsort): array {
        return self::load_category_items('i.userid = ?', [$userid], $categoryid, $sqlsort);
    }

    /**
     * Load items in one category, accessible from shared views (any owner).
     *
     * @param int $categoryid
     * @param string $sqlsort
     * @return array
     */
    public static function load_shared_category_items(int $categoryid, string $sqlsort): array {
        // i.userid > 0 keeps the original shared-view behaviour: any real owner's items, excluding userid 0.
        return self::load_category_items('i.userid > 0', [], $categoryid, $sqlsort);
    }

    /**
     * Load items for one category, restricted by an owner condition.
     *
     * @param string $userwhere SQL condition selecting the relevant owner(s); internal literal, never user input.
     * @param array $userparams Parameters used by the owner condition.
     * @param int $categoryid
     * @param string $sqlsort
     * @return array
     */
    private static function load_category_items(string $userwhere, array $userparams, int $categoryid, string $sqlsort): array {
        global $DB;
        return $DB->get_records_sql("
            SELECT DISTINCT i.*, COUNT(com.id) As comments
            FROM {block_exaportitem} i
            LEFT JOIN {block_exaportitemcomm} com on com.itemid = i.id
            WHERE $userwhere
                AND EXISTS (
                    SELECT 1
                    FROM {block_exaportitemcate} ic
                    WHERE ic.itemid = i.id
                      AND ic.cateid = ?
                )
                AND " . block_exaport_get_item_where() .
            " GROUP BY i.id, i.userid, i.type, i.name, i.url, i.intro,
            i.attachment, i.timemodified, i.courseid, i.shareall, i.externaccess,
            i.externcomment, i.sortorder, i.isoez, i.fileurl, i.beispiel_url,
            i.exampid, i.langid, i.beispiel_angabe, i.source, i.sourceid,
            i.iseditable, i.example_url, i.parentid
            $sqlsort
        ", array_merge($userparams, [$categoryid]));
    }
}
