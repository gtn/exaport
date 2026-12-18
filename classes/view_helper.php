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

defined('MOODLE_INTERNAL') || die();

/**
 * Helper for loading and decorating view records for display on view_items.php.
 *
 * Mirrors category_helper patterns so views can be integrated into the same
 * card grid and flat-filter AMD module as items.
 */
class view_helper {

    /**
     * Find local files in the same cleaned HTML we display. A draft can contain
     * files removed from the text and unselected Personal Information files.
     *
     * @param string $html Stored editor text.
     * @param string $filearea Collection description or Collection/Page block content.
     * @return array The body and its file references grouped by file path.
     */
    private static function editor_files(string $html, string $filearea): array {
        $doc = new \DOMDocument();
        $doc->loadHTML('<!doctype html><html><head><meta charset="utf-8"></head><body>' .
            clean_text($html, FORMAT_HTML) . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $files = [];
        $attributes = ['img' => 'src'];
        if ($filearea === 'view_content' || $filearea === 'item_content_text') {
            // Older text blocks also support file links and embedded media.
            $attributes += ['a' => 'href', 'audio' => 'src', 'video' => 'src', 'source' => 'src', 'track' => 'src'];
        }
        foreach ($attributes as $tag => $attribute) {
            foreach ($doc->getElementsByTagName($tag) as $element) {
                $src = $element->getAttribute($attribute);
                if (str_starts_with($src, '@@PLUGINFILE@@/')) {
                    $path = substr(parse_url($src, PHP_URL_PATH), strlen('@@PLUGINFILE@@'));
                    $files[rawurldecode($path)][] = [$element, $attribute];
                }
            }
        }
        return [$doc->getElementsByTagName('body')->item(0), $files];
    }

    /** Only Text blocks are subject to the image policy. Personal Information uses the same draft. */
    private static function text_file_paths(array $blocks): array {
        $paths = [];
        foreach ($blocks as $block) {
            if (($block->type ?? '') === 'text' && str_contains($block->text ?? '', '@@PLUGINFILE@@/')) {
                [, $files] = self::editor_files($block->text, 'view_content');
                $paths += array_fill_keys(array_keys($files), true);
            }
        }
        return $paths;
    }

    /** Check the submitted Collection Text blocks before saving files, updating blocks or notifying readers. */
    public static function valid_text_block_files(int $viewid, int $draftid, string $blocks): bool {
        global $DB, $USER;

        $blocks = json_decode(file_rewrite_urls_to_pluginfile($blocks, $draftid));
        if (!is_array($blocks) && !is_object($blocks)) {
            throw new \invalid_parameter_exception('Invalid Collection blocks');
        }
        $paths = self::text_file_paths((array)$blocks);
        if (!$paths) {
            return true;
        }
        $contextid = \context_user::instance($USER->id)->id;
        $fs = get_file_storage();
        foreach ($fs->get_area_files($contextid, 'user', 'draft', $draftid, 'id', false) as $file) {
            $path = $file->get_filepath() . $file->get_filename();
            if (!isset($paths[$path]) || block_exaport_is_valid_text_block_image($file)) {
                continue;
            }
            // Legacy links and media must already belong to a Text block at the same path with unchanged contents.
            $original = $fs->get_file($contextid, 'block_exaport', 'view_content', $viewid,
                $file->get_filepath(), $file->get_filename());
            if (!$original || block_exaport_text_block_file_key($original) !== block_exaport_text_block_file_key($file)) {
                return false;
            }
            $oldpaths ??= self::text_file_paths($DB->get_records('block_exaportviewblock',
                ['viewid' => $viewid, 'type' => 'text'], '', 'id, type, text'));
            if (!isset($oldpaths[$path])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Format the description for the editor, lists, Collection reader and both PDF outputs.
     *
     * @param \stdClass $view Collection record.
     * @param string $access The reader's current grant, defaulting to internal Moodle access.
     * @return string Formatted description.
     */
    public static function format_description(\stdClass $view, string $access = ''): string {
        return self::format_editor_text($view, $access, $view->description ?? '', 'view');
    }

    /** Rewrite only local references, using the Collection reader's current grant. */
    public static function format_editor_text(\stdClass $view, string $access, string $html, string $filearea): string {
        if (str_contains($html, '@@PLUGINFILE@@/')) {
            $context = \context_user::instance($view->userid);
            $access = $access ?: 'id/' . $view->userid . '-' . $view->id;
            $html = self::rewrite_editor_files($html, $context, $filearea, $access,
                str_starts_with($access, 'category/') ? $view->id : 0);
        }
        return format_text($html, FORMAT_HTML);
    }

    /** Rewrite only local file references. Never append a sharing grant to an external URL or arbitrary attribute. */
    public static function rewrite_editor_files(string $html, \context_user $context, string $filearea,
            string $access, int $viewid = 0): string {
        [$body, $files] = self::editor_files($html, $filearea);
        foreach ($files as $path => $elements) {
            foreach ($elements as [$element, $attribute]) {
                $url = \moodle_url::make_pluginfile_url($context->id, 'block_exaport', $filearea, null,
                    '/' . $access . '/', substr($path, 1));
                if ($viewid) {
                    $url->param('viewid', $viewid);
                }
                if ($attribute === 'href' && $filearea === 'item_content_text') {
                    // Preserve download links and document anchors without copying access parameters.
                    $source = $element->getAttribute($attribute);
                    $url->set_anchor(parse_url($source, PHP_URL_FRAGMENT));
                    if (parse_url($source, PHP_URL_QUERY) === 'forcedownload=1') {
                        $url->param('forcedownload', 1);
                    }
                }
                $element->setAttribute($attribute, $url->out(false));
            }
        }
        $html = '';
        foreach ($body->childNodes as $child) {
            $html .= $body->ownerDocument->saveHTML($child);
        }
        return $html;
    }

    /**
     * Resolve an editor file using the same live sharing check as the Collection reader.
     *
     * @param \context $context Context in the pluginfile URL.
     * @param string $filearea Collection description or block content.
     * @param array $args Collection access path followed by the file path.
     * @return \stored_file|false
     */
    public static function editor_file(\context $context, string $filearea, array $args): \stored_file|false {
        global $DB;

        if ($context->contextlevel !== CONTEXT_USER || !$args || !in_array($filearea, ['view', 'view_content'], true)) {
            return false;
        }
        // Category links use category/hash/token plus viewid. All other grants have two segments.
        $access = implode('/', array_splice($args, 0, $args[0] === 'category' ? 3 : 2));
        $view = block_exaport_get_view_from_access($access);
        if (!$view || (int)$view->userid !== (int)$context->instanceid || !$args) {
            return false;
        }
        $filename = array_pop($args);
        $filepath = '/' . ($args ? implode('/', $args) . '/' : '');
        $file = get_file_storage()->get_file($context->id, 'block_exaport', $filearea, $view->id, $filepath, $filename);
        if (!$file || $file->is_directory() || $file->is_external_file()) {
            return false;
        }
        $texts = [$view->description ?? ''];
        if ($filearea === 'view_content') {
            // Only blocks in the current layout are visible to readers.
            try {
                $columns = view_layout::columns((int)$view->layout);
            } catch (\invalid_parameter_exception $e) {
                $columns = 2; // Same fallback as shared_view.php for older Collections.
            }
            $texts = $DB->get_fieldset_select('block_exaportviewblock', 'text',
                'viewid = ? AND type IN (?, ?) AND positionx BETWEEN 1 AND ?',
                [$view->id, 'text', 'personal_information', $columns]);
        }
        $path = $file->get_filepath() . $file->get_filename();
        foreach ($texts as $html) {
            if (!str_contains($html ?? '', '@@PLUGINFILE@@/')) {
                continue;
            }
            [, $files] = self::editor_files($html, $filearea);
            foreach ($files[$path] ?? [] as [$element]) {
                if ($element->tagName !== 'img' || $file->is_valid_image()) {
                    return $file;
                }
            }
        }
        return false;
    }

    /** Remove both editor file areas when the owner deletes a Collection. */
    public static function delete_editor_files(int $userid, int $viewid): void {
        $contextid = \context_user::instance($userid)->id;
        $fs = get_file_storage();
        $fs->delete_area_files($contextid, 'block_exaport', 'view', $viewid);
        $fs->delete_area_files($contextid, 'block_exaport', 'view_content', $viewid);
    }

    /**
     * Return the view ids that are reachable by $userid via category-based sharing.
     *
     * A view is reachable if it is assigned (via block_exaportviewcate) to any category
     * that is shared to the requesting user — either directly, via subcategory inheritance,
     * or via a cohort-shared category.  Subcategory inheritance is fully recursive (using
     * block_exaport_get_owned_category_tree_ids() which already handles cycles).
     *
     * Fail-closed: returns an empty array when the shared set is empty so no extra access
     * is granted.
     *
     * @param int $userid The user requesting access (not the category/view owner).
     * @return int[] View ids (may be empty).
     */
    public static function get_category_shared_view_ids(int $userid): array {
        global $DB;

        // 1. Collect all category ids shared directly to this user (per-user + cohort shares).
        $sharedcategoryids = [];

        // Per-user shared categories (also includes shareall-enabled categories).
        $sharedtree = \block_exaport\get_categories_shared_to_user($userid);
        foreach ($sharedtree as $ownerdata) {
            foreach ($ownerdata->categories as $cat) {
                // Expand to the full subtree owned by the same user to get full recursion.
                $treeids = block_exaport_get_owned_category_tree_ids($cat->id, $cat->userid);
                foreach ($treeids as $id) {
                    $sharedcategoryids[$id] = $id;
                }
            }
        }

        if (empty($sharedcategoryids)) {
            return [];
        }

        $catids = array_values($sharedcategoryids);
        [$insql, $inparams] = $DB->get_in_or_equal($catids, SQL_PARAMS_QM);

        // Join view to ensure only views owned by the category owner are returned
        // (a view belonging to user B in user A's shared category must not become visible via A's share).
        $rows = $DB->get_records_sql(
            "SELECT DISTINCT vc.viewid
               FROM {block_exaportviewcate} vc
               JOIN {block_exaportview} v ON v.id = vc.viewid
               JOIN {block_exaportcate} c ON c.id = vc.cateid
              WHERE vc.cateid $insql
                AND v.userid = c.userid",
            $inparams
        );

        return array_map('intval', array_keys($rows ?: []));
    }

    /**
     * Build a safe ORDER BY clause for the views query (table alias v).
     *
     * @param string $sortkey  Sort column key (e.g. 'name', 'date').
     * @param string $sortdir  Sort direction, 'asc' or 'desc'.
     * @return string SQL ORDER BY fragment including the leading " ORDER BY ".
     */
    private static function view_sort_sql(string $sortkey, string $sortdir): string {
        $dir = (strtolower($sortdir) === 'desc') ? 'DESC' : 'ASC';

        if ($sortkey === 'name') {
            $column = 'v.name';
        } else {
            // 'date' and any unknown key → timemodified.
            $column = 'v.timemodified';
        }

        return ' ORDER BY ' . $column . ' ' . $dir;
    }

    /**
     * Load all views for a user in flat mode and attach flatcategories.
     *
     * Mirrors category_helper::load_flat_items().
     *
     * @param int    $userid     The user whose views to load.
     * @param array  $categories All categories keyed by id (for path name resolution).
     * @param string $sortkey    Sort column key (e.g. 'name', 'date').
     * @param string $sortdir    Sort direction, 'asc' or 'desc'.
     * @param array|null $allowedcategoryids Optional list of allowed category ids for filtering.
     * @return array View records keyed by id, each with ->flatcategories and ->entrytype.
     */
    public static function load_flat_views(int $userid, array $categories, string $sortkey, string $sortdir,
                                           ?array $allowedcategoryids = null): array {
        global $DB;

        $views = $DB->get_records_sql(
            "SELECT v.* FROM {block_exaportview} v WHERE v.userid = ? " . self::view_sort_sql($sortkey, $sortdir),
            [$userid]
        );

        if (!$views) {
            return [];
        }

        self::attach_categories($views, $categories);
        if ($allowedcategoryids !== null) {
            $allowedcategoryids = array_map('intval', $allowedcategoryids);
            foreach ($views as $id => $view) {
                $matchingcategories = array_filter($view->flatcategories, function($category) use ($allowedcategoryids) {
                    return in_array((int)$category->id, $allowedcategoryids);
                });
                if (!$matchingcategories) {
                    unset($views[$id]);
                    continue;
                }
                $view->flatcategories = array_values($matchingcategories);
            }
        }
        self::attach_share_info($views);

        return $views;
    }

    /**
     * Load views for a specific category (folder mode).
     *
     * Returns only views that are assigned to the given category via block_exaportviewcate,
     * or all uncategorised views when $categoryid is 0 (root).
     *
     * @param int    $userid     The user whose views to load.
     * @param int    $categoryid The active category id (0 = root = uncategorised views only).
     * @param array  $categories All categories keyed by id (for path name resolution).
     * @param string $sortkey    Sort column key (e.g. 'name', 'date').
     * @param string $sortdir    Sort direction, 'asc' or 'desc'.
     * @return array View records with ->flatcategories and ->entrytype.
     */
    public static function load_owner_category_views(int $userid, int $categoryid, array $categories, string $sortkey, string $sortdir): array {
        global $DB;

        $ordersql = self::view_sort_sql($sortkey, $sortdir);

        if ($categoryid > 0) {
            // Views explicitly assigned to this category.
            $views = $DB->get_records_sql(
                "SELECT v.*
                   FROM {block_exaportview} v
                   JOIN {block_exaportviewcate} vc ON vc.viewid = v.id AND vc.cateid = ?
                  WHERE v.userid = ? " . $ordersql,
                [$categoryid, $userid]
            );
        } else {
            // Root/uncategorised: views that have no category assignment at all.
            $views = $DB->get_records_sql(
                "SELECT v.*
                   FROM {block_exaportview} v
                  WHERE v.userid = ?
                    AND NOT EXISTS (
                        SELECT 1 FROM {block_exaportviewcate} vc WHERE vc.viewid = v.id
                    ) " . $ordersql,
                [$userid]
            );
        }

        if (!$views) {
            return [];
        }

        self::attach_categories($views, $categories);
        self::attach_share_info($views);

        return $views;
    }

    /**
     * Attach flatcategories (array of category objects) to each view.
     *
     * Uses the same shape as items so the existing badge/filter code works unchanged.
     *
     * @param array $views      Associative array of view objects keyed by id (modified in place).
     * @param array $categories All categories keyed by id.
     */
    private static function attach_categories(array &$views, array $categories): void {
        global $DB;

        if (!$views) {
            return;
        }

        $viewids = array_keys($views);
        [$insql, $inparams] = $DB->get_in_or_equal($viewids, SQL_PARAMS_QM);

        $viewcaterows = $DB->get_records_sql(
            "SELECT vc.id AS vcid, vc.viewid, c.id, c.name, c.pid
               FROM {block_exaportviewcate} vc
               JOIN {block_exaportcate} c ON c.id = vc.cateid
              WHERE vc.viewid $insql
              ORDER BY c.name ASC",
            $inparams
        );

        $catesbyview = [];
        foreach ($viewcaterows as $row) {
            $row->name = category_helper::full_path_name($row->id, $categories);
            if (!isset($catesbyview[$row->viewid])) {
                $catesbyview[$row->viewid] = [];
            }
            $catesbyview[$row->viewid][] = $row;
        }

        foreach ($views as $viewid => $view) {
            $view->flatcategories = $catesbyview[$viewid] ?? [];
            $view->entrytype = 'view';
        }
    }

    /**
     * Attach share info to each view as a \block_exaport\share_info object.
     *
     * Decorates each view with:
     *   ->shareinfo  \block_exaport\share_info object with resolved sharing detail.
     *
     * @param array $views Associative array of view objects keyed by id (modified in place).
     */
    private static function attach_share_info(array &$views): void {
        $resolved = \block_exaport\share_info::resolve_many('view', $views);
        foreach ($views as $view) {
            $view->shareinfo = $resolved[(int)$view->id];
        }
    }
}
