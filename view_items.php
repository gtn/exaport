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

require_once(__DIR__ . '/inc.php');
require_once(__DIR__ . '/locallib.php');

use block_exaport\globals as g;
use function block_exaport\common\print_error;

$courseid = optional_param('courseid', 0, PARAM_INT);
$sort = optional_param('sort', '', PARAM_RAW);
$categoryid = optional_param('categoryid', 0, PARAM_INT);
$show_subcategories = optional_param('show_subcategories', -1, PARAM_INT);
$show_otherusers = optional_param('show_otherusers', -1, PARAM_INT);
$userid = optional_param('userid', 0, PARAM_INT);
$type = optional_param('type', '', PARAM_TEXT);
$layout = optional_param('layout', '', PARAM_TEXT);
$folderlayout = optional_param('folderlayout', '', PARAM_TEXT);
$action = optional_param('action', '', PARAM_TEXT);
$entrytypefromurl = optional_param('entrytype', '', PARAM_ALPHA); // '' = not in URL

// External category access via hash (mirrors shared_view.php access pattern).
$access = optional_param('access', '', PARAM_TEXT);
$externaccess_category = null;

$wstoken = optional_param('wstoken', null, PARAM_RAW);

require_once($CFG->dirroot . '/webservice/lib.php');

$useBootstrapLayout = block_exaport_use_bootstrap_layout();

$authenticationinfo = null;
if ($access && preg_match('!^hash/[0-9]+-[a-zA-Z0-9]{8}$!', $access)) {
    // External category access: allow guest context like shared_view.php.
    require_login(0, true);
    if (!block_exaport_externaccess_enabled()) {
        print_error('areaisdisabled', 'block_exaport');
    }

    $externaccess_category = block_exaport_get_category_from_access($access);
    if (!$externaccess_category) {
        print_error('category_not_found', 'block_exaport');
    }

    $type = 'extern_category';
    // Keep any categoryid supplied in the URL so folder navigation works; only fall back to the
    // shared root when none was given. The value is validated against the shared subtree below.
    if (!$categoryid) {
        $categoryid = $externaccess_category->id;
    }
    $userid = $externaccess_category->userid;
} else if ($wstoken) {
    $webservicelib = new webservice();
    $authenticationinfo = $webservicelib->authenticate_user($wstoken);
} else {
    block_exaport_require_login($courseid);
}


$context = context_system::instance();

// Fall back to stored user preferences when not provided via URL.
$sortfromurl = $sort;
if (!$sort) {
    $sort = get_user_preferences('block_exaport_sort', 'date-desc');
}
$showsubcategoriesfromurl = $show_subcategories;
if ($show_subcategories === -1) {
    $show_subcategories = (int)get_user_preferences('block_exaport_show_subcategories', 0);
}
$showothersusersfromurl = $show_otherusers;
if ($show_otherusers === -1) {
    $show_otherusers = (int)get_user_preferences('block_exaport_show_otherusers', 1);
}
if ($entrytypefromurl === '') {
    $entrytype = get_user_preferences('block_exaport_entrytype', 'all');
} else {
    $entrytype = $entrytypefromurl;
}
if (!in_array($entrytype, ['all', 'item', 'view'])) {
    $entrytype = 'all';
}

if ($type != 'shared' && $type != 'sharedstudent' && $type != 'extern_category') {
    $type = 'mine';
}

$sharedcategoriesenabled = !empty($CFG->block_exaport_enable_shared_categories);
$sharedwithmeenabled = !empty($CFG->block_exaport_enable_shared_with_me);
$studentsinsharedwithme = $type === 'sharedstudent' && $sharedwithmeenabled;
$sharedcategoryoverview = !$sharedcategoriesenabled && $sharedwithmeenabled ? 'shared_with_me' : 'shared_categories';
if ($type === 'sharedstudent' && !$studentsinsharedwithme && !$sharedcategoriesenabled) {
    print_error('areaisdisabled', 'block_exaport');
}

$allowlayoutchanges = block_exaport_item_list_layout_changes_allowed();
if (!$allowlayoutchanges) {
    $layout = block_exaport_get_default_layout();
    $folderlayout = block_exaport_get_default_folderlayout();
} else {
    $layoutfromurl = $layout;
    if (!$layout) {
        $layout = get_user_preferences('block_exaport_layout', block_exaport_get_default_layout());
    }
    $folderlayoutfromurl = $folderlayout;
    if (!$folderlayout) {
        $folderlayout = get_user_preferences('block_exaport_folderlayout', block_exaport_get_default_folderlayout());
    }
    if (in_array($layout, ['tiles', 'details'])) {
        // Backward compatibility for old URL layout values.
        $folderlayout = $layout;
        $layout = 'folder';
    }
    if (!in_array($layout, ['folder', 'flat'])) {
        $layout = block_exaport_get_default_layout();
    }
    if (!in_array($folderlayout, ['tiles', 'details'])) {
        $folderlayout = block_exaport_get_default_folderlayout();
    }
    if ($layoutfromurl !== '') {
        set_user_preference('block_exaport_layout', $layout);
    }
    if ($folderlayoutfromurl !== '' || $layoutfromurl !== '') {
        set_user_preference('block_exaport_folderlayout', $folderlayout);
    }
}
if ($showsubcategoriesfromurl !== -1) {
    set_user_preference('block_exaport_show_subcategories', (int)$show_subcategories);
}
if ($showothersusersfromurl !== -1) {
    set_user_preference('block_exaport_show_otherusers', (int)$show_otherusers);
}
if ($entrytypefromurl !== '') {
    set_user_preference('block_exaport_entrytype', $entrytype);
}

// Check sorting.
$parsedsort = block_exaport_parse_item_sort($sort, true);
$sortbycategory = $parsedsort[0] === 'category';
if ($layout !== 'flat' && $sortbycategory) {
    $parsedsort = ['date', 'desc'];
}

// The browser sorts Pages and Collections together by Category or Type after both are loaded.
$sqlsort = block_exaport_item_sort_to_sql($parsedsort[0] === 'type' ? ['date', $parsedsort[1]] : $parsedsort, false);

$flatsort = implode('-', $parsedsort);
if ($sortfromurl !== '' && ($layout === 'flat' || !$sortbycategory)) {
    // Store with hyphen separator — PARAM_ALPHANUMEXT does not allow dots.
    set_user_preference('block_exaport_sort', $parsedsort[0] . '-' . $parsedsort[1]);
}

block_exaport_setup_default_categories();

if ($type == 'sharedstudent') {
    // Students for Teacher
    if (block_exaport_user_can_see_artifacts_of_students()) {
        $students = block_exaport_get_students_for_teacher();
    } else {
        throw new moodle_exception('not allowed');
    }

    $selecteduser = $userid && isset($students[$userid]) ? $students[$userid] : null;

    if (!$selecteduser) {
        throw new moodle_exception('wrong userid');
    } else {
        $studentsoverviewurl = $studentsinsharedwithme
            ? new moodle_url('/blocks/exaport/shared_with_me.php', ['courseid' => $COURSE->id, 'mode' => 'students'])
            : new moodle_url('/blocks/exaport/shared_categories.php', ['courseid' => $COURSE->id, 'sort' => 'mystudents']);

        // Read all categories.
        $categorycolumns = g::$DB->get_column_names_prefixed('block_exaportcate', 'c');
        $categories = $DB->get_records_sql("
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
                        ", array($selecteduser->id));

        foreach ($categories as $category) {
            $category->url = $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $courseid . '&userid=' . $selecteduser->id .
                '&type=sharedstudent&categoryid=' . $category->id;
            $category->icon = block_exaport_get_category_icon($category);
        }

        // Build a tree according to parent.
        $categoriesbyparent = \block_exaport\category_helper::build_by_parent($categories);

        // The main root category for student.
        $rootcategory = block_exaport_get_root_category($selecteduser->id);
        $rootcategory->url = $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $COURSE->id .
            '&type=sharedstudent&userid=' . $selecteduser->id;
        $categories[0] = $rootcategory;

        if (isset($categories[$categoryid])) {
            $currentcategory = $categories[$categoryid];
        } else {
            $currentcategory = $rootcategory;
        }

        // What's the parent category?.
        if ($currentcategory->id && isset($categories[$currentcategory->pid])) {
            $parentcategory = $categories[$currentcategory->pid];
        } else {
            $parentcategory = (object)[
                'id' => 0,
                'url' => $studentsoverviewurl,
                'name' => '',
            ];
        }

        $subcategories = !empty($categoriesbyparent[$currentcategory->id]) ? $categoriesbyparent[$currentcategory->id] : [];

        if ($layout == 'flat') {
            // Flat mode always lists the selected student's items globally.
            $currentcategory = $rootcategory;
            $parentcategory = null;
            $subcategories = [];
            $items = \block_exaport\category_helper::load_flat_items($selecteduser->id, $categories, $sqlsort);
            // No allowedcategoryids restriction: a teacher viewing a student sees their whole portfolio.
            $views = \block_exaport\view_helper::load_flat_views($selecteduser->id, $categories, $parsedsort[0], $parsedsort[1]);
        } else {
            // Common items.
            $items = \block_exaport\category_helper::load_owner_category_items(
                $selecteduser->id,
                $currentcategory->id,
                $sqlsort
            );
            $views = \block_exaport\view_helper::load_owner_category_views(
                $selecteduser->id,
                $currentcategory->id,
                $categories,
                $parsedsort[0],
                $parsedsort[1]
            );
        }
    }

} else if ($type == 'shared') {
    $rootcategory = (object)[
        'id' => 0,
        'pid' => 0,
        'name' => block_exaport_get_string('shareditems_category'),
        'item_cnt' => '',
        'url' => $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $COURSE->id . '&type=shared',
    ];

    $sharedusers = block_exaport\get_categories_shared_to_user($USER->id);
    $selecteduser = $userid && isset($sharedusers[$userid]) ? $sharedusers[$userid] : null;

    /*
    if (!$selectedUser) {
        $currentCategory = $rootCategory;
        $parentCategory = null;
        $subCategories = $sharedUsers;

        foreach ($subCategories as $category) {
            $userpicture = new user_picture($category);
            $userpicture->size = ($folderlayout == 'tiles' ? 100 : 32);
            $category->icon = $userpicture->get_url($PAGE);
        }

        $items = [];
    } else {
        $currentCategory = $selectedUser;
        $subCategories = $selectedUser->categories;
        $parentCategory = $rootCategory;
        $items = [];
    }
    */
    // Direct Category links are authorized here independently of the legacy overview tab.
    if (!$categoryid) {
        throw new moodle_exception('wrong category');
    } else if (!$selecteduser) {
        throw new moodle_exception('wrong userid');
    } else {
        $categorycolumns = g::$DB->get_column_names_prefixed('block_exaportcate', 'c');
        $categories = $DB->get_records_sql("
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
        ", array($selecteduser->id));

        // Reuse the authorized tree for content, navigation and Category labels in both layouts.
        $categories = \block_exaport\category_helper::filter_shared_categories($selecteduser, $categories);
        if (!isset($categories[$categoryid])) {
            throw new moodle_exception('not allowed');
        }

        foreach ($categories as $category) {
            $category->url = $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $courseid . '&type=shared&userid=' . $userid .
                '&categoryid=' . $category->id;
            $category->icon = block_exaport_get_category_icon($category);
        }
        // Build a tree according to parent.
        $categoriesbyparent = \block_exaport\category_helper::build_by_parent($categories);

        $currentcategory = $categories[$categoryid];
        $subcategories = !empty($categoriesbyparent[$currentcategory->id]) ? $categoriesbyparent[$currentcategory->id] : [];
        $parentcategory = null;
        if (isset($categories[$currentcategory->pid])) {
            $parentcategory = $categories[$currentcategory->pid];
        } else if ($sharedcategoriesenabled || $sharedwithmeenabled) {
            $parentcategory = (object)[
                'id' => 0,
                'url' => new moodle_url('/blocks/exaport/' . $sharedcategoryoverview . '.php', ['courseid' => $COURSE->id]),
                'name' => '',
            ];
        }

        if ($layout == 'flat') {
            $allowedcategoryids = array_keys($categories);
            $currentcategory = $rootcategory;
            $parentcategory = null;
            $subcategories = [];
            $items = \block_exaport\category_helper::load_flat_items($selecteduser->id, $categories, $sqlsort, $allowedcategoryids);
            $views = \block_exaport\view_helper::load_flat_views(
                $selecteduser->id,
                $categories,
                $parsedsort[0],
                $parsedsort[1],
                $allowedcategoryids
            );
        } else {
            $items = \block_exaport\category_helper::load_shared_category_items(
                $currentcategory->id,
                $sqlsort
            );
            $views = \block_exaport\view_helper::load_owner_category_views(
                $selecteduser->id,
                $currentcategory->id,
                $categories,
                $parsedsort[0],
                $parsedsort[1]
            );
        }
    }

} else if (($type === 'extern_category') && $externaccess_category) {
    // External category mode is public/read-only: we only expose one owner's shared subtree.
    $canonicalaccess = 'hash/' . $externaccess_category->userid . '-' . $externaccess_category->hash;

    $owner = $DB->get_record('user', ['id' => $externaccess_category->userid, 'deleted' => 0]);
    if (!$owner) {
        print_error('category_not_found', 'block_exaport');
    }

    // External viewers may navigate only inside the shared root category and its descendants.
    $allowedids = block_exaport_get_owned_category_tree_ids($externaccess_category->id, $externaccess_category->userid);

    // Load the owner's categories, then immediately restrict to the shared subtree so that flat mode,
    // the category filter dropdown and path names can never reveal categories outside what was shared.
    $categories = \block_exaport\category_helper::load_owner_categories($externaccess_category->userid);
    $categories = array_filter($categories, function($cat) use ($allowedids) {
        return in_array((int)$cat->id, $allowedids);
    });

    $external_category_base_url = block_exaport_get_external_category_url($externaccess_category, $externaccess_category->userid);

    foreach ($categories as $category) {
        $category->url = $external_category_base_url . '&categoryid=' . $category->id;
        $category->icon = block_exaport_get_category_icon($category, $canonicalaccess);
    }

    // Built from the already-restricted set, so it only ever contains shared categories.
    $categoriesbyparent = \block_exaport\category_helper::build_by_parent($categories);

    if (!isset($categories[$categoryid])) {
        // categoryid is either outside the shared subtree or unknown; both must fail closed.
        print_error('category_not_found', 'block_exaport');
    }

    $currentcategory = $categories[$categoryid];

    if ($layout == 'flat') {
        // Flat mode for external viewers: list every item in the shared subtree (and nothing outside it).
        // The shared root is used as the display context; navigation chrome is hidden in flat mode.
        $currentcategory = $categories[$externaccess_category->id];
        $parentcategory = null;
        $subcategories = [];
        $items = \block_exaport\category_helper::load_flat_items(
            $externaccess_category->userid,
            $categories,
            $sqlsort,
            $allowedids,
            true
        );
        $views = \block_exaport\view_helper::load_flat_views(
            $externaccess_category->userid,
            $categories,
            $parsedsort[0],
            $parsedsort[1],
            $allowedids
        );
    } else {
        $layout = 'folder';

        // Subcategories are already restricted to the shared subtree via $categories above.
        $subcategories = !empty($categoriesbyparent[$currentcategory->id]) ? $categoriesbyparent[$currentcategory->id] : [];

        if ($currentcategory->id != $externaccess_category->id && isset($categories[$currentcategory->pid])) {
            $parentcategory = $categories[$currentcategory->pid];
        } else if ($currentcategory->id != $externaccess_category->id) {
            // Go back to shared root.
            $parentcategory = $categories[$externaccess_category->id];
        } else {
            $parentcategory = null;
        }

        $items = \block_exaport\category_helper::load_owner_category_items(
            $externaccess_category->userid,
            $currentcategory->id,
            $sqlsort
        );
        $views = \block_exaport\view_helper::load_owner_category_views(
            $externaccess_category->userid,
            $currentcategory->id,
            $categories,
            $parsedsort[0],
            $parsedsort[1]
        );
    }

} else {
    // Read all categories.
    $categories = block_exaport_get_all_categories_for_user($USER->id);

    foreach ($categories as $category) {
        $category->url = $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $courseid . '&categoryid=' . $category->id;
        $category->icon = block_exaport_get_category_icon($category);
    }

    // Build a tree according to parent.
    $categoriesbyparent = \block_exaport\category_helper::build_by_parent($categories);

    // The main root category.
    $rootcategory = block_exaport_get_root_category();
    $categories[0] = $rootcategory;

    if (isset($categories[$categoryid])) {
        $currentcategory = $categories[$categoryid];
    } else {
        $currentcategory = $rootcategory;
    }

    // What's the parent category?.
    if ($currentcategory->id && isset($categories[$currentcategory->pid])) {
        $parentcategory = $categories[$currentcategory->pid];
    } else {
        $parentcategory = null;
    }

    $subcategories = !empty($categoriesbyparent[$currentcategory->id]) ? $categoriesbyparent[$currentcategory->id] : [];

    if ($layout == 'flat') {
        // Flat mode always lists the user's items globally and only applies optional category filters.
        $currentcategory = $rootcategory;
        $parentcategory = null;
        $subcategories = [];
        // Use the user's category IDs so shared items (e.g. teacher-placed) are included,
        // matching the folder mode behavior where $withShared=true shows items from any user.
        // TODO: A "show shared files" toggle (admin setting or UI checkbox) could be added here
        // to let users/admins control whether shared items appear in flat mode. If disabled,
        // pass null instead of category IDs to revert to own-items-only behavior.
        // Filter out the root category (id=0) which is a virtual placeholder, not a real DB category.
        $usercategoryids = array_filter(array_keys($categories), fn($id) => $id > 0);
        if ($show_otherusers) {
            $items = \block_exaport\category_helper::load_flat_items($USER->id, $categories, $sqlsort, $usercategoryids ?: null);
            $items += block_exaport_get_items_by_category_and_user($USER->id, 0, $sqlsort); // add my uncategorized (root) items
        } else {
            $items = \block_exaport\category_helper::load_flat_items($USER->id, $categories, $sqlsort, null);
        }
        // Load views for mine/flat mode.
        $views = \block_exaport\view_helper::load_flat_views($USER->id, $categories, $parsedsort[0], $parsedsort[1]);
    } else {
        // Folder mode keeps legacy category navigation behavior.
        $items = block_exaport_get_items_by_category_and_user($USER->id, $currentcategory->id, $sqlsort, $show_otherusers ? true : false);
        // Load views for mine/folder mode (filtered to current category).
        $views = \block_exaport\view_helper::load_owner_category_views($USER->id, $currentcategory->id, $categories, $parsedsort[0], $parsedsort[1]);
    }
}

$isexternalreadonlymode = ($type === 'extern_category') && !empty($canonicalaccess);
// $views is populated for types: 'mine', 'shared', 'sharedstudent', and 'extern_category'.
if (!isset($views)) {
    $views = [];
}
if ($isexternalreadonlymode) {
    foreach ($items as $item) {
        // Read-only external item links must keep the category access token (not portfolio/id/...).
        $item->extern_item_url = $CFG->wwwroot . '/blocks/exaport/shared_item.php?access=category/' . $canonicalaccess . '&itemid=' . $item->id;
        $item->thumbnail_access = 'category/' . $canonicalaccess;
    }
    foreach ($views as $view) {
        // Read-only external view links: use the category hash access token so the ACL gate can resolve it.
        $view->extern_view_access = 'category/' . $canonicalaccess;
        $view->extern_view_url = $CFG->wwwroot . '/blocks/exaport/shared_view.php?access=' .
            $view->extern_view_access . '&viewid=' . $view->id;
    }
}

// Build canonical URL with only navigation-defining params.
if (($type === 'extern_category') && $externaccess_category) {
    $pageparams = ['access' => $access];
    if ($categoryid != $externaccess_category->id) {
        $pageparams['categoryid'] = $categoryid;
    }
    $PAGE->set_url(new moodle_url('/blocks/exaport/view_items.php', $pageparams));
    $PAGE->set_context(context_system::instance());

    $PAGE->requires->css('/blocks/exaport/css/shared_view.css');
    $PAGE->set_title(get_string('externaccess', 'block_exaport'));
    // set_heading() does not auto-escape, so escape the user-controlled name to prevent XSS.
    $PAGE->set_heading(get_string('externaccess', 'block_exaport') . ' ' . s(fullname($owner)));
} else {
    $pageparams = ['courseid' => $courseid];
    if ($categoryid) {
        $pageparams['categoryid'] = $categoryid;
    }
    if ($type && $type != 'mine') {
        $pageparams['type'] = $type;
    }
    if ($userid) {
        $pageparams['userid'] = $userid;
    }
    $PAGE->set_url(new moodle_url('/blocks/exaport/view_items.php', $pageparams));
    // $PAGE->set_context(context_system::instance());
}

// External category pages bypass plugin navigation, but still need card styles and icon helpers.
block_exaport_init_js_css();
block_exaport_add_iconpack();

$ownportfolio = $type === 'mine';
if (($type === 'extern_category') && $externaccess_category) {
    echo $OUTPUT->header();
    echo block_exaport_wrapperdivstart();
} else {
    $header = $type === 'shared' || $type === 'sharedstudent' ? $sharedcategoryoverview : 'myportfolio';
    block_exaport_print_header($studentsinsharedwithme ? 'shared_with_me' : $header);

    if (!$ownportfolio) {
        $pref = block_exaport_course_has_desp() ? 'desp_' : '';
        $infobox = text_to_html(get_string($pref . 'explaining', 'block_exaport'));
        $infobox .= '<a href="#more_artefacts_info" data-toggle="showmore">' . get_string('moreinfolink', 'block_exaport') . '</a>';
        $infobox .= '<div id="more_artefacts_info" style="display: none;">' . get_string('explainingmoredata', 'block_exaport') . '</div>';
        echo '<div class="box generalbox">' . $OUTPUT->box($infobox, 'center') . '</div>';
    }
}

echo '<div class="excomdos_cont layout_' . block_exaport_used_layout() . ' excomdos_cont-type-' . $type . '">';
if ($type === 'sharedstudent') {
    echo html_writer::div(html_writer::link($studentsoverviewurl, get_string('show_mystudents', 'block_exaport')), 'mb-2');
}
if ($ownportfolio && $layout === 'folder') {
    echo '<div class="exaport-folder-filter exaport-portfolio-filters pb-3 border-bottom">';
    // Row 1: search + sort + entry-type filter + category dropdown + create button
    // (same order as the flat-mode filter bar).
    echo '<div class="exaport-portfolio-filter-row">';
    echo block_exaport_render_search_and_sort_controls($flatsort, allowtypesort: true, fluid: true);
    echo block_exaport_render_entrytype_control($entrytype, fluid: true);
    echo '<div class="exaport-filter-category">';
    echo '<label class="sr-only visually-hidden" for="exaport-category-select-folder">' . get_string('category') . '</label>';
    echo '<select id="exaport-category-select-folder" class="custom-select form-select" onchange="document.location.href=\''
        . $PAGE->url->out(false) . '&categoryid=\'+encodeURIComponent(this.value);">';
    echo '<option value="">';
    echo $rootcategory->name;
    if ($rootcategory->item_cnt) {
        echo ' (' . $rootcategory->item_cnt . ' ' . block_exaport_get_string($rootcategory->item_cnt == 1 ? 'item' : 'items') . ')';
    }
    echo '</option>';
    block_exaport_print_category_select($categoriesbyparent, $currentcategory->id);
    echo '</select>';
    echo '</div>';
    // Enhance the plain select into the same searchable dropdown widget used in flat mode
    // (block_exaport/category_select), but as single-select navigation: picking an option
    // reloads the page onto that category instead of adding a filter chip.
    $PAGE->requires->js_call_amd('block_exaport/folder_category_select', 'init', [
        get_string('searchcategory', 'block_exaport'),
        $PAGE->url->out(false),
    ]);
    // Create button (pushed to right).
    echo '<div class="exaport-portfolio-create">';
    block_exaport_print_create_button($courseid, $categoryid, $type);
    echo '</div>';
    echo '</div>';
    block_exaport_print_portfolio_filter_options((bool)$show_otherusers);
    echo '</div>';
    block_exaport_require_filter_js();
} else if (($type == 'shared' || $type == 'sharedstudent') && $layout == 'folder') {
    echo '<div class="exaport-flat-filter mb-3">';
    echo '<div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">';
    echo block_exaport_render_search_and_sort_controls($flatsort, allowtypesort: true);
    echo block_exaport_render_entrytype_control($entrytype);

    if ($type == 'shared') {
        $allowedcategoriesbyparent = [];
        foreach ($categories as $cat) {
            $pid = (int)$cat->pid;
            // A shared Category with no visible parent appears at the top level.
            $pid = isset($categories[$pid]) ? $pid : 0;
            $allowedcategoriesbyparent[$pid][] = $cat;
        }

        echo '<div style="min-width: 200px; max-width: 350px;">';
        echo '<select id="exaport-category-select-folder" onchange="document.location.href=\''
            . $PAGE->url->out(false) . '&categoryid=\'+encodeURIComponent(this.value);">';
        block_exaport_print_category_select($allowedcategoriesbyparent, $currentcategory->id);
        echo '</select>';
        echo '</div>';

        $PAGE->requires->js_call_amd('block_exaport/folder_category_select', 'init', [
            get_string('searchcategory', 'block_exaport'),
            $PAGE->url->out(false),
        ]);
    }

    if ($type == 'shared') {
        echo '<div class="ms-auto">';
        block_exaport_print_create_button($courseid, $categoryid, $type);
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    block_exaport_require_filter_js();
} else if (($type == 'mine' || $type == 'shared' || $type == 'sharedstudent') && $layout == 'flat') {
    // Self-made filter bar: search input + category dropdown + sort dropdown in one row, chips below.
    if (($type == 'shared' || $type == 'sharedstudent') && $selecteduser) {
        echo '<div class="excomdos_cat">';
        echo block_exaport_fontawesome_icon('circle-user', 'solid', 1)
            . get_string('shared_categories_of', 'block_exaport', s($selecteduser->name));
        echo '</div>';
    }

    $filtercategories = [];
    foreach ($categories as $category) {
        if ((int)$category->id === 0) {
            continue;
        }
        $filtercategories[(int)$category->id] = \block_exaport\category_helper::full_path_name($category->id, $categories);
    }

    echo $ownportfolio ? '<div class="exaport-flat-filter exaport-portfolio-filters pb-3 border-bottom">'
        : '<div class="exaport-flat-filter mb-3">';
    // Row 1: search + sort dropdown + entry-type filter + category dropdown + create button.
    echo $ownportfolio ? '<div class="exaport-portfolio-filter-row">'
        : '<div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">';
    // Search input + sort dropdown (shared helper, no duplication).
    echo block_exaport_render_search_and_sort_controls(
        $flatsort,
        allowcategorysort: true,
        allowtypesort: true,
        fluid: $ownportfolio
    );
    if (in_array($type, ['mine', 'shared'], true)) {
        echo block_exaport_render_entrytype_control($entrytype, fluid: $ownportfolio);
    }
    // Category filter dropdown (simple select; chip multiselect handled by JS).
    echo $ownportfolio ? '<div class="exaport-filter-category">' : '<div style="min-width: 200px; max-width: 350px;">';
    echo '<label class="sr-only" for="exaport-category-select">' . get_string('category', 'block_exaport') . '</label>';
    $selectclass = $ownportfolio ? 'custom-select form-select' : 'form-control custom-select';
    echo '<select id="exaport-category-select" class="' . $selectclass . '">';
    echo '<option value="">' . get_string('category', 'block_exaport') . '</option>';
    if ($type === 'mine') {
        echo '<option value="uncategorized">' . s(get_string('filter_no_category', 'block_exaport')) . '</option>';
    }
    // Category sorting uses the picker labels, so apply the same Moodle text filters as the badges.
    foreach ($filtercategories as $catid => $catname) {
        $label = html_entity_decode(strip_tags(format_string($catname)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        echo '<option value="' . $catid . '">' . s($label) . '</option>';
    }
    echo '</select>';
    echo '</div>';
    $editfilterstate = '';
    if ($ownportfolio && !$wstoken) {
        $editfilterstate = 'category_edit_' . $USER->id . '_' . $COURSE->id;
        if ($filtercategories) {
            $editcategorylabel = get_string('edit_category', 'block_exaport');
            echo html_writer::tag('button', s($editcategorylabel) . '…', [
                'id' => 'exaport-edit-category',
                'type' => 'button',
                'class' => 'btn btn-outline-secondary',
                'disabled' => 'disabled',
            ]);
            $editurl = new moodle_url('/blocks/exaport/category.php', [
                'courseid' => $COURSE->id,
                'action' => 'edit',
                'back' => 'flat',
            ]);
            $PAGE->requires->js_call_amd('block_exaport/edit_category_picker', 'init', [
                $editurl->out(false), $editcategorylabel, $editfilterstate,
            ]);
        }
    }
    // Create button (pushed to right).
    echo $ownportfolio ? '<div class="exaport-portfolio-create">' : '<div class="ms-auto">';
    block_exaport_print_create_button($courseid, $categoryid, $type);
    echo '</div>';
    echo '</div>';
    // Row 2: "show items from other users" checkbox.
    // Only rendered for 'mine': the shared/sharedstudent loaders do not consult this flag,
    // and toggling it while viewing another user's portfolio would silently reconfigure the
    // current user's own portfolio without any visible effect.
    if ($ownportfolio) {
        block_exaport_print_portfolio_filter_options((bool)$show_otherusers, (bool)$show_subcategories);
    } else {
        // Row 3: "show items from subcategories" checkbox.
        echo '<div class="mt-2 d-flex flex-wrap align-items-center" style="gap: 0.5rem;">';
        echo '<label style="font-weight:normal; margin:0;"><input type="checkbox" id="exaport-subcategories-checkbox"'
            . ($show_subcategories ? ' checked="checked"' : '') . '> ';
        echo get_string('show_items_from_subcategories', 'block_exaport');
        echo '</label>';
        echo '</div>';
    }
    $chipspacing = $ownportfolio ? 'exaport-portfolio-filter-chips' : 'mt-2';
    echo '<div id="exaport-filter-chips" class="' . $chipspacing . ' d-flex flex-wrap align-items-center" style="gap: 0.4rem;"></div>';
    echo '</div>';

    // Build category children map for JS (parent_id => [child_id, ...]).
    $categorychildrenmap = [];
    foreach ($categories as $cat) {
        if ((int)$cat->id === 0) {
            continue;
        }
        $pid = (int)$cat->pid;
        if ($type === 'shared' && !isset($categories[$pid])) {
            $pid = 0;
        }
        if (!isset($categorychildrenmap[$pid])) {
            $categorychildrenmap[$pid] = [];
        }
        $categorychildrenmap[$pid][] = (int)$cat->id;
    }

    // Load AMD module for filtering.
    $resumefilterstate = optional_param('categoryedit', false, PARAM_BOOL) ? $editfilterstate : '';
    block_exaport_require_filter_js($categorychildrenmap, $categoryid, $resumefilterstate);
} else if (($type === 'extern_category') && $layout == 'flat') {
    // External flat filter bar: search + category dropdown + sort + subcategory filtering.
    // $categories is already restricted to the shared subtree, so every option here is a shared
    // category only. No "other users" or create controls: the external view is single-owner/read-only.
    $filtercategories = [];
    foreach ($categories as $category) {
        $filtercategories[(int)$category->id] = \block_exaport\category_helper::full_path_name($category->id, $categories);
    }

    echo '<div class="exaport-flat-filter mb-3">';
    // Row 1: search + sort + entry-type filter + category dropdown.
    echo '<div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">';
    echo block_exaport_render_search_and_sort_controls($flatsort, allowcategorysort: true, allowtypesort: true);
    echo block_exaport_render_entrytype_control($entrytype);
    echo '<div style="min-width: 200px; max-width: 350px;">';
    echo '<label class="sr-only" for="exaport-category-select">' . get_string('category', 'block_exaport') . '</label>';
    echo '<select id="exaport-category-select" class="form-control custom-select">';
    echo '<option value="">' . get_string('category', 'block_exaport') . '</option>';
    foreach ($filtercategories as $catid => $catname) {
        $label = html_entity_decode(strip_tags(format_string($catname)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        echo '<option value="' . $catid . '">' . s($label) . '</option>';
    }
    echo '</select>';
    echo '</div>';
    echo '</div>';
    // Row 2: "show items from subcategories" checkbox.
    echo '<div class="mt-2 d-flex flex-wrap align-items-center" style="gap: 0.5rem;">';
    echo '<label style="font-weight:normal; margin:0;"><input type="checkbox" id="exaport-subcategories-checkbox"' . ($show_subcategories ? ' checked="checked"' : '') . '> ';
    echo get_string('show_items_from_subcategories', 'block_exaport');
    echo '</label>';
    echo '</div>';
    echo '<div id="exaport-filter-chips" class="mt-2 d-flex flex-wrap align-items-center" style="gap: 0.4rem;"></div>';
    echo '</div>';
    $categorychildrenmap = [];
    foreach ($categories as $cat) {
        $pid = (int)$cat->pid;
        if (!isset($categorychildrenmap[$pid])) {
            $categorychildrenmap[$pid] = [];
        }
        $categorychildrenmap[$pid][] = (int)$cat->id;
    }

    block_exaport_require_filter_js($categorychildrenmap);
}

if ($type === 'extern_category') {
    echo '<h2>' . format_string($currentcategory->name) . '</h2>';
}

$showpdfexport = !$wstoken && in_array($type, ['mine', 'shared'], true)
    && get_config('block_exaport', 'allow_portfolio_pdf_export')
    && has_capability('block/exaport:export', $context);
if ($allowlayoutchanges || $type === 'mine' || $showpdfexport) {
    $toolbaralignment = $allowlayoutchanges ? 'justify-content-between' : 'justify-content-end';
    $displayclass = $ownportfolio ? 'exaport-portfolio-display my-3' : 'excomdos_additem';
    $displaylayout = ($useBootstrapLayout || $ownportfolio || $showpdfexport)
        ? ' d-flex align-items-center flex-wrap ' . $toolbaralignment : '';
    echo '<div class="' . $displayclass . $displaylayout . '">';

    if ($allowlayoutchanges) {
        $flaturlparams = ['layout' => 'flat', 'folderlayout' => $folderlayout];
        if ($externaccess_category) {
            // Flat mode starts at the root of the shared subtree.
            $flaturlparams['categoryid'] = $externaccess_category->id;
        }
        echo '<div class="btn-group exaport-layout-toggle" role="group" aria-label="Layout">';
        echo '<a href="' . $PAGE->url->out(true, ['layout' => 'folder', 'folderlayout' => $folderlayout]) . '" class="btn btn-sm ' . ($layout == 'folder' ? 'btn-primary' : 'btn-outline-secondary') . '">'
            . block_exaport_fontawesome_icon('folder-open', 'regular', 1)
            . ' ' . get_string('layout_mode_folder', 'block_exaport') . '</a>';
        echo '<a href="' . $PAGE->url->out(true, $flaturlparams) . '" class="btn btn-sm ' . ($layout == 'flat' ? 'btn-primary' : 'btn-outline-secondary') . '">'
            . block_exaport_fontawesome_icon('table-cells', 'solid', 1)
            . ' ' . get_string('layout_mode_flat', 'block_exaport') . '</a>';
        echo '</div>';
    }

    echo $ownportfolio ? '<div class="exaport-portfolio-display-actions d-flex flex-wrap align-items-center">'
        : '<div class="d-flex align-items-center" style="gap: 0.5rem;">';
    if ($allowlayoutchanges) {
        echo '<div class="btn-group exaport-view-toggle" role="group" aria-label="View">';
        echo '<a href="' . $PAGE->url->out(true, ['folderlayout' => 'tiles']) . '" class="btn btn-sm exaport-view-toggle-action ' . ($folderlayout == 'tiles' ? 'btn-primary' : 'btn-outline-secondary') . '" data-folderlayout="tiles">'
            . block_exaport_fontawesome_icon('table-cells-large', 'solid', 1)
            . ' ' . block_exaport_get_string("tiles") . '</a>';
        echo '<a href="' . $PAGE->url->out(true, ['folderlayout' => 'details']) . '" class="btn btn-sm exaport-view-toggle-action ' . ($folderlayout == 'details' ? 'btn-primary' : 'btn-outline-secondary') . '" data-folderlayout="details">'
            . block_exaport_fontawesome_icon('list', 'solid', 1)
            . ' ' . block_exaport_get_string("details") . '</a>';
        echo '</div>';
    }
    if ($type == 'mine') {
        echo '<a target="_blank" href="' . $CFG->wwwroot . '/blocks/exaport/view_items_print.php?courseid=' . $courseid . '" class="btn btn-sm btn-outline-secondary">'
            . block_exaport_fontawesome_icon('print', 'solid', 1)
            . ' ' . get_string("printerfriendly", "group") . '</a>';
    }
    if ($showpdfexport) {
        $pdftitle = get_string('export_portfolio_pdfs', 'block_exaport');
        echo html_writer::tag('button', block_exaport_fontawesome_icon('file-pdf', 'regular', 1) . ' ' . s($pdftitle) . '…', [
            'type' => 'button',
            'class' => 'btn btn-sm btn-outline-secondary',
            'data-action' => 'exaport-export-pdfs',
            'aria-haspopup' => 'dialog',
            'disabled' => 'disabled',
        ]);
        $PAGE->requires->js_call_amd('block_exaport/portfolio_pdf_export', 'init', [$pdftitle, [
            'courseid' => (int)$COURSE->id,
            'type' => $type,
            'userid' => $type === 'shared' ? (int)$selecteduser->id : 0,
            'categoryid' => $type === 'shared' ? $categoryid : (int)$currentcategory->id,
            'layout' => $layout,
            'showotherusers' => (bool)$show_otherusers,
        ]]);
    }
    echo '</div>';
    echo '</div>';
}

if ($type === 'extern_category' && $layout == 'folder') {
    echo '<div class="exaport-flat-filter mb-3 d-flex flex-wrap align-items-center" style="gap: 0.5rem;">';
    echo block_exaport_render_entrytype_control($entrytype);
    echo '</div>';
    block_exaport_require_filter_js();
}

$PAGE->requires->js_call_amd('block_exaport/view_items_state', 'init', [$folderlayout, $layout]);
// Boost initializes static tooltips; sharing targets survive Font Awesome's SVG conversion.

if ($layout == 'folder' && !($type === 'extern_category')) {
    echo '<div class="excomdos_cat">';
    echo block_exaport_get_string('current_category') . ': ';

    $currentcategoryPathItemButtons = '';

    /*echo '<b>';
    if (($type == 'shared' || $type == 'sharedstudent') && $selecteduser) {
        echo $selecteduser->name.' / ';
    }
    echo $currentcategory->name;
    echo '</b> ';*/

    if ($type == 'mine' && $currentcategory->id > 0) {
        if (@$currentcategory->internshare && (count(exaport_get_category_shared_users($currentcategory->id)) > 0 ||
                count(exaport_get_category_shared_groups($currentcategory->id)) > 0 || $currentcategory->shareall == 1)
        ) {
            $currentcategoryPathItemButtons .= block_exaport_fontawesome_icon('share-nodes', 'solid', 1);
            //        $currentcategoryPathItemButtons .= ' <img src="pix/noteitshared.gif" alt="file" title="shared to other users">';
        }
        $currentcategoryPathItemButtons .= ' <a href="' . $CFG->wwwroot . '/blocks/exaport/category.php?courseid=' . $courseid . '&id=' . $currentcategory->id .
            '&action=edit&back=same">'
            . block_exaport_fontawesome_icon('pen-to-square', 'regular', 1)
            //            .'<img src="pix/edit.png" alt="'.get_string("edit").'" />'
            . '</a>';
        $currentcategoryPathItemButtons .= ' <a href="' . $CFG->wwwroot . '/blocks/exaport/category.php?courseid=' . $courseid . '&id=' . $currentcategory->id .
            '&action=delete&back=same">'
            . block_exaport_fontawesome_icon('trash-can', 'regular', 1, [], [], [], '', [], [], [], ['exaport-remove-icon'])
            //            .'<img src="pix/del.png" alt="'.get_string("delete").'"/>'
            . '</a>';

        // Show path only for "my" category. Shared category will not show it, because we need to hide inner Path of the user's structure
        echo '<span class="excomdos_cat_path">' . block_exaport_category_path($currentcategory, $courseid, $currentcategoryPathItemButtons) . '</span>';
    } else if ($type == 'shared' && $selecteduser && $categoryid) {
        echo '<span class="excomdos_cat_path">' . block_exaport_shared_category_path($currentcategory, $categories, $selecteduser) . '</span>';
        // When category selected, allow copy.
        /*
        $url = $PAGE->url->out(true, ['action'=>'copy']);
        echo '<button onclick="document.location.href=\'shared_categories.php?courseid='.$courseid.'&action=copy&categoryid='.$categoryid.'\'">'.block_exaport_get_string('copycategory').'</button>';
        */
    } else if ($type == 'mine') {
        // mine, but ROOT
        echo '<span class="excomdos_cat_path">' . block_exaport_category_path(null, $courseid, $currentcategoryPathItemButtons) . '</span>';
    }
    echo '</div>';
}

// Legacy Tiles also show the owner when opening a received Category.
if ($type === 'mine' || ($type === 'shared' && !$useBootstrapLayout && (int)$currentcategory->id !== -1)) {
    block_exaport_add_page_owner_icons($items, (int)$USER->id);
}

echo '<div class="exaport-view-section exaport-view-details' . ($folderlayout == 'details' ? ' is-active' : '') . '" data-exaport-view="details"' . ($folderlayout == 'details' ? '' : ' style="display:none;"') . '>';
$table = new html_table();
$useManualTable = ($layout == 'flat');
$table->head = array();

$table->head['name'] = '<a href="#" class="exaport-sort-heading" data-sort-field="name">'
    . get_string('title', 'block_exaport') . ' <span class="exaport-sort-arrow"></span></a>';

$table->head['type'] = '<a href="#" class="exaport-sort-heading" data-sort-field="type">'
    . get_string("type", "block_exaport") . ' <span class="exaport-sort-arrow"></span></a>';

if ($useManualTable) {
    $table->head['categories'] = '<a href="#" class="exaport-sort-heading" data-sort-field="category">'
        . get_string('categories', 'block_exaport') . ' <span class="exaport-sort-arrow"></span></a>';
}

$table->head['date'] = '<a href="#" class="exaport-sort-heading" data-sort-field="date">'
    . get_string('share_filter_updated', 'block_exaport') . ' <span class="exaport-sort-arrow"></span></a>';

$table->head['icons'] = '';

$table->data = array();
$itemind = -1;

if ($parentcategory) {
    // If isn't parent category, show link to go to parent category.
    $itemind++;
    $table->data[$itemind] = array();
    $table->data[$itemind]['name'] = '<a href="' . s($parentcategory->url) . '">' . format_string($parentcategory->name) . '</a>';
    $table->data[$itemind]['type'] = block_exaport_render_details_type($type, 'category', parent: true);
    $table->data[$itemind][] = null;
    $table->data[$itemind][] = null;
}

foreach ($subcategories as $category) {
    // Checking for shared items. If userid is null - show users, if userid > 0 - need to show items from user.
    $itemind++;
    $table->data[$itemind] = array();
    $table->data[$itemind]['name'] = '<a href="' . s($category->url) . '">' . format_string($category->name) . '</a>';
    $table->data[$itemind]['type'] = block_exaport_render_details_type($type, 'category');

    $table->data[$itemind][] = null;

    if ($type == 'mine' && $category->id > 0) {
        $table->data[$itemind]['icons'] = '<span class="excomdos_listicons">';
        $share = \block_exaport\category_helper::build_share_info($category);
        $table->data[$itemind]['icons'] .= block_exaport_render_share_icon($share);
        if (@$category->structure_share) {
            $table->data[$itemind]['icons'] .= ' <img src="pix/sharedfolder.png" title="shared to other users as a structure">';
        }

        $categoryurl = $CFG->wwwroot . '/blocks/exaport/category.php?courseid=' . $courseid . '&id=' . $category->id;
        $table->data[$itemind]['icons'] .= ' ' . block_exaport_render_portfolio_details_action($categoryurl . '&action=edit', 'edit')
            . ' ' . block_exaport_render_portfolio_details_action($categoryurl . '&action=delete', 'delete') . '</span>';
    } else { // Category with shared items.
        $table->data[$itemind]['icons'] = '';
    }
}

// For flat mode and folder mode, we'll collect item row data separately to render with data attributes.
$flatItemRows = [];
$folderItemRows = [];

$itemscnt = count($items);
foreach ($items as $item) {
    $url = !empty($item->extern_item_url)
        ? $item->extern_item_url
        : $CFG->wwwroot . '/blocks/exaport/shared_item.php?courseid=' . $courseid . '&access=portfolio/id/' . $item->userid . '&itemid=' . $item->id;

    $itemind++;

    $rowdata = array();

    $rowdata['type'] = block_exaport_render_details_type($type, 'item');

    $rowdata['name'] = "<a href=\"" . s($url) . "\">" . format_string($item->name) . "</a>";
    if ($type === 'mine') {
        $rowdata['name'] = ($item->pageownericon ?? '') . $rowdata['name'];
    }
    if ($item->intro) {
        $intro = file_rewrite_pluginfile_urls($item->intro, 'pluginfile.php', context_user::instance($item->userid)->id,
            'block_exaport', 'item_content', 'portfolio/id/' . $item->userid . '/itemid/' . $item->id);

        $shortintro = substr(trim(strip_tags($intro)), 0, 20);
        if (preg_match_all('#(?:<iframe[^>]*)(?:(?:/>)|(?:>.*?</iframe>))#i', $intro, $matches)) {
            $shortintro = $matches[0][0];
        }

        if (!$intro) {
            $tempvar = 1; // For code checker.
            // No intro.
        } else if ($shortintro == $intro) {
            // Very short one.
            $rowdata['name'] .= '<div class="exaport-details-preview">' . format_text($intro, FORMAT_HTML) . '</div>';
        } else {
            // Display show/hide buttons.
            $rowdata['name'] .= '<div><div id="short-preview-' . $itemind . '"><div>' . $shortintro . '...</div>
                        <a href="javascript:long_preview_show(' . $itemind . ')">[' . get_string('more') . '...]</a>
                        </div>
                        <div id="long-preview-' . $itemind . '" style="display: none;"><div>' . $intro . '</div>
                        <a href="javascript:long_preview_hide(' . $itemind . ')">[' . strtolower(get_string('hide')) . '...]</a>
                        </div>';
        }
    }

    $rowdata['date'] = userdate($item->timemodified);

    $icons = '';

    if (!$isexternalreadonlymode) {
        // Link to export to my portfolio.
        if ($currentcategory->id == -1) {
            $rowdata['icons'] = '<a href="' . $CFG->wwwroot . '/blocks/exaport/item.php?courseid=' . $courseid .
                '&id=' . $item->id . '&sesskey=' . sesskey() . '&action=copytoself' . '">' .
                '<img src="pix/import.png" title="' . get_string('make_it_yours', "block_exaport") . '"></a>';
            if ($useManualTable) {
                $flatItemRows[] = ['data' => $rowdata, 'item' => $item];
            } else {
                $table->data[$itemind] = $rowdata;
            }
            continue;
        };

        if (isset($item->comments) && $item->comments > 0) {
            $icons .= '<span class="excomdos_listcomments">
                                <a href="' . $url . '" >
                            ' . $item->comments . '<img src="pix/comments.png" alt="file">
                                </a>
                            </span>';
        }

        $icons .= block_exaport_get_item_comp_icon($item);

        if ($type === 'mine') {
            $share = \block_exaport\item_helper::build_share_info($item);
            $icons .= block_exaport_render_share_icon($share);
            if ((int)$item->userid === (int)$USER->id) {
                $itemurl = $CFG->wwwroot . '/blocks/exaport/item.php?courseid=' . $courseid . '&id=' . $item->id;
                $editurl = $itemurl . '&action=edit' . ($categoryid > 0 ? '&categoryid=' . $categoryid : '');
                $icons .= ' ' . block_exaport_render_portfolio_details_action($editurl, 'edit');
                if (block_exaport_item_is_editable($item->id)) {
                    $icons .= ' ' . block_exaport_render_portfolio_details_action(
                        $itemurl . '&action=delete&categoryid=' . $categoryid, 'delete'
                    );
                } else {
                    $icons .= '<img src="pix/deleteview.png" alt="' . get_string('delete') . '">';
                }
            }
        }
    }

    $icons = '<span class="excomdos_listicons">' . $icons . '</span>';

    $rowdata['icons'] = $icons;

    if ($useManualTable) {
        $flatItemRows[] = ['data' => $rowdata, 'item' => $item];
    } else {
        $folderItemRows[] = ['data' => $rowdata, 'item' => $item];
    }
}


foreach ($flatItemRows as $flatRow) {
    $row = new html_table_row([
        $flatRow['data']['name'] ?? '',
        $flatRow['data']['type'] ?? '',
        block_exaport_render_item_category_badges($flatRow['item']),
        $flatRow['data']['date'] ?? '',
        $flatRow['data']['icons'] ?? '',
    ]);
    $row->attributes['class'] = 'exaport-flat-item';
    $row->attributes['data-entry-type'] = 'item';
    $row->attributes['data-page-id'] = (int)$flatRow['item']->id;
    $row->attributes['data-item-name'] = core_text::strtolower(block_exaport_get_title_text($flatRow['item']->name));
    $row->attributes['data-item-type'] = 'item';
    $row->attributes['data-item-date'] = (int)$flatRow['item']->timemodified;
    $row->attributes['data-category-ids'] = implode(',', array_map(function($cat) {
        return (int)$cat->id;
    }, $flatRow['item']->flatcategories ?? []));
    $table->data[] = $row;
}
if (in_array($type, ['mine', 'shared', 'sharedstudent', 'extern_category'], true)) {
    foreach ($views as $view) {
        $table->data[] = block_exaport_render_view_table_row($view, $courseid, $type, $useManualTable);
    }
}

foreach ($folderItemRows as $folderRow) {
    $row = new html_table_row([
        $folderRow['data']['name'] ?? '',
        $folderRow['data']['type'] ?? '',
        $folderRow['data']['date'] ?? '',
        $folderRow['data']['icons'] ?? '',
    ]);
    $row->attributes['class'] = 'exaport-flat-item';
    $row->attributes['data-entry-type'] = 'item';
    $row->attributes['data-page-id'] = (int)$folderRow['item']->id;
    $row->attributes['data-item-name'] = core_text::strtolower(block_exaport_get_title_text($folderRow['item']->name));
    $row->attributes['data-item-type'] = 'item';
    $row->attributes['data-item-date'] = (int)$folderRow['item']->timemodified;
    $table->data[] = $row;
}
$table->attributes['class'] = 'generaltable table table-striped table-hover';
echo html_writer::table($table);
echo '</div>';

echo '<div class="exaport-view-section exaport-view-tiles' . ($folderlayout == 'tiles' ? ' is-active' : '') . '" data-exaport-view="tiles"' . ($folderlayout == 'tiles' ? '' : ' style="display:none;"') . '>';
echo '<div class="excomdos_tiletable layout-' . $layout . ' ' . ($useBootstrapLayout ? 'row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5' : '') . '">';
echo '<script type="text/javascript" src="javascript/wz_tooltip.js"></script>';

if ($layout == 'folder') {
    // Show a link to parent category only for folder mode navigation.
    if ($parentcategory) {
        $parentlinkcategory = $currentcategory;
        echo block_exaport_category_list_item($parentlinkcategory, $courseid, $type, $currentcategory, $parentcategory);
    }

    foreach ($subcategories as $category) {
        echo block_exaport_category_list_item($category, $courseid, $type, $currentcategory, null);
    }
}

foreach ($items as $item) {
    echo block_exaport_artefact_list_item($item, $courseid, $type, $categoryid, $currentcategory, ($layout == 'folder'));
}

// Render view cards alongside item cards for mine/shared/sharedstudent/extern_category types.
if (in_array($type, ['mine', 'shared', 'sharedstudent', 'extern_category'], true)) {
    foreach ($views as $view) {
        echo block_exaport_view_list_item($view, $courseid, $type, $categoryid, ($layout == 'folder'));
    }
}

echo '</div>';
echo '</div>';

echo '<div style="clear: both;">&nbsp;</div>';
if ($ownportfolio) {
    $summary = html_writer::tag('summary', get_string('aboutmyportfolio', 'block_exaport'), ['class' => 'small']);
    $help = text_to_html(block_exaport_get_string('explaining')) . get_string('explainingmoredata', 'block_exaport');
    $explanation = html_writer::div($help, 'mt-2', ['id' => 'exaport-portfolio-help-text']);
    echo html_writer::tag('details', $summary . $explanation, [
        'class' => 'exaport-portfolio-help mb-3',
        'id' => 'exaport-portfolio-help',
    ]);
}
echo "</div>";
echo block_exaport_wrapperdivend();

echo $OUTPUT->footer();

/**
 * Print the extra filters for the viewer's own portfolio.
 *
 * @param bool $showotherusers Whether to include items from other users.
 * @param bool|null $showsubcategories Whether to include subcategories, or null in folder mode.
 */
function block_exaport_print_portfolio_filter_options(bool $showotherusers, ?bool $showsubcategories = null): void {
    global $OUTPUT;

    echo '<div class="exaport-portfolio-filter-options small mt-3">';
    echo '<div class="d-inline-flex align-items-baseline"><div class="form-check">';
    echo '<input type="checkbox" class="form-check-input" id="exaport-show-otherusers-checkbox"'
        . ($showotherusers ? ' checked' : '') . '>';
    echo '<label class="form-check-label" for="exaport-show-otherusers-checkbox">'
        . get_string('show_items_from_other_users', 'block_exaport') . '</label></div>';
    echo $OUTPUT->help_icon('show_items_from_other_users', 'block_exaport');
    echo '</div>';
    if ($showsubcategories !== null) {
        echo '<div class="form-check">';
        echo '<input type="checkbox" class="form-check-input" id="exaport-subcategories-checkbox"'
            . ($showsubcategories ? ' checked' : '') . '>';
        echo '<label class="form-check-label" for="exaport-subcategories-checkbox">'
            . get_string('show_items_from_subcategories', 'block_exaport') . '</label></div>';
    }
    echo '</div>';
}

function block_exaport_get_item_comp_icon($item) {
    global $DB;

    if (!block_exaport_check_competence_interaction()) {
        return;
    }

    $comps = block_exaport_get_active_comps_for_item($item);

    if (!$comps) {
        return;
    }

    // If item is assoziated with competences display them.
    // Titles are user/import supplied text, not trusted HTML. They end up inside the inline
    // onmouseover="Tip('...')" attribute below, whose value wz_tooltip.js later assigns directly to
    // .innerHTML, so each title must be escaped for both of those layers (see
    // block_exaport_escape_for_inline_tooltip() docblock for why a single escape pass is not enough).
    $competences = "";
    foreach ($comps["descriptors"] as $comp) {
        $competences .= block_exaport_escape_for_inline_tooltip($comp->title) . '<br>';
    }
    foreach ($comps["topics"] as $comp) {
        $competences .= block_exaport_escape_for_inline_tooltip($comp->title) . '<br>';
    }
    $competences = str_replace("\r", "", $competences);
    $competences = str_replace("\n", "", $competences);
    $competences = trim($competences);

    if (!$competences) {
        return;
    }

    return '<a class="artefact-button" onmouseover="Tip(\'' . $competences . '\')" onmouseout="UnTip()">'
        . block_exaport_fontawesome_icon('list', 'solid', 1)
        //        .'<img src="pix/comp.png" alt="'.'competences'.'" />'
        . '</a>';
}

/**
 * Prints the unified "Create" dropdown button (artefact + category + view).
 */
function block_exaport_print_create_button($courseid, $categoryid, $type) {
    global $CFG, $PAGE;
    $cattype = '';
    if ($type == 'shared') {
        $cattype = '&cattype=shared';
    }
    $createartefacturl = $CFG->wwwroot . '/blocks/exaport/item.php?action=add&courseid=' . $courseid . '&categoryid=' . $categoryid . $cattype . '&type=mixed';
    $createcategoryurl = $CFG->wwwroot . '/blocks/exaport/category.php?action=add&courseid=' . $courseid . '&pid=' . $categoryid;
    $createviewurl = $CFG->wwwroot . '/blocks/exaport/views_mod.php?action=add&courseid=' . $courseid;
    if ($categoryid) {
        $createviewurl .= '&categoryid=' . $categoryid;
    }

    $allowupload = get_config('block_exaport', 'allow_page_creation_from_file');
    $createlabel = get_string('create');
    $createhelp = get_string('portfolio_create_tour_open_menu', 'block_exaport', s('+ ' . $createlabel));
    echo '<div style="position: relative; display: inline-block;">';
    echo html_writer::tag('button', block_exaport_fontawesome_icon('plus', 'solid', 1) . ' ' . s($createlabel), [
        'type' => 'button',
        'id' => 'exaport-create-button',
        'class' => 'btn btn-primary dropdown-toggle',
        'data-toggle' => 'dropdown',
        'data-bs-toggle' => 'dropdown',
        'aria-expanded' => 'false',
        'data-tour-help' => $createhelp,
    ]);
    // Use the same icon symbols as the corresponding entries in the details/table view.
    $itemiconprops = block_exaport_entry_icon_type_options('item');
    $categoryiconprops = block_exaport_entry_icon_type_options('category');
    $viewiconprops = block_exaport_entry_icon_type_options('view');
    echo '<div id="exaport-create-menu" class="dropdown-menu dropdown-menu-right dropdown-menu-end">';
    echo html_writer::link($createartefacturl,
        block_exaport_fontawesome_icon($itemiconprops['iconName'], $itemiconprops['iconStyle'], 1) . ' '
        . s(get_string('viewitem', 'block_exaport')), [
            'class' => 'dropdown-item',
            'data-tour-description' => get_string('portfolio_create_tour_page', 'block_exaport'),
        ]);
    if ($allowupload) {
        $uploadlabel = get_string('upload_a_file', 'block_exaport');
        echo html_writer::tag('button', block_exaport_fontawesome_icon('upload', 'solid', 1) . ' ' . s($uploadlabel), [
            'type' => 'button',
            'class' => 'dropdown-item',
            'data-action' => 'exaport-create-page-from-file',
            'data-tour-description' => get_string('portfolio_create_tour_upload', 'block_exaport'),
        ]);
        $PAGE->requires->js_call_amd('block_exaport/create_page_from_file', 'init', [
            [
                'courseid' => (int)$courseid,
                'categoryid' => (int)$categoryid,
                'cattype' => $type === 'shared' ? 'shared' : '',
            ],
            $uploadlabel,
            get_string('continue'),
        ]);
    }
    if ($type == 'mine') {
        echo html_writer::link($createcategoryurl,
            block_exaport_fontawesome_icon($categoryiconprops['iconName'], $categoryiconprops['iconStyle'], 1) . ' '
            . s(get_string('category', 'block_exaport')), [
                'class' => 'dropdown-item',
                'data-tour-description' => get_string('portfolio_create_tour_category', 'block_exaport'),
            ]);
        if ($CFG->block_exaport_enable_views) {
            echo html_writer::link($createviewurl,
                block_exaport_fontawesome_icon($viewiconprops['iconName'], $viewiconprops['iconStyle'], 1) . ' '
                . s(get_string('add_view_entry', 'block_exaport')), [
                    'class' => 'dropdown-item',
                    'data-tour-description' => get_string('portfolio_create_tour_collection', 'block_exaport'),
                ]);
        }
    }
    echo '</div>';
    echo '</div>';
}


/**
 * Recursively prints <option> elements for the folder-mode category select, indented by depth.
 * The select is progressively enhanced client-side (see block_exaport/folder_category_select),
 * so this only needs to provide the plain option data.
 *
 * @param array $categoriesbyparent Map of parent category id to array of child category objects.
 * @param int $currentcategoryid Currently selected category id.
 * @param int $pid Parent category id to start from.
 * @param int $level Current recursion depth (used for indentation).
 */
function block_exaport_print_category_select($categoriesbyparent, $currentcategoryid, $pid = 0, $level = 0) {
    if (!isset($categoriesbyparent[$pid])) {
        return;
    }

    foreach ($categoriesbyparent[$pid] as $category) {
        echo '<option value="' . $category->id . '"' . ($currentcategoryid == $category->id ? ' selected="selected"' : '') . '>';
        if ($level) {
            echo str_repeat('&nbsp;', 4 * $level) . ' &rarr;&nbsp; ';
        }
        echo s($category->name);
        if ($category->item_cnt) {
            echo ' (' . $category->item_cnt . ' ' . block_exaport_get_string($category->item_cnt == 1 ? 'item' : 'items') . ')';
        }
        echo '</option>';
        block_exaport_print_category_select($categoriesbyparent, $currentcategoryid,
            $category->id, $level + 1);
    }
}

/**
 * Renders the type cell for a details row.
 *
 * @param string $type Portfolio access type.
 * @param string $entrytype Entry kind: category, item or view.
 * @param bool $parent Whether this row navigates to the parent category.
 * @return string
 */
function block_exaport_render_details_type(string $type, string $entrytype, bool $parent = false): string {
    $icon = block_exaport_entry_icon_type_options($entrytype);
    if ($type !== 'mine') {
        $class = $entrytype === 'category' ? 'exaport-items-category-middle' : 'exaport-items-type-icon';
        return block_exaport_fontawesome_icon(
            $icon['iconName'], $icon['iconStyle'], 2, [], [], [], $parent ? 'up' : '', [], [], [], [$class]
        );
    }

    $label = $parent ? 'parentcategory' : $entrytype;
    $typeicon = $parent ? block_exaport_fontawesome_icon('arrow-up', 'solid', 1)
        : block_exaport_fontawesome_icon($icon['iconName'], $icon['iconStyle'], 1);
    return html_writer::span(
        html_writer::span($typeicon, 'exaport-details-type-icon', ['aria-hidden' => 'true'])
        . s(get_string($label, 'block_exaport')),
        'exaport-details-type'
    );
}

/**
 * Renders an Edit or Delete link for My Portfolio details.
 *
 * @param string $url Link destination.
 * @param string $action Action name: edit or delete.
 * @return string
 */
function block_exaport_render_portfolio_details_action(string $url, string $action): string {
    $delete = $action === 'delete';
    $label = get_string($action);
    return html_writer::link($url, block_exaport_fontawesome_icon($delete ? 'trash-can' : 'pen-to-square', 'regular', 1), [
        'class' => 'exaport-details-action' . ($delete ? ' text-danger' : ''),
        'aria-label' => $label,
        'title' => $label,
    ]);
}

/**
 * Renders a single view (collection) row for the details table.
 *
 * Returns an html_table_row with data-* attributes for JS filter/sort.
 *
 * @param stdClass $view View record decorated by view_helper.
 * @param int $courseid Course id.
 * @param string $type Access type ('mine', 'shared', 'extern_category', …).
 * @param bool $showcategories Whether to render the Categories cell in flat mode.
 * @return html_table_row
 */
function block_exaport_render_view_table_row(\stdClass $view, int $courseid, string $type,
    bool $showcategories): \html_table_row {
    global $CFG;
    $viewurl = !empty($view->extern_view_url) ? $view->extern_view_url
        : $CFG->wwwroot . '/blocks/exaport/shared_view.php?courseid=' . $courseid
        . '&access=id/' . $view->userid . '-' . $view->id;
    $share = $view->shareinfo ?? new \block_exaport\share_info();
    $isshared = $share->is_shared();
    $sharedicon = block_exaport_render_share_icon($share);

    $namecell = '<a href="' . s($viewurl) . '">' . format_string($view->name) . '</a>';
    if ($view->description) {
        $namecell .= '<div class="exaport-details-preview">' .
            \block_exaport\view_helper::format_description($view, $view->extern_view_access ?? '') . '</div>';
    }
    $iconscell = '<span class="excomdos_listicons">' . $sharedicon;
    if ($type === 'mine') {
        $editurl = $CFG->wwwroot . '/blocks/exaport/views_mod.php?courseid=' . $courseid
            . '&id=' . $view->id . '&sesskey=' . sesskey() . '&action=edit';
        $deleteurl = $CFG->wwwroot . '/blocks/exaport/views_mod.php?courseid=' . $courseid
            . '&id=' . $view->id . '&sesskey=' . sesskey() . '&action=delete&confirm=1';
        $iconscell .= ' ' . block_exaport_render_portfolio_details_action($editurl, 'edit')
            . ' ' . block_exaport_render_portfolio_details_action($deleteurl, 'delete');
    }
    $iconscell .= '</span>';

    $typecell = block_exaport_render_details_type($type, 'view');
    $datecell = userdate($view->timemodified);

    $cells = [$namecell, $typecell];
    if ($showcategories) {
        $cells[] = block_exaport_render_item_category_badges($view);
    }
    $cells[] = $datecell;
    $cells[] = $iconscell;
    $row = new html_table_row($cells);
    $row->attributes['class'] = 'exaport-flat-item';
    $row->attributes['data-entry-type'] = 'view';
    // html_writer::table() escapes all attribute values via html_writer::attributes(),
    // so we do NOT call s() here — that would double-encode the values.
    $row->attributes['data-item-name'] = core_text::strtolower(block_exaport_get_title_text($view->name));
    $row->attributes['data-item-type'] = 'view';
    $row->attributes['data-item-date'] = (int)$view->timemodified;
    $viewcatids = array_map('intval', array_column($view->flatcategories ?? [], 'id'));
    if ($viewcatids) {
        $row->attributes['data-category-ids'] = implode(',', $viewcatids);
    }
    return $row;
}

function block_exaport_get_item_project_icon($item) {
    global $DB, $OUTPUT;

    $hasprojectdata = @$item->project_description || @$item->project_process || @$item->project_result;

    if (!$hasprojectdata) {
        return '';
    }

    $projectinfo = [];
    if (@$item->project_description) {
        $projectinfo[] = '<strong>' . get_string('project_description', 'block_exaport') . ':</strong>';
        $content = $item->project_description;
        $content = file_rewrite_pluginfile_urls($content, 'pluginfile.php', context_user::instance($item->userid)->id,
            'block_exaport', 'item_content_project_description', 'portfolio/id/' . $item->userid . '/itemid/' . $item->id);
        $projectinfo[] = $content;
    }
    if (@$item->project_process) {
        $projectinfo[] = '<strong>' . get_string('project_process', 'block_exaport') . ':</strong>';
        $content = $item->project_process;
        $content = file_rewrite_pluginfile_urls($content, 'pluginfile.php', context_user::instance($item->userid)->id,
            'block_exaport', 'item_content_project_process', 'portfolio/id/' . $item->userid . '/itemid/' . $item->id);
        $projectinfo[] = $content;
    }
    if (@$item->project_result) {
        $projectinfo[] = '<strong>' . get_string('project_result', 'block_exaport') . ':</strong>';
        $content = $item->project_result;
        $content = file_rewrite_pluginfile_urls($content, 'pluginfile.php', context_user::instance($item->userid)->id,
            'block_exaport', 'item_content_project_result', 'portfolio/id/' . $item->userid . '/itemid/' . $item->id);
        $projectinfo[] = $content;
    }

    $projectcontent = implode('<br>', $projectinfo);

    $projectcontent = str_replace("\r", "", $projectcontent);
    $projectcontent = str_replace("\n", "", $projectcontent);
    $projectcontent = str_replace("\"", "&quot;", $projectcontent);
    $projectcontent = str_replace("'", "&prime;", $projectcontent);
    $projectcontent = trim($projectcontent);

    if (!$projectcontent) {
        return '';
    }

    return '<a class="artefact-button" onmouseover="Tip(\'' . $projectcontent . '\')" onmouseout="UnTip()">'
        . block_exaport_fontawesome_icon('rectangle-list', 'regular', 1, [], [], [], '', [], [], [], [])
        //        .'<img src="pix/project.png" width="16" alt="'.get_string('item.project_information', 'block_exaport').'" />'
        . '</a>';
}

function block_exaport_category_path($category, $courseid = 1, $currentcategoryPathItemButtons = '') {
    global $DB, $CFG;
    $pathItem = function($id, $title, $courseid, $selected = false, $currentcategoryPathItemButtons = '') use ($CFG) {
        return '<span class="cat_path_item ' . ($selected ? 'active' : '') . '">'
            . '<a href="' . $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $courseid . ($id ? '&categoryid=' . $id : '') . '">'
            . block_exaport_fontawesome_icon('folder', 'regular', 1, [], ['color' => '#7a7a7a']) . '&nbsp;'
            . $title
            . '</a>' . ($selected ? $currentcategoryPathItemButtons : '') . '</span>';
    };
    $path = [];
    if ($category !== null) {
        $currentId = $category->id;

        while ($currentId != NULL) {
            $item = $DB->get_record('block_exaportcate', array('id' => $currentId));
            if (!$item) {
                break;
            }
            array_unshift($path, $pathItem($item->id, $item->name, $courseid, (bool)($category->id == $item->id), $currentcategoryPathItemButtons));
            $currentId = $item->pid;
        }
    }
    // Add root.
    array_unshift($path, $pathItem('', 'Root', $courseid));

    $resultPath = implode('<span class="cat_path_delimeter">/</span>', $path);
    return $resultPath;
}

/**
 * Builds a breadcrumb path for shared-category folder mode.
 * Walks up through authorized Categories and stops when a parent is absent or repeats.
 * Renders: [user icon] username / [folder icon] ancestor / ... / [folder icon] current (active).
 *
 * @param stdClass $currentcategory
 * @param array $categories The owner's authorized Categories (id => stdClass), with ->url set.
 * @param stdClass $selecteduser Sharing user, with ->categories (directly shared ids) and ->name.
 * @return string HTML breadcrumb matching the classes used by block_exaport_category_path().
 */
function block_exaport_shared_category_path($currentcategory, $categories, $selecteduser) {
    // Walk up from current category, collecting allowed ancestors.
    $chain = [];
    $current = $currentcategory;
    while ($current && !isset($chain[$current->id])) {
        $chain[$current->id] = $current;
        $current = $categories[(int)$current->pid] ?? null;
    }
    $chain = array_reverse($chain);

    // Start with the sharing user's name (non-link) as top-level "root".
    $path = [];
    $path[] = '<span class="cat_path_item">'
        . block_exaport_fontawesome_icon('circle-user', 'solid', 1)
        . '&nbsp;' . s($selecteduser->name)
        . '</span>';

    foreach ($chain as $cat) {
        $isactive = ((int)$cat->id === (int)$currentcategory->id);
        $path[] = '<span class="cat_path_item ' . ($isactive ? 'active' : '') . '">'
            . '<a href="' . s($cat->url) . '">'
            . block_exaport_fontawesome_icon('folder', 'regular', 1, [], ['color' => '#7a7a7a'])
            . '&nbsp;' . format_string($cat->name)
            . '</a>'
            . '</span>';
    }

    return implode('<span class="cat_path_delimeter">/</span>', $path);
}

function block_exaport_category_template_tile($category, $courseid, $type, $currentcategory, $parentcategory = null) {
    global $CFG, $USER, $DB;
    $categoryContent = '';

    // Resolve the display name early for data attributes.
    $tileName = $parentcategory ? $parentcategory->name : $category->name;
    $pinnedAttr = $parentcategory ? ' data-pinned="true"' : '';
    // Build the CSS class incrementally (same logic as before, just with the new classes added).
    $tileClasses = 'excomdos_tile exaport-folder-category';
    if ($parentcategory || ($parentcategory === null) && ($type == 'shared' || $type == 'sharedstudent')) {
        $tileClasses .= ' excomdos_tile_fixed';
    }
    // When showing the "go up" tile, use the parent category's ID so that
    // dropping an item onto this tile moves it into the parent category.
    $tileTargetId = $parentcategory ? $parentcategory->id : $category->id;
    $tileClasses .= ' excomdos_tile_category id-' . $tileTargetId;
    $categoryContent .= '<div class="' . $tileClasses . '"'
        . $pinnedAttr . ' data-item-name="' . s(core_text::strtolower(block_exaport_get_title_text($tileName))) . '">
        <div class="excomdos_tilehead">
                <span class="excomdos_tileinfo">';
    if ($parentcategory) {
        $categoryContent .= block_exaport_get_string('category_up');
    } elseif ($currentcategory->id == -1) {
        $categoryContent .= block_exaport_get_string('user');
    } else {
        $categoryContent .= block_exaport_get_string('category');
    }
    $categoryContent .= '</span>';
    // edit buttons
    if (!$parentcategory) {
        $categoryContent .= '<span class="excomdos_tileedit">';

        if ($category->id == -1) {
            $tempvar = 1; // For code checker.
        } else if ($type == 'shared' || $type == 'sharedstudent') {
            $categoryContent .= block_exaport_fontawesome_icon('share-nodes', 'solid', 1);
            //                        echo '<img src="pix/noteitshared.gif" alt="file" title="shared to other users">';
        } else {
            // Type == mine.
            $share = \block_exaport\category_helper::build_share_info($category);
            $categoryContent .= block_exaport_render_share_icon($share);
            if (@$category->structure_share) {
                $categoryContent .= ' <img src="pix/sharedfolder.png" title="shared to other users as a structure">';
            };
            $categoryContent .= '<a href="' . $CFG->wwwroot . '/blocks/exaport/category.php?courseid=' . $courseid . '&id=' . $category->id . '&action=edit' . '">'
                . block_exaport_fontawesome_icon('pen-to-square', 'regular', 1)
                //                            .'<img src="pix/edit.png" alt="file"></a>'
                . '<a href="' . $CFG->wwwroot . '/blocks/exaport/category.php?courseid=' . $courseid . '&id=' . $category->id . '&action=delete' . '">'
                . block_exaport_fontawesome_icon('trash-can', 'regular', 1, [], [], [], '', [], [], [], ['exaport-remove-icon'])
                //                            .'<img src="pix/del.png" alt="file">'
                . '</a>
        ';
        }
        $categoryContent .= '</span>';
    }
    $categoryContent .= '</div>';
    // category thumbnail
    if ($parentcategory) {
        $categoryThumbUrl = $parentcategory->url;
        $categoryName = $parentcategory->name;
        $categoryIcon = block_exaport_fontawesome_icon('folder-open', 'regular', '6', [], [], [], 'up', [], [], [], ['exaport-items-category-big']);
    } else {
        $categoryThumbUrl = $category->url;
        $categoryName = $category->name;
        if ($category->icon) {
            // Legacy tiles use the uploaded image directly, including old merged-icon categories.
            $categoryIcon = html_writer::empty_tag('img', ['src' => $category->icon, 'alt' => '']);
        } else {
            $categoryIcon = block_exaport_fontawesome_icon('folder-open', 'regular', '6', [], [], [], '', [], [], [], ['exaport-items-category-big']);
        }
    }
    $categoryContent .= '<div class="excomdos_tileimage">';
    $categoryContent .= '<a href="' . s($categoryThumbUrl) . '">';
    $categoryContent .= $categoryIcon;
    $categoryContent .= '</a>
        </div>
        <div class="exomdos_tiletitle">
            <a href="' . s($categoryThumbUrl) . '">' . format_string($categoryName) . '</a>
        </div>
    </div>';

    return $categoryContent;
}

function block_exaport_artefact_template_tile($item, $courseid, $type, $categoryid, $currentcategory) {
    global $CFG, $USER;
    $itemContent = '';
    $ownericon = $item->pageownericon ?? '';
    $itemcatids = [];
    if (!empty($item->flatcategories) && is_array($item->flatcategories)) {
        foreach ($item->flatcategories as $cat) {
            $itemcatids[] = (int)$cat->id;
        }
    }

    $url = !empty($item->extern_item_url) ? $item->extern_item_url
        : $CFG->wwwroot . '/blocks/exaport/shared_item.php?courseid=' . $courseid . '&access=portfolio/id/' . $item->userid . '&itemid=' . $item->id;
    $itemContent .= '
        <div class="excomdos_tile excomdos_tile_item exaport-flat-item id-' . $item->id . '" data-entry-type="item"'
        . ' data-page-id="' . (int)$item->id . '"'
        . ' data-item-name="' . s(core_text::strtolower(block_exaport_get_title_text($item->name))) . '"'
        . ' data-item-type="item" data-category-ids="' . s(implode(',', $itemcatids))
        . '" data-item-date="' . (int)$item->timemodified . '">
            <div class="excomdos_tilehead">
                    <span class="excomdos_tileinfo">';
    $iconTypeProps = block_exaport_entry_icon_type_options('item');
    $itemContent .= '<span class="excomdos_tileinfo_type">'
        . block_exaport_fontawesome_icon($iconTypeProps['iconName'], $iconTypeProps['iconStyle'], 1, ['artefact_icon'])
        . '<span class="type_title">'
        . s(get_string('item', 'block_exaport'))
        . '</span></span>';
    $itemContent .= '
        <br><span class="excomdos_tileinfo_time">' . userdate($item->timemodified) . '</span>
                </span>
            <span class="excomdos_tileedit">';

    if ($currentcategory->id == -1) {
        // Link to export to portfolio.
        $itemContent .= ' <a href="' . $CFG->wwwroot . '/blocks/exaport/item.php?courseid=' . $courseid . '&id=' . $item->id . '&sesskey=' .
            sesskey() . '&action=copytoself' . '"><img src="pix/import.png" title="' .
            get_string('make_it_yours', "block_exaport") . '"></a>';
    } else {
        if ($item->comments > 0) {
            $itemContent .= ' <span class="excomdos_listcomments">' . $item->comments
                . block_exaport_fontawesome_icon('comment', 'regular', 1, [], [], [], '', [], [], [], [])
                //                                    .'<img src="pix/comments.png" alt="file">'
                . '</span>';
        }
        $itemContent .= block_exaport_get_item_project_icon($item);
        $itemContent .= block_exaport_get_item_comp_icon($item);

        if (in_array($type, ['mine', 'shared'])) {
            if ($type == 'mine') {
                $share = \block_exaport\item_helper::build_share_info($item);
                $itemContent .= block_exaport_render_share_icon($share);
            }
            $cattype = '';
            if ($type == 'shared') {
                $cattype = '&cattype=shared';
            }
            if ($item->userid == $USER->id) { // only for self!
                $editcontext = $type === 'mine' && $categoryid > 0 ? '&categoryid=' . $categoryid : $cattype;
                $itemContent .= '<a href="' . $CFG->wwwroot . '/blocks/exaport/item.php?courseid=' . $courseid . '&id=' . $item->id .
                    '&action=edit' . $editcontext . '">'
                    . block_exaport_fontawesome_icon('pen-to-square', 'regular', 1)
                    //                                    .'<img src="pix/edit.png" alt="file">'
                    . '</a>';
            }
            if (($type == 'mine' && $allowedit = block_exaport_item_is_editable($item->id)) // strange condition. If exacomp is not used - always allowed!
                || $item->userid == $USER->id) {
                if ($item->userid == $USER->id) {
                    $itemContent .= '<a href="' . $CFG->wwwroot . '/blocks/exaport/item.php?courseid=' . $courseid . '&id=' . $item->id .
                        '&action=delete&categoryid=' . $categoryid . $cattype . '" class="item_delete_icon">'
                        . block_exaport_fontawesome_icon('trash-can', 'regular', 1, [], [], [], '', [], [], [], ['exaport-remove-icon'])
                        //                                        .'<img src="pix/del.png" alt="file">'
                        . '</a>';
                }
            } else if (!$allowedit = block_exaport_item_is_editable($item->id)) {
                $itemContent .= '<img src="pix/deleteview.png" alt="file">';
            }
            if ($type === 'shared') {
                $itemContent .= $ownericon;
            }
        }
    }
    $itemContent .= '
                </span>
        </div>
        <div class="excomdos_tileimage">
            <a href="' . $url . '"><img alt="' . s($item->name) . '" title="' . s($item->name) . '"
                                    src="' . $CFG->wwwroot . '/blocks/exaport/item_thumb.php?item_id=' . $item->id . '"/></a>
        </div>
        <div class="exomdos_tiletitle">
            ' . ($type === 'mine' ? $ownericon : '') . '<a href="' . $url . '">' . format_string($item->name) . '</a>
            ' . block_exaport_render_item_category_badges($item) . '
        </div>
    </div>';

    return $itemContent;
}

/**
 * Different templates of category list. Depends on exaport settings
 */
function block_exaport_category_list_item($category, $courseid, $type, $currentcategory, $parentcategory = null) {
    global $PAGE;
    $template = block_exaport_used_layout();
    switch ($template) {
        case 'moodle_bootstrap':
            return $PAGE->get_renderer('block_exaport')->render(
                new \block_exaport\output\category_card(
                    $category, $courseid, $type, $currentcategory, $parentcategory, false
                )
            );
            break;
        case 'exaport_bootstrap': // may we do not need this at all?
            return '<div>TODO: !!!!!! ' . $template . ' category !!!!!!!</div>';
            break;
        case 'clean_old':
            return block_exaport_category_template_tile($category, $courseid, $type, $currentcategory, $parentcategory);
            break;
    }
    return 'something wrong!! (code: 1716992027125)';

}

/**
 * Different templates of artefact list. Depends on exaport settings
 */
function block_exaport_artefact_list_item($item, $courseid, $type, $categoryid, $currentcategory, $foldermode = false) {
    global $PAGE;
    $template = block_exaport_used_layout();
    switch ($template) {
        case 'moodle_bootstrap':
            if ($foldermode) {
                return $PAGE->get_renderer('block_exaport')->render(
                    new \block_exaport\output\item_card(
                        $item, $courseid, $type, $categoryid, $currentcategory, false, false
                    )
                );
            } else {
                return $PAGE->get_renderer('block_exaport')->render(
                    new \block_exaport\output\item_card(
                        $item, $courseid, $type, $categoryid, $currentcategory, true, false
                    )
                );
            }
            break;
        case 'exaport_bootstrap': // may we do not need this at all?
            return '<div>TODO: !!!!!! ' . $template . ' !!!!!!!</div>';
            break;
        case 'clean_old':
            return block_exaport_artefact_template_tile($item, $courseid, $type, $categoryid, $currentcategory);
            break;
    }
    return 'something wrong!! (code: 1716990501476)';

}

/**
 * Render a view (collection) card. Dispatches to the right template based on the active layout.
 *
 * @param \stdClass $view The view record decorated by view_helper.
 * @param int $courseid The course id.
 * @param string $type Access type ('mine').
 * @param int $categoryid The current category id.
 * @param bool $foldermode Whether in folder (no category badges) or flat mode (with badges).
 * @return string               Rendered HTML.
 */
function block_exaport_view_list_item(\stdClass $view, int $courseid, string $type, int $categoryid = 0,
    bool $foldermode = false): string {
    global $CFG, $PAGE;
    $template = block_exaport_used_layout();
    if ($template === 'moodle_bootstrap') {
        return $PAGE->get_renderer('block_exaport')->render(
            new \block_exaport\output\view_card($view, $courseid, $type, $categoryid, !$foldermode, false)
        );
    }
    // Fallback for non-bootstrap layouts: simple link.
    $url = $CFG->wwwroot . '/blocks/exaport/shared_view.php?courseid=' . $courseid
        . '&access=id/' . $view->userid . '-' . $view->id;
    $viewcatids = [];
    if (!empty($view->flatcategories) && is_array($view->flatcategories)) {
        foreach ($view->flatcategories as $cat) {
            $viewcatids[] = (int)$cat->id;
        }
    }
    return '<div class="excomdos_tile excomdos_tile_item exaport-flat-item" data-entry-type="view" data-item-name="'
        . s(core_text::strtolower(block_exaport_get_title_text($view->name))) . '" data-item-type="view"'
        . ' data-category-ids="' . s(implode(',', $viewcatids)) . '" data-item-date="'
        . (int)$view->timemodified . '"><a href="' . s($url) . '">'
        . format_string($view->name) . '</a></div>';
}
