<?php
// This file is part of Moodle - https://moodle.org/.
// Licensed under the GNU GPL v3 or later.

namespace block_exaport\local;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use html_writer;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../lib/pdf_helpers.php');

/**
 * Prepare a printable Collection for HTML preview and Moodle's TCPDF generator.
 *
 * @package block_exaport
 * @copyright 2026 GTN GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class collection_pdf {
    /** Content tags supported by both the browser and TCPDF. */
    private const TEXT_TAGS = [
        'b', 'blockquote', 'code', 'div', 'em', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'i', 'li', 'ol', 'p', 'pre', 's', 'span', 'strong', 'sub', 'sup', 'table', 'td', 'th', 'tr', 'u', 'ul',
    ];

    /** Interactive elements and non-content that do not belong in the static document. */
    private const OMIT_TAGS = [
        'audio', 'button', 'canvas', 'form', 'input', 'link', 'meta', 'object', 'script', 'select', 'style', 'svg', 'textarea',
    ];

    /** Leave room for the reflection or caption near a photo. */
    private const MAX_IMAGE_HEIGHT_FRACTION = 0.42;

    /** Space between adjacent columns in the PDF, in millimetres. */
    private const COLUMN_GAP = 4;

    /** @var \pdf Moodle's PDF document. */
    private \pdf $pdf;

    /** @var array<string, \stored_file> Images supplied by the Collection reader from known records. */
    private array $images = [];

    /**
     * @param array $settings Validated Collection PDF settings.
     * @param string $access Access string of the authorised Collection.
     */
    public function __construct(private readonly array $settings, private readonly string $access) {
        global $CFG;
        require_once($CFG->libdir . '/pdflib.php');

        $orientation = $settings['pageorient'] === 'landscape' ? 'L' : 'P';
        $this->pdf = new \pdf($orientation, 'mm', strtoupper($settings['pagesize']));
        $this->pdf->setPrintHeader(false);
        $this->pdf->setPrintFooter(true);
        $this->pdf->SetMargins(14, 15, 14);
        $this->pdf->SetFooterMargin(8);
        $this->pdf->SetAutoPageBreak(true, 16);
        $this->pdf->SetFont($settings['fontfamily'], '', $settings['fontsize']);
        $this->pdf->setFooterFont([$settings['fontfamily'], '', 8]);
    }

    /**
     * Supply the image of a badge already selected and visible in the Collection.
     *
     * @param string $url URL used in the block markup.
     * @param \context $context Context of the visible badge.
     * @param int $badgeid Badge ID.
     */
    public function add_badge_image(string $url, \context $context, int $badgeid): void {
        $file = get_file_storage()->get_file($context->id, 'badges', 'badgeimage', $badgeid, '/', 'f1.png');
        if ($file) {
            $this->images[$url] = $file;
        }
    }

    /**
     * Build the print HTML shared by the preview and download.
     *
     * @param string $title Formatted Collection title.
     * @param string $description Formatted Collection description.
     * @param array $columns Lists of block HTML from the authorised Collection reader.
     * @param int[] $weights Relative column widths from the Collection layout.
     * @param \stdClass $owner Collection owner.
     * @return string[] Document fragments in print order.
     */
    public function prepare(string $title, string $description, array $columns, array $weights, \stdClass $owner): array {
        $margins = $this->pdf->getMargins();
        $pagewidth = $this->pdf->getPageWidth() - $margins['left'] - $margins['right'];
        $cover = html_writer::tag('h1', $title) . $this->metadata($owner) . $description;

        $document = [$this->prepare_html($cover, $pagewidth)];

        // Keep individual blocks for single-column page breaks. Multiple columns flow in parallel in one table.
        $contentwidth = $pagewidth - (count($columns) - 1) * self::COLUMN_GAP;
        $totalweight = array_sum($weights);
        $cells = [];
        foreach ($columns as $index => $blocks) {
            $width = $contentwidth * $weights[$index] / $totalweight;
            $sections = [];
            foreach ($blocks as $block) {
                $html = $this->prepare_html($block, $width);
                if ($html !== '') {
                    $sections[] = $html;
                }
            }
            if (count($columns) === 1) {
                return array_merge($document, $sections);
            }
            $cells[] = html_writer::tag('td', implode('', $sections), [
                'style' => 'width: ' . self::mm($width),
                'valign' => 'top',
            ]);
        }

        // TCPDF can continue each cell on later pages, keeping content in its authored column.
        $gap = html_writer::tag('td', '', ['style' => 'width: ' . self::mm(self::COLUMN_GAP)]);
        $row = html_writer::tag('tr', implode($gap, $cells));
        $document[] = html_writer::tag('table', $row, [
            'class' => 'exaport-collection-pdf-table',
            'style' => 'width: ' . self::mm($pagewidth),
            'cellpadding' => 0,
            'cellspacing' => 0,
            'role' => 'presentation',
        ]);
        return $document;
    }

    /**
     * Display the document at the selected paper size, with a browser fallback for the PDF font.
     *
     * @return array Preview paper width and its inline styles.
     */
    public function preview_paper(): array {
        $margins = $this->pdf->getMargins();
        $font = match ($this->settings['fontfamily']) {
            'freeserif' => 'FreeSerif, "Times New Roman", serif',
            'freemono' => 'FreeMono, "Courier New", monospace',
            'times' => 'Times, "Times New Roman", serif',
            'courier' => 'Courier, "Courier New", monospace',
            'helvetica' => 'Helvetica, Arial, sans-serif',
            default => 'FreeSans, Arial, sans-serif',
        };
        $width = self::mm($this->pdf->getPageWidth());
        $padding = array_map(self::mm(...), [$margins['top'], $margins['right'], $margins['bottom'], $margins['left']]);
        return [
            'width' => $width,
            'style' => '--exaport-pdf-paper-width: ' . $width . '; padding: ' . implode(' ', $padding)
                . '; font-size: ' . $this->settings['fontsize'] . 'pt; font-family: ' . $font,
        ];
    }

    /**
     * Express layout and image dimensions in a unit shared by CSS and TCPDF.
     *
     * @param float $size Dimension in millimetres.
     * @return string CSS dimension.
     */
    private static function mm(float $size): string {
        return number_format($size, 3, '.', '') . 'mm';
    }

    /**
     * Render and serve the authorised document without placing it in a shared file area.
     *
     * @param string $title Formatted Collection title.
     * @param string[] $document The same HTML fragments used by the preview.
     */
    public function download(string $title, array $document): never {
        $title = html_to_text($title, 0, false);
        $this->pdf->SetTitle($title);
        \core\session\manager::write_close();
        $this->pdf->AddPage();
        foreach ($document as $html) {
            // Leave room under a heading when the content runs down the full page width.
            if (preg_match('/^\s*(?:<div>\s*)*<h[1-6]\b/', $html) && $this->pdf->getY() > $this->pdf->getPageHeight() - 34) {
                $this->pdf->AddPage();
            }
            $this->pdf->writeHTML($html, true, false, true);
            $this->pdf->Ln(2);
        }
        $bytes = $this->pdf->Output('', 'S');
        $filename = (clean_filename($title) ?: 'portfolio') . '.pdf';
        // Do not cache documents served through a revocable share, even over HTTPS.
        send_headers('application/pdf', false);
        \core_form\util::form_download_complete();
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        readstring_accel($bytes, 'application/pdf');
        exit;
    }

    /**
     * Produce the author information selected by the Collection owner and visible to the reader.
     *
     * @param \stdClass $owner Collection owner.
     * @return string HTML for the start of the document.
     */
    private function metadata(\stdClass $owner): string {
        global $CFG;

        if (!$this->settings['showmetadata']) {
            return '';
        }

        require_once($CFG->dirroot . '/user/lib.php');
        $details = user_get_user_details($owner, null, ['fullname', 'email', 'phone1', 'phone2', 'profileimageurl']);
        $fields = ['fullname' => 'showusername', 'email' => 'showuseremail', 'phone1' => 'showuserphone',
            'phone2' => 'showuserphone'];
        $lines = [];
        foreach ($fields as $field => $setting) {
            if ($this->settings[$setting] && !empty($details[$field])) {
                $lines[] = s($details[$field]);
            }
        }

        // Moodle supplies a profile URL only if permitted. Use the same policy as its icon handler.
        $picture = '';
        if ($this->settings['showuserpicture'] && !empty($details['profileimageurl']) && $owner->picture
                && \core\output\user_picture::allow_view((int)$owner->id)) {
            $context = \context_user::instance($owner->id);
            $fs = get_file_storage();
            $file = $fs->get_file($context->id, 'user', 'icon', 0, '/', 'f1.png')
                ?: $fs->get_file($context->id, 'user', 'icon', 0, '/', 'f1.jpg');
            if ($file) {
                $url = $details['profileimageurl'];
                $this->images[$url] = $file;
                $picture = html_writer::empty_tag('img', ['src' => $url, 'alt' => '']);
            }
        }

        return ($lines ? html_writer::tag('p', implode('<br>', $lines)) : '') . $picture;
    }

    /**
     * Build the same limited HTML for both renderers. TCPDF must never interpret author-supplied asset URLs or attributes.
     *
     * @param string $html Formatted Collection HTML.
     * @param float $width Available width in the PDF, in millimetres.
     * @return string Print markup.
     */
    private function prepare_html(string $html, float $width): string {
        if (trim($html) === '') {
            return '';
        }
        $doc = new DOMDocument();
        $doc->loadHTML('<!doctype html><html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $doc->getElementsByTagName('body')->item(0);
        return $body ? trim($this->prepare_children($body, $width)) : '';
    }

    /**
     * Keep text structure and rebuild links and images with trusted attributes.
     *
     * @param DOMNode $parent Node whose children to prepare.
     * @param float $width Available width in the PDF, in millimetres.
     * @return string Print markup.
     */
    private function prepare_children(DOMNode $parent, float $width): string {
        $html = '';
        foreach ($parent->childNodes as $node) {
            if ($node instanceof DOMText) {
                $html .= s($node->nodeValue);
                continue;
            }
            if (!$node instanceof DOMElement || in_array($node->tagName, self::OMIT_TAGS, true)) {
                continue;
            }

            $html .= $this->prepare_element($node, $width);
        }
        return $html;
    }

    /**
     * Rebuild only supported tags. Never pass user styles, resource attributes or TCPDF commands through.
     */
    private function prepare_element(DOMElement $node, float $width): string {
        $tag = $node->tagName;
        switch ($tag) {
            case 'img':
                return $this->prepare_image($node, $width);
            case 'br':
            case 'hr':
                return html_writer::empty_tag($tag);
            case 'video':
            case 'iframe':
                $source = $node->getAttribute('src') ?: $node->getElementsByTagName('source')->item(0)?->getAttribute('src');
                $url = $this->portable_url($source ?? '');
                $label = get_string('collection_pdf_media', 'block_exaport');
                $link = $url === '' ? $label : html_writer::link($url, $label, ['rel' => 'noreferrer']);
                return html_writer::tag('p', $link);
        }

        $content = $this->prepare_children($node, $width);
        $attributes = [];
        if ($tag === 'a') {
            $href = $node->getAttribute('href');
            $url = $this->portable_url($href);
            if ($url === '') {
                // A link block can also use its protected URL as the visible label.
                return trim($href) !== '' && trim($node->textContent) === trim($href) ? '' : $content;
            }
            return html_writer::link($url, $content, ['rel' => 'noreferrer']);
        }
        if ($tag === 'figure' && $node->getAttribute('class') === 'exaport-item-content-pdf') {
            // Keep short captions with a single photo. Longer blocks must be free to break across pages.
            if ($node->getElementsByTagName('img')->length === 1 && \core_text::strlen(trim($node->textContent)) <= 100) {
                $attributes['nobr'] = 'true';
            }
            $tag = 'div';
        } else if ($tag === 'td' || $tag === 'th') {
            foreach (['colspan', 'rowspan'] as $name) {
                $span = (int)$node->getAttribute($name);
                if ($span > 1 && $span <= 20) {
                    $attributes[$name] = $span;
                }
            }
        } else if (preg_match('/^h([1-6])$/', $tag, $heading)) {
            // Match TCPDF's heading sizes in the browser, independent of the Moodle theme.
            $size = $this->settings['fontsize'] + (4 - (int)$heading[1]) * 2;
            $attributes['style'] = 'font-size: ' . $size . 'pt; font-weight: bold';
        }
        return in_array($tag, self::TEXT_TAGS, true) ? html_writer::tag($tag, $content, $attributes) : $content;
    }

    /**
     * Keep ordinary hyperlinks. File delivery and share URLs can contain transferable access tokens.
     *
     * @param string $url URL from Collection content.
     * @return string URL safe to put into the portable document, or an empty string.
     */
    private function portable_url(string $url): string {
        $parts = parse_url($url);
        if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
                || isset($parts['user']) || isset($parts['pass'])) {
            return '';
        }
        $path = rawurldecode($parts['path'] ?? '');
        $query = rawurldecode($parts['query'] ?? '');
        if (preg_match('/(?:^|[&;])(?:access|token|wstoken|sesskey)(?:=|\[|&|$)/i', $query)
                || preg_match('~/(?:pluginfile|draftfile|tokenpluginfile)\.php(?:/|$)~i', $path)) {
            return '';
        }
        return $url;
    }

    /**
     * Copy only permitted raster image bytes into the printable document.
     *
     * @param DOMElement $node Source image element.
     * @param float $width Available width in the PDF, in millimetres.
     * @return string Image with size bounds or its alternative text when unavailable.
     */
    private function prepare_image(DOMElement $node, float $width): string {
        $url = $node->getAttribute('src');
        $alt = $node->getAttribute('alt');
        $file = $this->images[$url] ?? block_exaport_get_pdf_image_file($url, $this->access);
        if (!$file || $file->is_external_file() || $file->get_filesize() > 25 * 1024 * 1024) {
            return s($alt);
        }

        $info = $file->get_imageinfo();
        // Bound decoding work and exclude SVG or any format with a nested resource loader.
        if (!$info || $info['width'] * $info['height'] > 30_000_000
                || !in_array($info['mimetype'], ['image/gif', 'image/jpeg', 'image/png', 'image/webp'], true)) {
            return s($alt);
        }
        try {
            $bytes = $file->resize_image(1400, 1400);
        } catch (\ValueError $e) {
            // GD can round one side of an extremely narrow image to zero when resizing.
            return s($alt);
        }
        if ($bytes === false || !($image = getimagesizefromstring($bytes))) {
            return s($alt);
        }

        // One scale in millimetres per pixel keeps the proportions identical in both renderers.
        $height = $this->pdf->getPageHeight() * self::MAX_IMAGE_HEIGHT_FRACTION;
        $scale = min($this->pdf->getHTMLUnitToUnits('1px'), $width / $image[0], $height / $image[1]);
        return html_writer::empty_tag('img', [
            'src' => 'data:' . $image['mime'] . ';base64,' . base64_encode($bytes),
            'alt' => $alt,
            'style' => 'width: ' . self::mm($image[0] * $scale) . '; height: ' . self::mm($image[1] * $scale),
        ]);
    }
}
