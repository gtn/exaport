<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport;

defined('MOODLE_INTERNAL') || die();

/**
 * The editable Category template for site-wide distribution.
 *
 * @package block_exaport
 * @copyright 2026 GTN - Global Training Network GmbH <office@gtn-solutions.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class site_category_template {
    private const CONFIG = 'site_category_template';
    private const NAME_COMPARE_BATCH_SIZE = 200;

    /** @var int The ID to assign to the next new node. */
    private int $nextid = 1;

    /** @var array<int, array{id: int, name: string, pid: int}> Nodes keyed by ID. */
    private array $nodes = [];

    /** Load the saved site template. */
    public function __construct() {
        global $DB;

        // Read the latest value after taking the edit lock, even if this request already cached plugin settings.
        $json = $DB->get_field('config_plugins', 'value', ['plugin' => 'block_exaport', 'name' => self::CONFIG]);
        if ($json === false || $json === '') {
            return;
        }

        try {
            $saved = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new \moodle_exception('invalid_template_json', 'block_exaport');
        }
        $nextid = $saved['nextid'] ?? null;
        $nodes = $saved['nodes'] ?? null;
        if (!is_int($nextid) || $nextid < 1 || !is_array($nodes) || !array_is_list($nodes)) {
            throw new \moodle_exception('invalid_template_json', 'block_exaport');
        }

        foreach ($nodes as $node) {
            $id = $node['id'] ?? null;
            $pid = $node['pid'] ?? null;
            $name = $node['name'] ?? null;
            if (!is_int($id) || $id < 1 || $id >= $nextid || isset($this->nodes[$id]) || !is_int($pid) || $pid < 0
                    || !is_string($name)) {
                throw new \moodle_exception('invalid_template_json', 'block_exaport');
            }
            $this->nodes[$id] = ['id' => $id, 'name' => self::validate_name($name), 'pid' => $pid];
        }
        if (count($this->subtree_ids(0)) !== count($this->nodes) + 1) {
            throw new \moodle_exception('invalid_template_json', 'block_exaport');
        }
        $this->nextid = $nextid;
    }

    /** Return the template as the tree used by the distributor and editor. */
    public function get_tree(): array {
        return self::build_tree($this->children_by_parent(), 0);
    }

    /**
     * Require distinct names within each sibling group before preview or distribution.
     *
     * @param array $tree The saved or queued template.
     */
    public static function validate_tree_names(array $tree): void {
        $batches = array_chunk(array_column($tree, 'name'), self::NAME_COMPARE_BATCH_SIZE);
        foreach ($batches as $index => $batch) {
            self::check_names($batch);
            // Compare across batches too, without building an unbounded SQL statement.
            for ($previous = 0; $previous < $index; $previous++) {
                self::check_names(array_merge($batches[$previous], $batch));
            }
        }
        foreach ($tree as $node) {
            if (!empty($node['children'])) {
                self::validate_tree_names($node['children']);
            }
        }
    }

    /** Replace the working template with a private copy of a starter template. */
    public function load_starter(string $name): void {
        foreach (category_template::get_starter_templates() as $starter) {
            if (($starter['name'] ?? null) === $name) {
                $replacement = clone $this;
                $replacement->nodes = [];
                $replacement->add_starter_node($starter['tree'] ?? null, 0);
                $this->nodes = $replacement->nodes;
                $this->nextid = $replacement->nextid;
                return;
            }
        }
        throw new \moodle_exception('site_category_template_starter_missing', 'block_exaport');
    }

    /** Add a Category as a root or a child of an existing node. */
    public function add(string $name, int $parentid): void {
        if ($parentid !== 0) {
            $this->require_node($parentid);
        }
        $name = self::validate_name($name);
        $this->check_sibling_name($name, $parentid);

        $id = $this->nextid++;
        $this->nodes[$id] = ['id' => $id, 'name' => $name, 'pid' => $parentid];
    }

    /** Rename a Category while retaining its position and identity. */
    public function rename(int $id, string $name): void {
        $node = $this->require_node($id);
        $name = self::validate_name($name);
        $this->check_sibling_name($name, $node['pid'], $id);
        $this->nodes[$id]['name'] = $name;
    }

    /** Move a Category and its children to a different parent or to the root. */
    public function move(int $id, int $parentid): void {
        $node = $this->require_node($id);
        for ($ancestor = $parentid; $ancestor !== 0; $ancestor = $this->require_node($ancestor)['pid']) {
            if ($ancestor === $id) {
                throw new \moodle_exception('site_category_template_invalid_move', 'block_exaport');
            }
        }
        $this->check_sibling_name($node['name'], $parentid, $id);
        $this->nodes[$id]['pid'] = $parentid;
    }

    /** Remove a Category and its descendants. */
    public function remove(int $id): void {
        $this->require_node($id);
        foreach ($this->subtree_ids($id) as $nodeid) {
            unset($this->nodes[$nodeid]);
        }
    }

    /** Save the working template while the caller holds the template lock. */
    public function save(): void {
        set_config(self::CONFIG, json_encode([
            'nextid' => $this->nextid,
            'nodes' => array_values($this->nodes),
        ], JSON_THROW_ON_ERROR), 'block_exaport');
    }

    /** Append a starter node using just its name and children. */
    private function add_starter_node(mixed $node, int $parentid): void {
        $name = $node['name'] ?? null;
        $children = $node['children'] ?? [];
        if (!is_string($name) || !is_array($children)) {
            throw new \moodle_exception('invalid_template_json', 'block_exaport');
        }
        $id = $this->nextid;
        // Validate the decoded name just like a name submitted through the editor.
        $this->add(clean_param($name, PARAM_TEXT), $parentid);
        foreach ($children as $child) {
            $this->add_starter_node($child, $id);
        }
    }

    /** Group nodes by parent in their saved order. */
    private function children_by_parent(): array {
        $children = [];
        foreach ($this->nodes as $node) {
            $children[$node['pid']][] = $node;
        }
        return $children;
    }

    /** Convert the grouped nodes into a nested list. */
    private static function build_tree(array $children, int $parentid): array {
        $tree = [];
        foreach ($children[$parentid] ?? [] as $node) {
            $tree[] = [
                'id' => $node['id'],
                'name' => $node['name'],
                'children' => self::build_tree($children, $node['id']),
            ];
        }
        return $tree;
    }

    /** Return the root ID followed by its descendants. */
    private function subtree_ids(int $id): array {
        $children = $this->children_by_parent();
        $ids = [$id];
        for ($index = 0; $index < count($ids); $index++) {
            foreach ($children[$ids[$index]] ?? [] as $child) {
                $ids[] = $child['id'];
            }
        }
        return $ids;
    }

    /** Load a positive node ID from the current site template. */
    private function require_node(int $id): array {
        if (!isset($this->nodes[$id])) {
            throw new \moodle_exception('invalidcategoryid', 'error');
        }
        return $this->nodes[$id];
    }

    /** Check whether a sibling already uses this name. */
    private function check_sibling_name(string $name, int $parentid, int $exceptid = 0): void {
        $siblings = [];
        foreach ($this->nodes as $id => $node) {
            if ($id !== $exceptid && $node['pid'] === $parentid) {
                $siblings[] = $node['name'];
            }
        }
        foreach (array_chunk($siblings, self::NAME_COMPARE_BATCH_SIZE) as $batch) {
            self::check_names($batch, $name);
        }
    }

    /**
     * Check a sibling group for duplicate names, or check an edited name against that group.
     *
     * @param string[] $names Names in the group.
     * @param string|null $editedname Compare this name to the group when provided.
     */
    private static function check_names(array $names, ?string $editedname = null): void {
        global $DB;

        if (!$names || ($editedname === null && count($names) === 1)) {
            return;
        }

        // The empty SELECT gives the supplied names the same collation as the Category column.
        $namesql = 'SELECT name FROM {block_exaportcate} WHERE 1 = 0' .
            str_repeat(' UNION ALL SELECT ?' . $DB->sql_null_from_clause(), count($names));
        if ($editedname !== null) {
            $condition = 'WHERE candidates.name = ?';
            $names[] = $editedname;
            $error = 'site_category_template_duplicate_name';
        } else {
            $condition = 'GROUP BY candidates.name HAVING COUNT(*) > 1';
            $error = 'site_category_template_conflicting_names';
        }
        if ($DB->record_exists_sql("SELECT 1 FROM ($namesql) candidates $condition", $names)) {
            throw new \moodle_exception($error, 'block_exaport');
        }
    }

    /** Trim a Category name and enforce the stored name length. */
    private static function validate_name(string $name): string {
        $name = trim($name);
        if ($name === '') {
            throw new \moodle_exception('category_name_required', 'block_exaport');
        }
        if (\core_text::strlen($name) > 255) {
            throw new \moodle_exception('maximumchars', 'moodle', '', 255);
        }
        return $name;
    }
}
