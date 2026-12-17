<?php
// This file is part of Moodle - https://moodle.org/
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

namespace block_exaport\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Owner settings applied to the Collection PDF preview and download.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class collection_pdf_settings extends \moodleform {
    private const PAGE_SIZES = [
        'A0', 'A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'B0', 'B1', 'B2', 'B3', 'B4', 'B5', 'B6', 'letter', 'legal',
    ];
    private const FONTS = [
        'freesans' => 'FreeSans',
        'freeserif' => 'FreeSerif',
        'freemono' => 'FreeMono',
        'helvetica' => 'Helvetica',
        'times' => 'Times',
        'courier' => 'Courier',
    ];
    private const MIN_FONT_SIZE = 8;
    private const MAX_FONT_SIZE = 20;
    private const DEFAULT_FONT_SIZE = 14;
    private const PERSONAL_METADATA_DEFAULTS = [
        'showusername' => 1,
        'showuserpicture' => 0,
        'showuseremail' => 0,
        'showuserphone' => 0,
    ];

    /** Define the page, font and optional metadata settings. */
    protected function definition(): void {
        $mform = $this->_form;
        $mform->disable_form_change_checker();

        $pagesizes = array_combine(self::PAGE_SIZES, self::PAGE_SIZES);
        $mform->addElement('select', 'pagesize', get_string('pdf_settings_pagesize', 'block_exaport'), $pagesizes);
        $pageorients = [
            'portrait' => get_string('pdf_settings_pageorient.portrait', 'block_exaport'),
            'landscape' => get_string('pdf_settings_pageorient.landscape', 'block_exaport'),
        ];
        $mform->addElement('select', 'pageorient', get_string('pdf_settings_pageorient', 'block_exaport'), $pageorients);
        $mform->addElement('select', 'fontfamily', get_string('pdf_settings_fontfamily', 'block_exaport'), self::FONTS);
        $fontsizes = range(self::MIN_FONT_SIZE, self::MAX_FONT_SIZE);
        $mform->addElement('select', 'fontsize', get_string('pdf_settings_fontsize', 'block_exaport'),
            array_combine($fontsizes, $fontsizes));

        $mform->addElement('advcheckbox', 'showmetadata', get_string('pdf_settings_showmetadata', 'block_exaport'));
        foreach (array_keys(self::PERSONAL_METADATA_DEFAULTS) as $field) {
            $mform->addElement('advcheckbox', $field, get_string('pdf_settings_' . $field, 'block_exaport'));
            $mform->hideIf($field, 'showmetadata', 'notchecked');
        }

        $this->add_action_buttons(false, get_string('collection_pdf_update_preview', 'block_exaport'));
    }

    /**
     * Normalise stored settings or submitted form data for the PDF renderer.
     *
     * @param array $saved Settings from an older Collection or from this form.
     * @return array Safe PDF settings, with personal fields gated by the metadata option.
     */
    public static function normalise(array $saved): array {
        $lowercase = static fn(string $field): string => is_string($saved[$field] ?? null) ? strtolower(trim($saved[$field])) : '';
        $font = $lowercase('fontfamily');
        // Numeric legacy values referred to uploaded font files. Always fall back to a built-in font.
        $font = match ($font) {
            'dejavuserif', 'dejavu serif' => 'freeserif',
            'dejavusansmono', 'dejavu sans mono' => 'freemono',
            'arial', 'sans', 'sans-serif' => 'helvetica',
            'times new roman', 'times-roman', 'serif' => 'times',
            'courier new', 'mono', 'monospace' => 'courier',
            default => isset(self::FONTS[$font]) ? $font : 'freesans',
        };

        // Older forms used mixed-case paper names, including lowercase 'letter' and 'legal'.
        $sizes = array_change_key_case(array_combine(self::PAGE_SIZES, self::PAGE_SIZES));
        $fontsize = filter_var($saved['fontsize'] ?? null, FILTER_VALIDATE_INT);
        $fontsize = $fontsize === false ? self::DEFAULT_FONT_SIZE : min(self::MAX_FONT_SIZE, max(self::MIN_FONT_SIZE, $fontsize));
        $showmetadata = filter_var($saved['showmetadata'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $settings = [
            'pagesize' => $sizes[$lowercase('pagesize')] ?? 'A4',
            'pageorient' => $lowercase('pageorient') === 'landscape' ? 'landscape' : 'portrait',
            'fontfamily' => $font,
            'fontsize' => $fontsize,
            'showmetadata' => (int)$showmetadata,
        ];
        foreach (self::PERSONAL_METADATA_DEFAULTS as $field => $default) {
            $settings[$field] = (int)($showmetadata && filter_var($saved[$field] ?? $default, FILTER_VALIDATE_BOOLEAN));
        }
        return $settings;
    }
}
