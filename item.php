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
require_once(__DIR__ . '/lib/item_competence_helpers.php');

use function block_exaport\common\print_error;
use block_exaport\form\create_page_from_file;
use block_exaport\item_category_helper;
use block_exaport\local\item_editor;

const POSSIBLE_IFRAME_FIELDS = ['intro', 'project_description', 'project_process', 'project_result'];

$courseid = optional_param('courseid', 0, PARAM_INT);
$action = optional_param("action", "", PARAM_ALPHA);
$confirm = optional_param("confirm", "", PARAM_BOOL);
$backtype = optional_param('backtype', 'all', PARAM_ALPHA);
$backtype = block_exaport_check_item_type($backtype, true);
$categoryid = optional_param('categoryid', 0, PARAM_INT);
$cattype = optional_param('cattype', '', PARAM_ALPHA);
$descriptorselection = optional_param('descriptorselection', true, PARAM_BOOL);
$id = optional_param('id', 0, PARAM_INT);

$context = context_system::instance();

require_login($courseid);
require_capability('block/exaport:use', $context);


$url = '/blocks/exaport/item.php';
$PAGE->set_url($url, ['courseid' => $courseid, 'id' => $id, 'action' => $action]);

$conditions = array("id" => $courseid);

if (!$course = $DB->get_record("course", $conditions)) {
    print_error("invalidcourseid", "block_exaport");
}

if ($CFG->branch < 31) {
    include($CFG->dirroot . '/tag/lib.php');
}

$allowedit = block_exaport_item_is_editable($id);
$allowresubmission = block_exaport_item_is_resubmitable($id);

// Get userlist for sharing item.
// Shared implementation, see lib/sharelib.php: it sends the JSON and exits.
// It always enforces require_sesskey(), which hardens this previously "graceful" check.
if ($action == 'userlist') {
    block_exaport_ajax_sharing_userlist('item', $id);
}
// Lazily fetch the shareable users of exactly one course, see
// block_exaport_ajax_sharing_userlist_course() in lib/sharelib.php for why this exists.
if ($action == 'userlistcourse') {
    block_exaport_ajax_sharing_userlist_course('item', $id, required_param('usercourseid', PARAM_INT));
}
// Get grouplist for sharing item.
if ($action == 'grouplist') {
    block_exaport_ajax_sharing_grouplist('item', $id);
}

if ($action == 'copytoself') {
    require_sesskey();
    if (!$ownerid = block_exaport_can_user_access_shared_item($USER->id, $id)) {
        die(block_exaport_get_string('bookmarknotfound'));

    }

    $conditions = array("id" => $id, "userid" => $ownerid);
    $sourceitem = $DB->get_record('block_exaportitem', $conditions);

    // Keep the trusted source ID and owner intact while constructing the copy.
    $copy = clone $sourceitem;

    unset($copy->id);
    $copy->userid = $USER->id;
    $copy->timemodified = time();
    $copy->shareall = 0;
    $copy->externaccess = 0;
    $copy->externcomment = 0;
    $copy->shareall = 0;
    $copy->categoryid = 0;
    // Structured blocks are authoritative. Preserve historical attachment metadata
    // while leaving residual legacy URLs out of the copy's active content.
    $copy->url = '';

    $transaction = $DB->start_delegated_transaction();
    $newitemid = $DB->insert_record('block_exaportitem', $copy);
    $copy->id = $newitemid;

    // Source categories can be private to their owner, so a direct cross-user
    // copy is deliberately left in the recipient's uncategorized area.
    block_exaport_copy_item_content($sourceitem, $copy);
    $transaction->allow_commit();

    $returnurl = $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $courseid . "&categoryid=-1&userid=" . $ownerid;
    redirect($returnurl);
}

if ($id) {
    $conditions = array("id" => $id, "userid" => $USER->id);
    if (!$existing = $DB->get_record('block_exaportitem', $conditions)) {
        print_error("wrong" . $type . "id", "block_exaport");
    }
} else {
    $existing = false;
}

// Read + check type.
if ($existing) {
    $type = $existing->type;
} else {
    $type = optional_param('type', 'all', PARAM_ALPHA);
    $type = block_exaport_check_item_type($type, false);
    if (!$type) {
        print_error("badtype", "block_exaport");
    }
}

// Get competences from item if editing.
$exacompactive = block_exaport_check_competence_interaction() && $descriptorselection;
if ($existing && $exacompactive) {
    // For the tree.
    $compstmp = block_exaport_get_active_comps_for_item($existing);
    if ($compstmp && is_array($compstmp) && array_key_exists('descriptors', $compstmp)) {
        $existing->compids_array = array_keys($compstmp['descriptors']);
    } else {
        $existing->compids_array = [];
    }
}
$cattype_params = '';
if ($cattype) {
    $catuser = $DB->get_field('block_exaportcate', 'userid', ['id' => $categoryid]);
    $cattype_params = '&type=shared&userid=' . $catuser;
}
$returnurl = $CFG->wwwroot . '/blocks/exaport/view_items.php?courseid=' . $courseid . "&categoryid=" . $categoryid . $cattype_params;

// Delete item.
if ($action == 'delete' && $allowedit) {
    if (!$existing) {
        print_error("bookmarknotfound", "block_exaport");
    }
    if (data_submitted() && $confirm && confirm_sesskey()) {
        require_sesskey();
        block_exaport_do_delete($existing, $returnurl, $courseid);
        redirect($returnurl);
    } else {
        $optionsyes = array('id' => $id, 'action' => 'delete', 'confirm' => 1, 'backtype' => $backtype, 'categoryid' => $categoryid,
            'sesskey' => sesskey(), 'courseid' => $courseid);
        $optionsno = array('userid' => $existing->userid, 'courseid' => $courseid, 'type' => $backtype,
            'categoryid' => $categoryid);
        if ($cattype == 'shared') {
            $optionsyes['cattype'] = 'shared';
            $optionsno['type'] = 'shared';
            // change user to category owner
            $optionsno['userid'] = $catuser;
        }

        block_exaport_print_header("bookmarks" . block_exaport_get_plural_item_type($backtype), $action);
        // Ev. noch eintrag anzeigen!!!
        // blog _print _entry ( $existing);.
        echo '<br />';

        echo $OUTPUT->confirm(get_string("delete" . $type . "confirm", "block_exaport"), new moodle_url('item.php', $optionsyes),
            new moodle_url('view_items.php', $optionsno));
        echo block_exaport_wrapperdivend();
        echo $OUTPUT->footer();
        die;
    }
}

if ($action == 'movetocategory' && $allowedit) {
    require_sesskey();

    if (!$existing) {
        die(block_exaport_get_string('bookmarknotfound'));
    }

    if (!$targetcategory = block_exaport_get_category(required_param('categoryid', PARAM_INT))) {
        die('target category not found');
    }

    // If target is root (id=0), uncategorize = delete all category rows (no insert)
    $new_category_ids = $targetcategory->id > 0 ? [$targetcategory->id] : [];
    item_category_helper::sync_item_categories($existing->id, $new_category_ids);

    echo 'ok';
    exit;
}

require_once("{$CFG->dirroot}/blocks/exaport/lib/item_edit_form.php");

$textfieldoptions = array('trusttext' => true, 'subdirs' => true, 'maxfiles' => 99, 'context' => context_user::instance($USER->id));

$showintro = (bool)(get_config('block_exaport')->show_item_intro_in_editor ?? true);
$textfields = $showintro ? POSSIBLE_IFRAME_FIELDS : array_diff(POSSIBLE_IFRAME_FIELDS, ['intro']);
$usetextareas = [];
foreach ($textfields as $itemfield) {
    $usetextareas[$itemfield] = false;
    if ($existing && $existing->{$itemfield} && preg_match('!<iframe!i', $existing->{$itemfield})) {
        $usetextareas[$itemfield] = true;
    }
}

$categoryidforform = $categoryid;
if ($cattype == 'shared' && $categoryid === 0 && $existing) {
    $existingcateid = $DB->get_field_select('block_exaportitemcate', 'cateid', 'itemid = ?', [$existing->id]);
    $categoryidforform = $existingcateid ? (int)$existingcateid : 0;
}

if ($existing) {
    $itemcontentblocks = $DB->get_records(
        'block_exaportitemblock',
        ['itemid' => $existing->id],
        'sortorder ASC, id ASC'
    );
    if ($allowedit) {
        $itemcontentaddurl = [];
        foreach (block_exaport_item_content_types() as $blocktype) {
            $itemcontentaddurl[$blocktype] = new moodle_url('/blocks/exaport/item_content_' . $blocktype . '.php', [
                'courseid' => $courseid,
                'itemid' => $existing->id,
            ]);
        }
    } else {
        $itemcontentaddurl = null;
    }
} else {
    $itemcontentblocks = [];
    $itemcontentaddurl = null;
}

$submitted = data_submitted();
$submittedpending = $submitted && optional_param('pendingeditor', 0, PARAM_BOOL);
$pendingeditor = ($allowedit || $submittedpending) && in_array($action, ['add', 'edit'], true);
$editorstate = $pendingeditor ? item_editor::initial_state($existing ?: null) : null;
$upload = null;
if ($pendingeditor && $action === 'add' && !$id && !$submitted &&
        ($draftid = optional_param('uploaddraftid', 0, PARAM_INT))) {
    $upload = create_page_from_file::get_editor_data((int)$courseid, $draftid);
    $editorstate['blocks'][] = $upload['block'];
}
if ($pendingeditor && $submittedpending) {
    foreach ($textfields as $field) {
        // Rebuild the submitted input names after an error, even if the saved HTML mode changed.
        if (isset($submitted->{$field . '_editor'})) {
            $usetextareas[$field] = false;
        } else if (isset($submitted->{$field})) {
            $usetextareas[$field] = true;
        }
    }
}

// Both screens own the same pending state; only the main form creates or updates records.
$itemeditsections = [
    'mainsettings' => true,
    'content' => $pendingeditor || (bool)$existing,
    'competences' => ($pendingeditor || (bool)$existing) && $exacompactive,
];

$editform = new block_exaport_item_edit_form($_SERVER['REQUEST_URI'] . '&type=' . $type,
    array('current' => $existing, 'showintro' => $showintro, 'useTextareas' => $usetextareas,
        'textfieldoptions' => $textfieldoptions, 'course' => $course,
        'type' => $type, 'action' => $action, 'allowedit' => $allowedit, 'allowresubmission' => $allowresubmission,
        'cattype' => $cattype, 'catid' => $categoryidforform, 'itemcontentblocks' => $itemcontentblocks,
        'itemcontentaddurl' => $itemcontentaddurl, 'itemcontentownerid' => (int)($existing->userid ?? $USER->id),
        'itemeditsections' => $itemeditsections, 'pendingeditor' => $pendingeditor,
        'editorstate' => $editorstate));

if ($editform->is_cancelled()) {
    redirect($returnurl);
} else if ($editform->no_submit_button_pressed()) {
    die("nosubmitbutton");
} else if (($fromform = $editform->get_data()) && $allowedit) {
    require_sesskey();
    block_exaport_require_loaded_share_selection(
        (bool)optional_param('shareenabled', 0, PARAM_INT), optional_param('shareall', 0, PARAM_INT)
    );

    $categoryids = block_exaport_normalize_item_categoryids($fromform->categoryids ?? []);
    $fromform->categoryids = $categoryids;
    $keepediting = !empty($fromform->saveandkeepediting);

    $saved = false;
    try {
        $fromform->type = $type;
        $fromform->id = item_editor::commit((int)$id, (int)$courseid, $fromform,
            function(stdClass $post) use ($action, $editform, $returnurl, $courseid, $textfieldoptions, $usetextareas): int {
                if ($action === 'add') {
                    block_exaport_do_add($post, $editform, $returnurl, $courseid, $textfieldoptions, $usetextareas, true);
                } else {
                    block_exaport_do_edit($post, $editform, $returnurl, $courseid, $textfieldoptions, $usetextareas, true);
                }
                return (int)$post->id;
            }, $exacompactive);
        $saved = true;
    } catch (moodle_exception $exception) {
        // A save error or quota change must not replace the submitted form with fresh defaults.
        $editform->set_editor_error($exception->getMessage());
    }

    if ($saved && $keepediting) {
        $editparams = [
            'courseid' => $courseid,
            'id' => (int)$fromform->id,
            'action' => 'edit',
            'backtype' => $backtype,
            'categoryid' => $categoryid,
        ];
        if ($cattype !== '') {
            $editparams['cattype'] = $cattype;
        }
        if (!$descriptorselection) {
            $editparams['descriptorselection'] = 0;
        }
        redirect(new moodle_url('/blocks/exaport/item.php', $editparams));
    }

    if ($saved) {
        if (!empty($fromform->saveandnotify)) {
            // Use the Page and its shares after saving, including changes made in this submission.
            try {
                $item = $DB->get_record('block_exaportitem', ['id' => $fromform->id], 'id, userid, name', MUST_EXIST);
                $notifications = exaport_send_page_notifications($item);
            } catch (moodle_exception $exception) {
                // A delivery error cannot undo a committed Page save.
                error_log('Exabis ePortfolio Page notification failure: ' . $exception->errorcode);
                $notifications = ['sent' => 0, 'failed' => 1];
            }
            if ($notifications['failed']) {
                redirect($returnurl, get_string('page_notification_send_failed', 'block_exaport'),
                    null, \core\output\notification::NOTIFY_WARNING);
            }
            if (!$notifications['sent']) {
                redirect($returnurl, get_string('page_notification_no_recipients', 'block_exaport'),
                    null, \core\output\notification::NOTIFY_INFO);
            }
        }
        redirect($returnurl);
    }
}

$straction = "";
// Gui setup.
$post = new stdClass();
$post->introformat = FORMAT_HTML;
$post->project_descriptionformat = FORMAT_HTML;
$post->project_processformat = FORMAT_HTML;
$post->project_resultformat = FORMAT_HTML;
$post->allowedit = $allowedit;

switch ($action) {
    case 'add':
        $post->action = $action;
        $post->courseid = $courseid;
        $post->categoryids = $categoryid > 0 ? [$categoryid] : [];
        if ($upload) {
            $post->name = $upload['name'];
        }

        $straction = get_string('new');
        break;
    case 'edit':
        if (!$existing) {
            print_error("bookmarknotfound", "block_exaport");
        }
        $post->id = $existing->id;
        $post->name = $existing->name;
        if ($showintro) {
            $post->intro = $existing->intro;
        }
        $post->project_description = $existing->project_description;
        $post->project_process = $existing->project_process;
        $post->project_result = $existing->project_result;
        $post->categoryids = array_map('intval', $DB->get_fieldset_select('block_exaportitemcate', 'cateid', 'itemid = ?',
            [$existing->id]));
        $post->userid = $existing->userid;
        $post->action = $action;
        $post->courseid = $courseid;
        $post->type = $existing->type;
        $post->langid = $existing->langid;
        if (!empty($CFG->usetags)) {
            if ($CFG->branch < 31) {
                $post->tags = tag_get_tags_array('block_exaportitem', $id);
            } else {
                $post->tags = core_tag_tag::get_item_tags_array('block_exaport', 'block_exaportitem', $post->id, core_tag_tag::BOTH_STANDARD_AND_NOT);
            }
        }

        foreach ($usetextareas as $fieldname => $usetextarea) {
            if (!$usetextarea) {
                $post = file_prepare_standard_editor($post, $fieldname, $textfieldoptions, context_user::instance($USER->id),
                    'block_exaport', 'item_content_' . $fieldname, $post->id);
            }
        }

        $straction = get_string('edit');
        // Filemanager for editing icon picture.
        $draftitemid = file_get_submitted_draft_itemid('iconfile');
        $context = context_user::instance($USER->id);
        file_prepare_draft_area($draftitemid, $context->id, 'block_exaport', 'item_iconfile', $post->id,
            array('subdirs' => false, 'maxfiles' => 1, 'maxbytes' => $CFG->block_exaport_max_uploadfile_size));
        $post->iconfile = $draftitemid;

        break;
    default :
        print_error("unknownaction", "block_exaport");
}

if ($exacompactive && ($pendingeditor || $existing)) {
    $PAGE->requires->js_call_amd('block_exaport/item_competences', 'init', [[
        'itemId' => (int)($existing->id ?? 0),
        'courseId' => (int)$courseid,
        'title' => get_string('opencomps', 'block_exaport'),
        'saveLabel' => $pendingeditor ? get_string('itemeditorapplychanges', 'block_exaport')
            : get_string('savechanges'),
        'pending' => $pendingeditor,
    ]]);
}

if ($itemeditsections['content'] && $allowedit) {
    $PAGE->requires->js_call_amd('block_exaport/item_content_modal', 'init', [[
        'contextId' => $context->id,
        'courseId' => (int)$courseid,
        'itemId' => (int)($existing->id ?? 0),
        'title' => get_string('editcontentblock', 'block_exaport'),
        'addTitle' => get_string('addcontentblock', 'block_exaport'),
        'addLabel' => get_string('add', 'block_exaport'),
        'deleteTitle' => get_string('deletecontentblock', 'block_exaport'),
        'deleteLabel' => get_string('delete'),
        'saveLabel' => $pendingeditor ? get_string('itemeditorapplychanges', 'block_exaport') : get_string('save'),
        'pending' => $pendingeditor,
    ]]);
}

block_exaport_print_header("bookmarks" . block_exaport_get_plural_item_type($backtype), $action);

$editform->set_data($post);
if ($submittedpending && !$allowedit) {
    echo $OUTPUT->notification(get_string('itemeditorlocked', 'block_exaport'), 'error');
}
if (has_capability('block/exaport:shareintern', context_system::instance())) {
    // Translations.
    $translations = array(
        'name', 'role', 'nousersfound',
        'internalaccessgroups', 'grouptitle', 'membercount', 'nogroupsfound',
        'internalaccess', 'externalaccess', 'internalaccessall', 'internalaccessusers', 'view_sharing_noaccess', 'sharejs',
        'notify', 'checkall',
    );

    $translations = array_flip($translations);
    foreach ($translations as $key => &$value) {
        $value = block_exaport_get_string($key);
    }
    unset($value);
    ?>
    <script type="text/javascript">
        //<![CDATA[
        ExabisEportfolio.setTranslations(<?php echo json_encode($translations); ?>);
        //]]>
    </script>
    <?php
}
$editform->display();
echo block_exaport_wrapperdivend();
echo $OUTPUT->footer($course);

/**
 * Update item in the database
 */
function block_exaport_do_edit($post, $blogeditform, $returnurl, $courseid, $textfieldoptions, $usetextareas, $filesvalidated = false) {
    global $CFG, $USER, $DB;

    $existing = $DB->get_record('block_exaportitem', ['id' => $post->id, 'userid' => $USER->id], '*', MUST_EXIST);

    $post->timemodified = time();
    if ($filesvalidated) {
        // The aggregate validator already checked new uploads and retained legacy files. Avoid core
        // silently truncating grandfathered attachments after that successful validation.
        $textfieldoptions['maxfiles'] = -1;
        $textfieldoptions['maxbytes'] = 0;
    }
    foreach ($usetextareas as $fieldname => $usetextarea) {
        if (!$usetextarea) {
            $post->{$fieldname . 'format'} = FORMAT_HTML;
            $post = file_postupdate_standard_editor($post, $fieldname, $textfieldoptions, context_user::instance($USER->id),
                'block_exaport', 'item_content_' . $fieldname, $post->id);
        }
    }

    $context = context_user::instance($USER->id);

    // Icon for item.
    // Checking userquoata.
    $uploadfilesizes = block_exaport_get_filessize_by_draftid($post->iconfile);
    if ($filesvalidated || (block_exaport_file_userquotecheck($uploadfilesizes, $post->id) &&
        block_exaport_get_maxfilesize_by_draftid_check($post->iconfile))) {
        file_save_draft_area_files($post->iconfile, $context->id, 'block_exaport', 'item_iconfile', $post->id,
            array('maxbytes' => $filesvalidated ? 0 : $CFG->block_exaport_max_uploadfile_size));
    };

    $updaterecord = block_exaport_item_parent_record($post, $existing);
    if ($DB->update_record('block_exaportitem', $updaterecord)) {
        item_category_helper::sync_item_categories($post->id, block_exaport_normalize_item_categoryids($post->categoryids ?? []));
        if (block_exaport_check_competence_interaction()) {
            block_exaport_update_item_competence_metadata($post);
        }
        block_exaport_save_item_shares($post->id);
        block_exaport_add_to_log(SITEID, 'bookmark', 'update', 'item.php?courseid=' . $courseid . '&id=' . $post->id . '&action=edit',
            $post->name);
    } else {
        print_error('updateposterror', 'block_exaport', $returnurl);
    }
    // Tags.
    if ($CFG->branch < 31) {
        // Moodle before v3.1.
        tag_set('block_exaportitem', $post->id, $post->tags, 'block_exaport', context_user::instance($USER->id)->id);
    } else {
        // Moodle v3.1.
        core_tag_tag::set_item_tags('block_exaport', 'block_exaportitem', $post->id, context_user::instance($USER->id),
            $post->tags);
    }

}

/**
 * Write a new item into database
 */
function block_exaport_do_add($post, $blogeditform, $returnurl, $courseid, $textfieldoptions, $usetextareas, $filesvalidated = false) {
    global $CFG, $USER, $DB;

    $post->userid = $USER->id;
    $post->timemodified = time();
    $post->courseid = $courseid;
    if ($filesvalidated) {
        $textfieldoptions['maxfiles'] = -1;
        $textfieldoptions['maxbytes'] = 0;
    }

    $post->type = $post->type === 'mixed' ? 'note' : $post->type;
    $post->url = '';
    $post->attachment = '';
    $post->intro ??= '';

    foreach ($usetextareas as $fieldname => $usetextarea) {
        if (!$usetextarea) {
            $post->{$fieldname} = '';
        }
    }

    // Insert the new entry.
    $insertrecord = block_exaport_item_parent_record($post);
    if ($post->id = $DB->insert_record('block_exaportitem', $insertrecord)) {
        $newcategoryids = block_exaport_normalize_item_categoryids($post->categoryids ?? []);
        item_category_helper::sync_item_categories($post->id, $newcategoryids);
        block_exaport_save_item_shares($post->id);
        //
        // // Trigger event for item creation
        // $event = \block_exaport\event\item_created::create(array(
        //     'objectid' => $post->id,
        //     'courseid' => $courseid,
        //     'userid' => $USER->id,
        //     'context' => context_user::instance($USER->id),
        //     'other' => array(
        //         'itemname' => $post->name,
        //         'itemtype' => $post->type
        //     )
        // ));
        // $event->trigger();

        $postupdate = false;
        foreach ($usetextareas as $fieldname => $usetextarea) {
            if (!$usetextarea) {
                $post->{$fieldname . 'format'} = FORMAT_HTML;
                $post = file_postupdate_standard_editor($post, $fieldname, $textfieldoptions, context_user::instance($USER->id),
                    'block_exaport', 'item_content_' . $fieldname, $post->id);
                $postupdate = true;
            }
        }

        if ($postupdate) {
            $DB->update_record('block_exaportitem', block_exaport_item_parent_record($post));
        }

        $context = context_user::instance($USER->id);
        // Icon picture.
        if ($post->iconfile) {
            // Checking userquoata.
            $uploadfilesizes = block_exaport_get_filessize_by_draftid($post->iconfile);
            if ($filesvalidated || (block_exaport_file_userquotecheck($uploadfilesizes, $post->id) &&
                block_exaport_get_maxfilesize_by_draftid_check($post->iconfile))) {
                file_save_draft_area_files($post->iconfile, $context->id, 'block_exaport', 'item_iconfile', $post->id,
                    array('maxbytes' => $filesvalidated ? 0 : $CFG->block_exaport_max_uploadfile_size));
            }
        }

        // TODO: is this deprecated? START
        block_exaport_add_to_log(SITEID, 'bookmark', 'add', 'item.php?courseid=' . $courseid . '&id=' . $post->id . '&action=add',
            $post->name);

        // Tags.
        if ($CFG->branch < 31) {
            // Moodle before v3.1.
            tag_set('block_exaportitem', $post->id, $post->tags, 'block_exaport', context_user::instance($USER->id)->id);
        } else {
            // Moodle v3.1.
            core_tag_tag::set_item_tags('block_exaport', 'block_exaportitem', $post->id, context_user::instance($USER->id),
                $post->tags);
        }
        // TODO: is this deprecated? END
    } else {
        print_error('addposterror', 'block_exaport', $returnurl);
    }
}

/**
 * Save direct item sharing (users + groups) from submitted form data into
 * block_exaportitemshar / block_exaportitemgroupshar, mirroring category.php's
 * handling of block_exaportcatshar / block_exaportcatgroupshar.
 *
 * @param int $itemid
 */
function block_exaport_save_item_shares($itemid) {
    global $DB, $USER;

    if (!has_capability('block/exaport:shareintern', context_system::instance())) {
        return;
    }

    // Defense in depth: only the owner may (re)write shares for their own item.
    $item = $DB->get_record('block_exaportitem', ['id' => $itemid, 'userid' => $USER->id]);
    if (!$item) {
        return;
    }

    $shareenabled = (bool)optional_param('shareenabled', 0, PARAM_INT);
    $shareall = $shareenabled ? optional_param('shareall', 0, PARAM_INT) : 0;
    $shareuserids = $shareenabled && $shareall === 0
        ? \block_exaport\param::optional_array('shareusers', PARAM_INT) : [];
    $notifyuserids = $shareenabled && $shareall === 0
        ? block_exaport_get_submitted_notify_userids() : [];
    $sharegroupids = $shareenabled && $shareall === 2
        ? \block_exaport\param::optional_array('sharegroups', PARAM_INT) : [];

    \block_exaport\sharing_service::save_internal_shares(
        'item',
        $itemid,
        $shareenabled,
        $shareall,
        $shareuserids,
        $notifyuserids,
        $sharegroupids,
        ['original' => 0, 'courseid' => $item->courseid]
    );

}

/**
 * Delete item from database
 */
function block_exaport_do_delete($post, $returnurl = "", $courseid = 0) {

    block_exaport_delete_item($post);

    block_exaport_add_to_log(SITEID, 'blog', 'delete', 'item.php?courseid=' . $courseid . '&id=' . $post->id . '&action=delete&confirm=1',
        $post->name);

}

function block_exaport_normalize_item_categoryids($categoryids) {
    if (!is_array($categoryids)) {
        $categoryids = [];
    }
    $categoryids = array_map('intval', $categoryids);
    $categoryids = array_values(array_unique(array_filter($categoryids, function($categoryid) {
        return $categoryid > 0;
    })));
    return $categoryids;
}

function block_exaport_item_parent_record(stdClass $post, ?stdClass $existing = null): stdClass {
    $record = new stdClass();
    foreach (['id', 'name', 'intro', 'project_description', 'project_process', 'project_result', 'langid',
            'timemodified', 'courseid'] as $field) {
        if (property_exists($post, $field)) {
            $record->{$field} = $post->{$field};
        }
    }
    $record->userid = $existing ? $existing->userid : $post->userid;
    $record->type = $existing ? $existing->type : $post->type;
    $record->url = '';
    // Initialize new items only; existing attachment metadata is not an editable content field.
    if (!$existing) {
        $record->attachment = '';
    }
    return $record;
}
