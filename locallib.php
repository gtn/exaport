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

require_once($CFG->libdir . '/portfolio/caller.php');

/**
 * Attach owner icons to Pages already loaded for display.
 *
 * @param stdClass[] $items Visible Page records.
 * @param int $viewerid Current user's ID.
 */
function block_exaport_add_page_owner_icons(array $items, int $viewerid): void {
    global $DB, $OUTPUT;

    $ownerids = array_diff(array_unique(array_column($items, 'userid')), [$viewerid, 0]);
    if (!$ownerids) {
        return;
    }

    $fields = 'u.' . implode(', u.', \core_user\fields::get_picture_fields());
    [$ownersql, $params] = $DB->get_in_or_equal($ownerids, SQL_PARAMS_NAMED);
    $owners = $DB->get_records_sql(
        "SELECT $fields, u.deleted, ctx.id AS contextid
           FROM {user} u
      LEFT JOIN {context} ctx ON ctx.instanceid = u.id AND ctx.contextlevel = :usercontext
          WHERE u.id $ownersql",
        $params + ['usercontext' => CONTEXT_USER]
    );
    $icon = block_exaport_fontawesome_icon('circle-user', 'solid', 1, [], [], ['aria-hidden' => 'true']);
    $icons = [];
    foreach ($ownerids as $ownerid) {
        $owner = $owners[$ownerid] ?? null;
        $knownowner = $owner && !$owner->deleted;
        $name = $knownowner ? fullname($owner) : get_string('unknownuser');
        $label = get_string('page_owner', 'block_exaport', $name);
        $indicator = $icon;
        // Only use uploaded Moodle photos. An account without one keeps the person icon.
        if ($knownowner && $owner->picture > 0 && $owner->contextid
                && \core\output\user_picture::allow_view((int)$ownerid)) {
            $indicator = $OUTPUT->user_picture($owner, [
                'size' => 24,
                'class' => 'rounded-circle',
                'link' => false,
                'alttext' => false,
            ]);
        }
        $icons[$ownerid] = html_writer::span($indicator, 'exaport-page-owner me-1', [
            'role' => 'img',
            'tabindex' => 0,
            'aria-label' => $label,
            'data-bs-toggle' => 'tooltip',
            'data-bs-title' => $label,
            'title' => $label,
        ]);
    }
    foreach ($items as $item) {
        $item->pageownericon = $icons[$item->userid] ?? '';
    }
}

/**
 * Render an item's category paths as Bootstrap badges.
 *
 * @param stdClass $item Item decorated with a flatcategories array.
 * @return string
 */
function block_exaport_render_item_category_badges($item) {
    if (empty($item->flatcategories) || !is_array($item->flatcategories)) {
        return '';
    }

    $badges = [];
    foreach ($item->flatcategories as $category) {
        $fullpath = format_string($category->name);
        $parts = explode(' / ', $fullpath);
        $shortlabel = trim(end($parts));
        $attrs = [
            'class' => 'badge badge-secondary',
            'data-bs-toggle' => 'tooltip',
            'data-bs-placement' => 'top',
            'data-bs-title' => $fullpath,
        ];
        $badges[] = html_writer::tag('span', $shortlabel, $attrs) . ' ';
    }

    return html_writer::div(implode('', $badges), 'eportfolio-categories');
}

/**
 * Renders the competencies footer badge for Bootstrap card mode.
 *
 * @param stdClass $item
 * @return string
 */
function block_exaport_get_item_comp_footer_badge($item) {
    if (!block_exaport_check_competence_interaction()) {
        return '';
    }

    $comps = block_exaport_get_active_comps_for_item($item);
    if (!$comps) {
        return '';
    }

    $titles = [];
    foreach (['descriptors', 'topics'] as $key) {
        if (!empty($comps[$key]) && is_array($comps[$key])) {
            foreach ($comps[$key] as $comp) {
                if (!empty($comp->title)) {
                    $titles[] = $comp->title;
                }
            }
        }
    }

    if (!$titles) {
        return '';
    }

    $items = '';
    foreach ($titles as $title) {
        $items .= html_writer::tag('li', format_string($title));
    }
    $tooltiphtml = html_writer::tag('ul', $items, ['class' => 'tooltiplist']);

    return '<span class="eportoflio-comment me-2" data-region="item-competence-badge">'
        . '<i class="icon icon-comment fa fa-lightbulb" role="img" aria-label="' . s(get_string('competences', 'block_exaport')) . '"'
        . ' data-toggle="tooltip" data-bs-toggle="tooltip" data-placement="top" data-bs-placement="top"'
        . ' data-html="true" data-bs-html="true"'
        . ' data-title="' . s($tooltiphtml) . '" data-bs-title="' . s($tooltiphtml) . '"></i>'
        . '<span class="eportfolio-comment-count">' . count($titles) . '</span>'
        . '</span>';
}

class exaport_portfolio_caller extends portfolio_module_caller_base {

    /** @var int callback arg - the id of artefact we export */
    protected $aid;

    /** @var string component of the submission files we export */
    protected $component;

    /** @var string callback arg - the area of submission files we export */
    protected $area;

    /** @var int callback arg - the id of file we export */
    protected $fileid;

    /** @var int callback arg - the cmid of the assignment we export */
    protected $cmid;

    /**
     * Callback arg for a single file export.
     */
    public static function expected_callbackargs() {
        return array(
            'cmid' => false,
            'aid' => false,
            'area' => false,
            'component' => false,
            'fileid' => false,
        );
    }

    /**
     * The constructor.
     *
     * @param array $callbackargs
     */
    public function __construct($callbackargs) {
        parent::__construct($callbackargs);
    }

    /**
     * Load data needed for the portfolio export.
     *
     * If the assignment type implements portfolio_load_data(), the processing is delegated
     * to it. Otherwise, the caller must provide either fileid (to export single file) or
     * submissionid and filearea (to export all data attached to the given submission file area)
     * via callback arguments.
     *
     * @throws     portfolio_caller_exception
     */
    public function load_data() {
        return true;
    }

    /**
     * Prepares the package up before control is passed to the portfolio plugin.
     *
     * @return mixed
     * @throws portfolio_caller_exception
     */
    public function prepare_package() {
        return $this->prepare_package_file();
    }

    /**
     * Calculate a sha1 has of either a single file or a list
     * of files based on the data set by load_data.
     *
     * @return string
     */
    public function get_sha1() {
        $fs = get_file_storage();
        $this->single_file = $fs->get_file_by_id($this->fileid);
        return $this->get_sha1_file();
    }

    /**
     * Calculate the time to transfer either a single file or a list
     * of files based on the data set by load_data.
     *
     * @return int
     */
    public function expected_time() {
        return $this->expected_time_file();
    }

    public function get_return_url() {
        return 'http://moodle.localhost/blocks/exaport/view_items.php?courseid=1';
    }

    /**
     * Checking the permissions.
     *
     * @return bool
     */
    public function check_permissions() {
        $context = context_system::instance();
        return true;
    }

    /**
     * Display a module name.
     *
     * @return string
     */
    public static function display_name() {
        return get_string('pluginname', 'block_exaport');
    }

    /**
     * Return array of formats supported by this portfolio call back.
     *
     * @return array
     */
    public static function base_supported_formats() {
        return array(PORTFOLIO_FORMAT_FILE, PORTFOLIO_FORMAT_LEAP2A);
    }
}
