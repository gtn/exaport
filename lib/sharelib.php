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

namespace {

    use block_exaport\globals as g;

    defined('MOODLE_INTERNAL') || die();

    function block_exaport_get_external_view_url(stdClass $view, $userid = -1) {
        global $CFG, $USER;
        if ($userid == -1) {
            $userid = $USER->id;
        }
        // Bei epop wird userid mitgegeben, sonst aus global USER holen.
        return $CFG->wwwroot . '/blocks/exaport/shared_view.php?access=hash/' . $userid . '-' . $view->hash;
    }

    function block_exaport_get_external_category_url(stdClass $category, $userid = -1) {
        global $CFG, $USER;
        if ($userid == -1) {
            $userid = $USER->id;
        }
        // Mirror the shared-view hash format to keep one predictable external access pattern.
        return $CFG->wwwroot . '/blocks/exaport/view_items.php?access=hash/' . $userid . '-' . $category->hash;
    }

    /**
     * Build the sharing tooltip from resolved share detail.
     *
     * When $html is true (default): lines are joined with '<br><br>' and user/group names
     * are escaped with s() — suitable for data-bs-title with data-bs-html="true".
     * When $html is false: lines are joined with ' | ' and names are NOT escaped —
     * suitable for plain title="" attributes (the caller is responsible for attribute escaping).
     *
     * @param \block_exaport\share_info $share Resolved sharing detail.
     * @param bool                      $html  True for HTML output, false for plain text.
     * @return string Tooltip string.
     */
    function block_exaport_get_share_tooltip(\block_exaport\share_info $share, bool $html = true): string {
        $lines = [];
        if ($share->all) {
            $lines[] = block_exaport_get_string('share_tooltip_all');
        } else if ($share->users) {
            $names = $html ? implode(', ', array_map('s', $share->users)) : implode(', ', $share->users);
            $lines[] = block_exaport_get_string('share_tooltip_users', $names);
        }
        if ($share->groups) {
            $names = $html ? implode(', ', array_map('s', $share->groups)) : implode(', ', $share->groups);
            $lines[] = block_exaport_get_string('share_tooltip_groups', $names);
        }
        if ($share->external) {
            $lines[] = block_exaport_get_string('share_tooltip_external');
        }
        if ($share->emails) {
            $lines[] = block_exaport_get_string('share_tooltip_emails');
        }
        return implode($html ? '<br><br>' : ' | ', $lines);
    }

    /**
     * Render the canonical sharing icon and its Bootstrap tooltip.
     *
     * @param \block_exaport\share_info $share Resolved sharing detail.
     * @return string Sharing icon, or an empty string when unshared.
     */
    function block_exaport_render_share_icon(\block_exaport\share_info $share): string {
        if (!$share->is_shared()) {
            return '';
        }

        $icon = block_exaport_fontawesome_icon('share-nodes', 'solid', 1, ['icon', 'icon-shared']);
        $tooltip = block_exaport_get_share_tooltip($share);

        // Font Awesome replaces the icon with SVG. Keep Boost's tooltip on a stable wrapper.
        // html_writer escapes the attribute; the tooltip builder already escapes names inside its HTML.
        // Bootstrap 4 reads data-title; both namespaces avoid needing a native title tooltip.
        return html_writer::span($icon, '', [
            'data-toggle' => 'tooltip',
            'data-bs-toggle' => 'tooltip',
            'data-placement' => 'top',
            'data-bs-placement' => 'top',
            'data-html' => 'true',
            'data-bs-html' => 'true',
            'data-title' => $tooltip,
            'data-bs-title' => $tooltip,
        ]);
    }

    /**
     * Build the short sharing summary used by sharing overview pages.
     *
     * @param \block_exaport\share_info $share Resolved sharing detail
     * @return string
     */
    function block_exaport_get_share_summary(\block_exaport\share_info $share): string {
        $segments = block_exaport_get_share_summary_segments($share);
        return implode(' · ', $segments['labels']);
    }

    /**
     * Return the canonical sharing summary in a form usable by PHP and Mustache.
     *
     * @param \block_exaport\share_info $share Resolved sharing detail.
     * @return array{keys: string[], labels: string[], text: string}
     */
    function block_exaport_get_share_summary_segments(\block_exaport\share_info $share): array {
        $keys = $share->get_summary_segments();
        if (!$keys) {
            $keys = ['none'];
        }
        $labels = [];
        foreach ($keys as $key) {
            $labels[] = block_exaport_get_string('share_summary_' . $key);
        }
        return ['keys' => $keys, 'labels' => $labels, 'text' => implode(' · ', $labels)];
    }

    function block_exaport_get_user_from_access($access, $epopaccess = false) {
        global $DB;

        $accesspath = explode('/', $access);
        if (count($accesspath) != 2) {
            return;
        }

        if ($accesspath[0] == 'hash') {
            $hash = $accesspath[1];

            $conditions = array("user_hash" => $hash);
            if (!$portfoliouser = $DB->get_record("block_exaportuser", $conditions)) {
                // No portfolio user with this hash.
                return;
            }
            $conditions = array("id" => $portfoliouser->user_id);
            if (!$user = $DB->get_record("user", $conditions)) {
                // User not found.
                return;
            }

            // Keine rechte �berpr�fung, weil �ber den hash user immer erreichbar ist aber nur die geshareten items
            // angezeigt werden vielleicht in zukunft eine externaccess eingenschaft f�r den user einf�gen?

            $user->access = new stdClass();
            $user->access->request = 'extern';

            return $user;
        } else if ($accesspath[0] == 'id') {
            // Guest not allowed
            // require exaport:use -> guest hasn't this right.
            $context = context_system::instance();
            if ($epopaccess == false) {
                require_capability('block/exaport:use', $context);
            }

            $userid = $accesspath[1];

            $conditions = array("user_id" => $userid);
            $userpreferences = block_exaport_get_user_preferences($userid); // We need it for creating record if it is not existing.
            if (!$portfoliouser = $DB->get_record("block_exaportuser", $conditions)) {
                // TODO: why is this needed?
                // No portfolio user with this id.
                return;
            }

            $conditions = array("id" => $portfoliouser->user_id);
            if (!$user = $DB->get_record("user", $conditions)) {
                // User not found.
                return;
            }

            // No more checks needed.

            $user->access = new stdClass();
            $user->access->request = 'intern';

            return $user;
        }
    }

    function block_exaport_get_view_from_access($access) {
        global $USER, $DB;

        if (!block_exaport_feature_enabled('views')) {
            // Only allowed if views are enabled.
            return;
        }

        $accesspath = explode('/', $access);
        // Standard modes (hash, id, email) use exactly 2 path segments.
        // Category mode uses 3 segments: "category/hash/{userid}-{categoryhash}".
        $accesstype = $accesspath[0];
        if ($accesstype !== 'category' && count($accesspath) != 2) {
            return;
        }
        if ($accesstype === 'category' && count($accesspath) != 3) {
            return;
        }

        $view = null;

        if ($accesspath[0] == 'hash') {

            if (!block_exaport_externaccess_enabled()) {
                return;
            }

            $hash = $accesspath[1];
            $hash = explode('-', $hash);

            if (count($hash) != 2) {
                return;
            }

            $userid = clean_param($hash[0], PARAM_INT);
            $hash = clean_param($hash[1], PARAM_ALPHANUM);

            if (empty($userid) || empty($hash)) {
                return;
            }
            $conditions = array("userid" => $userid, "hash" => $hash, "externaccess" => 1);
            if (!$view = $DB->get_record("block_exaportview", $conditions)) {
                // View not found.
                return;
            }

            $view->access = new stdClass();
            $view->access->request = 'extern';
        } else if ($accesspath[0] == 'id') {
            // Guest not allowed.
            // require exaport:use -> guest hasn't this right.
            $context = context_system::instance();
            require_capability('block/exaport:use', $context);
            // Groups for user.
            $usergroups = block_exaport_sharegroups_enabled() ? block_exaport_get_user_cohorts() : [];

            $hash = $accesspath[1];
            $hash = explode('-', $hash);

            if (count($hash) != 2) {
                return;
            }

            $userid = clean_param($hash[0], PARAM_INT);
            $myuserid = $USER->id;
            $viewid = clean_param($hash[1], PARAM_INT);

            $tempjoin = '';
            if (is_array($usergroups) && count($usergroups) > 0) {
                $tempjoin .= " LEFT JOIN {block_exaportviewgroupshar} vgshar ON v.id = vgshar.viewid";
            }

            // The owner already satisfies the access query below. Check category grants for other viewers.
            $categoryviewids = $userid === (int)$myuserid
                ? []
                : \block_exaport\view_helper::get_category_shared_view_ids($myuserid);
            $categoryclause = '';
            $categoryparams = [];
            if (!empty($categoryviewids)) {
                [$catinsql, $categoryparams] = $DB->get_in_or_equal($categoryviewids, SQL_PARAMS_QM);
                $categoryclause = " OR v.id $catinsql";
            }

            $params = array_merge([$myuserid, $userid, $viewid, $myuserid], $categoryparams);
            $view = $DB->get_record_sql("SELECT DISTINCT v.* FROM {block_exaportview} v" .
                " LEFT JOIN {block_exaportviewshar} vshar ON v.id=vshar.viewid AND vshar.userid = ?" .
                $tempjoin .
                " WHERE v.userid = ? AND v.id = ? AND" .
                " ((v.userid = ?)" . // Myself.
                (block_exaport_shareall_enabled() ? " OR (v.shareall = 1)" : "") . // Shared all.
                "  OR (vshar.userid IS NOT NULL) " .
                ($usergroups ? " OR vgshar.groupid IN (" . join(',', array_keys($usergroups)) . ") " : "") .
                $categoryclause .
                ")", $params); // Shared for me.
            if (!$view) {
                // View not found.
                return;
            }

            $view->access = new stdClass();
            $view->access->request = 'intern';
        } else if ($accesspath[0] == 'category') {
            // External category-hash access for views: "category/hash/{userid}-{categoryhash}".
            // The category access token is the remainder of the path: "hash/{userid}-{categoryhash}".
            $categoryaccess = $accesspath[1] . '/' . $accesspath[2];
            if (!$category = block_exaport_get_category_from_access($categoryaccess)) {
                return;
            }

            $categoryids = block_exaport_get_owned_category_tree_ids($category->id, $category->userid);
            if (empty($categoryids)) {
                return;
            }

            $viewidparam = optional_param('viewid', 0, PARAM_INT);
            if (empty($viewidparam)) {
                return;
            }

            [$insql, $inparams] = $DB->get_in_or_equal($categoryids, SQL_PARAMS_QM);
            $params = array_merge([$viewidparam, $category->userid], $inparams);
            $view = $DB->get_record_sql(
                "SELECT DISTINCT v.*
                   FROM {block_exaportview} v
                   JOIN {block_exaportviewcate} vc ON vc.viewid = v.id
                  WHERE v.id = ?
                    AND v.userid = ?
                    AND vc.cateid $insql",
                $params
            );
            if (!$view) {
                return;
            }

            $view->access = new stdClass();
            $view->access->request = 'extern';
        } else if ($accesspath[0] == 'email') {

            if (!block_exaport_shareemails_enabled()) {
                return;
            }

            $hash = explode('-', $accesspath[1]);
            if (count($hash) != 2) {
                return;
            }

            list($viewhash, $emailhash) = $hash;

            if (!$view = $DB->get_record("block_exaportview", ["hash" => $viewhash])) {
                // View not found.
                return;
            };

            if ($view->sharedemails != 1) {
                // View is not shared for any emails.
                return;
            };

            // Check email-phrase.
            if (!$DB->record_exists('block_exaportviewemailshar', ['viewid' => $view->id, 'hash' => $emailhash])) {
                return;
            };

            $view->access = new stdClass();
            $view->access->request = 'extern';
        }
        return $view;
    }

    function block_exaport_get_category_from_access($access) {
        global $DB;

        if (!block_exaport_externaccess_enabled()) {
            // Keep one central guard so all category external entry points fail closed when the feature is disabled.
            return;
        }

        $accesspath = explode('/', $access);
        if (count($accesspath) != 2 || $accesspath[0] !== 'hash') {
            return;
        }

        $hashparts = explode('-', $accesspath[1]);
        if (count($hashparts) != 2) {
            return;
        }

        $userid = clean_param($hashparts[0], PARAM_INT);
        $hash = clean_param($hashparts[1], PARAM_ALPHANUM);
        if (empty($userid) || empty($hash) || strlen($hash) !== 8) {
            // Category hashes are fixed-length (CHAR(8)); reject any unexpected token length early.
            return;
        }

        // externaccess=1 is mandatory so a leaked old hash cannot be used after the owner disables sharing.
        $conditions = ['userid' => $userid, 'hash' => $hash, 'externaccess' => 1];
        $category = $DB->get_record('block_exaportcate', $conditions);
        if (!$category) {
            return;
        }

        $category->access = new stdClass();
        $category->access->request = 'extern';
        return $category;
    }

    /**
     * Recursive function to get all category IDs in the tree rooted at $categoryid that are owned by $userid.
     * @param int $categoryid
     * @param int $userid
     * @param array $visited
     * @return array
     * @throws dml_exception
     * @throws coding_exception
     */
    function block_exaport_get_owned_category_tree_ids($categoryid, $userid, &$visited = []) {
        global $DB;

        $categoryid = clean_param($categoryid, PARAM_INT);
        $userid = clean_param($userid, PARAM_INT);
        if (empty($categoryid) || empty($userid)) {
            return [];
        }

        if (isset($visited[$categoryid])) {
            // Defensive loop-breaker: category trees should be acyclic, but we never trust data integrity blindly for access checks.
            return [];
        }

        $rootcategory = $DB->get_record('block_exaportcate', ['id' => $categoryid, 'userid' => $userid], 'id');
        if (!$rootcategory) {
            return [];
        }

        $visited[$categoryid] = true;
        $ids = [$categoryid];
        $children = $DB->get_records('block_exaportcate', ['pid' => $categoryid, 'userid' => $userid], '', 'id');
        foreach ($children as $child) {
            $ids = array_merge($ids, block_exaport_get_owned_category_tree_ids($child->id, $userid, $visited));
        }

        return array_values(array_unique($ids));
    }

    function block_exaport_get_item_epop($id, $user) {
        global $DB;
        $sql = "SELECT i.* FROM {block_exaportitem} i WHERE id=? AND userid=?";
        if (!$item = $DB->get_record_sql($sql, array($id, $user->id))) {
            return false;
        } else {
            return $item;
        }
    }

    /**
     * Resolve an item after the caller has authorised its collection.
     *
     * @param int $itemid Item to resolve.
     * @param stdClass $view Authorised collection record.
     * @return stdClass|false Selected item whose owner still permits its inclusion.
     */
    function block_exaport_get_item_in_view(int $itemid, stdClass $view) {
        global $DB;

        $blocktype = $DB->sql_compare_text('type');
        if (!$DB->record_exists_select('block_exaportviewblock',
                "viewid = :viewid AND itemid = :itemid AND $blocktype = :type",
                ['viewid' => $view->id, 'itemid' => $itemid, 'type' => 'item'])) {
            return false;
        }

        // Collections can include borrowed items; their underlying sharing grant must remain valid.
        $ownerid = block_exaport_can_user_access_shared_item($view->userid, $itemid) ?: $view->userid;
        return $DB->get_record('block_exaportitem', ['id' => $itemid, 'userid' => $ownerid]);
    }

    /**
     * @param $itemid
     * @param $itemOwnerid
     * @param $currentUserid
     * @return false|mixed|stdClass
     * @throws dml_exception
     * This function is called by both the portfoliofile.php and the block_exaport_pluginfile which is called by the webservice/pluginfile.php.
     * It checks if the current user has access to the item with id $itemid owned by $itemOwnerid.
     */
    function block_exaport_get_item_for_webservice($itemid, $itemOwnerid, $currentUserid) {
        global $DB;

        $item = $DB->get_record('block_exaportitem', ['id' => $itemid]);
        if (!$item || $item->userid != $itemOwnerid) {
            return false;
        }

        $ownerid = $item->userid;

        // Check if user is userid or if user is trainer of userid.
        if ($ownerid == $currentUserid) {
            return $item;
        }

        // Old external trainer logic is only available when Exacomp defines its table.
        if (defined('BLOCK_EXACOMP_DB_EXTERNAL_TRAINERS')) {
            $found = $DB->record_exists(BLOCK_EXACOMP_DB_EXTERNAL_TRAINERS,
                ['trainerid' => $currentUserid, 'studentid' => $ownerid]);
            if ($found) {
                return $item;
            }
        }

        // Use the same item selection and ownership checks as browser downloads.
        $sql = "SELECT DISTINCT v.id, v.userid FROM {block_exaportview} v " .
            " JOIN {block_exaportviewblock} vb ON v.id = vb.viewid AND vb.itemid = ? " .
            " JOIN {block_exaportviewshar} vs ON v.id = vs.viewid AND vs.userid = ? ";
        foreach ($DB->get_records_sql($sql, [$itemid, $currentUserid]) as $view) {
            if (block_exaport_get_item_in_view((int)$item->id, $view)) {
                return $item;
            }
        }

        // in an exacomp course (for diggr+ / dakora+)
        if (class_exists('\block_exacomp\api')) {
            if ($item->courseid && block_exacomp_is_teacher($item->courseid, $currentUserid)) {
                return $item;
            }
        }

        return false;
    }

    function block_exaport_epop_checkhash($userhash) {
        global $DB;

        $sql = "SELECT u.* " .
            " FROM {user} u " .
            " INNER JOIN {block_exaportuser} eu ON eu.user_id=u.id " .
            " WHERE eu.user_hash_long=?";
        if (!$user = $DB->get_record_sql($sql, array($userhash))) {
            return false;
        } else {
            return $user;
        }
    }

    function block_exaport_get_item($itemid, $access, $epopaccess = false) {
        global $USER, $DB;

        $itemid = clean_param($itemid, PARAM_INT);

        $item = null;
        if (preg_match('!^view/(.+)$!', $access, $matches)) {
            // In view mode.
            if (!$view = block_exaport_get_view_from_access($matches[1])) {
                return false;
            }
            if (!$item = block_exaport_get_item_in_view($itemid, $view)) {
                return false;
            }
            $item->access = $view->access;
            $item->access->page = 'view';
            // Comments allowed?
            if ($item->access->request == 'extern') {
                $item->allowComments = false;
                $item->showComments = block_exaport_external_comments_enabled() && $view->externcomment;
            } else {
                $item->allowComments = true;
                $item->showComments = true;
            }

        } else if (preg_match('!^portfolio/(.+)$!', $access, $matches)) {
            // In user portfolio mode.
            if (!$user = block_exaport_get_user_from_access($matches[1], $epopaccess)) {
                return;
            }

            if ($user->access->request == 'extern') {
                $conditions = array("id" => $itemid, "userid" => $user->id);
                if (!$item = $DB->get_record("block_exaportitem", $conditions, "externaccess", 1)) {
                    // Item not found.
                    return;
                }
            } else {
                // Intern
                // Shared artefacts.
                $sharable = block_exaport_can_user_access_shared_item($USER->id, $itemid);
                if ($sharable) {
                    $ownerid = $sharable;
                } else {
                    $ownerid = $USER->id;
                }

                $item = $DB->get_record('block_exaportitem', ['userid' => $ownerid, 'id' => $itemid]);
                if (!$item) {
                    // Item not found.
                    return;
                }
            }

            $item->access = $user->access;
            $item->access->page = 'portfolio';
            // Comments allowed?
            if ($item->access->request == 'extern') {
                $item->allowComments = false;
                $item->showComments = $item->externcomment;
            } else {
                $item->allowComments = true;
                $item->showComments = true;
            }
        } else if (preg_match('!^category/(.+)$!', $access, $matches)) {
            // External shared category mode.
            if (!$category = block_exaport_get_category_from_access($matches[1])) {
                return;
            }

            // Only allow files from items that belong to this shared category tree AND the owner.
            $categoryids = block_exaport_get_owned_category_tree_ids($category->id, $category->userid);
            if (empty($categoryids)) {
                return;
            }

            [$insql, $params] = $DB->get_in_or_equal($categoryids, SQL_PARAMS_QM);
            $params = array_merge([$itemid, $category->userid], $params);
            $sql = "SELECT i.*
                      FROM {block_exaportitem} i
                      JOIN {block_exaportitemcate} ic ON ic.itemid = i.id
                     WHERE i.id = ?
                       AND i.userid = ?
                       AND ic.cateid $insql";
            $item = $DB->get_record_sql($sql, $params);
            if (!$item) {
                return;
            }

            $item->access = new stdClass();
            $item->access->request = 'extern';
            $item->access->page = 'category';
            // External viewers are anonymous guests, so interactive operations are intentionally disabled.
            $item->allowComments = false;
            // Show comments read-only if the category owner enabled externcomment and the global setting allows it.
            $item->showComments = block_exaport_external_comments_enabled() && !empty($category->externcomment);
        } else {
            return;
        }

        $item->access->access = $access;
        $item->access->parentAccess = substr($item->access->access, strpos($item->access->access, '/') + 1);

        return $item;
    }

    function exaport_get_shareable_courses() {
        global $USER, $COURSE;

        $courses = array();

        // Loop through all my courses.
        foreach (get_my_courses($USER->id, 'fullname ASC') as $dbcourse) {

            $course = array(
                'id' => $dbcourse->id,
                'fullname' => $dbcourse->fullname,
            );

            $courses[$course['id']] = $course;
        }

        // Move active course to first position.
        if (isset($courses[$COURSE->id])) {
            $course = $courses[$COURSE->id];
            unset($courses[$COURSE->id]);
            $courses = array_merge(array($course['id'] => $course), $courses);
        }

        return $courses;
    }

    // TODO: test
    function exaport_is_any_notifying_enabled_for_view($view) {
        global $DB;
        /*
         * $shared = g::$DB->record_exists('block_exaportviewshar') ||
            g::$DB->record_exists('block_exaportviewgroupshar') ||
            g::$DB->record_exists('block_exaportviewemailshar') ||
            g::$DB->record_exists('block_exaportcatshar') ||
            g::$DB->record_exists('block_exaportcatgroupshar');
         */
        $recipients = ['viewid' => $view->id];
        if (!get_config('block_exaport', 'alwaysnotifywhenshare')) {
            $recipients['notify'] = 1;
        }
        $shared = $DB->record_exists('block_exaportviewshar', $recipients) ||
            (block_exaport_sharegroups_enabled() && $DB->record_exists('block_exaportviewgroupshar', array('viewid' => $view->id))) || // TODO: add notify to group sharing?
            (block_exaport_shareemails_enabled() && ($view->sharedemails ?? 0) == 1 &&
                $DB->record_exists('block_exaportviewemailshar', ['viewid' => $view->id]));
        return $shared;
    }

    function exaport_notify_single_user($dbviewid, $notifyuserid, $name, $subject, $courseid){
        global $USER, $CFG;
        $url = $CFG->wwwroot . '/blocks/exaport/shared_view.php?courseid=' . $courseid . '&access=id/' . $USER->id . '-' . $dbviewid;
        exaport_send_notification($notifyuserid, $name, $subject, $url);
    }

    /**
     * Generic low-level notification helper.
     *
     * @param int    $notifyuserid  Recipient user ID.
     * @param string $name          Message provider name (e.g. 'viewupdated', 'categoryupdated').
     * @param string $subject       Notification subject string.
     * @param string $url           Full URL to include in the notification body.
     * @param string|null $contexturlname Name of the linked notification resource, if any.
     */
    function exaport_send_notification($notifyuserid, $name, $subject, $url, ?string $contexturlname = null) {
        global $USER, $DB;
        $notificationdata = new \core\message\message();
        $notificationdata->component = 'block_exaport';
        $notificationdata->name = $name;
        $notificationdata->userfrom = $USER;
        $notificationdata->userto = $DB->get_record('user', array('id' => $notifyuserid));
        $notificationdata->subject = $subject;
        $notificationdata->fullmessage = $url;
        $notificationdata->fullmessageformat = FORMAT_HTML;
        $notificationdata->fullmessagehtml = '<a href="' . $url . '">' . $url . '</a>';
        $notificationdata->smallmessage = '';
        $notificationdata->notification = 1;
        if ($contexturlname !== null) {
            $notificationdata->contexturl = $url;
            $notificationdata->contexturlname = $contexturlname;
            $notificationdata->fullmessagehtml = html_writer::link($url, s($url));
        }
        message_send($notificationdata);
    }

    /**
     * Build the authenticated reader link for a saved Page.
     *
     * @param stdClass $item The saved Page.
     * @return string The Page URL.
     */
    function exaport_page_notification_url(stdClass $item): string {
        // A contribution can belong to a different person from the Category owner.
        return (new moodle_url('/blocks/exaport/shared_item.php', [
            'itemid' => $item->id,
            'access' => 'portfolio/id/' . $item->userid,
        ]))->out(false);
    }

    /**
     * Notify each eligible recipient once after the explicit Page save and notify action.
     *
     * @param stdClass $item The saved Page.
     * @return bool Whether there were eligible recipients.
     */
    function exaport_send_page_notifications(stdClass $item): bool {
        global $DB, $USER;

        $categoryids = $DB->get_fieldset_sql("
            SELECT c.id
              FROM {block_exaportcate} c
              JOIN {block_exaportitemcate} ic ON ic.cateid = c.id
             WHERE ic.itemid = ? AND c.internshare = 1
          ORDER BY c.id", [$item->id]);
        $notifieduserids = [];
        foreach ($categoryids as $sharedcategoryid) {
            exaport_send_category_notifications($sharedcategoryid, $item->courseid, $item, $notifieduserids);
        }

        // Direct shares use the same time limits as the Page reader. Public links and
        // sharing with everyone do not specify a notification audience.
        $now = time();
        $alwaysnotify = (int)(bool)get_config('block_exaport', 'alwaysnotifywhenshare');
        $recipientids = $DB->get_fieldset_sql("
            SELECT DISTINCT s.userid
              FROM {block_exaportitemshar} s
              JOIN {user} u ON u.id = s.userid
             WHERE s.itemid = ? AND u.deleted = 0 AND u.suspended = 0
                   AND (s.timestart IS NULL OR s.timestart = 0 OR s.timestart <= ?)
                   AND (s.timeend IS NULL OR s.timeend = 0 OR s.timeend >= ?)
                   AND (s.notify <> 0 OR ? = 1)", [$item->id, $now, $now, $alwaysnotify]);
        if (block_exaport_sharegroups_enabled()) {
            $recipientids = array_merge($recipientids, $DB->get_fieldset_sql("
                SELECT DISTINCT m.userid
                  FROM {block_exaportitemgroupshar} s
                  JOIN {cohort} c ON c.id = s.groupid
                  JOIN {cohort_members} m ON m.cohortid = c.id
                  JOIN {user} u ON u.id = m.userid
                 WHERE s.itemid = ? AND u.deleted = 0 AND u.suspended = 0", [$item->id]));
        }

        if ($recipientids) {
            $subject = get_string('i_updated_page', 'block_exaport', (object)[
                'sendername' => fullname($USER), 'title' => $item->name,
            ]);
            $url = exaport_page_notification_url($item);
            foreach ($recipientids as $userid) {
                if ($userid == $USER->id || isset($notifieduserids[$userid])) {
                    continue;
                }
                exaport_send_notification($userid, 'sharing', $subject, $url, $item->name);
                $notifieduserids[$userid] = true;
            }
        }
        return !empty($notifieduserids);
    }

    /**
     * Notify the users and cohorts of an internally shared Category.
     *
     * @param int $categoryid  The category ID the item was added to.
     * @param int $courseid    The course ID for the legacy overview link.
     * @param stdClass|null $item The saved Page to link to when available.
     * @param array|null $notifieduserids Recipient IDs already notified on this save, keyed by ID.
     */
    function exaport_send_category_notifications($categoryid, $courseid, ?stdClass $item = null,
            ?array &$notifieduserids = null) {
        global $USER, $DB, $CFG;

        $category = $DB->get_record('block_exaportcate', array('id' => $categoryid));
        if (!$category || !$category->internshare) {
            return;
        }

        $a = (object)[
            'sendername' => fullname($USER),
            'title' => $category->name,
        ];
        $subject = get_string('i_updated_category', 'block_exaport', $a);
        $url = $CFG->wwwroot . '/blocks/exaport/shared_categories.php?courseid=' . $courseid;
        $contexturlname = null;
        if ($item) {
            $url = exaport_page_notification_url($item);
            $contexturlname = $item->name;
        }

        // The global policy applies to existing shares without changing their saved preferences.
        $alwaysnotify = (bool)get_config('block_exaport', 'alwaysnotifywhenshare');
        $notifieduserids ??= [];
        $sharedusers = $DB->get_records('block_exaportcatshar', array('catid' => $categoryid));
        foreach ($sharedusers as $share) {
            if ((!$alwaysnotify && empty($share->notify)) || $share->userid == $USER->id || isset($notifieduserids[$share->userid])) {
                continue;
            }
            exaport_send_notification($share->userid, 'categoryupdated', $subject, $url, $contexturlname);
            $notifieduserids[$share->userid] = true;
        }

        // Notify members of shared groups (cohorts).
        $sharedgroups = block_exaport_sharegroups_enabled()
            ? $DB->get_records('block_exaportcatgroupshar', array('catid' => $categoryid)) : [];
        foreach ($sharedgroups as $groupshare) {
            $members = $DB->get_records('cohort_members', array('cohortid' => $groupshare->groupid));
            foreach ($members as $member) {
                if ($member->userid == $USER->id) {
                    continue;
                }
                if (isset($notifieduserids[$member->userid])) {
                    continue; // Already notified for this Page save.
                }
                exaport_send_notification($member->userid, 'categoryupdated', $subject, $url, $contexturlname);
                $notifieduserids[$member->userid] = true;
            }
        }
    }
    function exaport_send_notifications($dbview, $courseid, $update = true) {
        // Notify shared users.
        global $USER, $DB, $CFG;
         //if courseid is null, get it from $COURSE
         if ($courseid == null) {
             global $COURSE;
             $courseid = $COURSE->id;
         }
         // Prepare placeholders for subject strings requiring {$a->sendername} and {$a->title}.
         $a = (object)[
             'sendername' => fullname($USER),
             'title' => $dbview->name,
         ];
         $subject = $update ? get_string('i_updated', 'block_exaport', $a) : get_string('i_shared', 'block_exaport', $a);
         $name = $update ? 'viewupdated' : 'sharing';

        $alwaysnotify = (bool)get_config('block_exaport', 'alwaysnotifywhenshare');
        $sharedusers = exaport_get_view_shared_users($dbview->id);
        $notifieduserids = [];
        foreach ($sharedusers as $userid => $shareinfo) {
            if ($alwaysnotify || !empty($shareinfo->notify)) {
                exaport_notify_single_user($dbview->id, $userid, $name, $subject, $courseid);
                $notifieduserids[$userid] = true;
            }
        }

        // Notify users in shared groups.
        $sharedgroups = exaport_get_view_shared_groups($dbview->id);
        if (!empty($sharedgroups)) {
            $viewurl = $CFG->wwwroot . '/blocks/exaport/shared_view.php?courseid=' . $courseid . '&access=id/' . $USER->id . '-' . $dbview->id;
            // Get all cohort members for each shared group
            foreach ($sharedgroups as $groupid) {
                $cohortmembers = $DB->get_records('cohort_members', array('cohortid' => $groupid));
                foreach ($cohortmembers as $member) {
                    // Skip if user is the owner of the view
                    if ($member->userid == $USER->id) {
                        continue;
                    }

                    // Check if this user already got a notification (might be directly shared too)
                    if (isset($notifieduserids[$member->userid])) {
                        continue; // Already notified
                    }

                    exaport_send_notification($member->userid, $name, $subject, $viewurl);
                    $notifieduserids[$member->userid] = true;
                }
            }
        }

        if (!block_exaport_shareemails_enabled()) {
            return;
        }
        // The calling form can pass a partial view record. Use the stored setting and link data.
        $emailview = $DB->get_record('block_exaportview', ['id' => $dbview->id], 'id, name, hash, sharedemails');
        if (!$emailview || $emailview->sharedemails != 1) {
            return;
        }
        $hashesforemails = $DB->get_records_menu('block_exaportviewemailshar', ['viewid' => $emailview->id], '', 'email, hash');
        if ($hashesforemails) {
            block_exaport_emailaccess_sendemails($emailview, [], array_keys($hashesforemails), $hashesforemails, true);
        }
    }

    function exaport_get_view_shared_users($viewid) {
        global $DB;

        // $sharedusers = $DB->get_records_menu('block_exaportviewshar', array("viewid" => $viewid), null, 'userid, userid AS tmp');
        $sharedusers = $DB->get_records('block_exaportviewshar', array('viewid' => $viewid), null, 'userid, notify'); // the first field "userid" will be used as key, which is important!
        // TODO: check if for all usages it works still

        return $sharedusers;
    }

    function exaport_get_view_shared_groups($viewid) {
        global $DB;

        if (!block_exaport_sharegroups_enabled()) {
            return [];
        }

        $sharedgroups = $DB->get_records_menu('block_exaportviewgroupshar',
            array("viewid" => $viewid), null, 'groupid, groupid AS tmp');

        return $sharedgroups;
    }

    function exaport_get_view_shared_emails($viewid) {
        global $DB;

        $sharedemails = $DB->get_records_menu('block_exaportviewemailshar',
            array("viewid" => $viewid), null, 'email, email AS tmp');

        return $sharedemails;
    }

    function exaport_get_category_shared_users($catid) {
        global $DB;

        $sharedusers = $DB->get_records_menu('block_exaportcatshar', array("catid" => $catid), null, 'userid, userid AS tmp');

        return $sharedusers;
    }

    function exaport_get_category_shared_groups($catid) {
        global $DB;

        if (!block_exaport_sharegroups_enabled()) {
            return [];
        }

        $sharedgroups = $DB->get_records_menu('block_exaportcatgroupshar',
            array("catid" => $catid), null, 'groupid, groupid AS tmp');

        return $sharedgroups;
    }

    function exaport_get_picture_fields() {
        global $CFG;
        $moodle_version = $CFG->version;
        if (class_exists('\core_user\fields')) {
            // since user_picture::fields() uses a deprecated moodle function, this is the workaround:
            $fields = \core_user\fields::get_picture_fields();
        } else {
            $fields = user_picture::fields();
        }
        if (!is_array($fields) && is_string($fields)) {
            $fields = explode(',', $fields);
        }
        return $fields;
    }

    /**
     * Configuration registry for the "share this entity with users/groups" UI.
     *
     * Collections (views), categories and items are shared in exactly the same way, only the
     * database tables and id column names differ. Keeping that knowledge in one place allows
     * category.php, views_mod.php and item.php to use one single implementation of the
     * userlist/grouplist AJAX endpoints instead of three slightly diverging copies.
     *
     * 'notfoundstring' is the language string a caller should use when it wants to report a
     * missing/foreign entity itself - the AJAX endpoints below deliberately don't use it,
     * see block_exaport_sharing_owned_entity_id().
     *
     * 'internaccessfield' is the column that enables internal sharing for this entity type
     * (null if the entity type has no such flag), 'editpage'/'editparams' point back to the
     * page where the entity's sharing settings are edited and 'headeritem'/'headersubitem'
     * select the navigation entry of that page. 'supportsnotify' says whether the fallback
     * user search page offers a "notify user" checkbox. They are used by
     * block_exaport_sharing_user_search_page().
     *
     * @param string $entitytype One of 'view', 'category', 'item'.
     * @return object Configuration with the table/column names used for this entity type.
     */
    function block_exaport_get_sharing_entity_config(string $entitytype) {
        $configs = [
            'view' => (object)[
                'entitytable' => 'block_exaportview',
                'idfield' => 'viewid',
                'usersharetable' => 'block_exaportviewshar',
                'groupsharetable' => 'block_exaportviewgroupshar',
                'coursestype' => 'sharing',
                'notfoundstring' => 'viewnotfound',
                // Views have no persisted "internal access" column - internal sharing is
                // derived from the block_exaportviewshar/block_exaportviewgroupshar rows plus
                // shareall, exactly like items - therefore there is nothing to flip here.
                'internaccessfield' => null,
                'editpage' => '/blocks/exaport/views_mod.php',
                'editparams' => ['type' => 'share', 'action' => 'edit'],
                'headeritem' => 'views',
                'headersubitem' => 'share',
                'supportsnotify' => true,
            ],
            'category' => (object)[
                'entitytable' => 'block_exaportcate',
                'idfield' => 'catid',
                'usersharetable' => 'block_exaportcatshar',
                'groupsharetable' => 'block_exaportcatgroupshar',
                'coursestype' => '',
                'notfoundstring' => 'category_not_found',
                'internaccessfield' => 'internshare',
                'editpage' => '/blocks/exaport/category.php',
                'editparams' => ['action' => 'edit'],
                'headeritem' => 'myportfolio',
                'headersubitem' => null,
                'supportsnotify' => true,
            ],
            'item' => (object)[
                'entitytable' => 'block_exaportitem',
                'idfield' => 'itemid',
                'usersharetable' => 'block_exaportitemshar',
                'groupsharetable' => 'block_exaportitemgroupshar',
                'coursestype' => '',
                'notfoundstring' => 'bookmarknotfound',
                // Items have no separate "internal access" flag, sharing is derived from the
                // existing share rows plus shareall - therefore there is nothing to flip here.
                'internaccessfield' => null,
                'editpage' => '/blocks/exaport/item.php',
                'editparams' => ['action' => 'edit'],
                'headeritem' => 'myportfolio',
                'headersubitem' => null,
                'supportsnotify' => true,
            ],
        ];

        if (!isset($configs[$entitytype])) {
            throw new coding_exception('Unknown exaport sharing entity type: ' . $entitytype);
        }

        return $configs[$entitytype];
    }

    /**
     * Ownership check for the sharing AJAX endpoints.
     *
     * Returns the entity id if the current user owns the entity, 0 otherwise. Callers then build
     * the list without any share state, which is the safest possible answer: a user who does not
     * own an entity must never learn to whom it is shared. Returning 0 instead of throwing also
     * keeps the "new, not yet saved entity" case (id = 0) working, which the sharing dialogs rely
     * on to render an empty selection list.
     *
     * @param object $config Entity configuration, see block_exaport_get_sharing_entity_config().
     * @param int $entityid
     * @return int The entity id, or 0 if the current user is not the owner.
     */
    function block_exaport_sharing_owned_entity_id($config, int $entityid): int {
        global $DB, $USER;

        if ($entityid <= 0) {
            return 0;
        }
        if (!$DB->record_exists($config->entitytable, ['id' => $entityid, 'userid' => $USER->id])) {
            // Not the user's entity: don't expose any sharing info.
            return 0;
        }

        return $entityid;
    }

    /**
     * AJAX endpoint: list all courses the current user may share an entity with.
     *
     * Shared by category.php, views_mod.php and item.php so that the sharing dialog logic exists
     * only once. Outputs the JSON structure expected by javascript/exaport.js and exits.
     *
     * This deliberately does NOT resolve any course's users (that used to happen eagerly for
     * every enrolled course via exaport_get_shareable_courses_with_users(), which calls
     * get_roles_used_in_context()/get_role_users() once per role per course - an N x M set of
     * calls that made opening this dialog slow on installations with many courses). Instead the
     * initial response contains only existing recipients. The frontend fetches a full course
     * roster via block_exaport_ajax_sharing_userlist_course() only when explicitly requested.
     *
     * require_sesskey() is enforced for all entity types. category.php used to be missing this
     * check; enforcing it here is a deliberate security hardening.
     *
     * @param string $entitytype One of 'view', 'category', 'item'.
     * @param int $entityid Id of the entity being edited, 0 for a not yet saved one.
     */
    function block_exaport_ajax_sharing_userlist(string $entitytype, int $entityid) {
        require_sesskey();
        echo json_encode(block_exaport_get_sharing_userlist($entitytype, $entityid));
        exit;
    }

    /**
     * Build the current owner's sharing picker, including recipients outside its course list.
     *
     * @param string $entitytype One of 'view', 'category', 'item'.
     * @param int $entityid Entity being edited, or 0 for a new entity.
     * @param array|null $userids Submitted selection for redisplay; null reads saved shares, [] selects nobody.
     * @param array|null $notifyuserids Selected notification recipients. Null reads saved choices.
     * @return array Course headings and the existing "other users" group. No shares are written.
     */
    function block_exaport_get_sharing_userlist(string $entitytype, int $entityid, ?array $userids = null,
            ?array $notifyuserids = []): array {
        global $DB;

        require_capability('block/exaport:shareintern', context_system::instance());

        $config = block_exaport_get_sharing_entity_config($entitytype);
        $requestedid = $entityid;
        $entityid = block_exaport_sharing_owned_entity_id($config, $entityid);

        $sharedusers = [];
        if ($userids !== null && ($requestedid <= 0 || $entityid > 0)) {
            // Redisplay the form's complete selection without merging old recipients back in or saving it.
            // A foreign entity still gets the ordinary empty-selection response.
            $userids = array_unique(array_map('intval', array_filter($userids, 'is_scalar')));
            if ($notifyuserids === null) {
                $notifyuserids = $entityid > 0 ? $DB->get_fieldset_select($config->usersharetable, 'userid',
                    $config->idfield . ' = ? AND notify = 1', [$entityid]) : [];
            }
            $notifyuserids = array_flip(array_map('intval', array_filter($notifyuserids, 'is_scalar')));
            foreach ($userids as $userid) {
                if ($userid > 0) {
                    $sharedusers[$userid] = (object)['userid' => $userid, 'notify' => isset($notifyuserids[$userid])];
                }
            }
        } else if ($userids === null && $entityid > 0) {
            // The first field is used as the array key, which is important here.
            $sharedusers = $DB->get_records($config->usersharetable, [$config->idfield => $entityid],
                null, 'userid, notify');
        }

        $courses = exaport_get_shareable_courses_list();

        // Work out which of the already-shared users are enrolled in which of the listed
        // courses. This only ever queries the (usually tiny) set of already-shared user ids, so
        // it stays cheap regardless of how many courses/users exist, unlike resolving every
        // course's users up front.
        $sharedusercourseids = $sharedusers
            ? exaport_get_courseids_for_shared_users(array_keys($sharedusers), array_keys($courses))
            : [];
        $users = [];
        if ($sharedusers) {
            [$usersql, $userparams] = $DB->get_in_or_equal(array_keys($sharedusers));
            $users = $DB->get_records_select('user', 'id ' . $usersql . ($userids !== null ? ' AND deleted = 0' : ''),
                $userparams, '', implode(',', exaport_get_picture_fields()));
        }
        $userroles = [];
        if ($sharedusercourseids) {
            // Resolve roles only for selected recipients, in one query. Calling the full roster
            // helper here would recreate the large-course loading problem before rendering starts.
            [$usersql, $userparams] = $DB->get_in_or_equal(array_keys($sharedusercourseids), SQL_PARAMS_NAMED, 'recipient');
            [$coursesql, $courseparams] = $DB->get_in_or_equal(array_keys($courses), SQL_PARAMS_NAMED, 'course');
            $roles = $DB->get_records_sql("SELECT ra.id, ra.userid, ctx.instanceid AS courseid, r.name, r.shortname
                  FROM {role_assignments} ra
                  JOIN {context} ctx ON ctx.id = ra.contextid
                  JOIN {role} r ON r.id = ra.roleid
                 WHERE ctx.contextlevel = :contextlevel AND ra.userid $usersql AND ctx.instanceid $coursesql
              ORDER BY r.sortorder", ['contextlevel' => CONTEXT_COURSE] + $userparams + $courseparams);
            foreach ($roles as $role) {
                $userroles[$role->userid][$role->courseid] = s($role->name ?: $role->shortname);
            }
        }

        $extrausers = [];
        foreach ($sharedusers as $userid => $share) {
            if (!isset($users[$userid])) {
                continue;
            }
            $row = (object)[
                'id' => (int)$userid,
                // The existing JavaScript row renderer inserts these strings as HTML.
                'name' => s(fullname($users[$userid])),
                'rolename' => '',
                'shared_to' => true,
                'notify_user' => (bool)$share->notify,
            ];
            if (empty($sharedusercourseids[$userid])) {
                // Always keep recipients outside the displayed courses editable and submitted.
                // An absent checkbox means removal to the existing full-selection save routine.
                $extrausers[] = $row;
                continue;
            }
            foreach ($sharedusercourseids[$userid] as $courseid) {
                $courserow = clone $row;
                $courserow->rolename = $userroles[$userid][$courseid] ?? '';
                $courses[$courseid]->users[] = $courserow;
                $courses[$courseid]->has_shared_users = true;
                $courses[$courseid]->users_complete = false;
            }
        }
        if ($extrausers) {
            $courses = ['-1' => (object)[
                'id' => -1,
                'fullname' => get_string(get_config('block_exaport', 'sharing_courses_with_block_only')
                    ? 'other_shared_users_course' : 'other_users_course', 'block_exaport'),
                'users' => $extrausers,
                'users_complete' => true,
            ]] + $courses;
        }

        return array_values($courses);
    }

    /**
     * Refuse an incomplete active picker before any entity changes are written.
     * A missing selection is unknown, while a ready picker may deliberately select nobody.
     * This guard supplements the caller's ownership/capability checks; it grants no sharing access.
     *
     * @param bool $enabled Whether internal sharing is enabled in the submitted form.
     * @param int $mode Submitted audience (0 = users, 1 = everyone, 2 = groups).
     */
    function block_exaport_require_loaded_share_selection(bool $enabled, int $mode): void {
        if (!$enabled || !has_capability('block/exaport:shareintern', context_system::instance())) {
            return;
        }
        $mode = in_array($mode, [0, 1, 2], true) ? $mode : 0;
        if ($mode === 0 && optional_param('exaport_userlist_ready', 0, PARAM_INT) !== 1) {
            throw new moodle_exception('sharing_users_not_ready', 'block_exaport');
        }
        // With group sharing disabled, the saver preserves stored groups without reading the picker.
        if ($mode === 2 && block_exaport_sharegroups_enabled()
                && optional_param('exaport_grouplist_ready', 0, PARAM_INT) !== 1) {
            throw new moodle_exception('sharing_groups_not_ready', 'block_exaport');
        }
    }

    /**
     * AJAX endpoint: list the shareable users of exactly one course.
     *
     * Split out of block_exaport_ajax_sharing_userlist() so the "share to users" dialog can
     * lazily fetch a single course's users only when needed (on first expand of an empty course,
     * or when loading more users in a course that already displays its selected recipients),
     * instead of resolving every enrolled course's users up front. See that function's docblock
     * for why this split exists.
     *
     * Enforces the exact same ownership/sesskey checks as block_exaport_ajax_sharing_userlist(),
     * via the same helpers, plus the filtered enrolled-course list so this endpoint can't be
     * used to browse excluded courses or users of a course the caller has nothing to do with.
     *
     * The entry points dispatch to this for action=userlistcourse. The action value must not
     * contain an underscore, because the entry points read it with PARAM_ALPHA, which strips
     * everything that is not a plain letter.
     *
     * @param string $entitytype One of 'view', 'category', 'item'.
     * @param int $entityid Id of the entity being edited, 0 for a not yet saved one.
     * @param int $courseid Id of the course to list shareable users for.
     */
    function block_exaport_ajax_sharing_userlist_course(string $entitytype, int $entityid, int $courseid) {
        global $DB;

        require_sesskey();
        require_capability('block/exaport:shareintern', context_system::instance());

        $config = block_exaport_get_sharing_entity_config($entitytype);
        $entityid = block_exaport_sharing_owned_entity_id($config, $entityid);

        // Apply the same browsing filter to direct AJAX requests, while retaining the owner's
        // enrolment restriction. This does not restrict direct shares or global user search.
        $mycourses = exaport_get_shareable_courses_list();
        if (!isset($mycourses[$courseid])) {
            echo json_encode([]);
            exit;
        }

        $users = exaport_get_course_shareable_users($courseid);

        $sharedusers = [];
        if ($entityid > 0) {
            $sharedusers = $DB->get_records($config->usersharetable, [$config->idfield => $entityid],
                null, 'userid, notify');
        }

        foreach ($users as $user) {
            if (isset($sharedusers[$user->id])) {
                $user->shared_to = true;
                $user->notify_user = (bool)$sharedusers[$user->id]->notify;
            } else {
                $user->shared_to = false;
                $user->notify_user = false;
            }
        }

        echo json_encode(array_values($users));
        exit;
    }

    /**
     * AJAX endpoint: list all cohort groups the current user may share an entity with.
     *
     * Shared by category.php, views_mod.php and item.php, see
     * block_exaport_ajax_sharing_userlist() for the reasoning. Outputs the JSON structure
     * expected by javascript/exaport.js and exits.
     *
     * If the current user does not own the entity, the groups are returned without any share
     * state (shared_to = false) instead of throwing an exception: this is the same behaviour as
     * the userlist endpoint and it never leaks sharing information of somebody else's entity.
     *
     * @param string $entitytype One of 'view', 'category', 'item'.
     * @param int $entityid Id of the entity being edited, 0 for a not yet saved one.
     */
    function block_exaport_ajax_sharing_grouplist(string $entitytype, int $entityid) {
        global $DB;

        require_sesskey();
        require_capability('block/exaport:shareintern', context_system::instance());

        if (!block_exaport_sharegroups_enabled()) {
            echo json_encode([]);
            exit;
        }

        $config = block_exaport_get_sharing_entity_config($entitytype);
        $entityid = block_exaport_sharing_owned_entity_id($config, $entityid);

        $sharedgroups = [];
        if ($entityid > 0) {
            $sharedgroups = $DB->get_records_menu($config->groupsharetable, [$config->idfield => $entityid],
                null, 'groupid, groupid AS tmp');
        }

        $groupgroups = block_exaport_get_shareable_groups_for_json();
        foreach ($groupgroups as $groupgroup) {
            foreach ($groupgroup->groups as $group) {
                $group->shared_to = isset($sharedgroups[$group->id]);
            }
        }

        echo json_encode($groupgroups);
        exit;
    }

    /**
     * Toggle direct user shares of an entity, used by the "search any user" sharing page.
     *
     * Extracted so that the search page exists only once for collections, categories and items
     * instead of triplicating the same add/delete logic. The caller is responsible for the
     * ownership check (see block_exaport_sharing_owned_entity_id()) and for require_sesskey().
     *
     * The notify flag follows the same contract as the normal share form: a submitted value (0 or
     * the user id, the search page renders a hidden field next to every notify checkbox so an
     * unchecked box still submits 0) is applied as given. A missing value leaves the stored
     * choice intact, including when the site hides notification preferences.
     *
     * @param object $config Entity configuration, see block_exaport_get_sharing_entity_config().
     * @param int $entityid Id of the (owned) entity.
     * @param array $shareusers userid => truthy value if the entity should be shared to that user.
     * @param array $notifyusers userid => truthy value if that user should be notified. Missing
     *                           entries keep the currently stored notify value.
     */
    function block_exaport_sharing_toggle_shared_users($config, int $entityid, array $shareusers,
            array $notifyusers = []) {
        global $DB;

        if (get_config('block_exaport', 'alwaysnotifywhenshare')) {
            $notifyusers = [];
        }
        $transaction = $DB->start_delegated_transaction();
        $sharedusers = $DB->get_records($config->usersharetable, [$config->idfield => $entityid],
            null, 'userid, id, notify');

        foreach ($shareusers as $userid => $share) {
            $userid = (int)$userid;

            $notify = array_key_exists($userid, $notifyusers) ? (int)(bool)$notifyusers[$userid] : null;

            if ($share && !isset($sharedusers[$userid])) {
                // Add, but only for users that really exist.
                if (!$DB->record_exists('user', ['id' => $userid, 'deleted' => 0])) {
                    continue;
                }
                $DB->insert_record($config->usersharetable, (object)[
                    $config->idfield => $entityid,
                    'userid' => $userid,
                    'notify' => (int)$notify,
                ]);
            } else if ($share && $notify !== null && (int)$sharedusers[$userid]->notify !== $notify) {
                $DB->update_record($config->usersharetable,
                    (object)['id' => $sharedusers[$userid]->id, 'notify' => $notify]);
            } else if (!$share && isset($sharedusers[$userid])) {
                // Delete.
                $DB->delete_records($config->usersharetable, [$config->idfield => $entityid, 'userid' => $userid]);
            }
        }

        // Sharing to single users only makes sense if internal access is on and "share to all" is off,
        // so the flags are updated exactly like the collection only version of this page always did.
        $update = ['id' => $entityid, 'shareall' => 0];
        if ($config->internaccessfield) {
            $update[$config->internaccessfield] = 1;
        }
        $DB->update_record($config->entitytable, (object)$update);
        // This is an explicit users-only choice, including when made through a bookmarked search
        // page. Retained group assignments must not regain access when group sharing is re-enabled.
        $DB->delete_records($config->groupsharetable, [$config->idfield => $entityid]);
        $transaction->allow_commit();
    }

    /**
     * Read notification choices from the full sharing form.
     *
     * @return int[]|null Null if the form did not offer notification preferences.
     */
    function block_exaport_get_submitted_notify_userids(): ?array {
        // An open form may outlive a policy change. If it showed no choices, keep saved preferences.
        return optional_param('exaport_notify_preferences', false, PARAM_BOOL)
            ? optional_param_array('notifyusers', [], PARAM_INT) : null;
    }

    /**
     * Save the full set of direct user shares of an entity from a "share" form submission.
     *
     * Used by views_mod.php, category.php and item.php instead of each of them deleting all
     * existing rows and blindly re-inserting one row per submitted value. Direct user shares are
     * entity-wide (one entity/user relation, see block_exaport_get_sharing_entity_config()), not
     * course-specific, even though the share form groups the same eligible users by course for
     * display purposes and can therefore submit several checkbox occurrences of the same user id
     * (once per course they are enrolled in) - see block_exaport_ajax_sharing_userlist_course().
     * This function treats the submission as exactly what it means: one deduplicated
     * userid => selected map, never as separate per-course shares, and:
     *  - deduplicates the submitted user/notify ids (a duplicate or contradictory checkbox
     *    occurrence must never be able to produce more than one row per user, nor an
     *    unpredictable notify value for that user);
     *  - only ever inserts rows for ids that are real, non-deleted users - submitted ids are
     *    never trusted blindly;
     *  - reconciles against the existing rows (adds missing, removes unselected, including users
     *    whose course group was never expanded/loaded by the frontend and therefore could not
     *    even be re-submitted) instead of deleting everything and re-inserting, which keeps this
     *    entity/user row identity stable and avoids duplicate-row races on submissions that
     *    (incorrectly) still contain the same user id more than once.
     *
     * @param object $config Entity configuration, see block_exaport_get_sharing_entity_config().
     * @param int $entityid Id of the (owned) entity.
     * @param array $shareuserids List of userids the entity should be shared to (course grouping
     *                            already stripped, duplicates allowed).
     * @param array|null $notifyuserids Selected notification recipients. Null keeps saved choices.
     * @param array $extrafields Extra column values (e.g. item.php's 'original'/'courseid') to
     *                           set on newly inserted rows only.
     */
    function block_exaport_sharing_save_direct_user_shares($config, int $entityid, array $shareuserids,
            ?array $notifyuserids, array $extrafields = []) {
        global $DB;

        // Normalize to a deduplicated set of ids - never trust duplicate checkbox occurrences of
        // the same user (which can legitimately arrive once per course they are listed in) as
        // meaning anything other than "this user is selected once".
        $shareuserids = array_unique(array_map('intval', $shareuserids));
        $shareuserids = array_filter($shareuserids, fn($id) => $id > 0);

        // The global policy is evaluated on delivery. Keep the saved choices even if an old
        // form was opened before the policy changed and still submits notification preferences.
        $notifypreferences = $notifyuserids !== null && !get_config('block_exaport', 'alwaysnotifywhenshare')
            ? array_fill_keys(array_map('intval', $notifyuserids), 1) : null;

        $existing = $DB->get_records($config->usersharetable, [$config->idfield => $entityid],
            null, 'userid, id, notify');

        // Remove shares for users that are no longer selected, including ones in a course group
        // the frontend never loaded (and so could never have re-submitted).
        $toremove = array_diff(array_keys($existing), $shareuserids);
        if ($toremove) {
            [$insql, $inparams] = $DB->get_in_or_equal(array_values($toremove));
            $DB->delete_records_select($config->usersharetable,
                $config->idfield . ' = ? AND userid ' . $insql,
                array_merge([$entityid], $inparams));
        }

        // Only ever add shares for ids that are real, non-deleted users - submitted ids are
        // never trusted blindly.
        $toadd = array_diff($shareuserids, array_keys($existing));
        $validuserids = [];
        if ($toadd) {
            [$insql, $inparams] = $DB->get_in_or_equal(array_values($toadd));
            $validuserids = array_keys($DB->get_records_select('user', 'id ' . $insql . ' AND deleted = 0',
                $inparams, '', 'id'));
        }

        foreach ($validuserids as $userid) {
            $record = (object)(['userid' => $userid, $config->idfield => $entityid,
                    'notify' => $notifypreferences[$userid] ?? 0]
                + $extrafields);
            $DB->insert_record($config->usersharetable, $record);
        }

        if ($notifypreferences === null) {
            return;
        }

        // Update the notify flag of already-shared users whose notify state changed.
        foreach ($shareuserids as $userid) {
            if (!isset($existing[$userid])) {
                continue;
            }
            $notify = $notifypreferences[$userid] ?? 0;
            if ((int)$existing[$userid]->notify !== $notify) {
                $DB->update_record($config->usersharetable, (object)['id' => $existing[$userid]->id, 'notify' => $notify]);
            }
        }
    }

    /**
     * Page: search any moodle user and toggle direct sharing of one entity with them.
     *
     * This is the generalized version of the former views_mod_share_user_search.php. Collections,
     * categories and items all share with single users in exactly the same way, so the search,
     * the result list and the toggling live here once and the per entity type differences flow
     * through block_exaport_get_sharing_entity_config().
     *
     * Only the owner of the entity may see or change anything, the search results and the share
     * state are never rendered for anybody else.
     *
     * @param string $entitytype One of 'view', 'category', 'item'.
     */
    function block_exaport_sharing_user_search_page(string $entitytype) {
        global $DB, $OUTPUT, $PAGE, $CFG;

        $config = block_exaport_get_sharing_entity_config($entitytype);

        $courseid = required_param('courseid', PARAM_INT);
        $id = required_param('id', PARAM_INT);
        $q = trim(optional_param('q', '', PARAM_TEXT));
        $backparams = $entitytype === 'category' && optional_param('back', '', PARAM_TEXT) === 'flat' ? ['back' => 'flat'] : [];

        block_exaport_require_login($courseid);

        $context = context_system::instance();
        require_capability('block/exaport:shareintern', context_system::instance());
        $PAGE->set_url('/blocks/exaport/share_user_search.php',
            ['courseid' => $courseid, 'entitytype' => $entitytype, 'id' => $id] + $backparams);

        if (!$course = $DB->get_record('course', ['id' => $courseid])) {
            throw new \block_exaport\moodle_exception('invalidcourseid');
        }

        // Ownership check, identical to the one used by the sharing AJAX endpoints.
        if (!block_exaport_sharing_owned_entity_id($config, $id)) {
            throw new \block_exaport\moodle_exception($config->notfoundstring);
        }

        // Notify is only offered for the entity types that support it.
        $shownotify = $config->supportsnotify && !get_config('block_exaport', 'alwaysnotifywhenshare');

        $shareusers = optional_param_array('shareusers', null, PARAM_INT);
        if ($shareusers) {
            require_sesskey();
            $notifyusers = $shownotify ? optional_param_array('notifyusers', [], PARAM_INT) : [];
            block_exaport_sharing_toggle_shared_users($config, $id, $shareusers, $notifyusers);
        }

        $backurl = new moodle_url($config->editpage,
            ['courseid' => $courseid, 'id' => $id, 'sesskey' => sesskey()] + $config->editparams + $backparams);
        $searchurl = new moodle_url('/blocks/exaport/share_user_search.php',
            ['courseid' => $courseid, 'entitytype' => $entitytype, 'id' => $id, 'q' => $q, 'sesskey' => sesskey()] + $backparams);
        $backlink = '<a href="' . $backurl->out() . '">' . get_string('back') . '</a>';

        block_exaport_print_header($config->headeritem, $config->headersubitem);

        echo $backlink . '<br /><br />';

        echo '<form method="get" action="' . $CFG->wwwroot . '/blocks/exaport/share_user_search.php">';
        echo '<input type="hidden" name="courseid" value="' . s($courseid) . '" />';
        echo '<input type="hidden" name="entitytype" value="' . s($entitytype) . '" />';
        echo '<input type="hidden" name="id" value="' . s($id) . '" />';
        if ($backparams) {
            echo '<input type="hidden" name="back" value="flat" />';
        }
        echo '<input type="hidden" name="sesskey" value="' . sesskey() . '" />';
        echo '<input name="q" type="text" value="' . s($q) . '" />';
        echo '<input value="' . get_string('search') . '" type="submit" />';
        echo '</form>';

        if ($q) {
            $users = get_users_listing('firstname', 'ASC', 0, 10, $q, '', '', '', array(), $context);

            if ($users) {
                // The exact stored notify value is needed here, a share row with notify = 0 must
                // never render as "notify" (it would then be re-saved as notify = 1).
                $sharedusers = $DB->get_records($config->usersharetable, [$config->idfield => $id],
                    null, 'userid, notify');

                // The id is used by javascript/exaport.js to wire up the notify checkboxes.
                echo '<form id="share-user-search-results" method="post" action="' . $searchurl->out() .
                    '" style="padding-top: 10px;">';
                echo '<input type="hidden" name="sesskey" value="' . sesskey() . '" />';
                echo '<table width="70%">';
                echo '<tr><th align="center">' . get_string('strshare', 'block_exaport') . '</th>';
                if ($shownotify) {
                    echo '<th align="center">' . get_string('notify', 'block_exaport') . '</th>';
                }
                echo '<th align="left">' . get_string('name') . '</th></tr>';

                foreach ($users as $user) {
                    $sharedto = isset($sharedusers[$user->id]);
                    $notify = $sharedto && $sharedusers[$user->id]->notify;

                    echo '<tr><td align="center" width="50">';
                    echo '<input class="shareusers" type="hidden" name="shareusers[' . $user->id . ']" value="" />';
                    echo '<input class="shareusers" type="checkbox" name="shareusers[' . $user->id . ']" value="' . $user->id . '"' .
                        ($sharedto ? ' checked="checked"' : '') . ' />';
                    echo '</td>';
                    if ($shownotify) {
                        echo '<td align="center" width="50">';
                        // The hidden field distinguishes an unchecked choice from an omitted control.
                        echo '<input type="hidden" name="notifyusers[' . $user->id . ']" value="0" />';
                        echo '<input class="notifyusers" type="checkbox" name="notifyusers[' . $user->id . ']" value="' .
                            $user->id . '"' . ($notify ? ' checked="checked"' : '') .
                            ($sharedto ? '' : ' disabled="disabled"') . ' />';
                        echo '</td>';
                    }
                    echo '<td align="center">' . s(fullname($user)) . '</td></tr>';
                }
                echo '</table>';
                echo $backlink . '&nbsp;&nbsp;&nbsp;';
                echo '<input value="' . get_string('savechanges') . '" type="submit" />';
                echo '</form>';
            } else {
                echo get_string('nousersfound');
            }
        }

        echo block_exaport_wrapperdivend();
        echo $OUTPUT->footer($course);
    }

    /**
     * Resolves the shareable users (with roles) of exactly one course.
     *
     * Extracted out of exaport_get_shareable_courses_with_users() so this - the expensive part,
     * one get_role_users() call per role used in the course - can be invoked for a single course
     * only, by block_exaport_ajax_sharing_userlist_course(), instead of always for every enrolled
     * course as exaport_get_shareable_courses_with_users() still does for its own callers.
     *
     * @param int $courseid
     * @return object[] Keyed by user id: {id, name, rolename}.
     */
    function exaport_get_course_shareable_users(int $courseid): array {
        global $USER;

        $users = array();

        $context = context_course::instance($courseid);
        $roles = get_roles_used_in_context($context);

        foreach ($roles as $role) {
            // since user_picture::fields('u') uses a deprecated moodle function, this is the workaround:
            $fields = exaport_get_picture_fields();
            foreach ($fields as $key => $field) {
                $fields[$key] = 'u.' . $field;
            }
            $fields = implode(',', $fields);
            $roleusers = get_role_users($role->id, $context, false, $fields, null, true, '', '', '',
                ' deleted=0 AND suspended=0');

            if (!$roleusers) {
                continue;
            }

            foreach ($roleusers as $user) {
                if ($user->id == $USER->id) {
                    continue;
                }

                $users[$user->id] = (object)array(
                    'id' => $user->id,
                    'name' => fullname($user),
                    'rolename' => $role->name ? $role->name : $role->shortname,
                );
            }
        }

        return $users;
    }

    /**
     * Cheap list of courses a "share to users" dialog may pick from, without resolving any
     * course's users - see block_exaport_ajax_sharing_userlist() for why this split exists.
     *
     * @return object[] Keyed by course id: {id, fullname, has_shared_users}. has_shared_users
     *                   always starts out false here, it is filled in by the caller.
     */
    function exaport_get_shareable_courses_list(): array {
        global $COURSE;

        $mycourses = enrol_get_my_courses(null, 'fullname ASC');
        if ($mycourses && get_config('block_exaport', 'sharing_courses_with_block_only')) {
            // Only blocks placed directly in a course count, including hidden blocks. Dashboard
            // or inherited blocks must not make every course qualify. Intersect with enrolments
            // so a block's presence never grants access to another course's participant list.
            $courseids = block_exaport_get_course_ids_with_block();
            $mycourses = array_intersect_key($mycourses, array_flip($courseids));
        }

        $courses = array();
        foreach ($mycourses as $dbcourse) {
            $courses[$dbcourse->id] = (object)array(
                'id' => $dbcourse->id,
                'fullname' => $dbcourse->fullname,
                'has_shared_users' => false,
            );
        }

        // Move active course to first position, same as exaport_get_shareable_courses_with_users().
        if (isset($courses[$COURSE->id])) {
            $course = $courses[$COURSE->id];
            unset($courses[$COURSE->id]);
            $courses = array($course->id => $course) + $courses;
        }

        return $courses;
    }

    /**
     * Cheap lookup of which of the given courses each of the given users is enrolled in.
     *
     * Used to work out which courses already have shares (so they can be auto-expanded/eagerly
     * fetched) and which shared users are not enrolled in any of the owner's courses ("extra
     * users"), without ever calling get_roles_used_in_context()/get_role_users(): the query below
     * only ever touches the (normally tiny) set of already-shared user ids, so it stays cheap
     * however many courses the owner is enrolled in.
     *
     * @param int[] $userids
     * @param int[] $courseids
     * @return array userid => int[] of courseids (a subset of $courseids) the user is enrolled in.
     */
    function exaport_get_courseids_for_shared_users(array $userids, array $courseids): array {
        global $DB;

        $result = array();
        if (!$userids || !$courseids) {
            return $result;
        }

        list($useridsql, $uparams) = $DB->get_in_or_equal(array_map('intval', $userids), SQL_PARAMS_NAMED, 'shu');
        list($courseidsql, $cparams) = $DB->get_in_or_equal(array_map('intval', $courseids), SQL_PARAMS_NAMED, 'shc');
        $sql = "SELECT DISTINCT ue.userid, e.courseid
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                 WHERE ue.userid $useridsql AND e.courseid $courseidsql";
        $rows = $DB->get_recordset_sql($sql, $uparams + $cparams);
        foreach ($rows as $row) {
            $result[$row->userid][] = $row->courseid;
        }
        $rows->close();

        return $result;
    }

    function exaport_get_shareable_courses_with_users($type) {
        global $COURSE;
        $courses = array();

        // Loop through all my courses.
        foreach (enrol_get_my_courses(null, 'fullname ASC') as $dbcourse) {
            $courses[$dbcourse->id] = (object)array(
                'id' => $dbcourse->id,
                'fullname' => $dbcourse->fullname,
                'users' => exaport_get_course_shareable_users($dbcourse->id),
            );
        }
        // Move active course to first position.
        if (isset($courses[$COURSE->id]) && ($type != 'shared_views')) {
            $course = $courses[$COURSE->id];
            unset($courses[$COURSE->id]);
            // $courses = array_merge(array($course->id => $course), $courses);
            $courses = array($course->id => $course) + $courses;
        }

        // Test courses.
        /*
        $courses[] = array(
            'id' => 1004,
            'fullname' => 'test 4',
            'users' => array(
                array(
                    'id' => 100001,
                    'name' => 'non existing 100001',
                    'rolename' => ''
                ),
                array(
                    'id' => 100002,
                    'name' => 'non existing 100002',
                    'rolename' => ''
                ),
                array(
                    'id' => 100003,
                    'name' => 'non existing 100003',
                    'rolename' => ''
                ),
            )
        );
        $courses[] = array(
            'id' => 1005,
            'fullname' => 'test 5',
            'users' => array(
                array(
                    'id' => 100001,
                    'name' => 'non existing 100001',
                    'rolename' => ''
                ),
            )
        );
        $courses[] = array(
            'id' => 1006,
            'fullname' => 'test 6',
            'users' => array(
                array(
                    'id' => 100005,
                    'name' => 'non existing 100005',
                    'rolename' => ''
                ),
                array(
                    'id' => 100001,
                    'name' => 'non existing 100001',
                    'rolename' => ''
                ),
                array(
                    'id' => 100006,
                    'name' => 'non existing 100006',
                    'rolename' => ''
                ),
            )
        );
        */

        return $courses;
    }

    function block_exaport_get_shareable_groups_for_json() {
        $cohorts = block_exaport_get_user_cohorts();
        if (!$cohorts) {
            return [];
        }

        foreach ($cohorts as $cohort) {
            $cohort->member_cnt = g::$DB->count_records("cohort_members", array("cohortid" => $cohort->id));
        }

        return [
            // Global groups.
            (object)[
                'name' => get_string('cohorts', 'cohort'),
                'groups' => $cohorts,
            ],
        ];
    }

    function block_exaport_get_user_cohorts($userid = null) {
        if ($userid === null) {
            $userid = g::$USER->id;
        }

        return g::$DB->get_records_sql("
            SELECT c.id, c.name, c.description
            FROM {cohort} c
            JOIN {cohort_members} cm ON cm.cohortid=c.id
            WHERE cm.userid=?
            ORDER BY c.name
        ", [$userid]);
    }

    function block_exaport_get_items_shared_to_user($userid, $onlyitems = false, $itemid = null) {
        global $DB;

        // Items shared directly (block_exaportitemshar) or via a group/cohort share
        // (block_exaportitemgroupshar), independent of category sharing.
        $directshareditemids = block_exaport_get_directly_shared_item_ids($userid, $itemid);

        // Categories for user groups.
        $usercats = block_exaport_get_group_share_categories($userid);
        // All categories and users who shared.
        $categorycolumns = g::$DB->get_column_names_prefixed('block_exaportcate', 'c');
        $itemwhere = '';
        /* if ($itemid) {
            if (is_array($itemid) && count($itemid) > 0) {
                $itemwhere = ' AND i.id IN ('.implode(',', $itemid).') ';
            } elseif ($itemid > 0) {
                $itemwhere = ' AND i.id = '.intval($itemid).' ';
            }
        }*/
        $categories = $DB->get_records_sql(
            "SELECT $categorycolumns, u.firstname, u.lastname, u.picture, " .
            " COUNT(DISTINCT cshar_total.userid) AS cnt_shared_users, COUNT(DISTINCT cgshar.groupid) AS cnt_shared_groups  " .
            " FROM {user} u " .
            " JOIN {block_exaportcate} c ON u.id = c.userid " .
            " LEFT JOIN {block_exaportcatshar} cshar ON c.id = cshar.catid AND cshar.userid = ?" .

            " LEFT JOIN {block_exaportcatgroupshar} cgshar ON c.id = cgshar.catid AND ? = 1 " .
            " LEFT JOIN {block_exaportcatshar} cshar_total ON c.id = cshar_total.catid " .
            " WHERE (" .
            "(" . (block_exaport_shareall_enabled() ? 'c.shareall = 1 OR ' : '') . " cshar.userid IS NOT NULL) " .
            // Only show shared all, if enabled.
            // Shared for you group.
            (count($usercats) > 0 ? " OR c.id IN (" . implode(',', array_keys($usercats)) . ") " : "") . // Add group shareing categories.
            ")" .
            " AND c.userid != ? " . // Don't show my own categories.
            " AND internshare = 1 " .
            " AND u.deleted = 0 " .
            $itemwhere .
            " GROUP BY $categorycolumns, u.firstname, u.lastname, u.picture" .
            " ORDER BY u.lastname, u.firstname, c.name", array($userid, (int)block_exaport_sharegroups_enabled(), $userid));
        $sharedusers = array_values(array_unique(array_column($categories, 'userid')));
        $sharedcategories = [];
        $visited = [];
        foreach ($categories as $category) {
            foreach (block_exaport_get_owned_category_tree_ids($category->id, $category->userid, $visited) as $categoryid) {
                $sharedcategories[] = $categoryid;
            }
        }
        // filter categories by needed itemid
        if ($itemid) {
            if (!is_array($itemid)) {
                $items = array($itemid);
            } else {
                $items = $itemid;
            }
            $cat_from_items = $DB->get_records_sql_menu(' SELECT DISTINCT ic.cateid, ic.cateid as tmp FROM {block_exaportitemcate} ic JOIN {block_exaportitem} i ON i.id = ic.itemid WHERE i.id IN (' . implode(',', $items) . ') ');
            $sharedcategories = array_intersect($sharedcategories, $cat_from_items);
        }

        if ($onlyitems) {
            $shareditems = [];
            $categorybatches = array_chunk($sharedcategories, 100);
            // Batch owners to bound the number of SQL parameters. Match item owners and visible
            // categories independently so a shared category can include another owner's item.
            foreach (array_chunk($sharedusers, 500) as $ownerids) {
                [$ownerfilter, $ownerparams] = $DB->get_in_or_equal($ownerids);
                $itemsbyowner = [];
                foreach ($categorybatches as $categoryids) {
                    [$categoryfilter, $categoryparams] = $DB->get_in_or_equal($categoryids);
                    $items = $DB->get_records_sql(
                        "SELECT DISTINCT i.id, i.name, i.type, i.intro AS intro, i.url AS link, ic.name AS cname,
                                         ic.id AS catid, ic2.name AS cname_parent, i.userid, COUNT(com.id) AS comments
                           FROM {block_exaportitem} i
                           JOIN {block_exaportitemcate} icat ON icat.itemid = i.id
                      LEFT JOIN {block_exaportcate} ic ON icat.cateid = ic.id
                      LEFT JOIN {block_exaportcate} ic2 ON ic.pid = ic2.id
                      LEFT JOIN {block_exaportitemcomm} com ON com.itemid = i.id
                          WHERE i.userid $ownerfilter AND icat.cateid $categoryfilter
                       GROUP BY i.id, i.name, i.type, i.intro, i.url, ic.id, ic.name, ic2.name, i.userid
                       ORDER BY i.name",
                        array_merge($ownerparams, $categoryparams)
                    );
                    foreach ($items as $itemkey => $item) {
                        // Keep the first category batch containing each item.
                        $itemsbyowner[$item->userid][$itemkey] ??= $item;
                    }
                }
                foreach ($ownerids as $ownerid) {
                    $shareditems += $itemsbyowner[$ownerid] ?? [];
                }
            }

            // Add directly (and group) shared items on top of the category-based ones.
            if ($directshareditemids) {
                $directitems = block_exaport_get_item_share_details($directshareditemids);
                $shareditems = $shareditems + $directitems;
            }

            return $shareditems;
        } else {
            $sharedartefactsbyuser = array();
            if ($sharedcategories) {
                $sharedcategorieslist = implode(',', $sharedcategories);
                foreach ($sharedusers as $key => $userid) {
                    $sharedartefactsbyuser[$key]['userid'] = $userid;
                    $sharedartefactsbyuser[$key]['fullname'] = fullname($DB->get_record('user', array('id' => $userid)));
                    $items = $DB->get_records_sql('SELECT i.* FROM {block_exaportitem} i ' .
                        ' JOIN {block_exaportitemcate} ic ON ic.itemid = i.id' .
                        ' WHERE i.userid=? AND ic.cateid IN (' . $sharedcategorieslist . ')',
                        array('userid' => $userid));
                    $sharedartefactsbyuser[$key]['items'] = $items;
                    // Delete empty categories.
                    if (count($sharedartefactsbyuser[$key]['items']) == 0) {
                        unset($sharedartefactsbyuser[$key]);
                    }
                }
            }

            // Add directly (and group) shared items, grouped by their owner.
            if ($directshareditemids) {
                [$insql, $inparams] = $DB->get_in_or_equal($directshareditemids);
                $directitems = $DB->get_records_sql("SELECT i.* FROM {block_exaportitem} i WHERE i.id $insql", $inparams);

                $ownerids = array_unique(array_map(function($item) {
                    return $item->userid;
                }, $directitems));
                $owners = $ownerids ? $DB->get_records_list('user', 'id', $ownerids) : [];

                foreach ($directitems as $directitem) {
                    $owner = $directitem->userid;
                    $existingkey = null;
                    foreach ($sharedartefactsbyuser as $key => $entry) {
                        if ($entry['userid'] == $owner) {
                            $existingkey = $key;
                            break;
                        }
                    }
                    if ($existingkey === null) {
                        $existingkey = $owner . '_direct';
                        $sharedartefactsbyuser[$existingkey] = [
                            'userid' => $owner,
                            'fullname' => isset($owners[$owner]) ? fullname($owners[$owner]) : '',
                            'items' => [],
                        ];
                    }
                    $sharedartefactsbyuser[$existingkey]['items'][$directitem->id] = $directitem;
                }
            }

            return $sharedartefactsbyuser;
        }
    }

    /**
     * Returns the ids of items directly shared to a user (block_exaportitemshar),
     * or via one of the user's group/cohort shares (block_exaportitemgroupshar).
     * Honors optional time-limited sharing (timestart/timeend) on individual shares.
     *
     * @param int $userid
     * @param int|array|null $itemid optional item id (or array of ids) to restrict the check to
     * @return array list of item ids
     */
    function block_exaport_get_directly_shared_item_ids($userid, $itemid = null) {
        global $DB;

        $itemwhere = '';
        if ($itemid) {
            $items = is_array($itemid) ? $itemid : [$itemid];
            $itemwhere = ' AND i.id IN (' . implode(',', array_map('intval', $items)) . ') ';
        }

        $now = time();
        $itemids = $DB->get_fieldset_sql(
            "SELECT DISTINCT i.id
               FROM {block_exaportitem} i
               JOIN {block_exaportitemshar} ishar ON ishar.itemid = i.id AND ishar.userid = ?
                AND (ishar.timestart IS NULL OR ishar.timestart = 0 OR ishar.timestart <= ?)
                AND (ishar.timeend IS NULL OR ishar.timeend = 0 OR ishar.timeend >= ?)
              WHERE 1=1 $itemwhere",
            [$userid, $now, $now]
        );

        $usergroupids = block_exaport_sharegroups_enabled()
            ? array_keys(block_exaport_get_user_cohorts($userid)) : [];
        if ($usergroupids) {
            [$insql, $inparams] = $DB->get_in_or_equal($usergroupids);
            $groupitemids = $DB->get_fieldset_sql(
                "SELECT DISTINCT i.id
                   FROM {block_exaportitem} i
                   JOIN {block_exaportitemgroupshar} igshar ON igshar.itemid = i.id AND igshar.groupid $insql
                  WHERE 1=1 $itemwhere",
                $inparams
            );
            $itemids = array_unique(array_merge($itemids, $groupitemids));
        }

        return $itemids;
    }

    /**
     * Loads item details (in the same shape as the category-shared items query) for a
     * given set of item ids, for use by block_exaport_get_items_shared_to_user().
     *
     * @param array $itemids
     * @return array item records keyed by id
     */
    function block_exaport_get_item_share_details($itemids) {
        global $DB;

        if (!$itemids) {
            return [];
        }

        [$insql, $inparams] = $DB->get_in_or_equal($itemids);

        return $DB->get_records_sql(
            "SELECT DISTINCT i.id, i.name, i.type, i.intro AS intro, i.url AS link, " .
            " ic.name AS cname, ic.id AS catid, ic2.name AS cname_parent, i.userid, COUNT(com.id) AS comments " .
            " FROM {block_exaportitem} i " .
            " LEFT JOIN {block_exaportitemcate} icat ON icat.itemid = i.id " .
            " LEFT JOIN {block_exaportcate} ic ON icat.cateid = ic.id " .
            " LEFT JOIN {block_exaportcate} ic2 ON ic.pid = ic2.id " .
            " LEFT JOIN {block_exaportitemcomm} com ON com.itemid = i.id " .
            " WHERE i.id $insql " .
            " GROUP BY i.id, i.name, i.type, i.intro, i.url, ic.name, ic.id, ic2.name, i.userid " .
            " ORDER BY i.name",
            $inparams
        );
    }

    /**
     * checks if user can access shared item
     *
     * @param $userid
     * @param $itemid
     * @return bool
     */
    function block_exaport_can_user_access_shared_item($userid, $itemid) {
        global $DB, $USER;
        // At first - check teacher access.
        if (block_exaport_user_can_see_artifacts_of_students()) {
            // The owner of item is a student of teacher
            $students = block_exaport_get_students_for_teacher($userid);
            $itemdata = $DB->get_record('block_exaportitem', array('id' => $itemid));
            if (array_key_exists($itemdata->userid, $students)) {
                return $itemdata->userid;
            }
        }
        $itemdata = $DB->get_record('block_exaportitem', ['id' => $itemid], 'id, userid, shareall');
        if ($itemdata && (int)$itemdata->shareall === 1 && block_exaport_shareall_enabled()) {
            return $itemdata->userid;
        }
        // Check direct item share (block_exaportitemshar), incl. optional time-limited sharing.
        if ($ownerid = block_exaport_get_direct_item_share_owner($userid, $itemid)) {
            return $ownerid;
        }
        // Check access by self sharing
        $itemsforuser = block_exaport_get_items_shared_to_user($userid, true, $itemid);
        if (array_key_exists($itemid, $itemsforuser)) {
            return $itemsforuser[$itemid]->userid;
        }
        // Check items in self category (other users can put items to my category
        if ($item = $DB->get_record('block_exaportitem', ['id' => $itemid])) {
            // Check if item belongs to a category owned by current user.
            $itemcatids = $DB->get_fieldset_select('block_exaportitemcate', 'cateid', 'itemid = ?', [$itemid]);
            foreach ($itemcatids as $catid) {
                $itemcat = $DB->get_record('block_exaportcate', ['id' => $catid]);
                if ($itemcat && $itemcat->userid == $USER->id) {
                    return $item->userid;
                }
            }
            // if I also have the same shared category - I can see items in this category
            $sharedcatids = [];
            $sharedcategories = \block_exaport\get_categories_shared_to_user($USER->id);
            if ($sharedcategories) {
                foreach ($sharedcategories as $shcat) {
                    $sharedcatids = array_merge($sharedcatids, array_keys($shcat->categories));
                }
            }
            if (array_intersect($itemcatids, $sharedcatids)) {
                return $item->userid;
            }
        }
        return false;
    }

    /**
     * Checks if an item is directly shared to a user, either individually
     * (block_exaportitemshar) or via one of the user's group/cohort shares
     * (block_exaportitemgroupshar). Honors optional time-limited sharing
     * (timestart/timeend) on the individual share record.
     *
     * @param int $userid the user who wants to access the item
     * @param int $itemid the item being accessed
     * @return int|false the item owner's userid if access is granted, false otherwise
     */
    function block_exaport_get_direct_item_share_owner($userid, $itemid) {
        global $DB;

        $now = time();
        $item = $DB->get_record_sql(
            "SELECT i.userid
               FROM {block_exaportitem} i
               JOIN {block_exaportitemshar} ishar ON ishar.itemid = i.id
              WHERE i.id = ?
                AND ishar.userid = ?
                AND (ishar.timestart IS NULL OR ishar.timestart = 0 OR ishar.timestart <= ?)
                AND (ishar.timeend IS NULL OR ishar.timeend = 0 OR ishar.timeend >= ?)",
            [$itemid, $userid, $now, $now]
        );
        if ($item) {
            return $item->userid;
        }

        $usergroupids = block_exaport_sharegroups_enabled()
            ? array_keys(block_exaport_get_user_cohorts($userid)) : [];
        if ($usergroupids) {
            [$insql, $inparams] = $DB->get_in_or_equal($usergroupids);
            $item = $DB->get_record_sql(
                "SELECT i.userid
                   FROM {block_exaportitem} i
                   JOIN {block_exaportitemgroupshar} igshar ON igshar.itemid = i.id
                  WHERE i.id = ?
                    AND igshar.groupid $insql",
                array_merge([$itemid], $inparams)
            );
            if ($item) {
                return $item->userid;
            }
        }

        return false;
    }

    function block_exaport_get_group_share_categories($userid) {
        $usergroups = block_exaport_sharegroups_enabled() ? block_exaport_get_user_cohorts($userid) : [];
        if (!$usergroups) {
            return [];
        }

        return g::$DB->get_records_sql("
            SELECT DISTINCT catid
            FROM {block_exaportcatgroupshar}
            WHERE groupid IN (" . join(',', array_keys($usergroups)) . ")");
    }

    function block_exaport_get_group_share_views($userid) {
        $usergroups = block_exaport_sharegroups_enabled() ? block_exaport_get_user_cohorts($userid) : [];
        if (!$usergroups) {
            return [];
        }

        return g::$DB->get_records_sql("
            SELECT viewid
            FROM {block_exaportviewgroupshar}
            WHERE groupid IN (" . join(',', array_keys($usergroups)) . ")");
    }

    function block_exaport_user_can_see_artifacts_of_students() {
        global $CFG, $USER;
        if ($CFG->block_exaport_teachercanseeartifactsofstudents) {
            // The $USER->profile['blockexaporttrustedteacher'] is not working, because it is session data
            // And it is not updating in real time
            // so, I use the code below with $userclone.
            $userclone = clone($USER);
            require_once($CFG->dirroot . '/user/profile/lib.php');
            require_once($CFG->dirroot . '/user/lib.php');
            profile_load_data($userclone);
            // Only if this user is checked as trusted teacher and only if it is a teacher!
            if (isset($userclone)
                && isset($userclone->profile_field_blockexaporttrustedteacher)
                && $userclone->profile_field_blockexaporttrustedteacher == 1
                && block_exaport_user_is_teacher()) {
                return true;
            }
        }
        return false;
    }
}

namespace block_exaport {

    use block_exaport\globals as g;

    function get_categories_shared_to_user($userid) {
        global $DB, $USER;

        // Categories for user groups.
        $usercats = block_exaport_get_group_share_categories($userid);

        // All categories and users who shared.
        $categories = $DB->get_records_sql(
            ' SELECT c.*
                    FROM {block_exaportcate} c
                      JOIN {user} u ON u.id = c.userid
                      LEFT JOIN {block_exaportcatshar} cshar ON c.id = cshar.catid AND cshar.userid = ?
                      LEFT JOIN {block_exaportcatgroupshar} cgshar ON c.id = cgshar.catid
                    WHERE (
                        (' . (block_exaport_shareall_enabled() ? ' c.shareall = 1 OR ' : '') . ' cshar.userid IS NOT NULL) ' .
            // Only show shared all, if enabled
            // Shared for you group.
            ($usercats ? ' OR c.id IN (' . join(',', array_keys($usercats)) . ') ' : '') . // Add group sharing categories.
            ')
                          AND c.userid != ? ' . // Don't show my own categories.
            ' AND internshare = 1
                          AND u.deleted = 0
                    ORDER BY u.lastname, u.firstname, c.name', array($userid, $USER->id));

        // Preserve immediate child access within each sharer's Category tree.
        foreach ($categories as $category) {
            $categories += $DB->get_records('block_exaportcate', ['pid' => $category->id, 'userid' => $category->userid]);
        }

        $tree = [];
        foreach ($categories as $category) {
            if (!isset($tree[$category->userid])) {
                $user = $tree[$category->userid] = $DB->get_record('user', ['id' => $category->userid]);
                $user->categories = [];
                $user->name = fullname($user);
                $user->url = g::$CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . g::$COURSE->id .
                    '&type=shared&userid=' . $user->id;
            } else {
                $user = $tree[$category->userid];
            }

            $category->url = g::$CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . g::$COURSE->id .
                '&type=shared&userid=' . $user->id . '&categoryid=' . $category->id;
            $category->icon = block_exaport_get_category_icon($category);

            $user->categories[$category->id] = $category;
        }
        return $tree;
    }
}
