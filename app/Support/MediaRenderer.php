<?php

namespace App\Support;

use App\Cms\SectionRegistry;
use App\Models\Media;
use App\Services\MediaUsageService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Turns stored media references into render-ready data at request time, so content never holds
 * file URLs: replacing an image or changing its alt text updates every page immediately.
 */
class MediaRenderer
{
    /** @var array<int, Media|null> */
    private static array $cache = [];

    /** @param iterable<int> $ids */
    public static function load(iterable $ids): void
    {
        $ids = collect($ids)->filter(fn ($i) => is_numeric($i))->map(fn ($i) => (int) $i)->unique()->reject(fn ($i) => array_key_exists($i, self::$cache));
        if ($ids->isEmpty()) {
            return;
        }
        $found = Media::publicOnly()->whereIn('id', $ids)->get()->keyBy('id');
        foreach ($ids as $id) {
            self::$cache[$id] = $found[$id] ?? null;
        }
    }

    public static function flush(): void
    {
        self::$cache = [];
    }

    /** Part of cache keys for rendered listings, bumped whenever any image or image reference changes. */
    public static function cacheVersion(): int
    {
        return (int) Cache::get('media:version', 1);
    }

    public static function bump(): void
    {
        Cache::forever('media:version', self::cacheVersion() + 1);
        self::flush();
    }

    /** Presented media for an id; or, for un-migrated legacy content, a plain image path. */
    public static function one(mixed $ref, ?string $alt = null, ?string $caption = null): ?array
    {
        if (is_numeric($ref)) {
            self::load([(int) $ref]);

            return self::$cache[(int) $ref]?->present($alt, $caption);
        }
        if (is_string($ref) && str_starts_with($ref, '/') && ! str_starts_with($ref, '//')) {
            return ['id' => null, 'src' => $ref, 'srcset' => null, 'webp' => null, 'avif' => null, 'width' => null, 'height' => null,
                'alt' => (string) $alt, 'caption' => $caption, 'credit' => null, 'focal' => '50% 50%', 'color' => null];
        }

        return null;
    }

    public static function model(mixed $ref): ?Media
    {
        if (! is_numeric($ref)) {
            return null;
        }
        self::load([(int) $ref]);

        return self::$cache[(int) $ref];
    }

    /** Adds `{field}_media` (and `media_obj` for gallery items) to every image reference in page sections. */
    public static function sections(array $sections): array
    {
        $types = SectionRegistry::types();
        $usage = app(MediaUsageService::class);
        self::load(collect($sections)->flatMap(fn ($s) => $usage->sectionIds($types[$s['type']]['fields'] ?? [], (array) ($s['data'] ?? []))));

        return array_map(function ($s) use ($types) {
            $s['data'] = self::fields($types[$s['type']]['fields'] ?? [], (array) ($s['data'] ?? []));

            return $s;
        }, $sections);
    }

    private static function fields(array $schema, array $data): array
    {
        foreach ($schema as $key => $f) {
            $v = $data[$key] ?? null;
            switch ($f['type']) {
                case 'image':
                    $data[$key.'_media'] = self::one($v, $data[$f['alt_field'] ?? ''] ?? null, $data[$f['caption_field'] ?? ''] ?? null);
                    break;
                case 'gallery':
                    $data[$key] = array_values(array_filter(array_map(fn ($it) => ($m = self::one($it['media'] ?? null, $it['alt'] ?? null, $it['caption'] ?? null)) ? $m : null, (array) $v)));
                    break;
                case 'repeater':
                    $data[$key] = array_map(fn ($row) => self::fields($f['fields'], (array) $row), (array) $v);
                    break;
                case 'html':
                    $data[$key] = is_string($v) ? self::html($v) : $v;
                    break;
            }
        }

        return $data;
    }

    /**
     * Rewrites <img src="/media/{uuid}/{variant}" alt="…"> in sanitised rich text into responsive
     * <picture> markup pointing at the current files. The markup is generated here from library data
     * (only the alt text is taken from the stored HTML, escaped), so it stays safe for v-html.
     */
    public static function html(?string $html): ?string
    {
        if (! $html || ! str_contains($html, '/media/')) {
            return $html;
        }
        $re = '#<img\b[^>]*\bsrc="/media/([0-9a-f\-]{36})/(thumb|small|medium|large|xlarge)"[^>]*>#i';
        preg_match_all($re, $html, $m);
        if (! $m[1]) {
            return $html;
        }
        /** @var Collection<string, Media> $media */
        $media = Media::publicOnly()->whereIn('uuid', array_unique(array_map('strtolower', $m[1])))->get()->keyBy('uuid');

        return preg_replace_callback($re, function ($x) use ($media) {
            $item = $media[strtolower($x[1])] ?? null;
            if (! $item) {
                return ''; // deleted image: drop rather than leave a broken reference
            }
            $alt = preg_match('/\balt="([^"]*)"/i', $x[0], $a) ? html_entity_decode($a[1], ENT_QUOTES | ENT_HTML5) : null;
            $p = $item->present($alt);
            $max = ['thumb' => 320, 'small' => 640, 'medium' => 1024, 'large' => 1600, 'xlarge' => 2400][strtolower($x[2])];
            $sizes = e("(min-width: {$max}px) {$max}px, 100vw");
            $src = e($item->fileUrl(($item->variantFor($max)['files'][$item->has_alpha ? 'png' : 'jpg'])));
            $out = '<picture>';
            foreach (['avif', 'webp'] as $fmt) {
                if ($p[$fmt]) {
                    $out .= '<source type="image/'.$fmt.'" srcset="'.e($p[$fmt]).'" sizes="'.$sizes.'">';
                }
            }

            return $out.'<img src="'.$src.'" srcset="'.e($p['srcset']).'" sizes="'.$sizes.'" width="'.$item->width.'" height="'.$item->height
                .'" alt="'.e($p['alt']).'" loading="lazy" decoding="async" style="max-width:min(100%,'.$max.'px);height:auto"></picture>';
        }, $html);
    }

    /** Absolute URL for social cards / JSON-LD. */
    public static function absolute(mixed $ref): ?string
    {
        if ($m = self::model($ref)) {
            return $m->url('large');
        }

        return is_string($ref) && str_starts_with($ref, '/') ? url($ref) : null;
    }
}
