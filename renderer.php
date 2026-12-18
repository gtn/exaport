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

defined('MOODLE_INTERNAL') || die;
require_once(__DIR__ . '/inc.php');

class block_exaport_renderer extends plugin_renderer_base {

    /**
     * Render the shared layout chooser for views and course view templates.
     *
     * @param int $selected Selected layout ID
     * @return string HTML for the ten existing layouts
     */
    public function view_layout_selector(int $selected): string {
        $html = html_writer::tag('p', get_string('chooselayout', 'block_exaport'));
        $html .= html_writer::start_div('select_layout clearfix');
        foreach (\block_exaport\view_layout::GROUPS as $columns => $layouts) {
            $groupname = get_string('viewlayoutgroup' . $columns, 'block_exaport');
            $html .= html_writer::empty_tag('hr', ['class' => 'cb']);
            $html .= html_writer::div(html_writer::tag('strong', $groupname), 'fl columnoption');
            foreach ($layouts as $id => $widths) {
                $description = get_string('viewlayout' . $id, 'block_exaport');
                $inputid = 'view-layout-' . $id;
                $attributes = ['type' => 'radio', 'class' => 'radio', 'name' => 'layout', 'value' => $id,
                    'id' => $inputid, 'aria-label' => $groupname . ' – ' . $description];
                if ($selected === $id) {
                    $attributes['checked'] = 'checked';
                }
                $html .= html_writer::start_div('fl layoutoptions');
                $html .= html_writer::div(html_writer::empty_tag('input', $attributes), 'radiobutton');
                $image = html_writer::empty_tag('img', ['src' => $this->image_url('vl-' . $widths, 'block_exaport'), 'alt' => '']);
                $html .= html_writer::div(html_writer::label($image, $inputid), 'layoutimg');
                $html .= html_writer::div(html_writer::label($description, $inputid), 'layoutdescription');
                $html .= html_writer::end_div();
            }
        }
        return $html . html_writer::end_div();
    }

    /**
     * Render identical heading and text buttons for views and course view templates.
     *
     * @return string Toolbar button HTML
     */
    public function view_content_text_adders(): string {
        $html = '';
        foreach (
            ['headline' => ['headertext', 'heading', 'solid', ''],
                'text' => ['view_specialitem_text', 'file-lines', 'regular', 'edit']] as $type => $options
        ) {
            $label = block_exaport_get_string($options[0]);
            $icon = block_exaport_fontawesome_icon(
                $options[1],
                $options[2],
                null,
                action: $options[3],
                iconContainerClasses: ['exaport-view-block-adder-icon']
            );
            $content = $icon . html_writer::tag('h4', $label, ['class' => 'blocktype-title js-hidden']) .
                html_writer::div($label, 'blocktype-description js-hidden');
            $html .= html_writer::tag(
                'li',
                html_writer::div(
                    html_writer::link('#', $content),
                    'blocktype',
                    ['style' => 'position: relative;']
                ),
                ['class' => 'portfolioElement', 'block-type' => $type, 'id' => $type . '_adder', 'title' => $label,
                'data-help' => block_exaport_get_string($options[0] . '_help')]
            );
        }
        return $html;
    }

    /**
     * Render the same Collection grid for readers, student views and course view templates.
     * Editors populate one sortable list per column in JavaScript.
     *
     * @param int $layout Layout ID
     * @param array|null $columns Rendered blocks by column (starting at 1), or null for the editor
     * @param string $title Formatted Collection title, when not already shown above the tabs
     * @param string $description Formatted Collection description
     * @param moodle_url|null $previewurl PDF preview link for the reader
     * @return string Content canvas HTML
     */
    public function view_content_canvas(
        int $layout,
        ?array $columns = null,
        string $title = '',
        string $description = '',
        ?moodle_url $previewurl = null
    ): string {
        $weights = \block_exaport\view_layout::column_weights($layout);
        $editing = $columns === null;
        $cells = '';
        for ($column = 1; $column <= count($weights); $column++) {
            $class = 'view-column td' . $column;
            $cells .= $editing
                ? html_writer::tag('ul', '', ['class' => 'portfolioDesignBlocks ' . $class])
                : html_writer::div(implode('', $columns[$column]), $class);
        }
        // Share the print layout's column proportions, allowing narrow screens to stack the columns.
        $grid = html_writer::div($cells, 'table_layout layout' . $layout, [
            'style' => '--exaport-columns: ' . implode('fr ', $weights) . 'fr',
        ]);

        if ($editing && $title === '') {
            $title = get_string('viewdesign', 'block_exaport');
        }
        $heading = html_writer::tag($editing ? 'h3' : 'h2', $title, ['class' => 'h5 mb-0 text-break']);
        // An empty editor paragraph can contain a non-breaking space.
        if (!html_is_blank(str_replace("\u{00a0}", ' ', $description))) {
            $heading .= html_writer::div($description, 'exaport-collection-description text-break text-muted mt-1');
        }
        if ($previewurl) {
            $heading = html_writer::div($heading, 'exaport-collection-intro') . html_writer::link($previewurl,
                $this->pix_icon('t/preview', '') . get_string('collection_pdf_preview', 'block_exaport'),
                ['class' => 'btn btn-secondary']);
        }
        $header = html_writer::div($heading, 'exaport-collection-heading');
        return html_writer::div($header . $grid, 'exaport-collection', ['id' => $editing ? 'view-preview' : 'view']);
    }

    /**
     * in moodle33 pix_url was renamed to image_url
     */
    public function image_url($imagename, $component = 'moodle') {
        if (method_exists(get_parent_class($this), 'image_url')) {
            // return call_user_func_array(['parent::class', 'image_url'], func_get_args());
            return parent::image_url($imagename, $component);
        } else {
            // return call_user_func_array(['parent::class', 'pix_url'], func_get_args());
            return parent::pix_url($imagename, $component);
        }
    }


    public function get_theme_dir() {
        return $this->get_theme_config()->dir;
    }

    public function get_theme_config() {
        return $this->page->theme;
    }

}

