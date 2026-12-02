<?php

namespace App\Services;

use App\Cms\SectionRegistry;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\MediaUsage;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

/**
 * Records which content uses which image. Field names are human-readable ("Photograph",
 * "Section 3 · Image gallery") because they are shown in the library's usage report.
 */
class MediaUsageService
{
    /** Image-id columns per model. */
    public const COLUMNS = ['photo_media_id' => 'Photograph', 'image_media_id' => 'Featured image'];

    /** Rich-text columns that may embed /media/{uuid}/… images. */
    public const HTML = ['body' => 'Text', 'abstract' => 'Abstract', 'description' => 'Description', 'biography' => 'Biography'];

    public function sync(Model $model): void
    {
        $refs = $this->references($model);
        $type = $model->getMorphClass();
        $keep = [];
        foreach ($refs as [$id, $field]) {
            $keep[] = MediaUsage::firstOrCreate(['media_id' => $id, 'usable_type' => $type, 'usable_id' => $model->getKey(), 'field' => mb_substr($field, 0, 191)])->id;
        }
        MediaUsage::where('usable_type', $type)->where('usable_id', $model->getKey())->whereNotIn('id', $keep)->delete();
    }

    public function forget(Model $model): void
    {
        MediaUsage::where('usable_type', $model->getMorphClass())->where('usable_id', $model->getKey())->delete();
    }

    /** @return list<array{0:int,1:string}> [media id, field label] */
    public function references(Model $model): array
    {
        $refs = [];
        foreach (self::COLUMNS as $col => $label) {
            if ($model->getAttribute($col)) {
                $refs[] = [(int) $model->getAttribute($col), $label];
            }
        }
        foreach (self::HTML as $col => $label) {
            if (is_string($v = $model->getAttribute($col))) {
                foreach ($this->uuidsIn($v) as $id) {
                    $refs[] = [$id, $label];
                }
            }
        }
        if ($model instanceof Page) {
            $types = SectionRegistry::types();
            foreach ((array) $model->sections as $i => $s) {
                $label = 'Section '.($i + 1).' · '.($types[$s['type'] ?? '']['label'] ?? ($s['type'] ?? '?'));
                foreach ($this->sectionIds($types[$s['type'] ?? '']['fields'] ?? [], (array) ($s['data'] ?? [])) as $id) {
                    $refs[] = [$id, $label];
                }
            }
            if (is_numeric($model->seo['og_image'] ?? null)) {
                $refs[] = [(int) $model->seo['og_image'], 'Social sharing image'];
            }
        }
        if ($model instanceof Gallery) {
            foreach ((array) $model->items as $i => $item) {
                if (is_numeric($item['media'] ?? null)) {
                    $refs[] = [(int) $item['media'], 'Gallery image '.($i + 1)];
                }
            }
        }
        // Only ids that exist (stale ids from old revisions are ignored).
        $ids = Media::whereIn('id', array_unique(array_column($refs, 0)))->pluck('id')->flip();

        return array_values(array_unique(array_filter($refs, fn ($r) => isset($ids[$r[0]])), SORT_REGULAR));
    }

    /** Media ids referenced by a block's fields (image, gallery, repeaters, embedded rich text). */
    public function sectionIds(array $schema, array $data): array
    {
        $ids = [];
        foreach ($schema as $key => $f) {
            $v = $data[$key] ?? null;
            match ($f['type']) {
                'image' => is_numeric($v) ? $ids[] = (int) $v : null,
                'gallery' => array_map(function ($it) use (&$ids) {
                    if (is_numeric($it['media'] ?? null)) {
                        $ids[] = (int) $it['media'];
                    }
                }, (array) $v),
                'repeater' => array_map(function ($row) use (&$ids, $f) {
                    array_push($ids, ...$this->sectionIds($f['fields'], (array) $row));
                }, (array) $v),
                'html' => is_string($v) ? array_push($ids, ...$this->uuidsIn($v)) : null,
                default => null,
            };
        }

        return $ids;
    }

    /** @return list<int> */
    public function uuidsIn(string $html): array
    {
        preg_match_all('#/media/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})/#i', $html, $m);

        return $m[1] ? Media::whereIn('uuid', array_unique(array_map('strtolower', $m[1])))->pluck('id')->all() : [];
    }
}
