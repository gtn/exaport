<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport\form;

use block_exaport\local\item_content_edit;
use block_exaport\local\item_editor;
use context;
use context_system;
use core_form\dynamic_form;
use core_text;
use moodle_exception;
use moodle_url;
use stored_file;

defined('MOODLE_INTERNAL') || die();
require_once(__DIR__ . '/../../lib/item_content_helpers.php');

/**
 * Collect one draft file before opening the New Page editor.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class create_page_from_file extends dynamic_form {

    /** Define the upload field and retain the New Page navigation context. */
    protected function definition(): void {
        $mform = $this->_form;
        foreach (['courseid' => PARAM_INT, 'categoryid' => PARAM_INT, 'cattype' => PARAM_ALPHA] as $name => $type) {
            $mform->addElement('hidden', $name);
            $mform->setType($name, $type);
        }

        $options = ['maxfiles' => 1] + block_exaport_item_content_file_options();
        $mform->addElement('filemanager', 'file', get_string('file'), null, $options);
        $mform->addRule('file', get_string('required'), 'required', null, 'client');
    }

    /** Validate the owned draft before opening the editor. */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        try {
            self::get_uploaded_file((int)($data['file'] ?? 0));
        } catch (moodle_exception $exception) {
            $errors['file'] = $exception->getMessage();
        }
        return $errors;
    }

    /** Match the regular Page file-content form's context. */
    protected function get_context_for_dynamic_submission(): context {
        return context_system::instance();
    }

    /** Check whether this user can use the shortcut in this course. */
    protected function check_access_for_dynamic_submission(): void {
        self::require_upload_access($this->optional_param('courseid', 0, PARAM_INT));
    }

    /** Keep the standard New Page URL and category defaults. */
    protected function get_page_url_for_dynamic_submission(): moodle_url {
        $params = [
            'action' => 'add',
            'type' => 'mixed',
            'courseid' => $this->optional_param('courseid', 0, PARAM_INT),
            'categoryid' => $this->optional_param('categoryid', 0, PARAM_INT),
        ];
        if ($this->optional_param('cattype', '', PARAM_ALPHA) === 'shared') {
            $params['cattype'] = 'shared';
        }
        return new moodle_url('/blocks/exaport/item.php', $params);
    }

    /** Carry the context arguments through the form submission. */
    public function set_data_for_dynamic_submission(): void {
        $this->set_data($this->get_page_url_for_dynamic_submission()->params());
    }

    /** Hand the draft to the Page editor. */
    public function process_dynamic_submission(): array {
        require_sesskey();
        $url = $this->get_page_url_for_dynamic_submission();
        $url->param('uploaddraftid', (int)$this->get_data()->file);
        return ['url' => $url->out(false)];
    }

    /**
     * Prepare the title and pending block for a Page that has yet to be saved.
     *
     * @param int $courseid The course of the new Page.
     * @param int $draftid The user's Moodle file draft.
     * @return array Editor defaults.
     */
    public static function get_editor_data(int $courseid, int $draftid): array {
        self::require_upload_access($courseid);
        $file = self::get_uploaded_file($draftid);
        $filename = clean_param($file->get_filename(), PARAM_TEXT);
        $title = trim(pathinfo($filename, PATHINFO_FILENAME));

        return [
            'name' => core_text::substr($title === '' ? $filename : $title, 0, 255),
            'block' => item_content_edit::normalise([
                'type' => 'file',
                'title' => core_text::substr($filename, 0, 255),
                'files_filemanager' => $draftid,
            ], null, null, validate: false),
        ];
    }

    /** Apply the same access checks when opening the dialog and following its link. */
    private static function require_upload_access(int $courseid): void {
        if (!get_config('block_exaport', 'allow_page_creation_from_file')) {
            throw new moodle_exception('nopermissions', 'error', '', get_string('upload_a_file', 'block_exaport'));
        }
        item_editor::context(0, $courseid);
    }

    /** Read one owned draft file and apply the regular Page file policy. */
    private static function get_uploaded_file(int $draftid): stored_file {
        $files = item_content_edit::draft_files($draftid);
        if (count($files) !== 1) {
            throw new moodle_exception('upload_one_file_required', 'block_exaport');
        }
        block_exaport_check_item_content_file_submission(null, null, $draftid);
        return reset($files);
    }
}
