<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Synchronise Exaport's guides with Moodle's native User tours tool.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class user_tours {
    /** One quick-check marker for the complete list; installed revisions belong to each tour. */
    private const SIGNATURE_CONFIG = 'usertourssignature';

    /** Installed guide revisions. Additive upgrades are handled in place where specified below. */
    private const TOURS = [
        'item-content' => ['file' => 'item_content.json', 'version' => 1],
        'shared-category-items' => ['file' => 'shared_category_items.json', 'version' => 6],
    ];

    /** Translated body shipped before the portfolio intro acquired its stock marker. */
    private const LEGACY_PORTFOLIO_INTRO_CONTENT = 'explaining,block_exaport';

    /** Keep obsolete identities recognisable so upgrades and uninstall remove their native completion data. */
    private const RETIRED_TOURS = ['upload-create', 'upload-content'];

    /**
     * Add new guides and update guides with an older installed revision.
     *
     * Called by the ad-hoc task after plugin installation or upgrade.
     * Never call the User tours API from an upgrade step: its schema may still be old.
     *
     * @throws \moodle_exception When the registration lock cannot be obtained.
     */
    public static function register(): void {
        global $DB;

        $signature = hash('sha256', json_encode([self::TOURS, self::RETIRED_TOURS]));
        if (get_config('block_exaport', self::SIGNATURE_CONFIG) === $signature || !self::is_available()) {
            return;
        }

        // Serialise registration across concurrent task executions.
        $factory = \core\lock\lock_config::get_lock_factory('block_exaport');
        $lock = $factory->get_lock('usertours', 10);
        if (!$lock) {
            // Let Moodle retain and retry the task when another attempt holds the lock.
            throw new \moodle_exception('locktimeout');
        }

        try {
            // Read directly: another task may have completed registration while we waited.
            $installed = $DB->get_field('config_plugins', 'value', [
                'plugin' => 'block_exaport', 'name' => self::SIGNATURE_CONFIG,
            ]);
            if ($installed === $signature) {
                return;
            }

            $transaction = $DB->start_delegated_transaction();
            try {
                $pending = self::TOURS;
                foreach (self::managed_tours() as $tour) {
                    $identity = $tour->get_config('block_exaport_tour');
                    $installedversion = (int)$tour->get_config('block_exaport_tour_version', 0);
                    if ($identity === 'shared-category-items' && in_array($installedversion, [3, 4, 5], true) &&
                            self::TOURS[$identity]['version'] === 6) {
                        self::upgrade_portfolio_intro($tour, self::TOURS[$identity]['file'], $installedversion);
                        $tour->set_config('block_exaport_tour_version', 6)->persist();
                        $installedversion = 6;
                    }
                    if (in_array($identity, self::RETIRED_TOURS, true) ||
                            $installedversion < self::TOURS[$identity]['version']) {
                        // Moodle removes this tour's steps and completion preferences with it.
                        $tour->remove();
                    } else {
                        unset($pending[$identity]);
                    }
                }
                foreach ($pending as $identity => $definition) {
                    $json = file_get_contents(__DIR__ . '/../../db/usertours/' . $definition['file']);
                    $tour = \tool_usertours\manager::import_tour_from_json($json);
                    $tour->set_config('block_exaport_tour', $identity);
                    $tour->set_config('block_exaport_tour_version', $definition['version']);
                    $tour->mark_major_change();
                }
                set_config(self::SIGNATURE_CONFIG, $signature, 'block_exaport');
                $transaction->allow_commit();
            } catch (\Throwable $exception) {
                // Finish rollback before the registration lock is released or a task runner retries.
                $transaction->rollback($exception);
            }
        } finally {
            $lock->release();
        }
    }

    /**
     * Update the shipped introduction without resetting the guide or its users.
     *
     * @param \tool_usertours\tour $tour Existing My Portfolio guide.
     * @param string $file Shipped guide definition containing the introduction as its first step.
     * @param int $installedversion Current guide revision.
     */
    private static function upgrade_portfolio_intro(\tool_usertours\tour $tour, string $file, int $installedversion): void {
        $definition = json_decode(file_get_contents(__DIR__ . '/../../db/usertours/' . $file), false, 512, JSON_THROW_ON_ERROR);
        $intro = $definition->steps[0];

        if ($installedversion === 5) {
            foreach ($tour->get_steps() as $step) {
                if ($step->get_title() === $intro->title && $step->get_content() === self::LEGACY_PORTFOLIO_INTRO_CONTENT &&
                        (int)$step->get_targettype() === \tool_usertours\target::TARGET_SELECTOR &&
                        $step->get_targetvalue() === $intro->targetvalue && $step->get_contentformat() === (int)FORMAT_HTML) {
                    $step->set_content($intro->content, $intro->contentformat)->persist();
                    break;
                }
            }
            return;
        }

        if ($installedversion === 4) {
            foreach ($tour->get_steps() as $step) {
                if ($step->get_title() === 'myportfolio,block_exaport' &&
                        $step->get_content() === self::LEGACY_PORTFOLIO_INTRO_CONTENT &&
                        (int)$step->get_targettype() === \tool_usertours\target::TARGET_UNATTACHED) {
                    $config = json_decode($intro->configdata, true, 512, JSON_THROW_ON_ERROR);
                    $step->set_title($intro->title)
                        ->set_content($intro->content, $intro->contentformat)
                        ->set_targettype($intro->targettype)
                        ->set_targetvalue($intro->targetvalue)
                        ->set_config('placement', $config['placement'])
                        ->persist();
                    return;
                }
            }
        }

        $intro->id = null;
        $intro->tourid = $tour->get_id();
        $step = \tool_usertours\step::load_from_record($intro, true)->persist(true);

        // Moodle appends new steps. Move the introduction before the existing sequence.
        $step->set_sortorder(-1)->persist();
        $tour->reset_step_sortorder();
    }

    /** Remove only Exaport's registered guides when the plugin is uninstalled. */
    public static function uninstall(): void {
        if (self::is_available()) {
            foreach (self::managed_tours() as $tour) {
                $tour->remove();
            }
        }
        unset_config(self::SIGNATURE_CONFIG, 'block_exaport');
    }

    /** The native tool can be absent or not yet installed during initial site setup. */
    private static function is_available(): bool {
        global $CFG, $DB;

        return is_readable($CFG->dirroot . '/' . $CFG->admin . '/tool/usertours/version.php') &&
            class_exists(\tool_usertours\manager::class) &&
            $DB->get_manager()->table_exists('tool_usertours_tours') &&
            $DB->get_manager()->table_exists('tool_usertours_steps');
    }

    /**
     * Find our own guides without relying on editable names or database-specific JSON queries.
     *
     * @return \tool_usertours\tour[] Guides bearing a known Exaport identity.
     */
    private static function managed_tours(): array {
        global $DB;

        $managed = [];
        foreach ($DB->get_records('tool_usertours_tours', null, 'id') as $record) {
            $config = json_decode($record->configdata);
            $identity = $config->block_exaport_tour ?? null;
            if (is_string($identity) &&
                    (isset(self::TOURS[$identity]) || in_array($identity, self::RETIRED_TOURS, true))) {
                $managed[(int)$record->id] = \tool_usertours\tour::load_from_record($record);
            }
        }
        return $managed;
    }
}
