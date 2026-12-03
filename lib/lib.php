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

defined('MOODLE_INTERNAL') || die();

use block_exaport\globals as g;
use block_exaport\item_category_helper;
use core_privacy\local\request\transform;
use function block_exaport\common\print_error;

require_once($CFG->libdir . '/filelib.php');
require_once(__DIR__ . '/item_file_helpers.php');

if (block_exaport_check_competence_interaction()) {
    // TODO: don't use any of the exacomp functions, use \block_exacomp\api::method() instead!
    if (file_exists($CFG->dirroot . '/blocks/exacomp/lib/lib.php')) {
        require_once($CFG->dirroot . '/blocks/exacomp/lib/lib.php');
    } else {
        require_once($CFG->dirroot . '/blocks/exacomp/lib/div.php');
    }
}

require_once(__DIR__ . '/common.php');

// Category-copy functions in lib.exaport.php use the structured-content
// helpers, so load them before defining those workflows. This bootstrap is
// also used by standalone pages which do not include the plugin's root lib.php.
require_once(__DIR__ . '/item_content_helpers.php');
require_once(__DIR__ . '/lib.exaport.php');
require_once(__DIR__ . '/sharelib.php');

/**
 * Safely escapes a piece of untrusted text (e.g. a competence/descriptor title) for use as the
 * argument of the inline `onmouseover="Tip('...')"` handler used by javascript/wz_tooltip.js.
 *
 * That value passes through TWO separate HTML-entity-decoding steps before it is ever displayed:
 *  1. The browser decodes entities once when it parses the "onmouseover" HTML attribute itself,
 *     before the JS engine ever sees the Tip('...') call.
 *  2. wz_tooltip.js's Tip() function assigns the string it receives directly into `.innerHTML`,
 *     which is a second HTML-parsing/decoding step.
 *
 * A single htmlspecialchars() pass is therefore not enough: it gets fully undone by step 1, so a
 * title containing e.g. "<img onerror=...>" or a literal quote would reach Tip() completely
 * unescaped again and either break out of the single-quoted JS string (a quote) or be rendered as
 * real markup by the innerHTML assignment (angle brackets). Encoding twice means one layer of
 * entities survives step 1 (staying inert to the JS/HTML parser) and is only ever "used up" by the
 * final, harmless step 2, which renders the original characters back as plain visible text.
 *
 * @param string $text
 * @return string
 */
function block_exaport_escape_for_inline_tooltip($text) {
    return s(s((string)$text));
}

/*** FILE FUNCTIONS **********************************************************************/

/**
 * @param mixed $item
 * @param string $type
 * @param bool $onlyfirst
 * @return array
 */
function block_exaport_get_files($item, $type) {
    // If the user is still existing
    if (context_user::instance($item->userid, IGNORE_MISSING)) { // for deleted/miss users
        $fs = get_file_storage();
        $files = $fs->get_area_files(context_user::instance($item->userid)->id, 'block_exaport', $type, $item->id, null, false);
        return $files;
    }
    return array();
}

/**
 * @deprecated because could result in an array with the value false [ false ], when item_file is not set?!?
 */
function block_exaport_get_item_files($item) {
    global $CFG;

    if ($CFG->block_exaport_multiple_files_in_item) {
        return block_exaport_get_files($item, 'item_file'); // Multiple files
    }

    // only one file.. but in array, to make sure no bugs occur later in foreach-loops
    return [block_exaport_get_single_file($item, 'item_file')];
}

function block_exaport_get_item_files_array($item) {
    return block_exaport_get_files($item, 'item_file'); // Multiple files
}

/**
 * Returns structured files belonging to an item in deterministic display order.
 *
 * Blocks are ordered by sortorder and ID by the Phase 1 loader; files retain the
 * filepath, filename, and ID ordering of the corresponding file helper.
 *
 * @param \stdClass $item Item with id and userid.
 * @return \stored_file[]
 */
function block_exaport_get_item_structured_files($item): array {
    require_once(__DIR__ . '/item_content_helpers.php');

    if (empty($item->id) || empty($item->userid)) {
        return [];
    }

    $files = [];
    foreach (block_exaport_get_item_content_blocks((int)$item->id) as $block) {
        if (($block->type ?? '') !== 'file') {
            continue;
        }
        foreach (block_exaport_get_item_content_files((int)$item->userid, (int)$block->id) as $file) {
            $files[] = $file;
        }
    }
    return $files;
}

/**
 * Returns all deterministic thumbnail endpoint candidates for one source.
 *
 * Legacy item files remain available through their access-controlled
 * compatibility endpoint, but are not ordinary thumbnail content.
 *
 * @param \stdClass $item Item record.
 * @return \stored_file[]
 */
function block_exaport_get_item_thumbnail_candidates($item): array {
    return block_exaport_get_item_structured_files($item);
}


/**
 * Selects an indexed endpoint candidate, falling back to the first candidate.
 *
 * @param \stdClass $item Item record.
 * @param int $index Zero-based imindex value.
 * @return \stored_file|false
 */
function block_exaport_get_item_thumbnail_candidate($item, int $index) {
    $files = block_exaport_get_item_thumbnail_candidates($item);
    return $files[$index] ?? reset($files);
}

/**
 * Returns the preferred thumbnail source, including its parent-item identity.
 *
 * A structured stored_file has its content block ID as its File API itemid, not
 * the parent Exaport item ID. Keeping the item on this descriptor prevents URL
 * builders from confusing those two identifiers.
 *
 * @param \stdClass $item Item record.
 * @return \stdClass|false Descriptor with file, filearea, itemid, blockid, and ownerid.
 */
function block_exaport_get_item_thumbnail_source($item) {
    $iconfile = block_exaport_get_single_file($item, 'item_iconfile');
    if ($iconfile && $iconfile->is_valid_image()) {
        return (object)[
            'file' => $iconfile,
            'filearea' => 'item_iconfile',
            'itemid' => (int)$item->id,
            'blockid' => null,
            'ownerid' => (int)$item->userid,
        ];
    }

    $structuredfiles = block_exaport_get_item_structured_files($item);
    foreach ($structuredfiles as $file) {
        if ($file->is_valid_image()) {
            return (object)[
                'file' => $file,
                'filearea' => 'item_content_file',
                'itemid' => (int)$item->id,
                'blockid' => (int)$file->get_itemid(),
                'ownerid' => (int)$item->userid,
            ];
        }
    }

    return false;
}

/**
 * Returns the preferred thumbnail file for an item.
 *
 * Compatibility wrapper for callers expecting stored_file|false. Selection is
 * a custom icon followed by a structured image and is independent of type.
 *
 * @param \stdClass $item Item record.
 * @return \stored_file|false
 */
function block_exaport_get_item_thumbnail_file($item) {
    $source = block_exaport_get_item_thumbnail_source($item);
    return $source ? $source->file : false;
}

/**
 * Builds an access-controlled pluginfile URL for a selected thumbnail source.
 *
 * @param \stdClass $source Descriptor from block_exaport_get_item_thumbnail_source().
 * @param string $access Authorized Exaport access path.
 * @return string
 */
function block_exaport_get_item_thumbnail_source_url(\stdClass $source, string $access): string {
    global $CFG;

    $access = trim($access, '/');
    $parts = [$source->file->get_contextid(), 'block_exaport', $source->filearea];
    if ($access !== '') {
        $parts[] = $access;
    }
    $parts[] = 'itemid';
    $parts[] = (int)$source->itemid;
    if ($source->filearea === 'item_content_file') {
        return block_exaport_get_item_content_file_url(
            (int)$source->itemid,
            (int)$source->blockid,
            $source->file,
            $access
        );
    }
    $parts[] = $source->file->get_filename();

    return file_encode_url($CFG->wwwroot . '/pluginfile.php', '/' . implode('/', $parts), true);
}

/**
 * Backwards-compatible URL builder for legacy item files and custom icons.
 *
 * Structured files require the parent item because their stored itemid is the
 * block ID. New code should use block_exaport_get_item_thumbnail_source_url().
 *
 * @param \stored_file $file Stored file.
 * @param string $access Authorized Exaport access path.
 * @param \stdClass|null $item Parent item, required for structured files.
 * @return string
 */
function block_exaport_get_item_thumbnail_url(\stored_file $file, string $access, ?\stdClass $item = null): string {
    if ($file->get_filearea() === 'item_content_file') {
        if (!$item) {
            throw new coding_exception('Parent item is required for a structured thumbnail URL');
        }
        $source = (object)[
            'file' => $file,
            'filearea' => 'item_content_file',
            'itemid' => (int)$item->id,
            'blockid' => (int)$file->get_itemid(),
            'ownerid' => (int)$item->userid,
        ];
        return block_exaport_get_item_thumbnail_source_url($source, $access);
    }

    $source = (object)[
        'file' => $file,
        'filearea' => $file->get_filearea(),
        'itemid' => (int)$file->get_itemid(),
        'blockid' => null,
        'ownerid' => $item ? (int)$item->userid : 0,
    ];
    return block_exaport_get_item_thumbnail_source_url($source, $access);
}

/**
 * Returns thumbnail template context for an item card.
 *
 * @param \stdClass $item
 * @param string $access
 * @return array
 */
function block_exaport_get_item_thumbnail_context($item, string $access = ''): array {
    if (empty($item->userid)) {
        return ['hasthumbnail' => false, 'thumbnailurl' => '', 'thumbnailalt' => ''];
    }

    if ($access === '') {
        $access = 'portfolio/id/' . $item->userid;
    }

    $source = block_exaport_get_item_thumbnail_source($item);
    if (!$source) {
        return ['hasthumbnail' => false, 'thumbnailurl' => '', 'thumbnailalt' => ''];
    }

    return [
        'hasthumbnail' => true,
        'thumbnailurl' => block_exaport_get_item_thumbnail_source_url($source, $access),
        'thumbnailalt' => format_string($item->name ?? ''),
    ];
}

function block_exaport_get_single_file($item, $type) {
    $file = block_exaport_get_files($item, $type);

    return reset($file);
}

function block_exaport_get_item_single_file($item) {
    return block_exaport_get_single_file($item, 'item_file');
}

function block_exaport_get_category_icon($category, string $access = '') {
    // Apply the display setting to every layout without touching the stored image.
    if (!block_exaport_category_thumbnail_enabled()) {
        return null;
    }
    $fs = get_file_storage();

    $file = current($fs->get_area_files(context_user::instance($category->userid)->id, 'block_exaport', 'category_icon',
        $category->id, 'itemid', false));
    if ($file) {
        // File delivery validates the viewer's permission or the supplied external sharing token.
        $url = moodle_url::make_pluginfile_url($file->get_contextid(), 'block_exaport', 'category_icon',
            $file->get_itemid(), $file->get_filepath(), $file->get_filename());
        if ($access !== '') {
            $url->param('access', $access);
        }
        return $url->out(false);
    } else {
        return null;
    }
}

/**
 * @param $itemcomment
 * @return stored_file
 * @throws dml_exception
 */
function block_exaport_get_item_comment_file($commentid) {
    $fs = get_file_storage();

    // List all files, excluding directories!
    $areafiles = $fs->get_area_files(context_system::instance()->id, 'block_exaport', 'item_comment_file', $commentid, null, false);

    if (empty($areafiles)) {
        return null;
    } else {
        return reset($areafiles);
    }
}

/**
 * Resolve an attachment belonging to a visible comment on an authorised item.
 *
 * @param stdClass $item Already-authorised item, with sharing visibility when applicable.
 * @param int $commentid Comment whose attachment is requested.
 * @return stored_file|false Authorised attachment, or false when unavailable.
 */
function block_exaport_get_authorized_item_comment_file(stdClass $item, int $commentid) {
    global $DB;

    // Match the shared page, including legacy null/zero visibility values. Owner and
    // service-token downloads without sharing decoration retain their authorised access.
    if (property_exists($item, 'showComments') && !$item->showComments) {
        return false;
    }
    if (!$DB->record_exists('block_exaportitemcomm', ['id' => $commentid, 'itemid' => $item->id])) {
        return false;
    }
    return block_exaport_get_item_comment_file($commentid) ?: false;
}

/**
 * wrote own function, so eclipse knows which type the output renderer is
 *
 * @return block_exaport_renderer
 */
function block_exaport_get_renderer() {
    global $PAGE;

    return $PAGE->get_renderer('block_exaport');
}

function block_exaport_add_to_log($courseid, $module, $action, $url = '', $info = '', $cm = 0, $user = 0) {
    if (!function_exists('get_log_manager')) {
        // Old style.
        return add_to_log($courseid, $module, $action, $url = '', $info = '', $cm = 0, $user = 0);
    }

    // Hack for new style.

    // This is a nasty hack that allows us to put all the legacy stuff into legacy storage,
    // this way we may move all the legacy settings there too.
    $manager = get_log_manager();
    if (method_exists($manager, 'legacy_add_to_log')) {
        $manager->legacy_add_to_log($courseid, $module, $action, $url, $info, $cm, $user);
    }
}

/**
 * Delete only the legacy file attached to an item.
 *
 * This deliberately does not remove editor, icon, or structured-content files.
 * Compatibility-only deletion of residual legacy files. Active writers must not use this helper.
 *
 * @param stdClass $item Trusted item containing id and userid.
 * @return void
 */
function block_exaport_delete_legacy_item_file(stdClass $item): void {
    $fs = get_file_storage();
    $contextid = context_user::instance($item->userid)->id;
    $fs->delete_area_files($contextid, 'block_exaport', 'item_file', $item->id);
}

/**
 * Delete all item-level file areas (structured block files are separate).
 *
 * @param stdClass $item Trusted item containing id and userid.
 * @return void
 */
function block_exaport_delete_item_file_areas(stdClass $item): void {
    if (empty($item->id) || empty($item->userid)) {
        throw new invalid_parameter_exception('An item id and owner id are required');
    }
    $context = context_user::instance((int)$item->userid, MUST_EXIST);
    $fs = get_file_storage();
    $areas = [
        'item_file',
        'item_content',
        'item_iconfile',
        'item_content_project_description',
        'item_content_project_process',
        'item_content_project_result',
    ];
    foreach ($areas as $area) {
        $fs->delete_area_files($context->id, 'block_exaport', $area, $item->id);
    }
}

/**
 * Delete the File API area belonging to an item comment.
 *
 * Comment attachments are stored in the system context. The comment row is
 * deliberately left intact so callers can remove files for a recordset before
 * issuing a bounded bulk deletion of the rows.
 *
 * @param stdClass $comment Trusted comment containing an id.
 * @return void
 */
function block_exaport_delete_item_comment_files(stdClass $comment): void {
    if (empty($comment->id)) {
        throw new invalid_parameter_exception('A comment id is required');
    }
    get_file_storage()->delete_area_files(
        context_system::instance()->id,
        'block_exaport',
        'item_comment_file',
        (int)$comment->id
    );
}

/**
 * Permanently delete an Exaport item and all dependent data.
 *
 * Authorization is the caller's responsibility. The authoritative row is
 * reloaded and must still exist. A delegated transaction is used; when the
 * caller already owns a transaction Moodle nests this transaction safely.
 *
 * @param stdClass $item Trusted complete item record.
 * @return void
 */
function block_exaport_delete_item(stdClass $item): void {
    global $DB;

    if (empty($item->id) || empty($item->userid)) {
        throw new invalid_parameter_exception('An item id and owner id are required');
    }
    $item = $DB->get_record('block_exaportitem', ['id' => $item->id, 'userid' => $item->userid], '*', MUST_EXIST);
    // Resolve the owner context before changing any data. Retained contexts for deleted users remain addressable by instance id.
    context_user::instance((int)$item->userid, MUST_EXIST);
    $transaction = $DB->start_delegated_transaction();

    $comments = $DB->get_recordset('block_exaportitemcomm', ['itemid' => $item->id], '', 'id');
    foreach ($comments as $comment) {
        block_exaport_delete_item_comment_files($comment);
    }
    $comments->close();

    block_exaport_delete_item_content($item);
    block_exaport_delete_item_file_areas($item);
    $DB->delete_records('block_exaportitemcomm', ['itemid' => $item->id]);
    $DB->delete_records('block_exaportitemcate', ['itemid' => $item->id]);
    $DB->delete_records('block_exaportitemshar', ['itemid' => $item->id]);
    $DB->delete_records('block_exaportitemgroupshar', ['itemid' => $item->id]);
    $DB->delete_records('block_exaportviewblock', ['itemid' => $item->id]);

    if (class_exists('core_tag_tag')) {
        core_tag_tag::delete_instances('block_exaport', 'block_exaportitem', $item->id);
    }
    if (block_exaport_check_competence_interaction()) {
        $tables = [
            'BLOCK_EXACOMP_DB_COMPETENCE_ACTIVITY' => ['activityid' => $item->id, 'eportfolioitem' => 1],
            'BLOCK_EXACOMP_DB_COMPETENCE_USER_MM' => ['activityid' => $item->id, 'eportfolioitem' => 1],
            'BLOCK_EXACOMP_DB_ITEM_MM' => ['itemid' => $item->id],
        ];
        $dbman = $DB->get_manager();
        foreach ($tables as $constant => $conditions) {
            if (defined($constant) && $dbman->table_exists(constant($constant))) {
                $DB->delete_records(constant($constant), $conditions);
            }
        }
    }

    $DB->delete_records('block_exaportitem', ['id' => $item->id]);
    $transaction->allow_commit();
}

/**
 * Legacy compatibility wrapper. This now has narrow legacy-file semantics.
 *
 * @deprecated Use block_exaport_delete_legacy_item_file() or block_exaport_delete_item().
 * @param stdClass $item Item record.
 * @return void
 */
function block_exaport_file_remove($item) {
    block_exaport_delete_legacy_item_file($item);
}

/*** GENERAL FUNCTIONS **********************************************************************/

function block_exaport_require_login($courseid) {
    global $CFG;

    require_login($courseid);
    require_capability('block/exaport:use', context_system::instance());

    if (empty($CFG->block_exaport_allow_loginas)) {
        // Login as not allowed => check.
        global $USER;
        if (!empty($USER->realuser)) {
            print_error("loginasmode", "block_exaport");
        }
    }
}

function block_exaport_shareall_enabled() {
    global $CFG;

    return empty($CFG->block_exaport_disable_shareall);
}

/** Whether cohort-based sharing may grant access or accept new assignments. */
function block_exaport_sharegroups_enabled(): bool {
    global $CFG;
    return empty($CFG->block_exaport_disable_sharegroups);
}

function block_exaport_externaccess_enabled() {
    global $CFG;

    return empty($CFG->block_exaport_disable_externaccess);
}

function block_exaport_shareemails_enabled() {
    global $CFG;

    return empty($CFG->block_exaport_disable_shareemails);
}

function block_exaport_external_comments_enabled() {
    global $CFG;

    return empty($CFG->block_exaport_disable_external_comments);
}

function block_exaport_category_thumbnail_enabled(): bool {
    // Reading the object distinguishes a missing setting from an explicitly forced boolean false.
    $config = get_config('block_exaport');
    return isset($config->hide_category_thumbnail) && !$config->hide_category_thumbnail;
}

/**
 * Generate a unique 8-character hex hash for the given table's hash column.
 *
 * Uses a do-while loop to guarantee the generated token does not already exist
 * in the database, preventing hash collisions on high-traffic sites.
 *
 * @param string $table  Unprefixed table name, e.g. 'block_exaportview'.
 * @return string        8-character lowercase hex string.
 */
function block_exaport_generate_unique_hash(string $table, string $field = 'hash'): string {
    global $DB;

    do {
        $hash = bin2hex(random_bytes(4));
    } while ($DB->record_exists($table, [$field => $hash]));

    return $hash;
}

function block_exaport_setup_default_categories() {
    global $DB, $USER, $CFG;
    if (block_exaport_course_has_desp() && !$DB->record_exists('block_exaportcate', array('userid' => $USER->id))
        && !empty($CFG->block_exaport_create_desp_categories)
    ) {
        block_exaport_import_categories("desp_categories");
    }
}

function block_exaport_import_categories($categoriesstring) {
    global $DB, $USER;
    $categories = trim(get_string($categoriesstring, "block_exaport"));

    if (!$categories) {
        return;
    }

    $categories = explode("\n", $categories);
    $categories = array_map('trim', $categories);

    $newentry = new stdClass();
    $newentry->timemodified = time();
    $newentry->userid = $USER->id;
    $newentry->pid = 0;

    $lastmainid = null;
    foreach ($categories as $category) {

        if ($category[0] == '-' && $lastmainid) {
            // Subcategory.
            $newentry->name = trim($category, '-');
            $newentry->pid = $lastmainid;
            if (!$DB->record_exists('block_exaportcate', array("name" => trim($category, '-')))) {
                $newentry->creatorid = !empty($USER->id) ? $USER->id : 0;
                $DB->insert_record("block_exaportcate", $newentry);
            }
        } else {
            $newentry->name = $category;
            $newentry->pid = 0;
            if (!$DB->record_exists('block_exaportcate', array("name" => $category))) {
                $newentry->creatorid = !empty($USER->id) ? $USER->id : 0;
                $lastmainid = $DB->insert_record("block_exaportcate", $newentry);
            } else {
                $lastmainid = $DB->get_field('block_exaportcate', 'id', array("name" => $category));
            }
        }
    }
}

function block_exaport_feature_enabled($feature) {
    global $CFG;
    if ($feature == 'views') {
        return true;
    }
    if ($feature == 'copy_to_course') {
        return !empty($CFG->block_exaport_feature_copy_to_course);
    }
    die('wrong feature');
}

/*** OTHER FUNCTIONS **********************************************************************/

function block_exaport_has_categories($userid) {
    global $CFG, $DB;
    if ($DB->count_records_sql("SELECT COUNT(*) FROM {block_exaportcate} WHERE userid=? AND pid=0", array($userid)) > 0) {
        return true;
    } else {
        return false;
    }
}

function block_exaport_moodleimport_file_area_name($userid, $assignmentid, $courseid) {
    global $CFG;

    return $courseid . '/' . $CFG->moddata . '/assignment/' . $assignmentid . '/' . $userid;
}

function block_exaport_print_file(stored_file $file) {
    global $CFG, $OUTPUT;
    if (!$file) {
        return '';
    }
    $url = moodle_url::make_pluginfile_url($file->get_contextid(), $file->get_component(), $file->get_filearea(),
        $file->get_itemid(), $file->get_filepath(), $file->get_filename());

    $icon = new pix_icon(file_mimetype_icon($file->get_mimetype()), '');
    if ($file->is_valid_image()) {
        return "<img src=\"$url\" alt=\"" . s($file->get_filename()) . "\" />";
    } else {
        $icon = $OUTPUT->pix_icon(file_file_icon($file), '');
        return '<p>' . $icon . ' ' . $OUTPUT->action_link($url, $file->get_filename()) . "</p>";
    }
}

/**
 * Get IDs of courses with an Exaport block placed directly in the course context.
 *
 * Direct placements in real courses count regardless of block visibility.
 *
 * @return int[] Course IDs.
 */
function block_exaport_get_course_ids_with_block(): array {
    global $DB;

    $courseids = $DB->get_fieldset_sql("SELECT DISTINCT ctx.instanceid
          FROM {context} ctx
          JOIN {block_instances} bi ON bi.parentcontextid = ctx.id
         WHERE ctx.contextlevel = :contextlevel AND bi.blockname = :blockname AND ctx.instanceid <> :siteid",
        ['contextlevel' => CONTEXT_COURSE, 'blockname' => 'exaport', 'siteid' => SITEID]);

    return array_map('intval', $courseids);
}

function block_exaport_course_has_desp() {
    global $COURSE, $DB;

    if (isset($COURSE->has_desp)) {
        return $COURSE->has_desp;
    }

    // Desp block installed?
    if (!is_dir(__DIR__ . '/../../desp')) {
        return $COURSE->has_desp = false;
    }

    $context = context_course::instance($COURSE->id);

    return $COURSE->has_desp = $DB->record_exists('block_instances',
        array('blockname' => 'desp', 'parentcontextid' => $context->id));
}

function block_exaport_wrapperdivstart() {
    return html_writer::start_tag('div', array('id' => 'exaport'));
}

function block_exaport_wrapperdivend() {
    return html_writer::end_tag('div');
}

function block_exaport_init_js_css() {
    global $PAGE, $CFG;

    // Only allowed to be called once.
    static $jsinited = false;
    if ($jsinited) {
        return;
    }
    $jsinited = true;

    /* $PAGE->requires->css('/blocks/exaport/css/jquery-ui.css'); */

    $PAGE->requires->jquery();
    $PAGE->requires->jquery_plugin('ui');
    $PAGE->requires->jquery_plugin('ui-css');

    // possible problems with $CONF->cachejs = false!

    //$PAGE->requires->js('/blocks/exaport/javascript/jquery.json.js', true);
    //$PAGE->requires->js_call_amd('block_exaport/json', 'initialise');

    $PAGE->requires->js('/blocks/exaport/javascript/exaport.js', true);

    $PAGE->requires->css('/blocks/exaport/css/styles.css');
    $PAGE->requires->css('/blocks/exaport/css/eportfolio-cards.css');

    // Moodle sets $SCRIPT reliably based on the actual PHP file being executed
    global $SCRIPT;
    $scriptname = preg_replace('!\.[^\.]+$!', '', basename($SCRIPT));
    // Both shared lists use the same course selector and collapsible user groups.
    if (in_array($scriptname, ['shared_categories', 'shared_views'], true)) {
        $PAGE->requires->css('/blocks/exaport/css/shared_lists.css');
        $PAGE->requires->js('/blocks/exaport/javascript/shared_lists.js', true);
    }
    //
    // $scriptname = preg_replace('!\.[^\.]+$!', '', basename($_SERVER['PHP_SELF']));
    if (file_exists($CFG->dirroot . '/blocks/exaport/css/' . $scriptname . '.css')) {
        $PAGE->requires->css('/blocks/exaport/css/' . $scriptname . '.css');
    }
    if (file_exists($CFG->dirroot . '/blocks/exaport/javascript/' . $scriptname . '.js')) {
        $PAGE->requires->js('/blocks/exaport/javascript/' . $scriptname . '.js', true);
    }

    // language strings
    $PAGE->requires->string_for_js('close', 'block_exaport');
    $PAGE->requires->strings_for_js(['sharing_load_more_users', 'sharing_load_users_error', 'sharing_users_not_ready',
        'sharing_load_groups_error', 'sharing_groups_not_ready'],
        'block_exaport');
    $PAGE->requires->strings_for_js(['retry', 'loading'], 'moodle');
}

/**
 * Print moodle header
 *
 * @param string $itemidentifier translation-id for this page
 * @param string $subitemidentifier translation-id for second level if needed
 */
function block_exaport_print_header($itemidentifier, $subitemidentifier = null) {

    if (!is_string($itemidentifier)) {
        throw new moodle_exception('not supported');
    }

    global $CFG, $COURSE, $PAGE;

    block_exaport_init_js_css();
    // Hide course secondary navigation (course tabs) if disabled in settings.
    if (isset($CFG->block_exaport_show_course_navbar) && empty($CFG->block_exaport_show_course_navbar)) {
        if (method_exists($PAGE, 'set_secondary_navigation')) {
            // Moodle 4.0+.
            $PAGE->set_secondary_navigation(false);
        }
    }

    // Navigationspfad.
    $navlinks = array();
    $navlinks[] = array('name' => block_exaport_get_string("blocktitle"),
        'link' => "view.php?courseid=" . $COURSE->id, 'type' => 'title');
    $navitemidentifier = $itemidentifier;

    $icon = $itemidentifier;
    $currenttab = $itemidentifier;

    // Haupttabs.
    $tabs = array();

    if (block_exaport_course_has_desp()) {
        $tabs['back'] = new tabobject('back', $CFG->wwwroot . '/blocks/desp/index.php?courseid=' . $COURSE->id,
            get_string("back_to_desp", "block_exaport"), '', true);
    }

    if (!empty($CFG->block_exaport_enable_whyeportfolio)
            && get_string("whyEportfolio_description", "block_exaport") !== '[[whyEportfolio_description]]') { // only for translated description
        $tabs['whyEportfolio'] = new tabobject('whyEportfolio', $CFG->wwwroot . '/blocks/exaport/whyeportfolio.php?courseid=' . $COURSE->id,
            get_string("whyEportfolio", "block_exaport"), '', true);
    }
    if (!empty($CFG->block_exaport_enable_resume)) {
        $tabs['resume_my'] = new tabobject('resume_my', $CFG->wwwroot . '/blocks/exaport/resume.php?courseid=' . $COURSE->id,
            get_string("resume_my", "block_exaport"), '', true);
    }
    $tabs['myportfolio'] = new tabobject('myportfolio', $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $COURSE->id,
        block_exaport_get_string("myportfolio"), '', true);
    if (!empty($CFG->block_exaport_enable_views)) {
        $tabs['views'] = new tabobject('views', $CFG->wwwroot . '/blocks/exaport/views_list.php?courseid=' . $COURSE->id,
            get_string("views", "block_exaport"), '', true);
    }
    if (!empty($CFG->block_exaport_enable_shared_views)) {
        $tabs['shared_views'] = new tabobject('shared_views', $CFG->wwwroot . '/blocks/exaport/shared_views.php?courseid=' . $COURSE->id,
            block_exaport_get_string("shared_views"), '', true);
    }
    if (!empty($CFG->block_exaport_enable_shared_categories)) {
        $tabs['shared_categories'] = new tabobject('shared_categories',
            $CFG->wwwroot . '/blocks/exaport/shared_categories.php?courseid=' . $COURSE->id,
            block_exaport_get_string("shared_categories"), '', true);
    }
    if (!empty($CFG->block_exaport_enable_my_shares)) {
        $tabs['my_shares'] = new tabobject('my_shares',
            $CFG->wwwroot . '/blocks/exaport/my_shares.php?courseid=' . $COURSE->id,
            get_string("my_shares", "block_exaport"), '', true);
    }
    if (!empty($CFG->block_exaport_enable_shared_with_me)) {
        $tabs['shared_with_me'] = new tabobject('shared_with_me',
            $CFG->wwwroot . '/blocks/exaport/shared_with_me.php?courseid=' . $COURSE->id,
            get_string("shared_with_me", "block_exaport"), '', true);
    }
    $tabtitle = get_string("importexport", "block_exaport");
    /*$scriptname = basename($_SERVER['SCRIPT_NAME']);
    if ($scriptname == 'export_scorm.php') {
        $tabtitle = get_string("export_short", "block_exaport");
    } elseif ($scriptname == 'import_file.php') {
        $tabtitle = get_string("import_short", "block_exaport");
    }*/
    if (!empty($CFG->block_exaport_enable_importexport)) {
        $tabs['importexport'] = new tabobject('importexport', $CFG->wwwroot . '/blocks/exaport/importexport.php?courseid=' . $COURSE->id,
            $tabtitle, '', true);
    }

    // Add category distribution tab for users with the capability.
    $context = context_course::instance($COURSE->id);
    if (!empty($CFG->block_exaport_enable_category_distribution) && has_capability('block/exaport:distributecategories', $context)) {
        $tabs['category_distribution'] = new tabobject('category_distribution',
            $CFG->wwwroot . '/blocks/exaport/category_distribution.php?courseid=' . $COURSE->id,
            get_string('category_distribution', 'block_exaport'), '', true);
    }

    $tabitemidentifier = $itemidentifier ? preg_replace('!_.*!', '', $itemidentifier) : '';
    $tabsubitemidentifier = $subitemidentifier ? preg_replace('!_.*!', '', $subitemidentifier) : '';

    if (strpos($tabitemidentifier, 'bookmarks') === 0) {
        $tabitemidentifier = 'myportfolio';
    }

    // Kind of hacked here, find another solution.
    if ($tabitemidentifier == 'views') {
        $id = optional_param('id', 0, PARAM_INT);
        if ($id > 0) {
            $tabs['views']->subtree[] = new tabobject('title',
                s($CFG->wwwroot . '/blocks/exaport/views_mod.php?courseid=' . $COURSE->id . '&id=' . $id . '&sesskey=' . sesskey() .
                    '&type=title&action=edit'), get_string("viewtitle", "block_exaport"), '', true);
            $tabs['views']->subtree[] = new tabobject('layout',
                s($CFG->wwwroot . '/blocks/exaport/views_mod.php?courseid=' . $COURSE->id . '&id=' . $id . '&sesskey=' . sesskey() .
                    '&type=layout&action=edit'), get_string("viewlayout", "block_exaport"), '', true);
            $tabs['views']->subtree[] = new tabobject('content',
                s($CFG->wwwroot . '/blocks/exaport/views_mod.php?courseid=' . $COURSE->id . '&id=' . $id . '&sesskey=' . sesskey() .
                    '&type=content&action=edit'), get_string("viewcontent", "block_exaport"), '', true);
            if (has_capability('block/exaport:shareextern', context_system::instance()) ||
                has_capability('block/exaport:shareintern', context_system::instance())
            ) {
                $tabs['views']->subtree[] = new tabobject('share',
                    s($CFG->wwwroot . '/blocks/exaport/views_mod.php?courseid=' . $COURSE->id . '&id=' . $id . '&sesskey=' . sesskey() .
                        '&type=share&action=edit'), get_string("viewshare", "block_exaport"), '', true);
            }
        }
    }

    $tabtree = new tabtree($tabs, $currenttab);
    if ($tabsubitemidentifier && $tabobj = $tabtree->find($tabsubitemidentifier)) {
        // Overwrite active and selected.
        $tabobj->inactive = false; // TODO: WHY overwrite it? And did you mean "inactive = false" or "activated = true"?. "active" does not exist..
        $tabobj->selected = true;
    }
    if ($tabobj = $tabtree->find($tabitemidentifier)) {
        // Overwrite active and selected.
        $tabobj->inactive = false; // TODO: WHY overwrite it? And did you mean "inactive = false" or "activated = true"?. "active" does not exist..
        $tabobj->selected = true;
    }

    $itemname = get_string($navitemidentifier, "block_exaport");
    if ($itemname[0] == '[') {
        $itemname = get_string($navitemidentifier);
    }
    $navlinks[] = array('name' => $itemname, 'link' => null, 'type' => 'misc');

    /* $navigation = build_navigation($navlinks); */
    foreach ($navlinks as $navlink) {
        $PAGE->navbar->add($navlink["name"], $navlink["link"]);
    }

    $PAGE->set_title($itemname);
    $PAGE->set_heading(get_string(block_exaport_course_has_desp() ? "desp_pluginname" : 'pluginname', "block_exaport"));

    // Header.
    global $OUTPUT;

    echo $OUTPUT->header();
    echo block_exaport_wrapperdivstart();
    if (block_exaport_course_has_desp()) {
        // Include the desp css.
        echo '<link href="' . $CFG->wwwroot . '/blocks/desp/styles.css" rel="stylesheet" type="text/css" />';
    }

    echo $OUTPUT->render($tabtree);

    if (block_exaport_course_has_desp() && (strpos($currenttab, 'myportfolio') === 0)) {
        echo '<div id="messageboxses1"';
        /* if (file_exists("../desp/images/message_ses1.gif")){
            echo ' style="min-height:145px; background: url(\'../desp/images/message_ses1.gif\') no-repeat left top; "';} */
        echo '>
            <div id="messagetxtses1">
                ' . get_string("desp_einleitung", "block_exaport") . '
            </div>
        </div>

        <br /><br />';
    }
}

function block_exaport_get_string($string, $param = null) {
    $manager = get_string_manager();

    if (block_exaport_course_has_desp() && $manager->string_exists('desp_' . $string, 'block_exaport')) {
        return $manager->get_string('desp_' . $string, 'block_exaport', $param);
    }

    if ($manager->string_exists($string, "block_exaport")) {
        return $manager->get_string($string, 'block_exaport', $param);
    }

    return $manager->get_string($string, '', $param);
}

function todo_string($string) {
    $manager = get_string_manager();

    if ($manager->string_exists($string, "block_exaport")) {
        return $manager->get_string($string, 'block_exaport');
    }

    return '[[' . $string . ']]';
}

function block_exaport_print_footer() {
    echo g::$OUTPUT->footer();
}

/**
 * Parse user submitted item_type and return a correct type
 *
 * @param string $type
 * @param boolean $allallowd Is the type 'all' allowed? E.g. for Item-List
 * @return string correct type
 */
function block_exaport_check_item_type($type, $allallowed) {
    if (in_array($type, array('link', 'file', 'note', 'mixed'))) {
        return $type;
    } else {
        return $allallowed ? 'all' : false;
    }
}

/**
 * Convert item type to plural
 *
 * @param string $type
 * @return string Plural. E.g. file->files, note->notes, all->all (has no plural)
 */
function block_exaport_get_plural_item_type($type) {
    return $type == 'all' ? $type : $type . 's';
}

/**
 * Parse user submitted item sorting and check if allowed/available!
 *
 * @param $sort the sorting in a format like "category.desc"
 * @return Array(sortcolumn, asc|desc)
 */
function block_exaport_parse_sort($sort, array $allowedsorts, array $defaultsort = null) {
    if (!is_array($sort)) {
        // Accept both dot and hyphen as separator (e.g. "date.desc" or "date-desc").
        $sort = preg_split('/[.\-]/', $sort, 2);
    }

    $column = $sort[0];
    $order = isset($sort[1]) ? $sort[1] : '';

    if (!in_array($column, $allowedsorts)) {
        if ($defaultsort) {
            return $defaultsort;
        } else {
            return array(reset($allowedsorts), 'asc');
        }
    }

    // Sortorder never desc allowed!
    if ($column == 'sortorder') {
        return array($column, 'asc');
    }

    if ($order != "desc") {
        $order = "asc";
    }

    return array($column, $order);
}

function block_exaport_parse_item_sort($sort, $catsortallowed) {
    if ($catsortallowed) {
        return block_exaport_parse_sort($sort, array('date', 'name', 'category', 'type'), array('date', 'desc'));
    }

    return block_exaport_parse_sort($sort, array('date', 'name', 'type'), array('date', 'desc'));
}

function block_exaport_item_sort_to_sql($sort, $catsortallowed) {
    $sort = block_exaport_parse_item_sort($sort, $catsortallowed);

    $column = $sort[0];
    $order = $sort[1];

    if ($column == "date") {
        $sqlsort = "i.timemodified " . $order;
    } else if ($column == "category") {
        $sqlsort = "cname " . $order . ", i.timemodified";
    } else {
        $sqlsort = "i." . $column . " " . $order . ", i.timemodified";
    }

    return ' order by ' . $sqlsort;
}

function block_exaport_parse_view_sort($sort, $forshared = false) {
    return block_exaport_parse_sort($sort, array('name', 'timemodified'));
}

function block_exaport_view_sort_to_sql($sort) {
    global $CFG;
    $sort = block_exaport_parse_view_sort($sort);

    $column = $sort[0];
    $order = $sort[1];

    if ((strcmp($column, "name") == 0) && (strcmp($CFG->dbtype, "sqlsrv") == 0)) {
        $sqlsort = "cast(v." . $column . " AS varchar(max)) " . $order . ", v.timemodified DESC";
    } else {
        if ((strcmp($column, "timemodified") == 0) && (strcmp($CFG->dbtype, "sqlsrv") == 0)) {
            $sqlsort = "v.timemodified DESC";
        } else {
            $sqlsort = "v." . $column . " " . $order . ", v.timemodified DESC";
        }
    }

    return ' order by ' . $sqlsort;
}

function block_exaport_get_user_preferences_record($userid = null) {
    global $DB;

    if (is_null($userid)) {
        global $USER;
        $userid = $USER->id;
    }
    $conditions = array("user_id" => $userid);

    return $DB->get_record('block_exaportuser', $conditions);
}

function block_exaport_get_user_preferences($userid = null) {
    global $DB;
    if (is_null($userid)) {
        global $USER;
        $userid = $USER->id;
    }

    $userpreferences = block_exaport_get_user_preferences_record($userid);

    if (!$userpreferences || !$userpreferences->user_hash) {
        $hash = block_exaport_generate_unique_hash('block_exaportuser', 'user_hash');
        block_exaport_set_user_preferences($userid, array('user_hash' => $hash, 'description' => ''));
        $userpreferences = block_exaport_get_user_preferences_record($userid);
    }

    return $userpreferences;
}

function block_exaport_check_competence_interaction() {
    global $CFG;

    return !empty($CFG->block_exaport_enable_interaction_competences) &&
        class_exists('\block_exacomp\api') && \block_exacomp\api::active();
}

function block_exaport_build_comp_table($item, $role = "teacher", $competences = null) {
    // TODO: refactor: use block_exaport_get_active_comps_for_item instead.
    // $sql = "SELECT CONCAT(CONCAT(da.id,'_'),d.id) as uniquid,d.title, d.id ".
    // " FROM {".BLOCK_EXACOMP_DB_DESCRIPTORS."} d, {".BLOCK_EXACOMP_DB_COMPETENCE_ACTIVITY."} da ".
    // " WHERE d.id=da.compid AND da.eportfolioitem=1 AND da.activityid=?";
    // $descriptors = $DB->get_records_sql($sql, array($item->id));

    // RW 2021.04.06 using block_exaport_get_active_comps_for_item
    $descriptors = $competences["descriptors"];
    $topics = $competences["topics"];

    $content = "<table class='compstable flexible boxaligncenter generaltable'>
                <tr><td><h4 class='m-0'>" . s($item->name) . "</h4></td></tr>";

    if ($role == "teacher") {
        $disteacher = " ";
        $disstudent = " disabled ";
    } else {
        $disteacher = " disabled ";
        $disstudent = " ";
    }

    $trclass = "even";
    foreach ($descriptors as $descriptor) {
        if ($trclass == "even") {
            $trclass = "odd";
            $bgcolor = ' style="background-color:#efefef" ';
        } else {
            $trclass = "even";
            $bgcolor = ' style="background-color:#ffffff" ';
        }
        $content .= '<tr ' . $bgcolor . '><td>' . s($descriptor->title) . '</td></tr>';
        /* <td>
        <input'.$dis_teacher.'type="checkbox" name="data[' . $descriptor->id . ']" checked="###checked' . $descriptor->id . '###" />
        </td>
        <td><input'.$dis_student.'type="checkbox" name="eval[' . $descriptor->id . ']" checked="###eval' . $descriptor->id . '###"/>
        </td></tr>';*/
    }
    foreach ($topics as $topic) {
        if ($trclass == "even") {
            $trclass = "odd";
            $bgcolor = ' style="background-color:#efefef" ';
        } else {
            $trclass = "even";
            $bgcolor = ' style="background-color:#ffffff" ';
        }
        $content .= '<tr ' . $bgcolor . '><td>' . s($topic->title) . '</td></tr>';
        /* <td>
        <input'.$dis_teacher.'type="checkbox" name="data[' . $descriptor->id . ']" checked="###checked' . $descriptor->id . '###" />
        </td>
        <td><input'.$dis_student.'type="checkbox" name="eval[' . $descriptor->id . ']" checked="###eval' . $descriptor->id . '###"/>
        </td></tr>';*/
    }
    /* $content .= "</table><input type='submit' value='" . get_string("auswahl_speichern", "block_exais_competences") . "' />
    </form>"; */
    $content .= '</table>';
    // Gget teacher comps.
    /*
    $competences = block_exaport_get_competences($item, 1);
    foreach ($competences as $competence) {
            $content = str_replace('###checked' . $competence->descid . '###', 'checked', $content);
        }
    $content = preg_replace('/checked="###checked([0-9_])+###"/', '', $content);
    // Get student comps.
    $competences = block_exaport_get_competences($item, 0);
    foreach ($competences as $competence) {
            $content = str_replace('###eval' . $competence->descid . '###', 'checked', $content);
        }
    $content = preg_replace('/checked="###eval([0-9_])+###"/', '', $content);
    */
    echo $content;
}

function block_exaport_set_competences($values, $item, $reviewerid, $role = 1) {
    global $DB;

    \block_exaport\exacomp_helper::require_can_access_descriptors(array_filter((array)$values), $item->id);

    $DB->delete_records(BLOCK_EXACOMP_DB_COMPETENCE_USER_MM,
        array("activityid" => $item->id, "eportfolioitem" => 1, "role" => $role, "userid" => $item->userid));

    foreach ($values as $value) {
        $data = array(
            "activityid" => $item->id,
            "eportfolioitem" => 1,
            "compid" => $value,
            "userid" => $item->userid,
            "reviewerid" => $reviewerid,
            "role" => $role,
        );
        $DB->insert_record(BLOCK_EXACOMP_DB_COMPETENCE_USER_MM, $data);
    }
}

/**
 * @deprecated refactor to use block_exaport_get_active_comps_for_item
 */
function block_exaport_get_active_compids_for_item($item) {
    $comps = block_exaport_get_active_comps_for_item($item);
    if ($comps && is_array($comps) && array_key_exists('descriptors', $comps)) {
        $ids = array_keys($comps['descriptors']); // TODO this ignores the topics, which didn't exist before anyways RW 2021.04.06
    } else {
        $ids = [];
    }
    return array_combine($ids, $ids);
}

function block_exaport_check_item_competences($item) {
    return (bool)block_exaport_get_active_comps_for_item($item)["descriptors"];
}

function block_exaport_get_active_comps_for_item($item) {
    return \block_exacomp\api::get_active_comps_for_exaport_item($item->id, $item->userid, @$item->courseid);
}

function block_exaport_build_comp_tree($type, $itemorresume, $allowedit = true) {
    global $CFG, $USER;

    if ($type == 'skillscomp' || $type == 'goalscomp') {
        $forresume = true;
        $resume = $itemorresume;
        $item = null;
        $activedescriptors = $resume->descriptors;
    } else if ($type == 'item') {
        $forresume = false;
        $resume = null;
        $item = $itemorresume;
        $activedescriptors = isset($item->compids_array) ? $item->compids_array : [];
    } else {
        throw new \block_exaport\moodle_exception("wrong \$type: $type");
    }

    if ($forresume) {
        $content = '<form id="treeform" method="post" ' .
            ' action="' . $CFG->wwwroot . '/blocks/exaport/resume.php?courseid=' . $resume->courseid .
            '&id=' . $resume->id . '&sesskey=' . sesskey() . '#' . $type . '">';
    } else {
        $content = '<form id="treeform">';
    }

    $printtree = function($items, $level = 0) use (&$printtree, $forresume, $activedescriptors, $allowedit) {
        if (!$items) {
            return '';
        }

        $content = '';
        if ($level == 0) {
            $content .= '<ul id="comptree" class="treeview">';
        } else {
            $content .= '<ul>';
        }

        foreach ($items as $item) {
            if ($item instanceof \block_exacomp\descriptor && in_array($item->id, $activedescriptors)) {
                $checked = 'checked="checked"';
            } else {
                $checked = '';
            }

            $content .= '<li>';
            if ($item instanceof \block_exacomp\descriptor) {
                $content .= '<input type="checkbox" name="desc' . ($forresume ? '[]' : '') . '" ' . $checked . ' value="' . $item->id . '" ' .
                    (!$allowedit ? 'disabled="disabled"' : '') . '>';
            }
            $content .= s($item->title) .
                ($item->achieved ? ' ' . g::$OUTPUT->pix_icon("i/badge",
                        block_exaport_get_string('selected_competencies')) : '') .
                $printtree($item->get_subs(), $level + 1) .
                '</li>';
        }

        $content .= '</ul>';

        return $content;
    };

    $comptree = \block_exacomp\api::get_comp_tree_for_exaport($USER->id);

    // No filtering.
    /*
    if ($compTree && $forresume) {
        $filter_tree = function($item) use (&$filter_tree, $forresume, $active_descriptors) {
            $item->set_subs(array_filter($item->get_subs(), $filter_tree));

            if ($item instanceof \block_exacomp\descriptor) {
                // achieved, or children achieved
                return ($item->get_subs() || $item->achieved);
            } else {
                return !!$item->get_subs();
            }
        };
        $compTree = array_filter($compTree, $filter_tree);
    }
    */

    /*
    if (!$compTree) {
        $content .= '<div><h4 style="text-align:center; padding: 40px;">'.
                block_exaport\trans(['de:Eine Kurse hat leider keine Kompetenzen für den Kurs aktiviert', "en:"]).'</h4></div>';
    } else {
        $content .= $print_tree($compTree);
    }
    */
    $content .= $printtree($comptree);

    if ($forresume) {
        $content .= '<input type="hidden" value="edit" name="action">';
        $content .= '<input type="hidden" value="' . $type . '" name="type">';
        $content .= '<input type="hidden" value="' . sesskey() . '" name="sesskey">';
        $content .= '<input type="submit" id="id_submitbutton" type="submit" value="' . get_string('savechanges') .
            '" name="submitbutton">';
        $content .= '<input type="submit" id="id_cancel" class="btn-cancel" onclick="skipClientValidation = true; return true;" ' .
            ' value="' . get_string('cancel') . '" name="cancel">';
    } else {
        $content .= '<input type="button" id="id_submitbutton2" value="' . get_string('savechanges') .
            '" name="savecompetencesbutton" onClick="jQueryExaport.colorbox.close();">';
    }
    $content .= '</form>';

    return $content;
}

function block_exaport_assignmentversion() {
    global $DB;
    $modassign = new stdClass();
    if ($DB->record_exists('modules', array('name' => 'assign', 'visible' => 1))) {
        $modassign->new = 1;
        $modassign->title = "assign";
        $modassign->filearea = "submission_files";
        $modassign->component = "assignsubmission_file";
    } else {
        $modassign->new = 0;
        $modassign->title = "assignment";
        $modassign->filearea = "submission";
        $modassign->component = 'mod_assignment';
    };

    return $modassign;
}

function block_exaport_get_assignments_for_import($modassign) {
    global $USER, $DB;
    if ($modassign->new) {
        // Show assignments where: student submitted something OR teacher provided feedback
        // Enhanced with visibility and enrollment checks

        // todo: this gets the assignments and the file of the submission, but NOT of the feedback..
        // the feedbackfiles are gotten later on. This is inconsistent, but was done due to historically growing the functionality.
        // leave for now, it works
        $assignments = $DB->get_records_sql("
            SELECT DISTINCT
                a.id AS aid,                       -- Primary key (never NULL) - used as array key
                s.id AS submissionid,              -- Can be NULL (no submission)
                ag.id AS gradeid,                  -- Can be NULL (no feedback)
                a.id AS assignment,
                COALESCE(s.timemodified, ag.timemodified) AS timemodified,
                a.name,
                a.course,
                c.fullname AS coursename,
                CASE WHEN s.id IS NOT NULL THEN 1 ELSE 0 END AS has_submission,
                CASE WHEN sf.id IS NOT NULL THEN 1 ELSE 0 END AS has_file,
                CASE WHEN sot.id IS NOT NULL THEN 1 ELSE 0 END AS has_onlinetext
            FROM {assign} a
            LEFT JOIN {assign_submission} s
                ON s.assignment = a.id
                AND s.userid = ?
                AND s.status = 'submitted'
            LEFT JOIN {assignsubmission_file} sf
                ON sf.submission = s.id
            LEFT JOIN {assignsubmission_onlinetext} sot
                ON sot.submission = s.id
            LEFT JOIN {assign_grades} ag
                ON ag.assignment = a.id
                AND ag.userid = ?
            LEFT JOIN {course} c ON a.course = c.id
            WHERE (s.id IS NOT NULL OR ag.id IS NOT NULL)
            ORDER BY COALESCE(s.timemodified, ag.timemodified) DESC
        ", array($USER->id, $USER->id));

        // Filter results with proper Moodle security checks
        $validassignments = array();
        foreach ($assignments as $assignment) {
            $course = $DB->get_record('course', array('id' => $assignment->course));
            if (!$course) {
                continue; // Skip invalid course
            }

            $cm = get_coursemodule_from_instance('assign', $assignment->aid, $course->id);
            if (!$cm) {
                continue; // Skip if module not found
            }

            // Check enrollment using Moodle's function
            $context = context_module::instance($cm->id);
            if (!is_enrolled($context, $USER->id, '', true)) {
                continue; // Skip if not enrolled
            }

            // Check visibility using Moodle's API
            $modinfo = get_fast_modinfo($course);
            if (!isset($modinfo->cms[$cm->id]) || !$modinfo->cms[$cm->id]->uservisible) {
                continue; // Skip if not visible to user
            }

            // Check if being deleted
            if ($cm->deletioninprogress) {
                continue; // Skip if being deleted
            }

            $validassignments[] = $assignment;
        }

        return $validassignments;
    } else {
        // Legacy assignments
        $assignments = $DB->get_records_sql("
            SELECT s.id AS submissionid, a.id AS aid, s.assignment, s.timemodified,
                a.name, a.course, a.assignmenttype, c.fullname AS coursename
            FROM {assignment_submissions} s
            JOIN {assignment} a ON s.assignment = a.id
            LEFT JOIN {course} c ON a.course = c.id
            WHERE s.userid = ?
        ", array($USER->id));
    }
    return $assignments;
}

function block_exaport_set_user_preferences($userid, $preferences = null) {
    global $DB;

    if (is_null($preferences) && (is_array($userid) || is_object($userid))) {
        global $USER;
        $preferences = $userid;
        $userid = $USER->id;
    }

    $newuserpreferences = new stdClass();

    if (is_object($preferences)) {
        $newuserpreferences = $preferences;
    } else if (is_array($preferences)) {
        $newuserpreferences = (object)$preferences;
    } else {
        echo 'error #fjklfdsjkl';
    }

    if ($olduserpreferences = block_exaport_get_user_preferences_record($userid)) {
        $newuserpreferences->id = $olduserpreferences->id;
        $DB->update_record('block_exaportuser', $newuserpreferences);
    } else {
        $newuserpreferences->user_id = $userid;
        $DB->insert_record("block_exaportuser", $newuserpreferences);
    }
}

function block_exaport_get_item_where() {
    // Extra where for epop.
    return "(i.isoez=0 OR (i.isoez=1 AND (
        i.intro<>'' OR EXISTS (
            SELECT 1
              FROM {block_exaportitemblock} ib
             WHERE ib.itemid = i.id
               AND ib.type IN ('text', 'link', 'file')
        )
    )))";
}

function block_exaport_get_category($id) {
    global $USER, $DB;

    if ($id == 0) {
        return block_exaport_get_root_category();
    }

    return $DB->get_record("block_exaportcate", array(
        'id' => $id,
        'userid' => $USER->id,
    ));
}

function block_exaport_get_root_category($userid = null) {
    global $DB, $USER;
    if ($userid === null) {
        $userid = $USER->id;
    }

    return (object)array(
        'id' => 0,
        'pid' => 0,
        'name' => block_exaport_get_string('root_category'),
        'url' => g::$CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . g::$COURSE->id,
        'item_cnt' => $DB->get_field_sql('
                    SELECT COUNT(i.id) AS item_cnt
                    FROM {block_exaportitem} i
                    WHERE i.userid = ? AND NOT EXISTS (
                        SELECT 1 FROM {block_exaportitemcate} ic WHERE ic.itemid = i.id
                    ) AND ' . block_exaport_get_item_where() . '
                ', array($userid)),

    );
}

function block_exaport_get_shareditems_category($name = null, $userid = null) {
    global $DB, $USER;

    return (object)array(
        'id' => -1,
        'pid' => -123, // Not parent available.
        'name' => $name != null ? $name : block_exaport_get_string('shareditems_category'),
        'item_cnt' => '',
        'url' => g::$CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . g::$COURSE->id . '&type=shared&userid=' . $userid,
        'userid' => $userid ? $userid : '',
    );
}

function block_exaport_badges_enabled() {
    global $CFG;

    if ($CFG->enablebadges) {
        require_once($CFG->libdir . '/badgeslib.php');
        // Backwards compatibility: In Moodle 5.2, badges/lib/awardlib.php was removed and its
        // functions (process_manual_award, process_manual_revoke) were moved into the
        // \core_badges\award_manager class (MDL-83902). On Moodle < 5.2 we still need to include
        // the old file because the global functions do not exist otherwise.
        if (file_exists($CFG->dirroot . '/badges/lib/awardlib.php')) {
            require_once($CFG->dirroot . '/badges/lib/awardlib.php');
        }
    }

    return $CFG->enablebadges;
}

function block_exaport_get_all_user_badges($userid = null) {
    global $USER;

    if ($userid == null) {
        $userid = $USER->id;
    }

    if (!block_exaport_badges_enabled()) {
        return [];
    } else if (function_exists('block_exacomp_get_all_user_badges')) {
        return block_exacomp_get_all_user_badges($userid);
    } else {
        // For using badges without exacomp installation.
        return badges_get_user_badges($userid);
    }
}

function block_exaport_get_user_category($title, $userid) {
    global $DB;

    return $DB->get_record('block_exaportcate', array('userid' => $userid, 'name' => $title));
}

function block_exaport_create_user_category($title, $userid, $parentid = 0, $courseid = 0) {
    global $DB, $USER;

    $parentid = (int)$parentid;
    if (!\block_exaport\category_helper::is_valid_parent($parentid, (int)$userid)) {
        return false;
    }

    if (!$DB->record_exists('block_exaportcate', array('userid' => $userid, 'name' => $title, 'pid' => $parentid))) {
        $creatorid = !empty($USER->id) ? $USER->id : 0;
        $id = $DB->insert_record('block_exaportcate', array(
            'userid' => $userid,
            'name' => $title,
            'pid' => $parentid,
            'courseid' => $courseid,
            'creatorid' => $creatorid
        ));

        return $DB->get_record('block_exaportcate', array('id' => $id));
    }

    return false;
}

/**
 * Autofill the view with all existing artefacts
 *
 * @param integer $viewid
 * @param string $existingartefacts
 * @return string Artefacts
 */
function fill_view_with_artefacts($viewid, $existingartefacts = '') {
    global $DB, $USER;

    $artefacts = block_exaport_get_portfolio_items(1, null, false);
    if ($existingartefacts <> '') {
        $existingartefactsarray = explode(',', $existingartefacts);
        $filledartefacts = $existingartefacts;
    } else {
        $existingartefactsarray = array();
        $filledartefacts = '';
    }
    if (count($artefacts) > 0) {
        $y = 1;
        foreach ($artefacts as $artefact) {
            if (!in_array($artefact->id, $existingartefactsarray)) {
                $block = new stdClass();
                $block->itemid = $artefact->id;
                $block->viewid = $viewid;
                $block->type = 'item';
                $block->positionx = 1;
                $block->positiony = $y;
                $block->id = $DB->insert_record('block_exaportviewblock', $block);
                $y++;
                $filledartefacts .= ',' . $artefact->id;
            }
        }
        if ($existingartefacts == '') {
            $filledartefacts = substr($filledartefacts, 1);
        };
    };

    return $filledartefacts;
}

/**
 * Autoshare the view to teachers
 *
 * @param integer $viewid
 * @return nothing
 */
function block_exaport_share_view_to_teachers($viewid) {
    global $DB, $COURSE, $USER;
    if ($viewid > 0) {
        $allteachers = block_exaport_get_course_teachers();
        $allsharedusers = array_keys(exaport_get_view_shared_users($viewid));
        $diff = array_diff($allteachers, $allsharedusers);
        $view = $DB->get_record_sql('SELECT * FROM {block_exaportview} WHERE id = ?', array('id' => $viewid));
        if (!$view->shareall) {
            $view->shareall = 0;
        };
        if (!$view->externaccess) {
            $view->externaccess = 0;
        };
        if (!$view->externcomment) {
            $view->externcomment = 0;
        };
        $alwaysnotifywhenshare = get_config('block_exaport', 'alwaysnotifywhenshare');
        $DB->update_record('block_exaportview', $view);
        // Add all teachers to shared users (if it is not there yet).
        if ((count($allteachers) > 0) && (count($diff) > 0)) {
            foreach ($diff as $userid) {
                // If course has a teacher.
                if ($userid > 0) {
                    $shareitem = new stdClass();
                    $shareitem->viewid = $view->id;
                    $shareitem->userid = $userid;
                    if ($alwaysnotifywhenshare) {
                        $shareitem->notify = 1;
                    } else {
                        $shareitem->notify = 0;
                    }
                    $DB->insert_record("block_exaportviewshar", $shareitem);
                };
                // if the setting alwaysnotifywhenshare is enabled, send notification to all teachers
                if ($alwaysnotifywhenshare) {
                    $a = (object)[
                        'sendername' => fullname($USER),
                        'title' => $view->name,
                    ];
                    $subject = get_string('i_shared', 'block_exaport', $a);
                    $name = 'sharing';
                    exaport_notify_single_user($viewid, $userid, $name, $subject, $COURSE->id); // TODO courseid is fine like this?
                }
            };
        };
    };
}

/**
 * @param stdClass $view
 * @return array
 * @throws dml_exception
 */
function block_exaport_get_view_blocks($view) {
    global $DB, $USER, $CFG, $OUTPUT;

    // This function also supplies the JSON used by the interactive view editor.
    require_once(__DIR__ . '/item_content_helpers.php');
    require_once(__DIR__ . '/../blockmediafunc.php');
    require_once(__DIR__ . '/../locallib.php');

    $portfolioitems = block_exaport_get_portfolio_items();

    if (isset($view->userid)) {
        $userid = $view->userid;
    } else {
        $userid = $USER->id;
    }
    $badges = block_exaport_get_all_user_badges($userid);

    $query = "SELECT b.*, i.userid AS itemownerid, i.courseid AS itemcourseid
              FROM {block_exaportviewblock} b
         LEFT JOIN {block_exaportitem} i ON i.id = b.itemid
              WHERE b.viewid = ?
              ORDER BY b.positionx, b.positiony";

    $allblocks = $DB->get_records_sql($query, array($view->id));
    $blocks = array();

    foreach ($allblocks as $block) {
        if ($block->type == 'item') {
            if (!isset($portfolioitems[$block->itemid])) {
                // Could be shared sometime (because found in block_exaportviewblock with viewid).
                if (!$potentialitem = $DB->get_record("block_exaportitem", array('id' => $block->itemid))) {
                    // Item not found.
                    continue;
                } else {
                    $items = block_exaport_get_portfolio_items(0, $block->itemid);
                    $portfolioitems[$block->itemid] = $items[$block->itemid];
                    $block->unshared = 1;
                }
            }
            if (!$block->width) {
                $block->width = 320;
            }
            if (!$block->height) {
                $block->height = 240;
            }
            $portfolioitems[$block->itemid]->intro = process_media_url($portfolioitems[$block->itemid]->intro,
                $block->width, $block->height);
            // Reuse the competence badge shown on item cards, with the source item's identity.
            $portfolioitems[$block->itemid]->compbadge = block_exaport_get_item_comp_footer_badge((object)[
                'id' => (int)$block->itemid,
                'userid' => (int)$block->itemownerid,
                'courseid' => (int)$block->itemcourseid,
            ]);
            $portfolioitems[$block->itemid]->contenthtml = '';
            $contentblocks = block_exaport_get_item_content_blocks((int)$block->itemid);
            if ($contentblocks) {
                $contentrenderable = new \block_exaport\output\item_content_blocks(
                    $contentblocks,
                    null,
                    (int)$block->itemownerid,
                    false,
                    false
                );
                // Keep structured content independent of the parent description, which the
                // editor suppresses when competences are displayed. Reuse the read-only renderer.
                $contentdata = $contentrenderable->export_for_template($OUTPUT);
                $portfolioitems[$block->itemid]->contenthtml = $OUTPUT->render_from_template(
                    'block_exaport/item_content_blocks',
                    $contentdata
                );
            }
            $block->item = $portfolioitems[$block->itemid];
        } else if ($block->type == 'badge') {
            // Find badge by id.
            $badge = null;
            foreach ($badges as $tmp) {
                if ($tmp->id == $block->itemid) {
                    $badge = $tmp;
                    break;
                }
            }
            if (!$badge) {
                // Badge not found.
                continue;
            }

            if (!$badge->courseid) {
                // For badges with courseid = NULL.
                $badge->imageUrl = (string)moodle_url::make_pluginfile_url(1, 'badges', 'badgeimage', $badge->id, '/', 'f1', false);
            } else {
                $context = context_course::instance($badge->courseid);
                $badge->imageUrl = (string)moodle_url::make_pluginfile_url($context->id,
                    'badges', 'badgeimage', $badge->id, '/', 'f1', false);
            }

            $block->badge = $badge;
        } else if ($block->type == 'cv_information') {
            // Nothing to do here
        } else {
            $block->print_text = file_rewrite_pluginfile_urls($block->text, 'draftfile.php',
                context_user::instance($USER->id)->id, 'user', 'draft', (@$view->draft_itemid ?: 0));
            $block->itemid = null;
        }

        // Clean html texts for output.
        if (isset($block->print_text) && $block->print_text) {
            $block->print_text = format_text($block->print_text, FORMAT_HTML,
                array('filter' => false)); // TODO: $options['filter']=false - not very good solution.
        }
        if (isset($block->intro) && $block->intro) {
            $block->intro = format_text($block->intro, FORMAT_HTML);
        }

        $blocks[$block->id] = $block;
    }

    return $blocks;
}

/**
 * @param int $epopwhere
 * @param null $itemid
 * @param bool $withshareditems
 * @param bool $onlyexisting for performance: checking at least one item
 * @return array
 * @throws dml_exception
 */
function block_exaport_get_portfolio_items($epopwhere = 0, $itemid = null, $withshareditems = true, $onlyexisting = false) {
    global $DB, $USER;
    if ($epopwhere == 1) {
        $addwhere = " AND " . block_exaport_get_item_where();
    } else {
        $addwhere = "";
    };
    // Only needed item by id.
    if ($itemid) {
        if (is_array($itemid) && count($itemid) > 0) {
            $where = ' i.id IN (' . implode(',', $itemid) . ') ';
        } else {
            $where = ' i.id = ' . intval($itemid) . ' ';
        }
    } else {
        $where = " i.userid = ? " . $addwhere;
    }
    $query = "SELECT i.id, i.name, i.type, i.intro AS intro, '' AS link, ic.name AS cname, ic.id AS catid, " .
        " ic2.name AS cname_parent, i.userid, COUNT(com.id) AS comments" .
        " FROM {block_exaportitem} i" .
        " LEFT JOIN {block_exaportitemcate} icat ON icat.itemid = i.id" .
        " LEFT JOIN {block_exaportcate} ic ON icat.cateid = ic.id" .
        " LEFT JOIN {block_exaportcate} ic2 ON ic.pid = ic2.id" .
        " LEFT JOIN {block_exaportitemcomm} com ON com.itemid = i.id" .
        " WHERE " . $where .
        " GROUP BY i.id, i.name, i.type, i.intro, ic.id, ic.name, ic2.name, i.userid" .
        " ORDER BY i.name";
    $portfolioitems = $DB->get_records_sql($query, array($USER->id));
    if (!$portfolioitems) {
        $portfolioitems = array();
    }
    if ($onlyexisting && count($portfolioitems) > 0) {
        return $portfolioitems;
    }

    // Add shared items.
    if ($withshareditems) {
        $shareditems = block_exaport_get_items_shared_to_user($USER->id, true, $itemid);
        $portfolioitems = $portfolioitems + $shareditems;
    }
    if ($onlyexisting && count($portfolioitems) > 0) {
        return $portfolioitems;
    }

    $fs = get_file_storage();

    foreach ($portfolioitems as $item) {
        if (null == $item->cname) {
            $item->category = format_string(block_exaport_get_root_category()->name);
            $item->catid = 0;
        } else if (null == $item->cname_parent) {
            $item->category = format_string($item->cname);
        } else {
            $catid = $item->catid;
            $item->category = "";
            while ($catid) {
                $cat = $DB->get_record("block_exaportcate", ["userid" => $item->userid, "id" => $catid]);

                if ($cat) {
                    if (!$item->category) {
                        $item->category = format_string($cat->name);
                    } else {
                        $item->category = format_string($cat->name) . " &rArr; " . $item->category;
                    }

                    $catid = $cat->pid;
                } else {
                    break;
                }
            }
        }

        if ($item->intro) {
            $item->intro = file_rewrite_pluginfile_urls($item->intro, 'pluginfile.php', context_user::instance($item->userid)->id,
                'block_exaport', 'item_content', 'portfolio/id/' . $item->userid . '/itemid/' . $item->id);
            // TODO: check if the previous solution was needed for the apps
            // Do NOT use ['noclean' => true] here: it disables Moodle's HTML Purifier entirely for
            // the whole string, so any stored <script>/onerror=/... would be rendered as-is. The
            // intro is user-authored rich text (only ever meant to allow safe formatting tags), so
            // it must always go through the normal cleaning pass, regardless of what it contains.
            $item->intro = format_text($item->intro, FORMAT_HTML);
        }

        // Get competences of the item.
        $item->userid = $USER->id;

        $comp = block_exaport_check_competence_interaction();
        if ($comp) {
            $compids = block_exaport_get_active_compids_for_item($item);

            if ($compids) {
                $competences = "";
                foreach ($compids as $compid) {
                    $conditions = array("id" => $compid);
                    $competencesdb = $DB->get_record(BLOCK_EXACOMP_DB_DESCRIPTORS, $conditions, $fields = '*',
                        $strictness = IGNORE_MISSING);

                    if ($competencesdb != null) {
                        // Titles are user/import supplied text, not trusted HTML. This value is later
                        // JSON-encoded and rendered client-side (amd/src/views.js) into an inline
                        // onmouseover="Tip('...')" attribute via jQuery's .html(), whose value
                        // wz_tooltip.js then assigns directly to .innerHTML — see
                        // block_exaport_escape_for_inline_tooltip() for why each title must be
                        // escaped twice. Escape only the title itself, not the '<br>' separator,
                        // which must stay real markup so it still renders as a line break.
                        $competences .= block_exaport_escape_for_inline_tooltip($competencesdb->title) . '<br>';
                    }
                }
                $competences = str_replace("\r", "", $competences);
                $competences = str_replace("\n", "", $competences);

                $item->competences = $competences;
            }
        }

        unset($item->userid);

        unset($item->cname);
        unset($item->cname_parent);
    }

    return $portfolioitems;
}

function block_exaport_get_shared_categories($categorycolumns, $usercats, $sqlsort) {
    global $DB, $USER;

    $usercats = block_exaport_sharegroups_enabled() ? $usercats : [];

    $categories = $DB->get_records_sql("
    SELECT
        {$categorycolumns}, u.firstname, u.lastname, u.picture,
        COUNT(DISTINCT cshar_total.userid) AS cnt_shared_users,
        COUNT(DISTINCT cgshar.groupid) AS cnt_shared_groups
    FROM {user} u
    JOIN {block_exaportcate} c ON (u.id = c.userid AND c.userid != ?)
    LEFT JOIN {block_exaportcatshar} cshar ON c.id=cshar.catid AND cshar.userid=?
    LEFT JOIN {block_exaportcatgroupshar} cgshar ON c.id = cgshar.catid AND ? = 1
    LEFT JOIN {block_exaportcatshar} cshar_total ON c.id = cshar_total.catid
    WHERE (
        (" . (block_exaport_shareall_enabled() ? 'c.shareall=1 OR ' : '') . " cshar.userid IS NOT NULL) -- only shared all, if enabled
        -- Shared for you group
        " . ($usercats ? " OR c.id IN (" . join(',', array_keys($usercats)) . ") " : "") . "
        )
        AND internshare = 1
        AND u.deleted = 0
    GROUP BY
        {$categorycolumns}, u.firstname, u.lastname, u.picture
    $sqlsort", array($USER->id, $USER->id, (int)block_exaport_sharegroups_enabled()));

    return $categories;
}


/**
 * Function gets teachers array of course
 *
 * @return array
 */
function block_exaport_get_course_teachers($exceptmyself = true) {
    // For backward compatibility, get courseid from param if not provided
    $courseid = optional_param('courseid', 0, PARAM_INT);
    return block_exaport_get_course_teachers_by_courseid($courseid, $exceptmyself);
}

/**
 * Get all teachers in a course by role shortname
 *
 * @param int $courseid Course ID
 * @param bool $exceptmyself Exclude current user
 * @return array Array of user IDs
 */
function block_exaport_get_course_teachers_by_courseid($courseid, $exceptmyself = true) {
    global $DB, $USER;

    $context = context_course::instance($courseid);

    // Get teacher roles by shortname (not hardcoded IDs).
    $editingteacherrole = $DB->get_record('role', ['shortname' => 'editingteacher']);
    $teacherrole = $DB->get_record('role', ['shortname' => 'teacher']);
    $managerrole = $DB->get_record('role', ['shortname' => 'manager']); // exacompteacher capability is assigned to to managers also anyways, but exacomp is not always installed

    $roleids = [];
    if ($editingteacherrole) {
        $roleids[] = $editingteacherrole->id;
    }
    if ($teacherrole) {
        $roleids[] = $teacherrole->id;
    }
    if ($managerrole) {
        $roleids[] = $managerrole->id;
    }

    if (empty($roleids)) {
        return [];
    }

    list($insql, $inparams) = $DB->get_in_or_equal($roleids, SQL_PARAMS_NAMED);
    $params = array_merge(['contextid' => $context->id], $inparams);

    $query = "SELECT u.id as userid, u.id AS tmp
    FROM {user} u
    JOIN {role_assignments} ra ON ra.userid = u.id
    WHERE ra.contextid = :contextid AND ra.roleid $insql AND u.deleted = 0";
    $teachers = $DB->get_records_sql($query, $params);

    // If exacomp is not installed this function returns an empty array.
    $exacompteachers = get_enrolled_users($context, 'block/exacomp:teacher');

    $teachers = $teachers + $exacompteachers;

    if ($exceptmyself) {
        unset($teachers[$USER->id]);
    }

    $teachers = array_keys($teachers);

    return $teachers;
}

/**
 * Get students with the student role assigned directly in a course.
 *
 * @param int $courseid Course ID.
 * @param bool $onlyactive Require an active account and active course enrolment.
 * @return int[] User IDs.
 */
function block_exaport_get_course_students_by_courseid($courseid, bool $onlyactive = false) {
    global $DB;

    $context = context_course::instance($courseid);

    // Get student role by shortname (not hardcoded ID).
    $studentrole = $DB->get_record('role', ['shortname' => 'student']);

    if (!$studentrole) {
        return [];
    }

    $query = "SELECT DISTINCT u.id
                FROM {user} u
                JOIN {role_assignments} ra ON ra.userid = u.id
               WHERE ra.contextid = :contextid AND ra.roleid = :roleid AND u.deleted = 0";
    $params = ['contextid' => $context->id, 'roleid' => $studentrole->id];
    if ($onlyactive) {
        [$enrolledsql, $enrolledparams] = get_enrolled_sql($context, '', 0, true);
        $query .= " AND u.suspended = 0 AND u.id IN ($enrolledsql)";
        $params += $enrolledparams;
    }
    return array_map('intval', $DB->get_fieldset_sql($query, $params));
}

/**
 * Check if a user is enrolled in a specific course with the student role.
 * This checks the actual enrollment with the "student" role shortname.
 *
 * @param int $userid User ID
 * @param int $courseid Course ID
 * @return bool True if user is enrolled in this course as a student
 */
function block_exaport_is_enrolled_as_student($userid, $courseid) {
    global $DB;

    $context = context_course::instance($courseid);

    // Must be actively enrolled.
    if (!is_enrolled($context, $userid, '', true)) {
        return false;
    }

    $studentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], IGNORE_MISSING);
    if (!$studentroleid) {
        return false;
    }

    return user_has_role_assignment($userid, (int)$studentroleid, $context->id);
}

// This user is a teacher of any course?
function block_exaport_user_is_teacher($userid = null) {
    global $DB, $USER;
    if ($userid === null) {
        $userid = $USER->id;
    }

    // Get teacher roles by shortname (not hardcoded IDs).
    $editingteacherrole = $DB->get_record('role', ['shortname' => 'editingteacher']);
    $teacherrole = $DB->get_record('role', ['shortname' => 'teacher']);

    $roleids = [];
    if ($editingteacherrole) {
        $roleids[] = $editingteacherrole->id;
    }
    if ($teacherrole) {
        $roleids[] = $teacherrole->id;
    }

    if (empty($roleids)) {
        return false;
    }

    list($insql, $inparams) = $DB->get_in_or_equal($roleids, SQL_PARAMS_NAMED);
    $params = array_merge(['contextlevel' => CONTEXT_COURSE, 'userid' => $userid], $inparams);

    $query = "SELECT DISTINCT u.id as userid, u.id AS tmp
      FROM {role_assignments} ra
      JOIN {user} u ON ra.userid = u.id
      JOIN {context} c ON c.id = ra.contextid
      WHERE c.contextlevel = :contextlevel AND u.id = :userid AND ra.roleid $insql AND u.deleted = 0 ";
    $roles = $DB->get_records_sql($query, $params);
    if (count($roles) > 0) {
        return true;
    }
    return false;
}

function block_exaport_get_students_for_teacher($userid = null, $courseid = 0) {
    global $DB, $USER;
    if ($userid === null) {
        $userid = $USER->id;
    }
    $students = array();

    // Get teacher roles by shortname (not hardcoded IDs).
    $editingteacherrole = $DB->get_record('role', ['shortname' => 'editingteacher']);
    $teacherrole = $DB->get_record('role', ['shortname' => 'teacher']);

    $teacherroleids = [];
    if ($editingteacherrole) {
        $teacherroleids[] = $editingteacherrole->id;
    }
    if ($teacherrole) {
        $teacherroleids[] = $teacherrole->id;
    }

    if (empty($teacherroleids)) {
        return $students;
    }

    // Get student role by shortname (not hardcoded ID).
    $studentrole = $DB->get_record('role', ['shortname' => 'student']);
    if (!$studentrole) {
        return $students;
    }

    list($insql, $inparams) = $DB->get_in_or_equal($teacherroleids, SQL_PARAMS_NAMED);
    $params = array_merge(['contextlevel' => CONTEXT_COURSE, 'userid' => $userid], $inparams);

    // Across all enrolled courses
    $query = "SELECT c.id as contextid, c.instanceid as courseid, course.fullname AS coursetitle, u.id as userid
      FROM {role_assignments} ra
      JOIN {user} u ON ra.userid = u.id
      JOIN {context} c ON c.id = ra.contextid
      JOIN {course} course ON course.id = c.instanceid
      WHERE c.contextlevel = :contextlevel AND u.id = :userid AND ra.roleid $insql AND u.deleted = 0 ";
    $courses = $DB->get_records_sql($query, $params);
    foreach ($courses as $course) {
        // Get students of current course
        $querystudents = "SELECT u.*
                  FROM {role_assignments} ra
                  JOIN {user} u ON ra.userid = u.id
                  JOIN {context} c ON c.id = ra.contextid
                  WHERE c.contextlevel = ? AND c.instanceid = ? AND ra.roleid = ? AND u.deleted = 0 ";
        $users = $DB->get_records_sql($querystudents, [CONTEXT_COURSE, $course->courseid, $studentrole->id]);
        foreach ($users as $user) {
            if (!array_key_exists($user->id, $students)) {
                $user->name = fullname($user);
                $students[$user->id] = $user;
            }
            if (!isset($students[$user->id]->courses)) {
                $students[$user->id]->courses = array();
                $students[$user->id]->courseids = array();
            }
            $students[$user->id]->courses[] = $course->coursetitle;
            $students[$user->id]->courseids[] = $course->courseid;
            // Check needed course
            if ($courseid > 0) {
                // delete student if his cources are not needed
                if (!in_array($courseid, $students[$user->id]->courseids)) {
                    unset($students[$user->id]);
                }
            }
        }
    }
    return $students;
}

function block_exaport_file_userquotecheck($addingfiles = 0, $id = 0) {
    global $DB, $USER, $CFG;
    $result = $DB->get_record_sql("SELECT SUM(filesize) as allfilesize " .
        " FROM {files} WHERE contextid = ? and component='block_exaport'",
        array(context_user::instance($USER->id)->id));
    if ($result->allfilesize + $addingfiles > $CFG->block_exaport_userquota) {
        $courseid = optional_param('courseid', 0, PARAM_INT);
        $categoryid = optional_param('categoryid', 0, PARAM_INT);
        $type = optional_param('type', 0, PARAM_RAW);
        print_error('userquotalimit', '', new moodle_url('/blocks/exaport/item.php',
            array('sesskey' => sesskey(),
                'courseid' => $courseid,
                'action' => 'edit',
                'type' => $type,
                'id' => $id,
                'categoryid' => $categoryid)), null);
    }

    return true;
}

function block_exaport_get_filessize_by_draftid($draftid = 0) {
    global $DB, $USER, $CFG;
    $result = $DB->get_record_sql("SELECT SUM(filesize) AS allfilesize FROM {files} " .
        " WHERE contextid = ? AND component = 'user' AND filearea='draft' AND itemid = ?",
        array(context_user::instance($USER->id)->id, $draftid));
    if ($result) {
        return $result->allfilesize;
    } else {
        return 0;
    }
}

function block_exaport_get_maxfilesize_by_draftid_check($draftid = 0) {
    global $DB, $USER, $CFG;
    $result = $DB->get_record_sql("SELECT MAX(filesize) AS maxfilesize FROM {files} " .
        " WHERE contextid = ? AND component = 'user' AND filearea='draft' AND itemid = ?",
        array(context_user::instance($USER->id)->id, $draftid));
    if (($CFG->block_exaport_max_uploadfile_size > 0) && ($result->maxfilesize > $CFG->block_exaport_max_uploadfile_size)) {
        print_error('maxbytes', 'exaport', 'blocks/exaport/view_items.php', null);
    }

    return true;
}

function block_exaport_is_valid_media_by_filename($filename) {
    global $DB, $USER, $CFG;
    $pathparts = pathinfo($filename);
    switch ($pathparts['extension']) {
        case 'avi':
        case 'mp4':
        case 'flv':
        case 'swf':
        case 'mpg':
        case 'mpeg':
        case '3gp':
        case 'webm':
        case 'ogg':
            return true;
        default:
            return false;
    }
}

function block_exaport_item_is_editable($itemid) {
    global $CFG, $DB, $USER;

    if ($CFG->block_exaport_app_alloweditdelete) {
        return true;
    }

    if (block_exaport_check_competence_interaction() && !block_exaport_item_is_resubmitable($itemid)) {
        return false;
    }

    if (block_exaport_check_competence_interaction()) {
        $itemexample = $DB->get_record(BLOCK_EXACOMP_DB_ITEM_MM, array(
            "itemid" => $itemid,
        ));

        // Check item grading and teacher comment.
        if ($itemexample) {
            if ($itemexample->teachervalue) {
                // Lehrerbewertung da.
                return false;
            } else {
                $itemcomments = $DB->get_records('block_exaportitemcomm', array(
                    'itemid' => $itemid,
                ), 'timemodified ASC', 'entry, userid', 0, 2);
                foreach ($itemcomments as $itemcomment) {
                    if ($USER->id != $itemcomment->userid) {
                        // Somebody commented on this item -> must be teacher.
                        return false;
                    }
                }
            }
        }
    }

    return true;
}

/**
 * Load an item owned by the current user and verify that it can be edited.
 *
 * Keeping this check in the domain library ensures that every item-editing feature applies the
 * same ownership and Exacomp editability rules. The course in the current request is deliberately
 * not part of this authorization decision: portfolio items may be reached from a course other
 * than the one in which they were created.
 *
 * @param int $itemid Item ID.
 * @return stdClass The editable item record.
 */
function block_exaport_get_editable_item(int $itemid): stdClass {
    global $DB, $USER;

    $item = $DB->get_record('block_exaportitem', [
        'id' => $itemid,
        'userid' => $USER->id,
    ]);
    if (!$item) {
        print_error('bookmarknotfound', 'block_exaport');
    }
    if (!block_exaport_item_is_editable($item->id)) {
        print_error('nopermissions', 'error');
    }

    return $item;
}

/**
 * checks if exacomp is installed and the item can be resubmitted there
 *
 * @param $itemid
 * @return bool
 */
function block_exaport_item_is_resubmitable($itemid) {
    global $CFG, $DB, $USER, $COURSE;

    if ($CFG->block_exaport_app_alloweditdelete) {
        return true;
    }

    if (!block_exaport_check_competence_interaction()) {
        return false;
    }

    // Only example mappings refer to example reviews.
    if ($itemexample = $DB->get_record(BLOCK_EXACOMP_DB_ITEM_MM, [
        'itemid' => $itemid, 'competence_type' => BLOCK_EXACOMP_TYPE_EXAMPLE,
    ])) {
        $item = $DB->get_record('block_exaportitem', array('id' => $itemid));
        if ($eval = $DB->get_record(BLOCK_EXACOMP_DB_EXAMPLEEVAL,
            array('exampleid' => $itemexample->exacomp_record_id, 'studentid' => $USER->id, 'courseid' => $item->courseid))
        ) {
            if (!$eval->resubmission) {
                return false;
            }
        }
    }
    return true;
}

function block_exaport_example_is_submitable($exampleid) {
    global $DB, $USER, $COURSE;

    if ($eval = $DB->get_record(BLOCK_EXACOMP_DB_EXAMPLEEVAL,
        array('exampleid' => $exampleid, 'studentid' => $USER->id, 'courseid' => $COURSE->id))
    ) {
        return $eval->resubmission;
    }
    return true;

}

function block_exaport_has_grading_permission($itemid) {
    global $DB;

    if (!block_exaport_check_competence_interaction()) {
        return false;
    }

    // Check if item is a submission for an exacomp example.
    $itemexample = $DB->get_record(BLOCK_EXACOMP_DB_ITEM_MM, array("itemid" => $itemid));
    if (!$itemexample) {
        return false;
    }

    $item = $DB->get_record('block_exaportitem', array('id' => $itemid));
    if (!$item || !$item->courseid) {
        return false;
    }

    $coursecontext = context_course::instance($item->courseid);

    return has_capability('block/exacomp:teacher', $coursecontext);
}

function block_exaport_get_item_tags($itemid, $orderby = '') {
    global $DB, $CFG;
    $tags = array();
    $result = array();
    if (is_array($itemid)) {
        // Tags for a few items.
        if (count($itemid) > 0) {
            list($whereitems, $paramitems) = $DB->get_in_or_equal($itemid, SQL_PARAMS_NAMED);
            $result = $DB->get_records_sql('SELECT DISTINCT rawname ' .
                ' FROM {tag_instance} ti LEFT JOIN {tag} t ON t.id=ti.tagid ' .
                ' WHERE component=\'block_exaport\' AND itemtype=\'block_exaportitem\' AND itemid ' . $whereitems .
                ' ' . ($orderby != '' ? ' ORDER BY ' . $orderby : ''),
                $paramitems);
        }
    } else {
        // Tags for one item.
        $result = $DB->get_records_sql('SELECT * ' .
            ' FROM {tag_instance} ti LEFT JOIN {tag} t ON t.id=ti.tagid ' .
            ' WHERE component=\'block_exaport\' AND itemtype=\'block_exaportitem\' AND itemid = ? ' .
            ($orderby != '' ? ' ORDER BY ' . $orderby : ''),
            array($itemid));
    }
    foreach ($result as &$tag) {
        $tags[] = $tag->rawname;
    }

    return $tags;
}

/**
 * Returns artefacts tagged with a specified tag.
 *
 * This is a callback used by the tag area block_exaport/block_exaportitem to search for artefacts
 * tagged with a specific tag.
 *
 * @param core_tag_tag $tag
 * @param bool $exclusivemode if set to true it means that no other entities tagged with this tag
 *             are displayed on the page and the per-page limit may be bigger
 * @param int $fromctx context id where the link was displayed, may be used by callbacks
 *            to display items in the same context first
 * @param int $ctx context id where to search for records
 * @param bool $rec search in subcontexts as well
 * @param int $page 0-based number of page being displayed
 * @return \core_tag\output\tagindex
 */
function block_exaport_get_tagged_items($tag, $exclusivemode = false, $fromctx = 0, $ctx = 0, $rec = 1, $page = 0) {
    global /*$OUTPUT, */
    $USER;
    $OUTPUT = block_exaport_get_renderer();
    $perpage = $exclusivemode ? 20 : 5;

    // Build the SQL query.
    /* $ctxselect = context_helper::get_preload_record_columns_sql('ctx'); */
    $query = "SELECT i.id, i.name, i.type, i.userid, cat.name AS categoryname, cat.id AS categoryid, i.courseid
                FROM {block_exaportitem} i
                LEFT JOIN {block_exaportitemcate} icat ON icat.itemid = i.id
                LEFT JOIN {block_exaportcate} cat ON icat.cateid = cat.id
                JOIN {tag_instance} tt ON i.id = tt.itemid
                WHERE tt.itemtype = :itemtype
                    AND tt.tagid = :tagid
                    AND tt.component = :component
                    AND i.id %ITEMFILTER%";

    $params = array('itemtype' => 'block_exaportitem', 'tagid' => $tag->id, 'component' => 'block_exaport');

    $totalpages = $page + 1;

    // Use core_tag_index_builder to build and filter the list of items.
    $builder = new core_tag_index_builder('block_exaport', 'block_exaportitem', $query, $params, $page * $perpage, $perpage + 1);
    $shareditems = block_exaport_get_items_shared_to_user($USER->id, true, null);
    if ($shareditems && is_array($shareditems)) {
        $shareditemuids = array_keys($shareditems);
    } else {
        $shareditemuids = [];
    }

    // access rules
    while ($item = $builder->has_item_that_needs_access_check()) {
        context_helper::preload_from_record($item);
        $courseid = $item->courseid;
        if (!$builder->can_access_course($courseid)) {
            $builder->set_accessible($item, false);
            continue;
        }
        $modinfo = get_fast_modinfo($builder->get_course($courseid));
        // Set accessibility of this item and all other items in the same course.
        $builder->walk(function($taggeditem) use ($courseid, $modinfo, $builder, $item, $shareditemuids, $USER) {
            //if ($taggeditem->courseid == $courseid) {
            $accessible = false;
            // TODO: check rules: courseid?,...
            if ($taggeditem->userid == $USER->id // owner of artifact
                || in_array($taggeditem->id, $shareditemuids) // shared items
            ) {
                $accessible = true;
            }
            $builder->set_accessible($taggeditem, $accessible);
            // }
        });
    }
    $items = $builder->get_items();
    if (count($items) > $perpage) {
        $totalpages = $page + 2; // We don't need exact page count, just indicate that the next page exists.
        array_pop($items);
    }

    // Build the display contents.
    if ($items) {
        $content = '';
        $tagfeed = new core_tag\output\tagfeed();
        foreach ($items as $item) {
            // only accessible items
            // TODO: check rules: courseid?,...
            if ($item->userid != $USER->id // owner of artifact
                && !in_array($item->id, $shareditemuids) // shared items
            ) {
                continue;
            }

            $itemurl = new moodle_url('/blocks/exaport/shared_item.php',
                array('itemid' => $item->id, 'access' => 'portfolio/id/' . $item->userid));
            $itemname = format_string($item->name, true);
            $itemname = html_writer::link($itemurl, $itemname);
            $categoryname = $item->categoryname;
            $iconsrc = new moodle_url('/blocks/exaport/item_thumb.php', array('item_id' => $item->id));
            $icon = html_writer::link($itemurl, html_writer::empty_tag('img', array('src' => $iconsrc, 'style' => 'height: 100%;')));
            $tagfeed->add($icon, $itemname, $categoryname);
        }

        $content .= $OUTPUT->render_from_template('core_tag/tagfeed',
            $tagfeed->export_for_template($OUTPUT));

        return new core_tag\output\tagindex($tag, 'block_exaport', 'block_exaportitem', $content,
            $exclusivemode, $fromctx, $ctx, $rec, $page, $totalpages);
    }
}

function block_exaport_securephrase_viewemail(&$view, $email) {
    // Secure phrase relates to the email.
    return substr(sha1(rand() . $view->id . $email . time() . rand()), rand(0, 7), 32);
}

function block_exaport_mix_images($sourceimages = array()) {
    global $PAGE, $CFG;
    $width = 90;
    $height = 90;
    $tempimages = array();
    // $fs = get_file_storage();
    $PAGE->set_context(context_system::instance());
    $output = block_exaport_get_renderer();
    // $themedir = $output->get_theme_dir();
    $pixdir = $CFG->dirroot . '/pix/';

    $circlepointcoordinates = function($countallpoints, $currentpoint, $iconwidth, $iconheight) use ($width, $height) {
        $radius = ceil(min($width, $height) / 4);
        $alpha = 360 / $countallpoints;
        $angle = $alpha * $currentpoint;
        $x = ceil($radius * cos(deg2rad($angle)));
        $y = ceil($radius * sin(deg2rad($angle)));
        // with using of image axis
        $x = $x + ceil($width / 2);
        $y = $y + ceil($height / 2);
        // correction by icon sizes
        $x = $x - ceil($iconwidth / 2);
        $y = $y - ceil($iconheight / 2);
        return array($x, $y);
    };

    foreach ($sourceimages as $image) {
        if (!$image) {
            continue;
        }
        // $imagefile = $image->getFile
        if ($image->is_valid_image()) {
            // $tempfile = $fs->create_file_from_pathname($image, $image->filepath);
            $tempimgcontent = $image->get_content();
        } else {
            // $tempfile = $output->image_url(file_file_icon($image, 90));
            $tempfile = $pixdir . file_file_icon($image, $width) . '.png';
            $tempimgcontent = file_get_contents($tempfile);
        }
        if ($t = imagecreatefromstring($tempimgcontent)) {
            $tempimages[] = $t;
        }
    }
    if (count($tempimages) > 0) {
        $resimage = imagecreatetruecolor($width, $height);
        // imagesavealpha($resimage, true);
        // $trans_background = imagecolorallocatealpha($resimage, 0, 0, 0, 127);
        $black = imagecolorallocate($resimage, 0, 0, 0);
        imagefill($resimage, 0, 0, $black);
        imagecolortransparent($resimage, imagecolorallocate($resimage, 0, 0, 0));
        /** @var resource tmpimg */
        $copy = 0;
        // subicon sizes
        $imagecount = count($tempimages);
        switch ($imagecount) {
            case 2:
                $proportion = 60;
                break;
            case 3:
                $proportion = 50;
                break;
            default:
                $proportion = 40;
                break;
        }
        // $proportion = 40;
        $newwidth = ceil($width * $proportion / 100);
        $newheight = ceil($height * $proportion / 100);
        // round mask
        $mask = imagecreatetruecolor($newwidth, $newheight);
        $black = imagecolorallocate($mask, 0, 0, 0);
        $magenta = imagecolorallocate($mask, 255, 0, 255);
        $white = imagecolorallocate($mask, 255, 255, 255);
        $gray = imagecolorallocate($mask, 230, 230, 230);
        imagefill($mask, 0, 0, $magenta);
        $r = min($newwidth, $newheight);
        // with the border
        imagefilledellipse($mask, ($newwidth / 2), ($newheight / 2), $r, $r, $gray);
        imagefilledellipse($mask, ($newwidth / 2), ($newheight / 2), $r - 2, $r - 2, $white);
        imagefilledellipse($mask, ($newwidth / 2), ($newheight / 2), $r - 5, $r - 5, $black); // for white circle border
        imagecolortransparent($mask, $black);
        foreach ($tempimages as $tmpimg) {
            $sizex = imagesx($tmpimg);
            $sizey = imagesy($tmpimg);
            $centerx = ceil($sizex / 2);
            $centery = ceil($sizey / 2);
            $ratio = $sizex / $sizey; // width/height
            // wee need to have smallest side = newsize ($newwidth or $newheight)
            if ($sizex > $sizey) {
                $sizex = ceil($sizex - ($sizey * abs($ratio - $newwidth / $newheight)));
            } else {
                $sizey = ceil($sizey - ($sizey * abs($ratio - $newwidth / $newheight)));
            }

            $newtmpimg = imagecreatetruecolor($newwidth, $newheight);
            // crop icon to small size (from center)
            imagecopyresampled($newtmpimg, $tmpimg, 0, 0, ceil($centerx - ($sizex / 2)), ceil($centery - ($sizey / 2)), $newwidth, $newheight, $sizex, $sizey);
            imagedestroy($tmpimg);
            $tmpimg = $newtmpimg;
            imagecolortransparent($tmpimg, imagecolorallocate($tmpimg, 255, 0, 255));
            imagecopymerge($tmpimg, $mask, 0, 0, 0, 0, $newwidth, $newheight, 100);

            // position calculating (line)
            // $pos_x = ceil($copy * $newwidth / 1.75);
            // $pos_y = ceil($copy * $newwidth / 1.75);

            // insert via circle points
            list ($pos_x, $pos_y) = $circlepointcoordinates($imagecount, $copy, $newwidth, $newheight);
            imagecopy($resimage, $tmpimg, $pos_x, $pos_y, 0, 0, $newwidth, $newheight);
            $copy++;
        }
        // return result image
        header('Content-Type: image/png');
        imagepng($resimage);
        // free memory!
        imagedestroy($resimage);
        foreach ($tempimages as $tmpimg) {
            imagedestroy($tmpimg);
        }

    }
    return true;
}

/**
 * clean HTML code for next displaying. Must be modified more and more if need
 * @param string $content
 * @param string $format
 * @return string
 */
function block_exaport_html_secure($content = '', $format = FORMAT_HTML) {
    $content = format_text($content, $format, ['newlines' => false]);
    return $content;
}

require_once($CFG->libdir . '/formslib.php');

class BlockExaportMoodleQuickForm extends MoodleQuickForm {

    public function add_exaport_help_button($elementname, $identifier, $component = 'block_exaport', $linktext = '', $suppresscheck = false) {
        $sm = get_string_manager();
        if (!$sm->string_exists($identifier . '_help', 'block_exaport')) {
            $element = $this->_elements[$this->_elementIndex[$elementname]];
            $element->_helpbutton = '<span class="exaportHelpButtonMarker" style="display: none;">' . $identifier . '_help ==and== ' . $identifier . '</span>';
        } else {
            return parent::addHelpButton($elementname, $identifier, $component, $linktext, $suppresscheck);
        }
    }

}


abstract class block_exaport_moodleform extends moodleform {

    // copy of original __constract, but changed _form class (merged from Moodle 3.2 and 3.9)
    public function __construct($action = null, $customdata = null, $method = 'post', $target = '', $attributes = null, $editable = true,
        $ajaxformdata = null) {
        global $CFG, $FULLME;
        // no standard mform in moodle should allow autocomplete with the exception of user signup
        if (empty($attributes)) {
            $attributes = array('autocomplete' => 'off');
        } else if (is_array($attributes)) {
            $attributes['autocomplete'] = 'off';
        } else {
            if (strpos($attributes, 'autocomplete') === false) {
                $attributes .= ' autocomplete="off" ';
            }
        }

        if (empty($action)) {
            // do not rely on PAGE->url here because dev often do not setup $actualurl properly in admin_externalpage_setup()
            $action = strip_querystring($FULLME);
            if (!empty($CFG->sslproxy)) {
                // return only https links when using SSL proxy
                $action = preg_replace('/^http:/', 'https:', $action, 1);
            }
            // TODO: use following instead of FULLME - see MDL-33015
            // $action = strip_querystring(qualified_me());
        }
        // Assign custom data first, so that get_form_identifier can use it.
        $this->_customdata = $customdata;
        $this->_formname = $this->get_form_identifier();
        $this->_ajaxformdata = $ajaxformdata;
        // CUSTOM MoodleQuickForm
        $this->_form = new BlockExaportMoodleQuickForm($this->_formname, $method, $action, $target, $attributes, $ajaxformdata);
        // $this->_form = new MoodleQuickForm($this->_formname, $method, $action, $target, $attributes, $ajaxformdata);
        if (!$editable) {
            $this->_form->hardFreeze();
        }

        $this->definition();

        $this->_form->addElement('hidden', 'sesskey', null); // automatic sesskey protection
        $this->_form->setType('sesskey', PARAM_RAW);
        $this->_form->setDefault('sesskey', sesskey());
        $this->_form->addElement('hidden', '_qf__' . $this->_formname, null);   // form submission marker
        $this->_form->setType('_qf__' . $this->_formname, PARAM_RAW);
        $this->_form->setDefault('_qf__' . $this->_formname, 1);
        $this->_form->_setDefaultRuleMessages();

        // Hook to inject logic after the definition was provided.
        if (method_exists($this, 'after_definition')) {
            $this->after_definition();
        }

        // we have to know all input types before processing submission ;-)
        $this->_process_submission($method);
    }

}

function block_exaport_get_all_categories_for_user($userid) {
    global $DB;
    $categorycolumns = g::$DB->get_column_names_prefixed('block_exaportcate', 'c');
    $categories = $DB->get_records_sql("
        SELECT
            {$categorycolumns}
            , COUNT(DISTINCT i.id) AS item_cnt
        FROM {block_exaportcate} c
        LEFT JOIN {block_exaportitemcate} ic ON ic.cateid = c.id
        LEFT JOIN {block_exaportitem} i ON i.id = ic.itemid AND " . block_exaport_get_item_where() . "
        WHERE c.userid = ?
        GROUP BY
            {$categorycolumns}
        ORDER BY c.name ASC
    ", array($userid));
    return $categories;
}

function block_exaport_get_all_categories_for_user_simpletree_selectbox($userid, $selectName = '', $selectId = '') {
    global $DB;
    $content = '<select ' . ($selectId ? 'id="' . $selectId . '" ' : '') . ($selectName ? 'name="' . $selectName . '" ' : '') . '>';
    $content .= '<option value="0">Root</option>';
    // get ALL categories. Simple list
    $cats = $DB->get_records_sql('
        SELECT id, pid, name
        FROM {block_exaportcate} c
        WHERE c.userid = ?
        ORDER BY c.name ASC
    ', array($userid));
    // convert the list into the simple "tree" list. Starts from level 0
    function buildTree(array &$categories, $parentId = 0, $level = 1) {
        $treeString = '';
        foreach ($categories as $key => $category) {
            if ($category->pid == $parentId) {
                $treeString .= '<option value="' . $category->id . '">' . str_repeat("&nbsp;", $level * 3) . htmlspecialchars($category->name) . "</option>";
                $treeString .= buildTree($categories, $category->id, $level + 1);
            }
        }
        return $treeString;
    }

    $treeViewOptions = buildTree($cats);
    $content .= $treeViewOptions;
    $content .= '</select>';

    return $content;
}


/**
 * convert categories and artifacts into tree
 * @param integer $userid
 * @param bool $with_artifacts
 */
function block_exaport_user_categories_into_tree($userid, $with_artifacts = false, $for_privacy = false) {
    global $DB;
    /*$return_tree = array();
    if ($cat_tree === null) {
      //$cat_tree = array_merge(['0' => block_exaport_get_root_category()], block_exaport_get_all_categories_for_user($userid)); // start with ALL categories
        $cat_tree = block_exaport_get_all_categories_for_user($userid); // start with ALL categories
        $return_tree = block_exaport_get_root_category();
        $return_tree->subcategories = block_exaport_user_categories_into_tree($userid, $cat_tree, 0);
    } else {
        # Traverse the tree and search for direct children of the root
        foreach ($cat_tree as $cat_id => $category) {
           $newCategoryEntry = clone $category;
        // $cat_id = $category->id;
            if ($category->pid == $rootId) {
                unset($cat_tree[$cat_id]); // we do not need it in next iterations
                $newCategoryEntry->subcategories = block_exaport_user_categories_into_tree($userid, $cat_tree, $category->pid);
                $return_tree[$cat_id] = $newCategoryEntry;
            }

        }
    } */
    // without recursions
    $references = [];
    $return_tree = [];
    $cat_tree = ['0' => block_exaport_get_root_category()] + block_exaport_get_all_categories_for_user($userid); // start with ALL categories
    // TODO: here is cleaning of all parameters which is not saw for the user. Is this right?
    $clean_category_parameters = ['id', 'pid', 'userid', 'courseid', 'subjid', 'topicid', 'source', 'sourceid', 'parent_ids', 'parent_titles', 'stid',
        'sourcemod', 'name_short', 'item_cnt'];
    $clean_item_parameters = ['id', 'userid', 'courseid', 'sortorder', 'beispiel_url', 'langid', 'beispiel_angabe', 'source', 'sourceid',
        'iseditable', 'example_url', 'parentid', 'exampid'];

    foreach ($cat_tree as $cat_id => &$category) {
        if (!array_key_exists($cat_id, $references)) {
            $references[$cat_id] =& $category;
        }
        $category->subcategories = [];
        if ($with_artifacts) {
            $items = block_exaport_get_items_by_category_and_user($userid, $cat_id);
            if ($for_privacy) {
                foreach ($items as &$item) {
                    $item->timemodified = transform::datetime(@$item->timemodified);
                    $comments = block_exaport_get_comments_for_item($item->id);
                    if ($comments && count($comments) > 0) {
                        foreach ($comments as &$comment) {
                            $comment->timemodified = transform::datetime(@$comment->timemodified);
                            // Use helper function to respect privacy
                            $comment->fromUser = block_exaport_get_comment_author_name($comment->userid);
                            unset($comment->userid);
                            unset($comment->id);
                            unset($comment->itemid);
                        }
                        $item->comments = $comments;
                    }
                    if (block_exaport_check_competence_interaction()) {
                        $comps = block_exaport_get_active_comps_for_item($item);
                        if ($comps && is_array($comps) && array_key_exists('descriptors', $comps)) {
                            $competencies = $comps['descriptors'];
                        } else {
                            $competencies = null;
                        }

                        if ($competencies) {
                            $competenciesoutput = "";
                            foreach ($competencies as $competence) {
                                $competenciesoutput .= $competence->title . '<br>';
                            }
                            $item->competences = $competenciesoutput;
                        }
                    }
                    foreach ($clean_item_parameters as $param) {
                        if (property_exists($item, $param)) {
                            unset($item->{$param});
                        }
                    }
                }
            }
            $category->items = $items;
        }
        if ($cat_id == 0) { // only single Root
            unset($category->pid);
            unset($category->url);
            unset($category->item_cnt);
            $return_tree[0] =& $category;
        } else {
            $references[$category->pid]->subcategories[$cat_id] =& $category;
            if ($for_privacy) {
                // clean properties for readable data in privacy report
                $category->timemodified = transform::datetime(@$category->timemodified);
                foreach ($clean_category_parameters as $param) {
                    if (property_exists($category, $param)) {
                        unset($category->{$param});
                    }
                }
            }
        }

    }

    return $return_tree;
}


function block_exaport_get_items_by_category_and_user($userid, $categoryfilter, $sort = '', $withShared = false, $includesubcategories = []) {
    global $DB;
    $params = [];
    if ($categoryfilter === null) {
        // All items regardless of category (used by flat mode).
        $where = ' 1=1 ';
    } else if (is_array($categoryfilter)) {
        // We reach this branch ONLY when a caller passes an explicit array of category IDs.
        // On `experimental` that happens in exactly 3 flat-mode situations (via load_flat_items):
        //
        //   1. type='mine', flat, "show other users" TICKED
        //      -> $categoryfilter = the CURRENT user's own category IDs.
        //         Combined with $withShared=true (see below), this returns the user's items in
        //         those categories PLUS other users' items placed into those (my) categories,
        //         i.e. categories I own and shared out to them.
        //
        //   2. type='shared', flat
        //      -> $categoryfilter = the categories that OTHER users shared TO me.
        //         Restricts to items living in exactly those shared categories.
        //
        //   3. type='extern_category', flat (external hash access, $owneronly=true)
        //      -> $categoryfilter = the allowed shared subtree; restricts to that subtree only.
        //
        // IMPORTANT: this branch is a pure "item must live in one of these categories" filter.
        // Items that are UNCATEGORIZED (no row in {block_exaportitemcate}) are intentionally
        // EXCLUDED here, because the EXISTS(...) below can never match them. That is CORRECT for
        // cases 2 and 3 (an uncategorized item does not belong to any shared/external category and
        // must not appear). It is NOT a bug in this branch.
        //
        // The one place where "drop uncategorized" is undesirable is case 1 (the 'mine' view),
        // where the user also expects their own root/uncategorized items. That requirement is
        // handled OUTSIDE this branch (in the caller / view_items.php) by additionally loading
        // the user's own uncategorized items — do NOT "fix" it here by adding an OR for
        // uncategorized items, or you would leak owner uncategorized items into the shared (2)
        // and external (3) views.

        if (empty($categoryfilter)) {
            $where = ' 1=0 ';
        } else {
            [$insql, $inparams] = $DB->get_in_or_equal($categoryfilter, SQL_PARAMS_QM);
            $where = " EXISTS (
                SELECT 1
                  FROM {block_exaportitemcate} ic
                 WHERE ic.itemid = i.id
                   AND ic.cateid $insql
            ) ";
            $params = array_merge($params, $inparams);
        }
    } else if ($categoryfilter > 0) {
        // Collect all category IDs to filter on.
        $catids = array_merge([$categoryfilter], $includesubcategories);
        [$insql, $inparams] = $DB->get_in_or_equal($catids, SQL_PARAMS_QM);
        $where = " EXISTS (
            SELECT 1
              FROM {block_exaportitemcate} ic
             WHERE ic.itemid = i.id
               AND ic.cateid $insql
        ) ";
        $params = array_merge($params, $inparams);
    } else {
        // Uncategorized items: no entry in the itemcate table. This is DIFFERENT to "all items" which is used in the flat mode.
        $where = ' NOT EXISTS (
            SELECT 1 FROM {block_exaportitemcate} ic WHERE ic.itemid = i.id
        ) ';
    }
    if ($withShared) {
        if (is_array($categoryfilter) || $categoryfilter > 0) {
            // TODO: just shows ALL items?? ... it shows all items from THAT category. If it was shared once or currently is shared, it can contain entries from other users.
            // add items from other users if the category is shared
        } else {
            // only own
            $where .= ' AND i.userid = ? ';
            $params[] = $userid;
        }
    } else {
        $where .= ' AND i.userid = ? ';
        $params[] = $userid;
    }
    $where .= " AND " . block_exaport_get_item_where() . " ";
    $items = $DB->get_records_sql("
            SELECT DISTINCT i.*, COUNT(com.id) As comments
            FROM {block_exaportitem} i
            LEFT JOIN {block_exaportitemcomm} com on com.itemid = i.id
            WHERE $where
            GROUP BY i.id, i.userid, i.type, i.name, i.url, i.intro,
                i.attachment, i.timemodified, i.courseid, i.shareall, i.externaccess,
                i.externcomment, i.sortorder, i.isoez, i.fileurl, i.beispiel_url,
                i.exampid, i.langid, i.beispiel_angabe, i.source, i.sourceid,
                i.iseditable, i.example_url, i.parentid
            $sort
        ", $params);

    return $items;
}

function block_exaport_get_comments_for_item($itemid) {
    global $DB;
    $comments = $DB->get_records("block_exaportitemcomm", ['itemid' => $itemid], 'timemodified DESC');
    return $comments;
}

function block_exaport_get_view_layout_style_from_settings($view, $styleFor = 'shared_view') {
    global $CFG;

    // Get layout options from exaport settings
    $layoutSettings = @$CFG->block_exaport_layout_settings;
    if ($layoutSettings) {
        $layoutSettings = unserialize($layoutSettings);
    } else {
        $layoutSettings = [];
    }

    if (@$CFG->block_exaport_allow_custom_layout && $view->layout_settings) {
        $viewLayoutSettings = unserialize($view->layout_settings);
        foreach ($viewLayoutSettings as $settingName => $value) {
            // we need this foreach because '-1' is for default (so - from exaport settings) value
            switch ($settingName) {
                case 'customCss':
                    if (trim($value)) {
                        // ADD custom CSS to existing
                        $layoutSettings[$settingName] .= $value;
                    }
                    break;
                default:
                    if ($value != -1) {
                        $layoutSettings[$settingName] = $value;
                    }
            }
        }
    }

    $layoutSettings = array_filter($layoutSettings);
    if (!$layoutSettings) {
        return '';
    }
    $style = '<style>';
    $style .= '/* Custom view styles */';
    switch ($styleFor) {
        case 'edit_form': // do we need it?
            /*if (@$layoutSettings['header_fontSize'] != -1) {
                $style .= '
                    #exaport .item .header > .body,
                    #exaport .item .header > .headerText
                                        {font-size: '.$layoutSettings['header_fontSize'].'rem;}
                    ';
            }
            if (@$layoutSettings['text_fontSize'] != -1) {
                $style .= '#exaport .item :not(.header) .body {font-size: '.$layoutSettings['text_fontSize'].'rem;}';
            }*/
            break;
        case 'shared_view':
            if (@$layoutSettings['header_fontSize'] != -1) {
                $style .= '
                    #exaport #view .header {
                        font-size: ' . $layoutSettings['header_fontSize'] . 'rem;
                    }';
                $style .= "\r\n";
            }
            if (@$layoutSettings['headerBold']) {
                $style .= '
                    #exaport #view .header {
                        font-weight: bold;
                    }
                    ';
                $style .= "\r\n";
            }
            if (@$layoutSettings['text_fontSize'] != -1) {
                $style .= '#exaport #view .view-personal-information,
                            #exaport #view .view-text,
                            #exaport #view .view-item,
                            #exaport #view .view-cv-information
                    {
                        font-size: ' . $layoutSettings['text_fontSize'] . 'rem;
                    }';
                $style .= "\r\n";
            }
            if (@$layoutSettings['header_borderWidth'] != -1) {
                if (!$layoutSettings['header_borderWidth']) { // zero
                    $styleVal = 'border-bottom: none !important;';
                } else {
                    $styleVal = 'border-bottom: solid ' . $layoutSettings['header_borderWidth'] . 'px #dddddd !important;';
                }
                $style .= '#exaport #view .header { ' . $styleVal . ' }';
                $style .= "\r\n";
            }
            if (@$layoutSettings['block_borderWidth'] != -1) {
                if (!@$layoutSettings['block_borderWidth']) { // zero
                    $styleVal = 'border: none !important;';
                } else {
                    $styleVal = 'border: solid ' . $layoutSettings['block_borderWidth'] . 'px #dddddd !important;';
                }
                $style .= '#exaport #view .view-personal-information,
                            #exaport #view .view-text,
                            #exaport #view .view-item,
                            #exaport #view .view-cv-information
                    {
                        ' . $styleVal . '
                    }';
                $style .= "\r\n";
            }
            if (@$layoutSettings['customCss']) {
                $style .= $layoutSettings['customCss'];
                $style .= "\r\n";
            }
            break;
    }
    $style .= '</style>';
    return $style;
}

function block_exaport_layout_fontsizes() {
    $fontSizes = [
        '-1' => 'default',
        '0.25' => '25%',
        '0.5' => '50%',
        '0.75' => '75%',
        '1' => '100%',
        '1.25' => '125%',
        '1.5' => '150%',
        '1.75' => '175%',
        '2.0' => '200%',
        '2.25' => '225%',
        '2.5' => '250%',
    ];
    return $fontSizes;
}

function block_exaport_layout_borderwidths() {
    $borderWidths = [
        '-1' => 'default',
        '0' => 'none',
        '1' => '1px',
        '2' => '2px',
        '3' => '3px',
        '4' => '4px',
        '5' => '5px',
    ];
    return $borderWidths;
}

/**
 * @param $content
 * @param string|object $accessOrView
 * @param $forAttributes
 * @return array|mixed|string|string[]|null
 */
function block_exaport_add_view_access_parameter_to_url($content, $accessOrView, $forAttributes = ['src']) {
    global $USER, $DB;
    if (!$accessOrView) {
        return $content;
    }
    if (is_object($accessOrView)) {
        if (empty($accessOrView->id)) {
            return $content;
        }
        $access = 'id/' . $USER->id . '-' . $accessOrView->id;
        $accessOrView = $access; // to check the access to the view again
    }
    // check access
    if (is_string($accessOrView)) {
        if (strpos($accessOrView, 'resume') !== false) {
            $resumeattrs = explode('/', $accessOrView);
            $resumeid = $resumeattrs[1];
            $resume = $DB->get_record('block_exaportresume', array("id" => $resumeid));
            if ($resume->user_id == $USER->id && $resume->user_id == $resumeattrs[2]) {
                $access = $accessOrView;
            }
        } else {
            $view = block_exaport_get_view_from_access($accessOrView);
            $access = $accessOrView;
            if (!$view) {
                return $content;
            }
        }
    }
    if (!$access) {
        return $content;
    }
    $addParams = [
        'access' => $access,
    ];
    $pattern = '/(' . implode('|', $forAttributes) . ')=["\']([^"\']+)["\']/';
    $content = preg_replace_callback($pattern, function($matches) use ($addParams) {
        $url = $matches[2];
        $parsedUrl = parse_url($url);
        $query = isset($parsedUrl['query']) ? $parsedUrl['query'] : '';
        parse_str($query, $urlParams);
        $urlParams = array_merge($addParams, $urlParams); // If 'access' parameter exists - keep it, not change
        $parsedUrl['query'] = http_build_query($urlParams);
        $newUrl = $parsedUrl['scheme'] . '://' . $parsedUrl['host'] . $parsedUrl['path'] . '?' . $parsedUrl['query'];
        return $matches[1] . '="' . $newUrl . '"';
    }, $content);

    return $content;
}

/**
 * Right now we can use only FREE icons. So, use https://fontawesome.com/icons/ to choose what you need
 * @param string $icon fontAwesome class
 * @param string $iconStyle fontAwesome style: regular, solid, light, duotone, thin
 * @param integer $iconSize fontAwesome class to change icon size: 0-do not use fa-size; 1,2,3,4,...
 * @param array $addClasses add classes to the icon tag <i> (used for additional fa-configuration)
 * @param array $styles add styles to the icon tag <i>
 * @param array $iconAttributes add custom tag attribute to the icon tag <i> (used for additional fa-configuration)
 * @param string $action add action icon into the main icon. simple: add, up, ...
 * @param array $actionClasses add classes to the 'action' icon tag
 * @param array $actionStyles add styles to the 'action' icon tag
 * @param array $actionAttributes add custom tag attribute to the 'action' tag <i>
 * @param array $iconContainerClasses add classes to the icon container. useful to our custom CSS rules (:hover or other)
 * @return string
 */
function block_exaport_fontawesome_icon($icon, $iconStyle = 'regular', $iconSize = 2, $addClasses = [], $styles = [], $iconAttributes = [],
    $action = '', $actionClasses = [], $actionStyles = [], $actionAttributes = [], $iconContainerClasses = []) {
    $iconContent = '';
    $getStylesAttr = function($styles) {
        $addStyle = '';
        if ($styles) {
            $addStyle = 'style="';
            foreach ($styles as $prop => $val) {
                $addStyle .= $prop . ': ' . $val . '; ';
            }
            $addStyle .= '"';
        }
        return $addStyle;
    };
    $customAttributes = function($attrs) {
        $returnAttrs = '';
        if ($attrs) {
            foreach ($attrs as $attrName => $attrVal) {
                $returnAttrs .= ' ' . $attrName . ' = "' . $attrVal . '" ';
            }
        }
        return $returnAttrs;
    };

    // Icon container.
    $iconContent .= '<span class="exaport-icon fa-layers fa-fw ' . ($iconSize !== null ? 'fa-' . $iconSize . 'x ' : '') . implode(' ', $iconContainerClasses) . '">';
    // Icon
    $iconContent .= '<i class="fa-' . $iconStyle . ' fa-' . $icon . ' ' . implode(' ', $addClasses) . '" ' . $getStylesAttr($styles) . ' ' . $customAttributes($iconAttributes) . '></i>';
    // Action
    switch ($action) {
        case 'add': // "add" icon (+)
            $defaultAttrs = ['data-fa-transform' => 'shrink-7 down-4 right-4'];
            $actionAttributes = array_merge($defaultAttrs, $actionAttributes);
            // add white circle below plus
            $stylesCircle = ['color' => '#ffffff'];
            $iconContent .= '<i class="fa-solid fa-circle" ' . $customAttributes($actionAttributes) . ' ' . $getStylesAttr($stylesCircle) . '></i>';
            // add plus icon
            $defaultStyles = ['color' => '#ef990f'];
            $actionStyles = array_merge($defaultStyles, $actionStyles);
            $iconContent .= '<i class="fa-solid fa-circle-plus" ' . $customAttributes($actionAttributes) . ' ' . $getStylesAttr($actionStyles) . '></i>';
            break;
        case 'up': // "up" icon. useful for folder-up
            $defaultAttrs = ['data-fa-transform' => 'shrink-8 down-5 right-4'];
            $actionAttributes = array_merge($defaultAttrs, $actionAttributes);
            // add white circle below plus
            $stylesCircle = ['color' => '#ffffff'];
            $iconContent .= '<i class="fa-solid fa-circle" ' . $customAttributes($actionAttributes) . ' ' . $getStylesAttr($stylesCircle) . '></i>';
            $defaultStyles = ['color' => '#ef990f'];
            $actionStyles = array_merge($defaultStyles, $actionStyles);
            $iconContent .= '<i class="fa-solid fa-circle-up" ' . $customAttributes($actionAttributes) . ' ' . $getStylesAttr($actionStyles) . '></i>';
            break;
        case 'edit': // "pen" icon.
            $defaultStyles = ['color' => '#777777'];
            $actionStyles = array_merge($defaultStyles, $actionStyles);
            $defaultAttrs = ['data-fa-transform' => 'shrink-8 down-1 right-6'];
            $actionAttributes = array_merge($defaultAttrs, $actionAttributes);
            $iconContent .= '<i class="fa-solid fa-pen" ' . $customAttributes($actionAttributes) . ' ' . $getStylesAttr($actionStyles) . '></i>';
            break;
    }

    // Close the container
    $iconContent .= '</span>';


    return $iconContent;
}

function block_exaport_item_icon_type_options($itemtype) {
    // Icon with the type of the item
    switch ($itemtype) {
        case 'link':
            $iconTypes = 'link';
            $st = 'solid';
            break;
        case 'file':
            $iconTypes = 'file-lines';
            $st = 'regular';
            break;
        default:
            $iconTypes = 'note-sticky';
            $st = 'regular';
            break;
    }
    return ['iconName' => $iconTypes, 'iconStyle' => $st];
}

/**
 * Canonical Exaport icon mapping for an entry (entity) type.
 *
 * These are the same symbols that are used for the rows of the details/table view
 * in view_items.php: an open outlined folder for categories, a layered stack for
 * views/collections and the item type icon (note, file, link) for items.
 *
 * @param string $entrytype 'category', 'view' or 'item'.
 * @param string $itemtype  Item type ('note', 'file', 'link', ...), only used for items.
 * @return array ['iconName' => string, 'iconStyle' => string]
 */
function block_exaport_entry_icon_type_options($entrytype, $itemtype = '') {
    switch ($entrytype) {
        case 'category':
            return ['iconName' => 'folder-open', 'iconStyle' => 'regular'];
        case 'view':
            return ['iconName' => 'layer-group', 'iconStyle' => 'solid'];
        case 'item':
        default:
            return block_exaport_item_icon_type_options($itemtype);
    }
}


/**
 * Add icon pack JS/CSS code. BE careful with edit forms. There are possible already existing icons from Moodle
 * @param bool $limitFaToExaportContent limit fontawesome icons only for content from exabis eportfolio. Useful if there is a conflict with icons.
 * @return void
 */
function block_exaport_add_iconpack($limitFaToExaportContent = true) {
    global $PAGE;

    if ($limitFaToExaportContent) {
        $PAGE->requires->js('/blocks/exaport/javascript/exaport_fa.js');
    }

    // add font awesome
    $PAGE->requires->js('/blocks/exaport/pix/icons/fontawesome/js/all.min.js');
    // add boxicons
    //$PAGE->requires->css('/blocks/exaport/pix/icons/boxicons/css/boxicons.min.css');
}

/**
 * Get the site default item list layout.
 *
 * @return string
 */
function block_exaport_get_default_layout(): string {
    $value = get_config('block_exaport', 'default_layout');
    return in_array($value, ['folder', 'flat'], true) ? $value : 'folder';
}

/**
 * Get the site default item list presentation.
 *
 * @return string
 */
function block_exaport_get_default_folderlayout(): string {
    $value = get_config('block_exaport', 'default_folderlayout');
    return in_array($value, ['tiles', 'details'], true) ? $value : 'tiles';
}

/**
 * Whether users can override the site's item list layout defaults.
 *
 * @return bool
 */
function block_exaport_item_list_layout_changes_allowed(): bool {
    return (bool)(get_config('block_exaport')->allow_item_list_layout_changes ?? true);
}

function block_exaport_use_bootstrap_layout() {
    return (bool)(strpos(block_exaport_used_layout(), 'bootstrap') !== false);
}

function block_exaport_used_layout() {
    global $CFG;

    //    return @$CFG->block_exaport_used_layout ?: 'clean_old';
    return @$CFG->block_exaport_used_layout ?: 'moodle_bootstrap';
}

/**
 * returns only MY views
 * @return array
 * @throws dml_exception
 */
function block_exaport_get_my_views() {
    global $DB, $USER;
    $query = 'SELECT *
            FROM {block_exaportview}
            WHERE userid = ?
            ORDER BY name, timemodified';
    $views = $DB->get_records_sql($query, array($USER->id));

    return $views;
}

/**
 * Create a portfolio artifact from an assignment with feedback
 *
 * This is the shared function used by both import paths (direct import and portfolio export)
 * to create portfolio artifacts from Moodle assignments with teacher feedback.
 *
 * @param object $assignment Assignment data with properties: aid, assignment, name, coursename
 * @param stored_file|null $file Optional submission file to attach
 * @param int $categoryid Category ID for the artifact (default: 0 = main)
 * @param int $courseid Course ID
 * @param string|null $onlinetext Optional online text content
 * @return int The created item ID
 */
function block_exaport_create_item_from_assignment($assignment, $file = null, $categoryid = 0, $courseid = 0, $onlinetext = null) {
    global $USER, $DB;

    $transaction = $DB->start_delegated_transaction();

    // Create the portfolio item using assignment name
    $item = new stdClass();
    $item->userid = $USER->id;
    $item->name = $assignment->name; // Use assignment name, not filename
    $item->type = $file ? 'file' : 'note'; // file if submission exists, otherwise note
    $item->intro = $onlinetext ? $onlinetext : ''; // Use online text if provided
    $item->courseid = $courseid;
    $item->timemodified = time();
    $item->url = '';
    $item->attachment = '';

    // Insert the item
    $item->id = $DB->insert_record('block_exaportitem', $item);

    // Store the selected submission as primary structured content, without a legacy duplicate.
    if ($file) {
        block_exaport_import_stored_file_into_content_block($item, $file);
    }

    // Sync category via the relation table.
    if ($categoryid > 0) {
        item_category_helper::sync_item_categories($item->id, [$categoryid]);
    }

    // Get course module
    $modassign = block_exaport_assignmentversion();
    $cm = get_coursemodule_from_instance($modassign->title, $assignment->aid);

    if ($cm) {
        // Add competences if applicable
        if (block_exaport_check_competence_interaction()) {
            $comps = $DB->get_records(BLOCK_EXACOMP_DB_COMPETENCE_ACTIVITY, array("activityid" => $cm->id));
            foreach ($comps as $comp) {
                $DB->insert_record(BLOCK_EXACOMP_DB_COMPETENCE_ACTIVITY,
                    array("activityid" => $item->id, "eportfolioitem" => 1, "compid" => $comp->descrid,
                        "activitytitle" => $item->name, "coursetitle" => $assignment->coursename ?? ''));
            }
        }

        // Add teacher feedback (both comment text and files)
        block_exaport_add_teacher_feedback_to_item($item->id, $cm, $assignment->assignment);
    }

    $transaction->allow_commit();

    if ($categoryid > 0) {
        // Notify only after the artifact and all of its required content committed successfully.
        exaport_send_category_notifications($categoryid, $courseid);
    }

    return $item->id;
}

/**
 * Add teacher feedback (comment text and files) to a portfolio item
 *
 * This function retrieves feedback from the teacher (grader) and adds it as a comment
 * on the portfolio item. It handles both feedback comment text and feedback files.
 *
 * @param int $itemid The portfolio item ID
 * @param object $cm Course module object
 * @param int $assignmentid The assignment ID
 */
function block_exaport_add_teacher_feedback_to_item($itemid, $cm, $assignmentid) {
    global $USER, $DB, $CFG;

    $modassign = block_exaport_assignmentversion();
    if (!$modassign->new) {
        // Legacy assignments not supported for feedback
        return;
    }

    $context = context_module::instance($cm->id);

    // Security check: Verify user can view this assignment
    if (!has_capability('mod/assign:view', $context, $USER->id)) {
        debugging('User does not have permission to view assignment feedback', DEBUG_DEVELOPER);
        return;
    }

    // Get assignment details
    $assignment = $DB->get_record('assign', array('id' => $assignmentid));
    if (!$assignment) {
        return;
    }

    // Get course for additional checks
    $course = $DB->get_record('course', array('id' => $assignment->course));
    if (!$course) {
        return;
    }

    // Use Moodle's assign API to check if feedback is viewable
    require_once($CFG->dirroot . '/mod/assign/locallib.php');
    $assign = new assign($context, $cm, $course);

    // Check if user can view their submission
    if (!$assign->can_view_submission($USER->id)) {
        debugging('User cannot view submission for this assignment', DEBUG_DEVELOPER);
        return;
    }

    $fs = get_file_storage();

    // Get the grade record for this assignment and user
    $grade = $DB->get_record('assign_grades',
        array('assignment' => $assignmentid, 'userid' => $USER->id),
        '*', IGNORE_MULTIPLE);

    if (!$grade) {
        return; // No grade/feedback
    }

    // Validate that grade has been saved/released (timemodified > 0)
    if (!$grade->timemodified || $grade->timemodified == 0) {
        debugging('Grade has not been saved or released yet', DEBUG_DEVELOPER);
        return;
    }

    // Check if grades are released using grade API
    $gradinginfo = grade_get_grades($course->id, 'mod', 'assign', $assignment->id, $USER->id);
    if (!empty($gradinginfo->items)) {
        $gradeitem = $gradinginfo->items[0];
        if (isset($gradeitem->grades[$USER->id]) && $gradeitem->grades[$USER->id]->hidden) {
            debugging('Grade is hidden, feedback not accessible', DEBUG_DEVELOPER);
            return; // Grade is hidden
        }
    }

    // Validate grader has appropriate role
    if ($grade->grader) {
        $gradercontext = context_course::instance($course->id);

        // Validate grader has teaching capability
        if (!has_capability('mod/assign:grade', $gradercontext, $grade->grader)) {
            debugging('Warning: Grade record has invalid grader ID - grader lacks mod/assign:grade capability', DEBUG_DEVELOPER);
            return;
        }

        // Prevent self-grading attribution
        if ($grade->grader == $USER->id) {
            debugging('Warning: Student cannot be grader of their own work', DEBUG_DEVELOPER);
            return;
        }
    }

    // Get feedback comment text
    $feedbackcomment = $DB->get_record('assignfeedback_comments',
        array('assignment' => $assignmentid, 'grade' => $grade->id));

    // Get feedback files
    $feedbackfilerecord = $DB->get_record('assignfeedback_file',
        array('assignment' => $assignmentid, 'grade' => $grade->id));

    $feedbackfiles = array();
    if ($feedbackfilerecord) {
        $feedbackfiles = $fs->get_area_files($context->id, 'assignfeedback_file', 'feedback_files',
            $grade->id, 'filename', false);
    }

    // Only create comment if there's feedback text or files
    if (($feedbackcomment && !empty(trim($feedbackcomment->commenttext))) || !empty($feedbackfiles)) {
        // Check if grader identity should be hidden
        // Use assign API to respect privacy settings
        $showgrader = true;

        // Check if grader identity is hidden from students (is_hidden_grader setting)
        if ($assign->is_hidden_grader()) {
            // When grader identity is hidden, check if student has permission to see grader
            $showgrader = has_capability('mod/assign:showhiddengrader', $context, $USER->id);
        }

        // Determine grader userid for comment
        // Use special value -1 to indicate hidden grader (avoids exposing real userid)
        if ($showgrader && !empty($grade->grader)) {
            $commentuserid = $grade->grader; // Use teacher's real ID
        } else {
            // Use -1 to indicate grader identity is hidden
            // Display code will check for this and show "Hidden grader"
            $commentuserid = -1;
        }

        // Create comment entry
        $comment = new stdClass();
        $comment->itemid = $itemid;
        $comment->userid = $commentuserid;
        $comment->timemodified = time();

        // Build comment text
        $commenttext = get_string('feedbackfromteacher', 'block_exaport');
        if ($feedbackcomment && !empty(trim($feedbackcomment->commenttext))) {
            $commenttext .= "\n\n" . $feedbackcomment->commenttext;
        }
        $comment->entry = $commenttext;

        $comment->id = $DB->insert_record('block_exaportitemcomm', $comment);

        // Save feedback files to the comment
        if (!empty($feedbackfiles)) {
            $filerecordbase = new stdClass();
            $filerecordbase->contextid = context_system::instance()->id;
            $filerecordbase->component = 'block_exaport';
            $filerecordbase->filearea = 'item_comment_file';
            $filerecordbase->itemid = $comment->id;

            foreach ($feedbackfiles as $feedbackfile) {
                $fs->create_file_from_storedfile($filerecordbase, $feedbackfile);
            }
        }
    }
}

/**
 * Get the display name for a comment author, respecting grader privacy settings
 *
 * This function checks if the comment userid is -1 (hidden grader marker) and returns
 * an appropriate display name. For normal comments, it returns the user's full name.
 *
 * @param int $userid The userid from the comment record
 * @return string The display name for the comment author
 */
function block_exaport_get_comment_author_name($userid) {
    global $DB;

    // Check for hidden grader marker
    if ($userid == -1) {
        return get_string('hiddenuser', 'block_exaport');
    }

    // Get user record and return full name
    $user = $DB->get_record('user', array('id' => $userid));
    if ($user) {
        return fullname($user);
    }

    // Fallback if user not found
    return get_string('unknownuser', 'block_exaport');
}

/**
 * Requires the flat_filter AMD module and passes it the category children map and
 * pre-selected category id. Extracted to avoid repeating the same js_call_amd block
 * at every call site.
 *
 * @param array $childrenmap Map of parent category id to array of child category ids.
 * @param int $preselectedcategoryid Optional pre-selected category id.
 */
function block_exaport_require_filter_js($childrenmap = [], $preselectedcategoryid = 0) {
    global $PAGE;
    $PAGE->requires->js_call_amd('block_exaport/flat_filter', 'init', [
        get_string('clear_category_filter', 'block_exaport'),
        get_string('searchcategory', 'block_exaport'),
        $childrenmap,
        (int)$preselectedcategoryid,
    ]);
}


/**
 * Get the visible text of an entry title for plain-text display and searching.
 *
 * @param string|null $title Stored title.
 * @return string Title text to escape when rendering as HTML.
 */
function block_exaport_get_title_text(?string $title): string {
    return html_entity_decode(strip_tags(format_string($title)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Renders the shared title search input.
 *
 * @param bool $fluid Whether the toolbar controls the field width.
 * @return string HTML fragment.
 */
function block_exaport_render_search_control(bool $fluid = false): string {
    $searchlabel = get_string('share_filter_search_titles', 'block_exaport');
    $searchid = 'exaport-search';
    $html = $fluid ? '<div class="exaport-filter-search">'
        : '<div class="flex-grow-1" style="min-width: 150px; max-width: 300px;">';
    $html .= '<label class="sr-only" for="' . s($searchid) . '">' . s($searchlabel) . '</label>';
    $html .= '<input type="text" id="' . s($searchid) . '" class="form-control"'
        . ' placeholder="' . s($searchlabel) . '...">';
    $html .= '</div>';
    return $html;
}

/**
 * Renders the shared search input and sort dropdown HTML fragment.
 *
 * Called from both the flat-layout filter bar and the folder-layout controls so
 * there is no duplicated rendering logic.
 *
 * @param string $selectedsort Currently active sort value in "key-dir" format, e.g. "date-desc".
 * @param bool $allowcategorysort Whether to offer Category sorting.
 * @param bool $allowtypesort Whether to offer Type sorting.
 * @param bool $fluid Whether the toolbar controls the field widths.
 * @return string               HTML fragment (two <div> elements: search input + sort select).
 */
function block_exaport_render_search_and_sort_controls(
    $selectedsort,
    bool $allowcategorysort = false,
    bool $allowtypesort = false,
    bool $fluid = false
) {
    $html = block_exaport_render_search_control($fluid);
    $datelabel = get_string('share_filter_updated', 'block_exaport');
    $namelabel = get_string('title', 'block_exaport');

    // Sort dropdown.
    $sortid = 'exaport-sort-select';
    $opts = [
        'date-desc' => $datelabel . ' ↓',
        'date-asc' => $datelabel . ' ↑',
        'name-asc' => $namelabel . ' A-Z',
        'name-desc' => $namelabel . ' Z-A',
    ];
    if ($allowtypesort) {
        $typelabel = get_string('type', 'block_exaport');
        $opts['type-asc'] = $typelabel . ' ↑';
        $opts['type-desc'] = $typelabel . ' ↓';
    }
    if ($allowcategorysort) {
        $categorylabel = get_string('categories', 'block_exaport');
        $opts['category-asc'] = $categorylabel . ' A-Z';
        $opts['category-desc'] = $categorylabel . ' Z-A';
    }
    $html .= $fluid ? '<div class="exaport-filter-sort">' : '<div style="min-width: 180px; max-width: 250px;">';
    $html .= '<label class="sr-only" for="' . s($sortid) . '">' . get_string('sort') . '</label>';
    $selectclass = $fluid ? 'custom-select form-select' : 'form-control custom-select w-100';
    $html .= '<select id="' . s($sortid) . '" class="' . $selectclass . '">';
    foreach ($opts as $val => $label) {
        $selected = ($selectedsort === $val) ? ' selected="selected"' : '';
        $html .= '<option value="' . s($val) . '"' . $selected . '>' . s($label) . '</option>';
    }
    $html .= '</select>';
    $html .= '</div>';

    return $html;
}

/**
 * Renders the entry-type filter dropdown.
 *
 * @param string $entrytype Currently active entry type.
 * @param array $options Map of entry types to component string identifiers. Defaults to the Portfolio options.
 * @param bool $fluid Whether the toolbar controls the field width.
 * @return string HTML fragment.
 */
function block_exaport_render_entrytype_control($entrytype, array $options = [
    'all' => 'filter_entry_type_all', 'item' => 'filter_entry_type_items', 'view' => 'filter_entry_type_views',
], bool $fluid = false) {
    $html = $fluid ? '<div class="exaport-filter-entrytype">' : '<div style="min-width:160px; max-width:250px;">';
    $html .= '<label class="sr-only" for="exaport-entrytype-select">'
        . s(get_string('filter_entry_type', 'block_exaport')) . '</label>';
    $selectclass = $fluid ? 'custom-select form-select' : 'form-control custom-select';
    $html .= '<select id="exaport-entrytype-select" class="' . $selectclass . '">';
    foreach ($options as $val => $key) {
        $html .= '<option value="' . s($val) . '"' . ($entrytype === $val ? ' selected="selected"' : '')
            . '>' . s(get_string($key, 'block_exaport')) . '</option>';
    }
    $html .= '</select></div>';
    return $html;
}

/**
 * Renders the shared filter bar controls for My shares and Shared with me.
 *
 * @return string HTML fragment.
 */
function block_exaport_render_share_filter_controls(): string {
    $controls = block_exaport_render_search_control();
    return $controls . block_exaport_render_entrytype_control('all', [
        'all' => 'share_filter_all_types',
        'item' => 'mixed',
        'view' => 'share_filter_collections',
        'category' => 'categories',
    ]);
}
