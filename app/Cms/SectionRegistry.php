<?php

namespace App\Cms;

use App\Models\Designation;
use App\Services\HtmlSanitizer;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Structured page blocks. Editors configure data only; no block can carry executable code.
 * Each field type is validated and HTML is allow-list sanitised on save.
 */
class SectionRegistry
{
    public static function types(): array
    {
        $items = fn (array $fields) => ['type' => 'repeater', 'label' => 'Items', 'fields' => $fields];

        return [
            'hero' => ['label' => 'Hero banner', 'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'], 'heading' => ['type' => 'text', 'label' => 'Heading', 'required' => true],
                'body' => ['type' => 'textarea', 'label' => 'Introduction'],
                'image' => ['type' => 'image', 'label' => 'Banner image', 'category' => 'homepage', 'alt_field' => 'image_alt'],
                'image_alt' => ['type' => 'text', 'label' => 'Alternative text for this page (optional; defaults to the library text)'],
                'cta_label' => ['type' => 'text', 'label' => 'Button label'], 'cta_url' => ['type' => 'url', 'label' => 'Button link'],
            ]],
            'rich_text' => ['label' => 'Rich text', 'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading'], 'html' => ['type' => 'html', 'label' => 'Content', 'required' => true],
            ]],
            'callout' => ['label' => 'Notice / call-out', 'fields' => [
                'tone' => ['type' => 'select', 'label' => 'Tone', 'options' => ['info' => 'Information', 'important' => 'Important', 'success' => 'Success']],
                'heading' => ['type' => 'text', 'label' => 'Heading'], 'html' => ['type' => 'html', 'label' => 'Message', 'required' => true],
            ]],
            'cards' => ['label' => 'Card grid', 'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading'], 'intro' => ['type' => 'textarea', 'label' => 'Introduction'],
                'items' => $items(['title' => ['type' => 'text', 'label' => 'Title', 'required' => true], 'body' => ['type' => 'textarea', 'label' => 'Text'],
                    'url' => ['type' => 'url', 'label' => 'Link'], 'symbol' => ['type' => 'text', 'label' => 'Symbol (e.g. ∮, ℏ, ζ)'],
                    'image' => ['type' => 'image', 'label' => 'Image (optional)', 'category' => 'research']]),
            ]],
            'link_list' => ['label' => 'Link list', 'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading'],
                'items' => $items(['label' => ['type' => 'text', 'label' => 'Label', 'required' => true], 'url' => ['type' => 'url', 'label' => 'Link', 'required' => true],
                    'note' => ['type' => 'text', 'label' => 'Note']]),
            ]],
            'image' => ['label' => 'Image with caption', 'fields' => [
                'src' => ['type' => 'image', 'label' => 'Image', 'required' => true, 'alt_field' => 'alt', 'caption_field' => 'caption'],
                'alt' => ['type' => 'text', 'label' => 'Alternative text for this page (optional; defaults to the library text)'],
                'caption' => ['type' => 'text', 'label' => 'Caption (optional; defaults to the library caption)'],
            ]],
            'gallery' => ['label' => 'Image gallery', 'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading'],
                'items' => ['type' => 'gallery', 'label' => 'Images', 'category' => 'galleries'],
            ]],
            'stats' => ['label' => 'Figures', 'fields' => [
                'items' => $items(['value' => ['type' => 'text', 'label' => 'Figure', 'required' => true], 'label' => ['type' => 'text', 'label' => 'Label', 'required' => true]]),
            ]],
            'quote' => ['label' => 'Quotation / equation', 'fields' => [
                'text' => ['type' => 'textarea', 'label' => 'Text', 'required' => true], 'attribution' => ['type' => 'text', 'label' => 'Attribution'],
            ]],
            // Dynamic blocks pull live data; editors only choose parameters.
            'latest_news' => ['label' => 'Latest news (automatic)', 'fields' => ['heading' => ['type' => 'text', 'label' => 'Heading'], 'limit' => ['type' => 'number', 'label' => 'How many', 'min' => 1, 'max' => 12]]],
            'upcoming_talks' => ['label' => 'Upcoming seminars & colloquia (automatic)', 'fields' => ['heading' => ['type' => 'text', 'label' => 'Heading'], 'limit' => ['type' => 'number', 'label' => 'How many', 'min' => 1, 'max' => 12],
                'discipline' => ['type' => 'select', 'label' => 'Discipline', 'options' => ['' => 'All', 'Mathematics' => 'Mathematics', 'Physics' => 'Physics']]]],
            'upcoming_meetings' => ['label' => 'Conferences & workshops (automatic)', 'fields' => ['heading' => ['type' => 'text', 'label' => 'Heading'], 'limit' => ['type' => 'number', 'label' => 'How many', 'min' => 1, 'max' => 12]]],
            'people_list' => ['label' => 'People listing (automatic)', 'fields' => [
                'discipline' => ['type' => 'select', 'label' => 'Discipline', 'options' => ['Mathematics' => 'Mathematics', 'Physics' => 'Physics', 'Administration' => 'Administration']],
                'group' => ['type' => 'select', 'label' => 'Group', 'options' => Designation::GROUPS],
            ]],
            'documents' => ['label' => 'Document list', 'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading'], 'category' => ['type' => 'text', 'label' => 'Document category'],
            ]],
            'legacy_html' => ['label' => 'Imported legacy content', 'fields' => ['html' => ['type' => 'html', 'label' => 'Content', 'required' => true]]],
        ];
    }

    /** Validate and normalise a sections array from an editor or importer. */
    public static function clean(array $sections, HtmlSanitizer $sanitizer): array
    {
        $types = self::types();
        $out = [];
        foreach (array_values($sections) as $i => $section) {
            $type = $section['type'] ?? null;
            if (! is_string($type) || ! isset($types[$type])) {
                throw ValidationException::withMessages(["sections.$i.type" => 'Unknown section type.']);
            }
            $out[] = [
                'id' => is_string($section['id'] ?? null) && preg_match('/^[a-z0-9-]{4,40}$/', $section['id']) ? $section['id'] : Str::lower(Str::random(10)),
                'type' => $type,
                'visible' => (bool) ($section['visible'] ?? true),
                'data' => self::cleanFields($types[$type]['fields'], (array) ($section['data'] ?? []), $sanitizer, "sections.$i.data"),
            ];
        }

        return $out;
    }

    private static function cleanFields(array $schema, array $data, HtmlSanitizer $sanitizer, string $path): array
    {
        $clean = [];
        foreach ($schema as $key => $field) {
            $v = $data[$key] ?? null;
            if ($field['type'] === 'gallery') {
                $clean[$key] = MediaRules::gallery($v, "$path.$key");

                continue;
            }
            if ($field['type'] === 'repeater') {
                $clean[$key] = array_values(array_map(
                    fn ($row, $j) => self::cleanFields($field['fields'], (array) $row, $sanitizer, "$path.$key.$j"),
                    array_slice((array) $v, 0, 60), array_keys(array_slice((array) $v, 0, 60))
                ));

                continue;
            }
            if (($field['required'] ?? false) && blank($v)) {
                throw ValidationException::withMessages(["$path.$key" => ($field['label'] ?? $key).' is required.']);
            }
            $clean[$key] = match ($field['type']) {
                'html' => (MediaRules::assertLibraryImages(is_string($v) ? $v : '', "$path.$key") ?? $sanitizer->clean(is_string($v) ? $v : '')),
                'number' => $v === null || $v === '' ? null : max($field['min'] ?? 0, min($field['max'] ?? 1000, (int) $v)),
                'image' => MediaRules::ref($v, "$path.$key", $field['label'] ?? 'Image'),
                'url' => self::safeUrl($v, "$path.$key"),
                'select' => array_key_exists((string) $v, $field['options']) ? (string) $v : array_key_first($field['options']),
                default => is_scalar($v) ? mb_substr(strip_tags((string) $v), 0, 5000) : null,
            };
        }

        return $clean;
    }

    private static function safeUrl(mixed $v, string $path): ?string
    {
        if (blank($v)) {
            return null;
        }
        $v = trim((string) $v);
        if (str_starts_with($v, '/') && ! str_starts_with($v, '//')) {
            return $v;
        }
        if (filter_var($v, FILTER_VALIDATE_URL) && in_array(parse_url($v, PHP_URL_SCHEME), ['http', 'https', 'mailto'], true)) {
            return $v;
        }
        throw ValidationException::withMessages([$path => 'Links must be site paths (/…) or http(s) addresses.']);
    }
}
