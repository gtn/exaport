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

use block_exaport\category_template;
use block_exaport\category_distributor;
use block_exaport\output\category_template_editor;
use block_exaport\view_template;
use block_exaport\view_distributor;
use function block_exaport\common\print_error;

$courseid = required_param('courseid', PARAM_INT);
$action = data_submitted() ? optional_param('action', '', PARAM_ALPHAEXT) : '';
$templateajax = optional_param('templateajax', false, PARAM_BOOL);

block_exaport_require_login($courseid);

$context = context_course::instance($courseid);
require_capability('block/exaport:distributecategories', $context);

if (empty($CFG->block_exaport_enable_category_distribution)) {
    print_error('areaisdisabled', 'block_exaport');
}

$url = new moodle_url('/blocks/exaport/category_distribution.php', array('courseid' => $courseid));
$PAGE->set_url($url);

// Every change uses the same course and session checks, including normal form submissions.
if ($action !== '') {
    require_sesskey();
}

$respond = static function(string $message, string $type = 'success', string $template = '', array $data = [])
        use ($url, $courseid, $templateajax): never {
    if (!$templateajax) {
        $lines = $message === '' ? [] : [$message];
        $lines = array_merge($lines, $data['details'] ?? []);
        redirect($url, implode('<br>', array_map('s', $lines)), null, $type);
    }
    if ($type === 'error') {
        block_exaport_template_response(['error' => $message]);
    }
    if ($template === 'category') {
        $tree = category_template::get_course_template($courseid);
        $data['html'] = category_template_editor::render_current_template($tree, $url, true);
        $data['candistribute'] = !empty($tree);
    } else if ($template === 'view') {
        $views = view_template::get_course_template($courseid);
        $data['html'] = block_exaport_render_view_template_list($views, $url);
        $data['candistribute'] = !empty($views);
    }
    block_exaport_template_response(['message' => $message, 'type' => $type] + $data);
};

if (in_array($action, ['load_template', 'load_view_template'], true)) {
    $isview = $action === 'load_view_template';
    $templateclass = $isview ? view_template::class : category_template::class;
    if (!$templateclass::load_starter_template($courseid, required_param('template_name', PARAM_TEXT))) {
        $respond(get_string('distribution_error', 'block_exaport', 'Template not found'), 'error');
    }
    $respond(get_string('starter_template_loaded', 'block_exaport'), template: $isview ? 'view' : 'category');
}

if (in_array($action, ['distribute_now', 'distribute_views_now'], true)) {
    $isview = $action === 'distribute_views_now';
    $distributor = $isview ? view_distributor::class : category_distributor::class;
    $stats = $distributor::distribute_to_course($courseid);
    if (isset($stats['error'])) {
        $respond(get_string('no_template_to_distribute', 'block_exaport'), 'error');
    }
    if ($stats['students'] === 0 && !empty($stats['errors'])) {
        // The Collection distributor uses a localized message for an empty template or an empty course.
        $respond($stats['errors'][0], 'error');
    }
    // Per-user exception details can contain internal data. Report the totals and a general warning.
    $partial = !empty($stats['errors']);
    $respond(get_string($partial ? 'distribution_partial' : 'distribution_complete', 'block_exaport'),
        $partial ? 'warning' : 'success', data: ['details' => [
            get_string('students_processed', 'block_exaport', $stats['students']),
            get_string($isview ? 'views_created' : 'categories_created', 'block_exaport', $stats['created']),
            get_string($isview ? 'views_skipped' : 'categories_skipped', 'block_exaport', $stats['skipped']),
        ]]);
}

if ($action === 'toggle_auto_distribute') {
    $enabled = (bool)optional_param('auto_distribute', false, PARAM_BOOL);
    category_distributor::update_settings($courseid, $enabled);
    $respond(get_string('changessaved'), data: ['checked' => $enabled]);
}

if ($action === 'toggle_auto_distribute_views') {
    $enabled = (bool)optional_param('auto_distribute_views', false, PARAM_BOOL);
    view_distributor::update_settings($courseid, $enabled);
    $respond(get_string('changessaved'), data: ['checked' => $enabled]);
}

if ($action === 'toggle_copy_root_naming') {
    if (!get_config('block_exaport', 'enable_copy_root_naming')) {
        $respond(get_string('copy_root_naming_disabled', 'block_exaport'), 'error');
    }
    $enabled = (bool)optional_param('rename_root_on_copy', false, PARAM_BOOL);
    category_distributor::update_copy_naming($courseid, $enabled);
    $respond(get_string('changessaved'), data: ['checked' => $enabled]);
}

if ($action === 'add_category') {
    $name = trim(required_param('name', PARAM_TEXT));
    $pid = optional_param('pid', 0, PARAM_INT);
    $share_to_teachers = (int)optional_param('share_to_teachers', false, PARAM_BOOL);

    // Verify parent belongs to this course (if not root).
    if ($pid !== 0) {
        category_template::verify_category($pid, $courseid);
    }
    if (empty($name) || strlen($name) > 255) {
        $respond(get_string('category_name_required', 'block_exaport'), 'error');
    }
    if (!category_template::add_category($courseid, $name, $pid, $share_to_teachers)) {
        $respond(get_string('errorsavingrequest', 'error'), 'error');
    }
    $respond(get_string('category_added', 'block_exaport'), template: 'category');
}

if ($action === 'rename_category') {
    $id = required_param('id', PARAM_INT);
    $name = trim(required_param('name', PARAM_TEXT));

    // Verify category belongs to this course.
    category_template::verify_category($id, $courseid);
    if (empty($name) || strlen($name) > 255) {
        $respond(get_string('category_name_required', 'block_exaport'), 'error');
    }
    if (!category_template::rename_category($id, $name)) {
        $respond(get_string('errorsavingrequest', 'error'), 'error');
    }
    $respond(get_string('category_renamed', 'block_exaport'), template: 'category');
}

if ($action === 'move_category') {
    $id = required_param('id', PARAM_INT);
    $newpid = required_param('newpid', PARAM_INT);

    // Verify category belongs to this course.
    category_template::verify_category($id, $courseid);

    // Verify new parent belongs to this course (if not root).
    if ($newpid !== 0) {
        category_template::verify_category($newpid, $courseid);
    }

    if (!category_template::move_category($id, $newpid)) {
        $respond(get_string('site_category_template_invalid_move', 'block_exaport'), 'error');
    }
    $respond(get_string('category_moved', 'block_exaport'), template: 'category');
}

if ($action === 'remove_category') {
    $id = required_param('id', PARAM_INT);

    // Verify category belongs to this course.
    category_template::verify_category($id, $courseid);

    category_template::remove_category($id);
    $respond(get_string('category_removed', 'block_exaport'), template: 'category');
}

if (in_array($action, ['toggle_share_to_teachers', 'toggle_notify_teachers', 'toggle_view_share',
        'toggle_view_notify_teachers'], true)) {
    $isview = $action === 'toggle_view_share' || $action === 'toggle_view_notify_teachers';
    $table = $isview ? 'block_exaport_view_templ' : 'block_exaport_course_templ';
    $setting = $action === 'toggle_share_to_teachers' || $action === 'toggle_view_share' ? 'share_to_teachers' : 'notify_teachers';

    // Verify the template belongs to this course, then update only the chosen flag.
    $template = $DB->get_record($table, ['id' => required_param('id', PARAM_INT), 'courseid' => $courseid],
        'id, share_to_teachers, notify_teachers', MUST_EXIST);
    $canchange = $setting === 'share_to_teachers' ||
        ($template->share_to_teachers && !get_config('block_exaport', 'alwaysnotifywhenshare'));
    if ($canchange) {
        $template->{$setting} = (int)required_param($setting, PARAM_BOOL);
        $DB->update_record($table, (object)[
            'id' => $template->id,
            $setting => $template->{$setting},
            'timemodified' => time(),
        ]);
    }
    $data = $templateajax ? ['html' => category_template_editor::render_teacher_sharing(
        $url, (int)$template->id, !empty($template->share_to_teachers), !empty($template->notify_teachers), $isview
    )] : [];
    $respond($canchange ? get_string('changessaved') : '', data: $data);
}

// View template actions.
if ($action === 'add_view') {
    $name = trim(required_param('name', PARAM_TEXT));
    $description = optional_param('description', '', PARAM_TEXT);
    $share_to_teachers = (int)optional_param('share_to_teachers', false, PARAM_BOOL);

    if (empty($name) || strlen($name) > 255) {
        $respond(get_string('view_name_required', 'block_exaport'), 'error');
    }
    view_template::add_view($courseid, $name, $description, $share_to_teachers);
    $respond(get_string('view_added', 'block_exaport'), template: 'view');
}

if ($action === 'remove_view') {
    $id = required_param('id', PARAM_INT);
    // Verify view belongs to this course before deleting its template and blocks.
    if (!view_template::verify_view($id, $courseid)) {
        $respond(get_string('viewnotfound', 'block_exaport'), 'error');
    }
    view_template::remove_view($id);
    $respond(get_string('view_removed', 'block_exaport'), template: 'view');
}

// Get current data.
$templates = category_template::get_starter_templates();
$course_template = category_template::get_course_template($courseid);
$settings = category_distributor::get_settings($courseid);

// Get view templates.
$view_templates = view_template::get_starter_templates();
$course_view_template = view_template::get_course_template($courseid);

category_template_editor::initialise($url, [
    'addView' => get_string('add_view', 'block_exaport'),
    'viewNameRequired' => get_string('view_name_required', 'block_exaport'),
    'confirmDistributeCategoriesTitle' => get_string('confirm_distribute_categories_title', 'block_exaport'),
    'confirmDistributeCategoriesBody' => get_string('confirm_distribute_categories_body', 'block_exaport'),
    'confirmDistributeViewsTitle' => get_string('confirm_distribute_views_title', 'block_exaport'),
    'confirmDistributeViewsBody' => get_string('confirm_distribute_views_body', 'block_exaport'),
    'distribute' => get_string('distribute', 'block_exaport'),
]);

block_exaport_print_header("category_distribution");
echo html_writer::start_div('exaport-distribution');

echo html_writer::tag('p', get_string('category_distribution_description', 'block_exaport'));

echo html_writer::start_tag('section', [
    'id' => 'category-distribution', 'aria-labelledby' => 'category-distribution-title', 'data-template-section' => '',
]);
echo $OUTPUT->heading(get_string('category_distribution_heading', 'block_exaport'), 2, 'mb-3', 'category-distribution-title');
echo category_template_editor::render($templates, $course_template, $url,
    get_string('current_template', 'block_exaport'), true);

// This option is copied with the course. Saving it never renames the current template.
if (get_config('block_exaport', 'enable_copy_root_naming')) {
    echo html_writer::div(block_exaport_distribution_setting_form($url, 'toggle_copy_root_naming', 'rename_root_on_copy',
        'rename-root-on-copy', !empty($settings->rename_root_on_copy), 'rename_root_on_copy',
        $OUTPUT->help_icon('rename_root_on_copy', 'block_exaport')), 'my-4');
}

// Section 3: Distribution Controls.
echo $OUTPUT->heading(get_string('distribute_categories', 'block_exaport'), 3, 'mt-4 mb-3');

echo '<div class="mb-3">';
echo '<button type="button" class="btn btn-primary" data-action="distribute-categories" data-template-distribute' .
    (empty($course_template) ? ' disabled' : '') . '>' .
    get_string('distribute_categories_now', 'block_exaport') . '</button>';
echo '</div>';
echo html_writer::div('', '', ['data-distribution-status' => '', 'role' => 'status']);
echo block_exaport_distribution_setting_form($url, 'toggle_auto_distribute', 'auto_distribute', 'auto-dist',
    !empty($settings->auto_distribute), 'auto_distribute_on_enrolment');
echo html_writer::end_tag('section');

// Separator.
echo '<hr class="my-4">';

// VIEW DISTRIBUTION SECTION.
echo html_writer::start_tag('section', [
    'id' => 'collection-distribution', 'aria-labelledby' => 'collection-distribution-title', 'data-template-section' => '',
]);
echo $OUTPUT->heading(get_string('view_distribution', 'block_exaport'), 2, 'mb-3', 'collection-distribution-title');
echo html_writer::tag('p', get_string('view_distribution_description', 'block_exaport'));

// Section 4: Load Starter View Template.
echo category_template_editor::render_starter_picker($view_templates, $url, true);

// Section 5: Current View Template.
echo $OUTPUT->heading(get_string('current_view_template', 'block_exaport'), 3, 'mt-4 mb-3');
echo html_writer::div(block_exaport_render_view_template_list($course_view_template, $url), '', ['data-template-contents' => '']);

// Section 6: View Distribution Controls.
echo $OUTPUT->heading(get_string('distribute_views', 'block_exaport'), 3, 'mt-4 mb-3');

echo '<div class="mb-3">';
echo '<button type="button" class="btn btn-primary" data-action="distribute-views" data-template-distribute' .
    (empty($course_view_template) ? ' disabled' : '') . '>' .
    get_string('distribute_views_now', 'block_exaport') . '</button>';
echo '</div>';
echo html_writer::div('', '', ['data-distribution-status' => '', 'role' => 'status']);
echo block_exaport_distribution_setting_form($url, 'toggle_auto_distribute_views', 'auto_distribute_views', 'auto-dist-views',
    !empty($settings->auto_distribute_views), 'auto_distribute_views_on_enrolment');
echo html_writer::end_tag('section');

echo html_writer::end_div();
echo block_exaport_wrapperdivend();
echo $OUTPUT->footer();

/**
 * Render a course setting that saves when its checkbox changes.
 *
 * @param moodle_url $url Form action URL.
 * @param string $action Template action.
 * @param string $name Setting field name.
 * @param string $id Checkbox ID.
 * @param bool $checked Saved checkbox state.
 * @param string $label Label string key.
 * @param string $help Optional Moodle help icon HTML.
 * @return string HTML for the setting form.
 */
function block_exaport_distribution_setting_form(
    moodle_url $url,
    string $action,
    string $name,
    string $id,
    bool $checked,
    string $label,
    string $help = ''
): string {
    $checkbox = html_writer::checkbox($name, 1, $checked, get_string($label, 'block_exaport'),
        ['id' => $id, 'class' => 'form-check-input', 'data-template-setting' => ''], ['class' => 'form-check-label']);
    $save = html_writer::tag('button', get_string('savechanges'), [
        'type' => 'submit', 'class' => 'btn btn-secondary btn-sm mt-2', 'data-template-setting-submit' => '',
    ]);
    $content = html_writer::div($checkbox . ' ' . $help, 'form-check') . $save;
    return category_template_editor::post_form($url, $action, $content, [], '', ['data-template-save' => '']);
}

/**
 * Render the editable Collection list or the form for adding the first Collection.
 *
 * @param array $views View list
 * @param moodle_url $url Base URL
 * @return string HTML for the current template.
 */
function block_exaport_render_view_template_list(array $views, moodle_url $url): string {
    if (!$views) {
        $input = html_writer::empty_tag('input', [
            'type' => 'text', 'name' => 'name', 'class' => 'form-control exaport-template-name', 'required' => 'required',
            'placeholder' => get_string('view_name_required', 'block_exaport'),
            'aria-label' => get_string('name'),
        ]);
        $button = html_writer::tag('button', get_string('add_view', 'block_exaport'), [
            'type' => 'submit', 'class' => 'btn btn-primary',
        ]);
        $content = html_writer::div($input . $button, 'd-flex flex-wrap align-items-center gap-2 mb-4');
        return html_writer::tag('p', get_string('view_template_empty', 'block_exaport'))
            . category_template_editor::post_form($url, 'add_view', $content, [], '', ['data-template-save' => '']);
    }

    // Display view list.
    $html = '<ul class="list-group">';
    foreach ($views as $view) {
        $html .= '<li class="list-group-item">';
        $html .= '<div class="d-flex flex-wrap align-items-center justify-content-between gap-2">';
        $html .= '<div class="text-break"><strong>' . s($view->name) . '</strong>';
        if (!empty($view->description)) {
            $html .= '<br><small class="text-muted">' . s($view->description) . '</small>';
        }
        $html .= '</div>';

        // Actions.
        $html .= '<div class="d-flex flex-wrap gap-1" role="group">';

        // Edit the template title, description, layout and content.
        $editurl = new moodle_url(
            '/blocks/exaport/view_template_edit.php',
            array('courseid' => $url->get_param('courseid'), 'id' => $view->id)
        );
        $html .= html_writer::link(
            $editurl,
            get_string('edit_view_template', 'block_exaport'),
            array('class' => 'btn btn-sm btn-outline-primary')
        );

        // Remove.
        $remove = html_writer::tag('button', get_string('remove_view', 'block_exaport'), [
            'type' => 'submit', 'class' => 'btn btn-sm btn-outline-danger',
        ]);
        $html .= category_template_editor::post_form($url, 'remove_view', $remove, ['id' => $view->id], 'remove_view_confirm',
            ['data-template-save' => '']);

        // Share to teachers toggle button.
        $html .= category_template_editor::render_teacher_sharing(
            $url, (int)$view->id, !empty($view->share_to_teachers), !empty($view->notify_teachers), true
        );

        $html .= '</div></div></li>';
    }
    $html .= '</ul>';

    // Add new view button.
    $html .= '<div class="mt-3">';
    $html .= '<button type="button" class="btn btn-sm btn-outline-primary" data-action="add-view">' .
        get_string('add_view', 'block_exaport') . '</button>';
    $html .= '</div>';
    return html_writer::div($html, 'exaport-view-template-list border rounded bg-light p-3 mb-4');
}

/**
 * Return the updated course-template controls after a background POST.
 *
 * @param array $result Rendered HTML or a user-facing error.
 * @return never
 */
function block_exaport_template_response(array $result): never {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($result, JSON_THROW_ON_ERROR);
    exit;
}
