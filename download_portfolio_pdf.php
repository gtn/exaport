<?php
// This file is part of Moodle - http://moodle.org/.
// Licensed under the GNU GPL v3 or later.

/**
 * Download a combined PDF of the authorized Portfolio selection.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/inc.php');

use block_exaport\local\portfolio_pdf_export;

$PAGE->set_url('/blocks/exaport/download_portfolio_pdf.php');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    throw new moodle_exception('invalidrequest', 'error');
}
require_sesskey();

$readpageids = static function (): array {
    try {
        $pageids = json_decode(required_param('pageids', PARAM_RAW), depth: 2, flags: JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        throw new invalid_parameter_exception('Invalid Page selection');
    }
    if (!is_array($pageids)) {
        throw new invalid_parameter_exception('Invalid Page selection');
    }
    foreach ($pageids as $pageid) {
        if (!is_int($pageid) || $pageid < 1) {
            throw new invalid_parameter_exception('Invalid Page selection');
        }
    }
    return $pageids;
};

$preview = portfolio_pdf_export::resolve_files(
    required_param('courseid', PARAM_INT),
    required_param('type', PARAM_ALPHA),
    required_param('userid', PARAM_INT),
    required_param('categoryid', PARAM_INT),
    required_param('layout', PARAM_ALPHA),
    required_param('showotherusers', PARAM_BOOL),
    $readpageids,
);
$path = portfolio_pdf_export::merge_files($preview['files'], required_param('fingerprint', PARAM_RAW));
send_temp_file($path, 'portfolio.pdf');
