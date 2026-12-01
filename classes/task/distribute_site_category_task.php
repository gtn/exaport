<?php
// This file is part of Moodle - http://moodle.org/

namespace block_exaport\task;

use block_exaport\category_distributor;
use core\task\adhoc_task;

defined('MOODLE_INTERNAL') || die();

/** Distribute a confirmed site-wide Category template in the background. */
final class distribute_site_category_task extends adhoc_task {
    /** Return the name shown in Moodle's task lists. */
    public function get_name(): string {
        return get_string('site_category_distribution_settings', 'block_exaport');
    }

    /** Create the Category trees and report the outcome in Moodle's task log. */
    public function execute(): void {
        require_capability('moodle/site:config', \context_system::instance());
        $data = json_decode($this->get_custom_data_as_string(), true, 512, JSON_THROW_ON_ERROR);
        $result = category_distributor::distribute_site_category($data['tree']);

        if ($result === null) {
            throw new \moodle_exception('locktimeout', 'moodle');
        }
        if ($result['failed']) {
            // Moodle retries failures. The distributor skips root trees completed by earlier attempts.
            throw new \moodle_exception('site_category_distribution_result', 'block_exaport', '', (object)$result);
        }
        mtrace(get_string('site_category_distribution_result', 'block_exaport', (object)$result));
    }
}
