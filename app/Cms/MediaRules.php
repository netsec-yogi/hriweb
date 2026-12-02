<?php

namespace App\Cms;

use App\Models\Media;
use Illuminate\Validation\ValidationException;

/** Content may only reference library images; no hand-typed image URLs. */
class MediaRules
{
    /**
     * Validate an image reference: a library id (public, with alt text or marked decorative).
     * Site-relative paths are tolerated only for legacy content that has not been migrated yet.
     */
    public static function ref(mixed $v, string $path, string $label = 'Image'): int|string|null
    {
        if ($v === null || $v === '' || $v === 0 || $v === '0') {
            return null;
        }
        if (is_numeric($v)) {
            $m = Media::find((int) $v);
            if (! $m) {
                throw ValidationException::withMessages([$path => "$label: the selected image no longer exists in the Media Library."]);
            }
            if ($m->is_private) {
                throw ValidationException::withMessages([$path => "$label: private images cannot be used on public pages."]);
            }
            if (! $m->hasAccessibleText()) {
                throw ValidationException::withMessages([$path => "$label: add alternative text to the image (or mark it as decorative) before using it."]);
            }

            return $m->id;
        }
        if (is_string($v) && preg_match('#^/(?!/)[^\s"<>]*$#', $v)) {
            return $v; // legacy, migrated by `php artisan hri:media-migrate`
        }
        throw ValidationException::withMessages([$path => "$label: choose an image from the Media Library (image addresses cannot be typed in)."]);
    }

    /** Images inside rich text must come from the library (inserted with the "Insert image" button). */
    public static function assertLibraryImages(?string $html, string $path): void
    {
        if (! $html || ! preg_match_all('#<img\b[^>]*\bsrc\s*=\s*["\']?([^"\'\s>]+)#i', $html, $m)) {
            return;
        }
        foreach ($m[1] as $src) {
            if (preg_match('#^(https?:)?//#i', html_entity_decode($src))) {
                throw ValidationException::withMessages([$path => 'Images must be inserted from the Media Library; external image addresses are not allowed.']);
            }
        }
    }

    /** Gallery items: [{media:int, caption?:string, alt?:string}] */
    public static function gallery(mixed $items, string $path): array
    {
        $out = [];
        foreach (array_slice(array_values((array) $items), 0, 200) as $i => $it) {
            $id = self::ref($it['media'] ?? null, "$path.$i.media", 'Gallery image '.($i + 1));
            if ($id === null) {
                continue;
            }
            $out[] = array_filter([
                'media' => $id,
                'caption' => is_string($it['caption'] ?? null) ? mb_substr(strip_tags($it['caption']), 0, 500) : null,
                'alt' => is_string($it['alt'] ?? null) ? mb_substr(strip_tags($it['alt']), 0, 500) : null,
            ], fn ($x) => $x !== null && $x !== '');
        }

        return $out;
    }
}
