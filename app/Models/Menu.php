<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = ['key', 'label'];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('position');
    }

    /** Nested visible tree for rendering. */
    public function tree(): array
    {
        $items = $this->items()->where('is_visible', true)->get(['id', 'parent_id', 'label', 'url', 'new_tab']);
        $build = function (?int $parent) use (&$build, $items): array {
            return $items->where('parent_id', $parent)->values()->map(fn ($i) => [
                'label' => $i->label, 'url' => $i->url, 'newTab' => (bool) $i->new_tab, 'children' => $build($i->id),
            ])->all();
        };

        return $build(null);
    }
}
