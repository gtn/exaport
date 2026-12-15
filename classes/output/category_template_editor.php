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
// (c) 2026 GTN - Global Training Network GmbH <office@gtn-solutions.com>.

namespace block_exaport\output;

use html_writer;
use moodle_url;

defined('MOODLE_INTERNAL') || die();

/**
 * Renders Category templates and shared teacher controls for course templates.
 *
 * @package block_exaport
 * @copyright 2026 GTN - Global Training Network GmbH <office@gtn-solutions.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class category_template_editor {

    /**
     * Load the template controls for the current page.
     *
     * @param moodle_url $url Form action URL.
     * @param array $extrastrings Strings for additional distribution controls on the page.
     */
    public static function initialise(moodle_url $url, array $extrastrings = []): void {
        global $PAGE;

        // Initialize AMD module with configuration.
        $PAGE->requires->js_call_amd('block_exaport/category_distribution', 'init', [[
            'url' => $url->out(false),
            'sesskey' => sesskey(),
            'strings' => [
                'categoryNameRequired' => get_string('category_name_required', 'block_exaport'),
                'selectParent' => get_string('move_category_select_parent', 'block_exaport'),
                'moveToRoot' => get_string('move_to_root', 'block_exaport'),
                'addSubcategory' => get_string('add_subcategory', 'block_exaport'),
                'renameCategory' => get_string('rename_category', 'block_exaport'),
                'moveCategory' => get_string('move_category', 'block_exaport'),
                'save' => get_string('save', 'core'),
            ] + $extrastrings,
        ]]);
    }

    /**
     * Render the starter picker and current template editor.
     *
     * @param array $templates Configured starter templates.
     * @param array $tree Current template tree.
     * @param moodle_url $url Form action URL.
     * @param string $title Heading for the current template.
     * @param bool $allowsharing Show the course teacher sharing toggle.
     * @return string HTML for the editor.
     */
    public static function render(array $templates, array $tree, moodle_url $url, string $title, bool $allowsharing): string {
        global $OUTPUT;

        $html = self::render_starter_picker($templates, $url);
        // Section 2: Current Template.
        $html .= $OUTPUT->heading($title, 3, 'mt-4 mb-3');
        $current = self::render_current_template($tree, $url, $allowsharing);
        return $html . ($allowsharing ? html_writer::div($current, '', ['data-template-contents' => '']) : $current);
    }

    /**
     * Render the starter template picker for Categories or Collections.
     *
     * @param array $templates Configured starter templates.
     * @param moodle_url $url Form action URL.
     * @param bool $isview Whether this is the Collection picker.
     * @return string HTML for the picker and its status.
     */
    public static function render_starter_picker(array $templates, moodle_url $url, bool $isview = false): string {
        global $OUTPUT;

        // Section 1: Load Starter Template.
        $title = get_string($isview ? 'starter_view_template_select' : 'starter_template_select', 'block_exaport');
        $html = $OUTPUT->heading($title, 3, 'mb-3');
        $options = [];
        foreach ($templates as $template) {
            $options[] = html_writer::tag('option', s($template['name']), ['value' => $template['name']]);
        }
        if ($options) {
            $select = html_writer::tag('select', implode('', $options), [
                'name' => 'template_name',
                'class' => 'form-select w-auto mw-100',
                'aria-label' => $title,
            ]);
            $button = html_writer::tag('button', get_string('starter_template_load', 'block_exaport'), [
                'type' => 'submit', 'class' => 'btn btn-secondary',
            ]);
            $content = html_writer::div($select . $button, 'd-flex flex-wrap align-items-center gap-2 mb-4');
            $html .= self::post_form($url, $isview ? 'load_view_template' : 'load_template', $content, [],
                'starter_template_load_confirm', ['data-template-load' => '']);
            $html .= html_writer::div('', '', ['data-template-status' => '', 'role' => 'status']);
        } else {
            $html .= html_writer::tag('p', get_string('no_starter_templates', 'block_exaport'));
        }
        return $html;
    }

    /**
     * Render the editable Category tree or the form for adding the first Category.
     *
     * @param array $tree Current template tree.
     * @param moodle_url $url Form action URL.
     * @param bool $allowsharing Show the course teacher sharing toggle.
     * @return string HTML for the current template.
     */
    public static function render_current_template(array $tree, moodle_url $url, bool $allowsharing): string {
        if (!$tree) {
            $html = html_writer::tag('p', get_string('template_empty', 'block_exaport'));
            $input = html_writer::empty_tag('input', [
                'type' => 'text', 'name' => 'name', 'class' => 'form-control exaport-template-name', 'required' => 'required',
                'placeholder' => get_string('category_name_required', 'block_exaport'),
                'aria-label' => get_string('categoryname'),
            ]);
            $button = html_writer::tag('button', get_string('add_root_category', 'block_exaport'), [
                'type' => 'submit', 'class' => 'btn btn-primary',
            ]);
            $content = html_writer::div($input . $button, 'd-flex flex-wrap align-items-center gap-2 mb-4');
            return $html . self::post_form($url, 'add_category', $content, ['pid' => 0], '', ['data-template-save' => '']);
        }

        // Display tree.
        $content = self::render_tree($tree, $url, $allowsharing);
        // Add new root category button (similar to views).
        $content .= html_writer::div(self::action_button('add_category', 'primary', 'add-category'), 'mt-3');
        return html_writer::div($content, 'exaport-template-tree border rounded bg-light p-3 mb-4');
    }

    /**
     * Render a read-only preview of the template hierarchy.
     *
     * @param array $tree Template tree.
     * @return string HTML for the preview.
     */
    public static function render_preview(array $tree): string {
        return self::render_tree($tree);
    }

    /**
     * Render each hierarchy level with editing controls when a form action URL is provided.
     *
     * @param array $tree Template tree.
     * @param moodle_url|null $url Form action URL for editable trees.
     * @param bool $allowsharing Show the course teacher sharing toggle.
     * @param bool $nested Whether the current list has a parent.
     * @return string HTML for the hierarchy.
     */
    private static function render_tree(
        array $tree,
        ?moodle_url $url = null,
        bool $allowsharing = false,
        bool $nested = false
    ): string {
        // Indent each nested list once; multiplying by depth over-indents grandchildren.
        $html = html_writer::start_tag('ul', ['class' => 'list-unstyled mb-0' . ($nested ? ' ms-4 mt-2' : '')]);
        foreach ($tree as $node) {
            $name = html_writer::tag('strong', s($node['name']), ['class' => 'text-break']);
            // Actions.
            $content = $url ? html_writer::div($name . self::render_actions($node, $url, $allowsharing),
                'd-flex flex-wrap align-items-center justify-content-between gap-2') : $name;
            // Render children.
            if (!empty($node['children'])) {
                $content .= self::render_tree($node['children'], $url, $allowsharing, true);
            }
            $html .= html_writer::tag('li', $content, ['class' => 'mb-2']);
        }
        return $html . html_writer::end_tag('ul');
    }

    /**
     * Render the edit controls for a template node.
     *
     * @param array $node Template node.
     * @param moodle_url $url Form action URL.
     * @param bool $allowsharing Show the course teacher sharing toggle.
     * @return string HTML for the controls.
     */
    private static function render_actions(array $node, moodle_url $url, bool $allowsharing): string {
        $id = (int)$node['id'];
        // Add subcategory.
        $html = self::action_button('add_subcategory', 'primary', 'add-subcategory', ['data-pid' => $id]);
        // Rename.
        $html .= self::action_button('rename_category', 'secondary', 'rename-category', [
            'data-id' => $id, 'data-name' => $node['name'],
        ]);
        // Move.
        $html .= self::action_button('move_category', 'info', 'move-category', ['data-id' => $id]);
        // Remove.
        $remove = html_writer::tag('button', get_string('remove_from_template', 'block_exaport'), [
            'type' => 'submit', 'class' => 'btn btn-sm btn-outline-danger',
        ]);
        $html .= self::post_form($url, 'remove_category', $remove, ['id' => $id], 'remove_from_template_confirm',
            ['data-template-save' => '']);

        // Share to teachers toggle button.
        if ($allowsharing) {
            $html .= self::render_teacher_sharing($url, $id, !empty($node['share_to_teachers']), !empty($node['notify_teachers']));
        }
        return html_writer::div($html, 'd-flex flex-wrap gap-1', ['role' => 'group']);
    }

    /**
     * Render the teacher-sharing buttons for a Category or Collection template.
     *
     * @param moodle_url $url Form action URL.
     * @param int $id Template record ID.
     * @param bool $isshared Whether new copies are shared with course teachers.
     * @param bool $notifyteachers The saved notification preference.
     * @param bool $isview Whether this is a Collection template.
     * @return string HTML for the sharing buttons.
     */
    public static function render_teacher_sharing(
        moodle_url $url,
        int $id,
        bool $isshared,
        bool $notifyteachers,
        bool $isview = false
    ): string {
        $sharekey = $isview ? 'share_view_to_teachers' : 'share_to_teachers';
        $share = html_writer::tag('button', get_string($sharekey, 'block_exaport'), [
            'type' => 'submit',
            'name' => 'action',
            'value' => $isview ? 'toggle_view_share' : 'toggle_share_to_teachers',
            'class' => 'btn btn-sm ' . ($isshared ? 'btn-warning' : 'btn-outline-warning'),
            'aria-pressed' => $isshared ? 'true' : 'false',
            'title' => get_string($sharekey . '_help', 'block_exaport'),
        ]);
        $fields = ['id' => $id, 'share_to_teachers' => (int)!$isshared];
        if (get_config('block_exaport', 'alwaysnotifywhenshare')) {
            return self::post_form($url, null, $share, $fields, '', ['data-template-sharing' => '']);
        }

        $notify = $isshared && $notifyteachers;
        $notifyhelp = $isview ? 'view_template_notify_teachers_help' : 'template_notify_teachers_help';
        $attributes = [
            'type' => 'submit',
            'name' => 'action',
            'value' => $isview ? 'toggle_view_notify_teachers' : 'toggle_notify_teachers',
            'class' => 'btn btn-sm ' . ($notify ? 'btn-warning' : 'btn-outline-warning'),
            'aria-pressed' => $notify ? 'true' : 'false',
            'title' => get_string($notifyhelp, 'block_exaport'),
        ];
        if (!$isshared) {
            $attributes['disabled'] = 'disabled';
        }
        $toggle = html_writer::tag('button', get_string('template_notify_teachers', 'block_exaport'), $attributes);
        $group = html_writer::div($share . $toggle, 'btn-group', [
            'role' => 'group', 'aria-label' => get_string('share', 'block_exaport'),
        ]);
        $fields['notify_teachers'] = (int)!$notify;
        return self::post_form($url, null, $group, $fields, '', ['data-template-sharing' => '']);
    }

    /**
     * Render a button that opens a Category action dialog.
     *
     * @param string $label Language string key.
     * @param string $colour Bootstrap button colour.
     * @param string $action Action selector for the AMD module.
     * @param array $attributes Additional button attributes.
     * @return string HTML for the button.
     */
    private static function action_button(string $label, string $colour, string $action, array $attributes = []): string {
        return html_writer::tag('button', get_string($label, 'block_exaport'), [
            'type' => 'button', 'class' => 'btn btn-sm btn-outline-' . $colour, 'data-action' => $action,
        ] + $attributes);
    }

    /**
     * Render a POST form for a direct template action.
     *
     * @param moodle_url $url Form action URL.
     * @param string|null $action Template action, if shared by all submit buttons.
     * @param string $content Form controls.
     * @param array $fields Additional hidden fields.
     * @param string $confirmation Language string key for an optional confirmation.
     * @param array $attributes Additional form attributes.
     * @return string HTML for the form.
     */
    public static function post_form(
        moodle_url $url,
        ?string $action,
        string $content,
        array $fields = [],
        string $confirmation = '',
        array $attributes = []
    ): string {
        $attributes = ['method' => 'post', 'action' => $url->out(false)] + $attributes;
        if ($confirmation !== '') {
            $attributes['data-exaport-confirm'] = get_string($confirmation, 'block_exaport');
        }

        if ($action !== null) {
            $fields['action'] = $action;
        }
        $hidden = '';
        foreach (['sesskey' => sesskey()] + $fields as $name => $value) {
            $hidden .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $name, 'value' => $value]);
        }
        return html_writer::tag('form', $hidden . $content, $attributes);
    }
}
