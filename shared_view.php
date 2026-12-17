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

use block_exaport\form\collection_pdf_settings;
use block_exaport\local\collection_pdf;
use block_exaport\view_layout;
use function block_exaport\common\print_error;

require_once(__DIR__ . '/inc.php');
require_once(__DIR__ . '/lib/item_content_helpers.php');
require_once(__DIR__ . '/blockmediafunc.php');
require_once(__DIR__ . '/locallib.php');

require_login(0, true);

$access = required_param('access', PARAM_TEXT);
$preview = optional_param('pdfpreview', false, PARAM_BOOL);
$download = optional_param('aspdf', false, PARAM_BOOL) || optional_param('ispdf', false, PARAM_BOOL);

$collectionurl = new moodle_url('/blocks/exaport/shared_view.php', ['access' => $access]);
if ($courseid = optional_param('courseid', 0, PARAM_INT)) {
    $collectionurl->param('courseid', $courseid);
}
// Public Category links identify the Collection separately from the share hash.
if ($viewid = optional_param('viewid', 0, PARAM_INT)) {
    $collectionurl->param('viewid', $viewid);
}
$previewurl = new moodle_url($collectionurl, ['pdfpreview' => 1]);
$PAGE->set_url($preview ? $previewurl : $collectionurl);
$context = context_system::instance();
$PAGE->set_context($context);

// All three outputs start with the same live sharing grant.
if (!$view = block_exaport_get_view_from_access($access)) {
    print_error('viewnotfound', 'block_exaport');
}
if (!$user = $DB->get_record('user', ['id' => $view->userid])) {
    print_error('nouserforid', 'block_exaport');
}

try {
    $weights = view_layout::column_weights((int)$view->layout);
} catch (invalid_parameter_exception $e) {
    // Older records can have a missing or obsolete layout. Use the editor's two-column default.
    $view->layout = 2;
    $weights = view_layout::column_weights($view->layout);
}

$collectiontitle = format_string($view->name, true, ['context' => $context]);
$pdf = null;
if ($preview || $download) {
    $PAGE->set_cacheable(false);
    $settings = collection_pdf_settings::normalise(unserialize_array((string)$view->pdf_settings) ?: []);
    $form = null;
    if (!$download && (int)$USER->id === (int)$view->userid) {
        $form = new collection_pdf_settings($previewurl);
        $form->set_data($settings);
        if ($data = $form->get_data()) {
            $settings = collection_pdf_settings::normalise((array)$data);
            $DB->set_field('block_exaportview', 'pdf_settings', serialize($settings), ['id' => $view->id]);
            redirect($previewurl);
        }
    }
    $pdf = new collection_pdf($settings, $access);
} else {
    block_exaport_init_js_css();
    block_exaport_add_iconpack();
    if ($view->access->request === 'intern') {
        block_exaport_print_header('shared_views');
    } else {
        $PAGE->set_title(get_string('externaccess', 'block_exaport'));
        $PAGE->set_heading(get_string('externaccess', 'block_exaport') . ' ' . s(fullname($user)));
        echo $OUTPUT->header();
        echo block_exaport_wrapperdivstart();
    }
    echo block_exaport_get_view_layout_style_from_settings($view, 'shared_view');
    $previewlink = html_writer::link($previewurl,
        $OUTPUT->pix_icon('t/preview', '') . get_string('collection_pdf_preview', 'block_exaport'),
        ['class' => 'btn btn-secondary']);
    echo html_writer::div(html_writer::tag('h2', $collectiontitle, ['class' => 'mb-0 text-break']) . $previewlink,
        'd-flex align-items-center justify-content-between flex-wrap gap-2 my-4');
}

// Keep empty columns in their original positions, including when a borrowed Page is no longer shared.
$columns = array_fill(1, count($weights), []);
$blocks = $DB->get_records('block_exaportviewblock', ['viewid' => $view->id], 'positionx, positiony, id');
$blocktypes = array_column($blocks, 'type');
if (in_array('badge', $blocktypes, true)) {
    $badges = array_column(block_exaport_get_all_user_badges($view->userid), null, 'id');
}
if (array_intersect(['cv_information', 'cv_group'], $blocktypes)) {
    require_once(__DIR__ . '/lib/resumelib.php');
    $resume = block_exaport_get_resume_params($view->userid, true);
}

$heading = static function(string $title, string $class = 'header') use ($pdf): string {
    // The Collection editor saves escaped block titles, while templates can supply plain text.
    $title = s(htmlspecialchars_decode($title, ENT_QUOTES));
    if ($pdf) {
        return $title === '' ? '' : html_writer::tag('h3', $title);
    }
    return html_writer::div(nl2br($title), $class);
};

$renderattachments = static function($attachments, $block) {
    if (!$block->resume_withfiles || !is_array($attachments) || !$attachments) {
        return '';
    }
    $links = '';
    foreach ($attachments as $attachment) {
        $links .= html_writer::tag('li', html_writer::link($attachment['fileurl'], s($attachment['filename']),
            ['target' => '_blank']));
    }
    return html_writer::tag('ul', $links, ['class' => 'resume_attachments ' . $block->resume_itemtype . '_attachments']);
};

foreach ($blocks as $block) {
    if (!isset($columns[$block->positionx])) {
        continue;
    }
    if ($block->type === 'item') {
        $item = $DB->get_record('block_exaportitem', ['id' => $block->itemid]);
        if (!$item) {
            $block->type = 'text';
        } else if ((int)$item->userid !== (int)$view->userid
                && !block_exaport_can_user_access_shared_item($view->userid, $item->id)) {
            continue; // Hide unshared items.
        }
    }

    $blockcontent = '';
    if ($block->text !== null && $block->text !== '') {
        $block->text = file_rewrite_pluginfile_urls($block->text, 'pluginfile.php', context_user::instance($view->userid)->id,
            'block_exaport', 'view_content', $access);
        $block->text = format_text($block->text, FORMAT_HTML);
    }
    $attachments = [];
    switch ($block->type) {
        case 'item':
            $title = format_string($item->name, true, ['context' => $context]);
            if ($pdf) {
                $blockcontent = html_writer::tag('h3', $title);
            } else {
                $itemurl = new moodle_url('/blocks/exaport/shared_item.php', [
                    'access' => 'view/' . $access,
                    'itemid' => (int)$item->id,
                ]);
                $link = html_writer::link($itemurl, trim($title) === '' ? block_exaport_get_string('show') : $title);
                $blockcontent = html_writer::div($link, 'view-item-header view-item-link', ['title' => $item->type]);
            }
            $intro = process_media_url($item->intro ?? '', $block->width ?: 320, $block->height ?: 240);
            $intro = file_rewrite_pluginfile_urls($intro, 'pluginfile.php', context_user::instance($item->userid)->id,
                'block_exaport', 'item_content', 'view/' . $access . '/itemid/' . $item->id);
            // Do NOT use ['noclean' => true] here: it disables Moodle's HTML Purifier
            // entirely for the whole string, so any stored <script>/onerror=/<iframe>/...
            // would be rendered as-is on this (potentially public/shared) view. Always run
            // the normal cleaning pass.
            $intro = format_text($intro, FORMAT_HTML);
            if (trim($intro) !== '') {
                $blockcontent .= html_writer::div($intro, 'view-item-text');
            }

            // Structured blocks coexist with unrelated parent metadata.
            $structuredblocks = block_exaport_get_item_content_blocks((int)$item->id);
            if ($structuredblocks) {
                $content = new \block_exaport\output\item_content_blocks(
                    $structuredblocks, null, (int)$item->userid, false, false, 'view/' . $access
                );
                $blockcontent .= $pdf ? $content->render_for_pdf($OUTPUT, attachmentlink: $pdf->attachment_link(...))
                    : $OUTPUT->render_from_template('block_exaport/item_content_blocks',
                        ['embedded' => true] + $content->export_for_template($OUTPUT));
            }
            if (!$pdf) {
                if ($compbadge = block_exaport_get_item_comp_footer_badge($item)) {
                    $blockcontent .= html_writer::div($compbadge, 'view-item-competences');
                }
                $blockcontent = html_writer::div($blockcontent, 'view-item view-item-type-' . $item->type);
            }
            break;
        case 'personal_information':
            $info = '';
            if (isset($block->picture)) {
                $picture = html_writer::empty_tag('img', ['src' => $block->picture, 'alt' => '']);
                $info .= html_writer::div($picture, 'picture', ['style' => 'float:right; position: relative;']);
            }
            if (isset($block->firstname) || isset($block->lastname)) {
                $name = trim(($block->firstname ?? '') . ' ' . ($block->lastname ?? ''));
                $info .= html_writer::div(s($name), 'name');
            }
            if (isset($block->email)) {
                $info .= html_writer::div(s($block->email), 'email');
            }
            if (isset($block->text)) {
                $text = block_exaport_add_view_access_parameter_to_url($block->text, $access, ['src', 'href']);
                $info .= html_writer::div($text, 'body');
            }
            $blockcontent = $heading($block->block_title ?? '') . html_writer::div($info, 'view-personal-information');
            break;
        case 'headline':
            $blockcontent = $pdf ? html_writer::tag('h2', nl2br($block->text))
                : html_writer::div(nl2br($block->text), 'header view-header');
            break;
        case 'media':
            $blockcontent = $heading($block->block_title ?? '', 'header view-header');
            $blockcontent .= html_writer::div($block->contentmedia ?? '', 'view-media');
            break;
        case 'badge':
            if (!isset($badges[$block->itemid])) {
                continue 2; // Badge not found.
            }
            $badge = $badges[$block->itemid];
            $badgecontext = $badge->courseid ? context_course::instance($badge->courseid) : context_system::instance();
            $url = moodle_url::make_pluginfile_url($badgecontext->id, 'badges', 'badgeimage', $badge->id, '/', 'f1');
            $pdf?->add_badge_image($url->out(false), $badgecontext, (int)$badge->id);
            $picture = html_writer::empty_tag('img', ['src' => $url, 'alt' => '']);
            $badgehtml = html_writer::div($picture, 'picture',
                ['style' => 'float:right; position: relative; height: 100px; width: 100px;']);
            $badgehtml .= html_writer::div(format_text($badge->description, FORMAT_HTML), 'badge-description');
            $blockcontent = $heading($badge->name) . html_writer::div($badgehtml, 'view-text');
            break;
        case 'cv_group':
            $body_content = '';
            switch ($block->resume_itemtype) {
                case 'cover':
                    if ($resume && $resume->cover) {
                        $cover = $resume->cover;
                        $cover = file_rewrite_pluginfile_urls($cover, 'pluginfile.php',
                            context_user::instance($resume->user_id)->id, 'block_exaport', 'resume_editor_cover', $resume->id);
                        // For shared views we need to have access argument to show attached files fo different cases:
                        $cover = block_exaport_add_view_access_parameter_to_url($cover, $access, ['src', 'href']);
                        $cover = format_text($cover, FORMAT_HTML);
                        $body_content .= $cover;
                    }
                    break;
                case 'edu':
                    $items = [];
                    if ($block->text && $resume && $resume->educations) {
                        $itemIds = explode(',', $block->text);
                        foreach ($itemIds as $itemid) {
                            if ($resume->educations[$itemid]) {
                                $item_data = $resume->educations[$itemid];
                                $description = '';
                                $description .= '<span class="edu_institution">' . $item_data->institution . ':</span> ';
                                $description .= '<span class="edu_qualname">' . $item_data->qualname . '</span>';
                                if ($item_data->startdate != '' || $item_data->enddate != '') {
                                    $description .= ' (';
                                    if ($item_data->startdate != '') {
                                        $description .= '<span class="edu_startdate">' . $item_data->startdate . '</span>';
                                    }
                                    if ($item_data->enddate != '') {
                                        $description .= '<span class="edu_enddate"> - ' . $item_data->enddate . '</span>';
                                    }
                                    $description .= ')';
                                }
                                if ($item_data->qualdescription != '') {
                                    $description .= '<span class="edu_qualdescription">' . $item_data->qualdescription . '</span>';
                                }
                                $attachments = $item_data->attachments;
                                $description .= $renderattachments($attachments, $block);
                                $items[] = $description;
                            }
                        }
                    }
                    $body_content .= implode('<br>', $items);
                    break;
                case 'employ':
                    $items = [];
                    if ($block->text && $resume && $resume->employments) {
                        $itemIds = explode(',', $block->text);
                        foreach ($itemIds as $itemid) {
                            if ($resume->employments[$itemid]) {
                                $item_data = $resume->employments[$itemid];
                                $description = '';
                                $description .= '<span class="employ_jobtitle">' . $item_data->jobtitle . ':</span> ';
                                $description .= '<span class="employ_employer">' . $item_data->employer . '</span>';
                                if ($item_data->startdate != '' || $item_data->enddate != '') {
                                    $description .= ' (';
                                    if ($item_data->startdate != '') {
                                        $description .= '<span class="employ_startdate">' . $item_data->startdate . '</span>';
                                    }
                                    if ($item_data->enddate != '') {
                                        $description .= '<span class="employ_enddate"> - ' . $item_data->enddate . '</span>';
                                    }
                                    $description .= ')';
                                }
                                if ($item_data->positiondescription != '') {
                                    $description .= '<span class="employ_positiondescription">' . $item_data->positiondescription . '</span>';
                                }
                                $attachments = $item_data->attachments;
                                $description .= $renderattachments($attachments, $block);
                                $items[] = $description;
                            }
                        }
                    }
                    $body_content .= implode('<br>', $items);
                    break;
                case 'certif':
                    $items = [];
                    if ($block->text && $resume && $resume->certifications) {
                        $itemIds = explode(',', $block->text);
                        foreach ($itemIds as $itemid) {
                            if ($resume->certifications[$itemid]) {
                                $item_data = $resume->certifications[$itemid];
                                $description = '';
                                $description .= '<span class="certif_title">' . $item_data->title . '</span> ';
                                if ($item_data->date != '') {
                                    $description .= '<span class="certif_date">(' . $item_data->date . ')</span>';
                                }
                                if ($item_data->description != '') {
                                    $description .= '<span class="certif_description">' . $item_data->description . '</span>';
                                }
                                $attachments = $item_data->attachments;
                                $description .= $renderattachments($attachments, $block);
                                $items[] = $description;
                            }
                        }
                    }
                    $body_content .= implode('<br>', $items);
                    break;
                case 'public':
                    $items = [];
                    if ($block->text && $resume && $resume->publications) {
                        $itemIds = explode(',', $block->text);
                        foreach ($itemIds as $itemid) {
                            if ($resume->publications[$itemid]) {
                                $item_data = $resume->publications[$itemid];
                                $description = '';
                                $description .= '<span class="public_title">' . $item_data->title;
                                if ($item_data->contribution != '') {
                                    $description .= ' (' . $item_data->contribution . ')';
                                }
                                $description .= '</span> ';
                                if ($item_data->date != '') {
                                    $description .= '<span class="public_date">(' . $item_data->date . ')</span>';
                                }
                                if ($item_data->contributiondetails != '' || $item_data->url != '') {
                                    $description .= '<span class="public_description">';
                                    if ($item_data->contributiondetails != '') {
                                        $description .= $item_data->contributiondetails;
                                    }
                                    if ($item_data->url != '') {
                                        $description .= '<br /><a href="' . $item_data->url . '" class="public_url" target="_blank">' . $item_data->url . '</a>';
                                    }
                                    $description .= '</span>';
                                }
                                $attachments = $item_data->attachments;
                                $description .= $renderattachments($attachments, $block);
                                $items[] = $description;
                            }
                        }
                    }
                    $body_content .= implode('<br>', $items);
                    break;
                case 'mbrship':
                    $items = [];
                    if ($block->text && $resume && $resume->profmembershipments) {
                        $itemIds = explode(',', $block->text);
                        foreach ($itemIds as $itemid) {
                            if ($resume->profmembershipments[$itemid]) {
                                $item_data = $resume->profmembershipments[$itemid];
                                $description = '';
                                $description .= '<span class="mbrship_title">' . $item_data->title . '</span> ';
                                if ($item_data->startdate != '' || $item_data->enddate != '') {
                                    $description .= ' (';
                                    if ($item_data->startdate != '') {
                                        $description .= '<span class="mbrship_startdate">' . $item_data->startdate . '</span>';
                                    }
                                    if ($item_data->enddate != '') {
                                        $description .= '<span class="mbrship_enddate"> - ' . $item_data->enddate . '</span>';
                                    }
                                    $description .= ')';
                                }
                                if ($item_data->description != '') {
                                    $description .= '<span class="mbrship_description">' . $item_data->description . '</span>';
                                }
                                $attachments = $item_data->attachments;
                                $description .= $renderattachments($attachments, $block);
                                $items[] = $description;
                            }
                        }
                    }
                    $body_content .= implode('<br>', $items);
                    break;
                case 'goals':
                case 'skills':
                    $items = [];
                    if ($block->text && $resume) {
                        $itemIds = explode(',', $block->text);
                        foreach ($itemIds as $goalSkillType) {
                            $description = '';
                            if ($tempContent = $resume->{$goalSkillType}) {
                                $tempContent = file_rewrite_pluginfile_urls($tempContent, 'pluginfile.php',
                                    context_user::instance($resume->user_id)->id, 'block_exaport', 'resume_editor_' . $goalSkillType, $resume->id);
                                $tempContent = block_exaport_add_view_access_parameter_to_url($tempContent, $access, ['src']);
                                $description .= '<span class="' . $goalSkillType . '_text">' . $tempContent . '</span> ';
                            }
                            $attachments = @$resume->{$goalSkillType . '_attachments'};
                            $description .= $renderattachments($attachments, $block);
                            $description = trim($description);
                            if ($description) {
                                $items[] = $description;
                            }
                        }
                    }
                    $body_content .= implode('<br>', $items);
                    break;
                case 'interests':
                    $description = '';
                    if ($tempContent = $resume->interests) {
                        $tempContent = file_rewrite_pluginfile_urls($tempContent, 'pluginfile.php',
                            context_user::instance($resume->user_id)->id, 'block_exaport', 'resume_editor_interests', $resume->id);
                        $tempContent = block_exaport_add_view_access_parameter_to_url($tempContent, $access, ['src']);
                        $description .= '<span class="interests">' . $tempContent . '</span> ';
                    }
                    $body_content = $description;
                    break;
                default:
                    $blockcontent .= '!!! ' . $block->resume_itemtype . ' !!!';
            }

            // if the resume item is empty - do not show
            if ($body_content != '') {
                $blockcontent .= '<div class="view-cv-information">';
                $blockcontent .= $body_content;
                $blockcontent .= '</div>';
            }
            break;
        case 'cv_information':
            $body_content = '';
            switch ($block->resume_itemtype) {
                case 'cover':
                    if ($resume && $resume->cover) {
                        $cover = $resume->cover;
                        $cover = file_rewrite_pluginfile_urls($cover, 'pluginfile.php',
                            context_user::instance($resume->user_id)->id, 'block_exaport', 'resume_editor_cover', $resume->id);
                        // For shared views we need to have access argument to show attached files fo different cases:
                        $cover = block_exaport_add_view_access_parameter_to_url($cover, $access, ['src', 'href']);
                        $cover = format_text($cover, FORMAT_HTML);
                        $body_content .= $cover;
                    }
                    break;
                case 'edu':
                    if ($block->itemid && $resume && $resume->educations[$block->itemid]) {
                        $item_data = $resume->educations[$block->itemid];
                        $attachments = $item_data->attachments;
                        $description = '';
                        $description .= '<span class="edu_institution">' . $item_data->institution . ':</span> ';
                        $description .= '<span class="edu_qualname">' . $item_data->qualname . '</span>';
                        if ($item_data->startdate != '' || $item_data->enddate != '') {
                            $description .= ' (';
                            if ($item_data->startdate != '') {
                                $description .= '<span class="edu_startdate">' . $item_data->startdate . '</span>';
                            }
                            if ($item_data->enddate != '') {
                                $description .= '<span class="edu_enddate"> - ' . $item_data->enddate . '</span>';
                            }
                            $description .= ')';
                        }
                        if ($item_data->qualdescription != '') {
                            $description .= '<span class="edu_qualdescription">' . $item_data->qualdescription . '</span>';
                        }
                        $body_content .= $description;
                    }
                    break;
                case 'employ':
                    if ($block->itemid && $resume && $resume->employments[$block->itemid]) {
                        $item_data = $resume->employments[$block->itemid];
                        $attachments = $item_data->attachments;
                        $description = '';
                        $description .= '<span class="employ_jobtitle">' . $item_data->jobtitle . ':</span> ';
                        $description .= '<span class="employ_employer">' . $item_data->employer . '</span>';
                        if ($item_data->startdate != '' || $item_data->enddate != '') {
                            $description .= ' (';
                            if ($item_data->startdate != '') {
                                $description .= '<span class="employ_startdate">' . $item_data->startdate . '</span>';
                            }
                            if ($item_data->enddate != '') {
                                $description .= '<span class="employ_enddate"> - ' . $item_data->enddate . '</span>';
                            }
                            $description .= ')';
                        }
                        if ($item_data->positiondescription != '') {
                            $description .= '<span class="employ_positiondescription">' . $item_data->positiondescription . '</span>';
                        }
                        $body_content .= $description;
                    }
                    break;
                case 'certif':
                    if ($block->itemid && $resume && $resume->certifications[$block->itemid]) {
                        $item_data = $resume->certifications[$block->itemid];
                        $attachments = $item_data->attachments;
                        $description = '';
                        $description .= '<span class="certif_title">' . $item_data->title . '</span> ';
                        if ($item_data->date != '') {
                            $description .= '<span class="certif_date">(' . $item_data->date . ')</span>';
                        }
                        if ($item_data->description != '') {
                            $description .= '<span class="certif_description">' . $item_data->description . '</span>';
                        }
                        $body_content = $description;
                    }
                    break;
                case 'public':
                    if ($block->itemid && $resume && $resume->publications[$block->itemid]) {
                        $item_data = $resume->publications[$block->itemid];
                        $attachments = $item_data->attachments;
                        $description = '';
                        $description .= '<span class="public_title">' . $item_data->title;
                        if ($item_data->contribution != '') {
                            $description .= ' (' . $item_data->contribution . ')';
                        }
                        $description .= '</span> ';
                        if ($item_data->date != '') {
                            $description .= '<span class="public_date">(' . $item_data->date . ')</span>';
                        }
                        if ($item_data->contributiondetails != '' || $item_data->url != '') {
                            $description .= '<span class="public_description">';
                            if ($item_data->contributiondetails != '') {
                                $description .= $item_data->contributiondetails;
                            }
                            if ($item_data->url != '') {
                                $description .= '<br /><a href="' . $item_data->url . '" class="public_url" target="_blank">' . $item_data->url . '</a>';
                            }
                            $description .= '</span>';
                        }
                        $body_content = $description;
                    }
                    break;
                case 'mbrship':
                    if ($block->itemid && $resume && $resume->profmembershipments[$block->itemid]) {
                        $item_data = $resume->profmembershipments[$block->itemid];
                        $attachments = $item_data->attachments;
                        $description = '';
                        $description .= '<span class="mbrship_title">' . $item_data->title . '</span> ';
                        if ($item_data->startdate != '' || $item_data->enddate != '') {
                            $description .= ' (';
                            if ($item_data->startdate != '') {
                                $description .= '<span class="mbrship_startdate">' . $item_data->startdate . '</span>';
                            }
                            if ($item_data->enddate != '') {
                                $description .= '<span class="mbrship_enddate"> - ' . $item_data->enddate . '</span>';
                            }
                            $description .= ')';
                        }
                        if ($item_data->description != '') {
                            $description .= '<span class="mbrship_description">' . $item_data->description . '</span>';
                        }
                        $body_content = $description;
                    }
                    break;
                case 'goalspersonal':
                case 'goalsacademic':
                case 'goalscareers':
                case 'skillspersonal':
                case 'skillsacademic':
                case 'skillscareers':
                    $attachments = @$resume->{$block->resume_itemtype . '_attachments'};
                    $description = '';
                    if ($resume && $tempContent = $resume->{$block->resume_itemtype}) {
                        $tempContent = file_rewrite_pluginfile_urls($tempContent, 'pluginfile.php',
                            context_user::instance($resume->user_id)->id, 'block_exaport', 'resume_editor_' . $block->resume_itemtype, $resume->id);
                        $tempContent = block_exaport_add_view_access_parameter_to_url($tempContent, $access, ['src']);
                        $description .= '<span class="' . $block->resume_itemtype . '_text">' . $tempContent . '</span> ';
                    }
                    $body_content = $description;
                    break;
                case 'interests':
                    $description = '';
                    if ($tempContent = $resume->interests) {
                        $tempContent = file_rewrite_pluginfile_urls($tempContent, 'pluginfile.php',
                            context_user::instance($resume->user_id)->id, 'block_exaport', 'resume_editor_interests', $resume->id);
                        $tempContent = block_exaport_add_view_access_parameter_to_url($tempContent, $access, ['src']);
                        $description .= '<span class="interests">' . $tempContent . '</span> ';
                    }
                    $body_content = $description;
                    break;
                default:
                    $blockcontent .= '!!! ' . $block->resume_itemtype . ' !!!';
            }

            $body_content .= $renderattachments($attachments, $block);

            // if the resume item is empty - do not show
            if ($body_content != '') {
                $blockcontent .= '<div class="view-cv-information">';
                /*if (isset($block->picture)) {
                    echo '<div class="picture" style="float:right; position: relative;"><img src="'.$block->picture.
                            '" alt=""/></div>';
                }*/
                $blockcontent .= $body_content;
                $blockcontent .= '</div>';
            }
            break;
        default:
            // Text.
            $blockcontent = $heading($block->block_title ?? '');
            if (trim($block->text ?? '') !== '') {
                $blockcontent .= html_writer::div($block->text, 'view-text');
            }
    }
    $columns[$block->positionx][] = $blockcontent;
}

if ($pdf) {
    $description = format_text($view->description ?? '', FORMAT_HTML, ['context' => $context]);
    $document = $pdf->prepare($collectiontitle, $description, array_values($columns), $weights, $user);
    if ($download) {
        $pdf->download($collectiontitle, $document);
    }

    $previewtitle = get_string('collection_pdf_preview', 'block_exaport');
    $PAGE->set_title($previewtitle);
    $PAGE->set_heading($previewtitle);
    $PAGE->requires->css('/blocks/exaport/css/shared_view.css');
    echo $OUTPUT->header();
    echo $OUTPUT->render_from_template('block_exaport/collection_pdf_preview', [
        'collectionurl' => $collectionurl->out(false),
        'downloadurl' => (new moodle_url($collectionurl, ['aspdf' => 1]))->out(false),
        'settingsform' => $form?->render(),
        'documenthtml' => implode('', $document),
        'paper' => $pdf->preview_paper(),
    ]);
} else {
    $cells = '';
    foreach ($columns as $index => $blocks) {
        $cells .= html_writer::div(implode('', $blocks), 'view-column td' . $index);
    }
    // Share the print layout's column proportions, allowing narrow screens to stack the columns.
    $grid = html_writer::div($cells, 'table_layout layout' . $view->layout, [
        'style' => '--exaport-columns: ' . implode('fr ', $weights) . 'fr',
    ]);
    echo html_writer::div($grid, '', ['id' => 'view']);
    echo block_exaport_wrapperdivend();
}
echo $OUTPUT->footer();
