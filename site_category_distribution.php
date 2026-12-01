<?php
// This file is part of Moodle - http://moodle.org/

use block_exaport\category_distributor;
use block_exaport\category_template;
use block_exaport\output\category_template_editor;
use block_exaport\site_category_template;
use block_exaport\task\distribute_site_category_task;
use core\notification;
use core\task\manager;

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('block_exaport_site_category_distribution');

$url = new moodle_url('/blocks/exaport/site_category_distribution.php');
$title = get_string('site_category_distribution', 'block_exaport');
$action = data_submitted() ? optional_param('action', '', PARAM_ALPHAEXT) : '';
if ($action !== '') {
    require_sesskey();
}

if ($action === 'confirm_distribution') {
    $confirmation = required_param('confirmation', PARAM_ALPHANUM);
    $pending = $SESSION->exaportsitecategorydistribution ?? null;
    if (empty($pending->tree) || $pending->confirmation !== $confirmation) {
        redirect($url, get_string('site_category_distribution_preview_again', 'block_exaport'), null, notification::WARNING);
    }
    $task = new distribute_site_category_task();
    $task->set_userid($USER->id);
    $task->set_custom_data(['tree' => $pending->tree]);
    if (!manager::queue_adhoc_task($task)) {
        redirect($url, get_string('site_category_distribution_queue_failed', 'block_exaport'), null, notification::ERROR);
    }
    unset($SESSION->exaportsitecategorydistribution);

    $logurl = new moodle_url('/' . $CFG->admin . '/tasklogs.php', ['filter' => distribute_site_category_task::class]);
    $loglink = html_writer::link($logurl, get_string('tasklogs', 'admin'));
    redirect($url, get_string('site_category_distribution_queued', 'block_exaport', $loglink), null, notification::SUCCESS);
}

if ($action !== '' && $action !== 'preview_distribution') {
    // Keep edits from different administrator sessions from overwriting each other.
    $lock = \core\lock\lock_config::get_lock_factory('block_exaport')->get_lock('sitecategorytemplate', 5);
    if (!$lock) {
        redirect($url, get_string('locktimeout'), null, notification::WARNING);
    }

    try {
        $template = new site_category_template();
        switch ($action) {
            case 'load_template':
                $template->load_starter(required_param('template_name', PARAM_TEXT));
                break;
            case 'add_category':
                $template->add(required_param('name', PARAM_TEXT), required_param('pid', PARAM_INT));
                break;
            case 'rename_category':
                $template->rename(required_param('id', PARAM_INT), required_param('name', PARAM_TEXT));
                break;
            case 'move_category':
                $template->move(required_param('id', PARAM_INT), required_param('newpid', PARAM_INT));
                break;
            case 'remove_category':
                $template->remove(required_param('id', PARAM_INT));
                break;
            default:
                throw new moodle_exception('invalidrequest', 'error');
        }
        $template->save();
    } catch (moodle_exception $exception) {
        $error = $exception->getMessage();
    } finally {
        $lock->release();
    }
    if (isset($error)) {
        redirect($url, s($error), null, notification::ERROR);
    }
    unset($SESSION->exaportsitecategorydistribution);
    redirect($url, get_string('changessaved'));
}

$tree = (new site_category_template())->get_tree();
$preview = null;
if ($action === 'preview_distribution') {
    // A confirmation applies only to the tree from the latest preview in this session.
    unset($SESSION->exaportsitecategorydistribution);
    if (!$tree) {
        redirect($url, get_string('no_template_to_distribute', 'block_exaport'), null, notification::WARNING);
    }
    try {
        $preview = category_distributor::preview_site_category($tree);
    } catch (moodle_exception $exception) {
        redirect($url, s($exception->getMessage()), null, notification::ERROR);
    }
    if ($preview['tocreate'] > 0) {
        $confirmation = random_string();
        $SESSION->exaportsitecategorydistribution = (object)['confirmation' => $confirmation, 'tree' => $tree];
    }
} else {
    category_template_editor::initialise($url);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($title);
echo html_writer::tag('p', get_string('site_category_distribution_intro', 'block_exaport'));
echo html_writer::start_div('exaport-distribution');

if ($preview !== null) {
    echo $OUTPUT->heading(get_string('preview'), 3);
    echo category_template_editor::render_preview($tree);
    $summary = get_string('site_category_distribution_preview', 'block_exaport', (object)$preview);
    if ($preview['tocreate'] > 0) {
        $confirmurl = new moodle_url($url, ['action' => 'confirm_distribution', 'confirmation' => $confirmation]);
        $button = new single_button($confirmurl, get_string('site_category_distribution_confirm', 'block_exaport'), 'post');
        echo $OUTPUT->confirm($summary, $button, $url);
    } else {
        echo $OUTPUT->notification($summary, notification::INFO, false);
        echo $OUTPUT->continue_button($url);
    }
} else {
    echo category_template_editor::render(
        category_template::get_starter_templates(),
        $tree,
        $url,
        get_string('site_category_distribution_current_template', 'block_exaport'),
        false
    );
    echo $OUTPUT->heading(get_string('distribute_categories', 'block_exaport'), 3, 'mt-4 mb-3');
    $previewurl = new moodle_url($url, ['action' => 'preview_distribution']);
    $button = new single_button($previewurl, get_string('site_category_distribution_preview_button', 'block_exaport'), 'post');
    $button->disabled = !$tree;
    echo $OUTPUT->render($button);
}

echo html_writer::end_div();
echo $OUTPUT->footer();
