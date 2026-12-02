<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaCategory extends Model
{
    /** Built-in categories (slug => name); administrators can add more. */
    public const SYSTEM = [
        'homepage' => 'Homepage and banners',
        'people' => 'Faculty and researchers',
        'research' => 'Research areas',
        'news' => 'News and announcements',
        'events' => 'Seminars and events',
        'publications' => 'Publications and academic resources',
        'campus' => 'Campus and institutional photography',
        'galleries' => 'Galleries',
        'general' => 'General website content',
    ];

    protected $fillable = ['name', 'slug', 'is_system', 'sort'];

    protected function casts(): array
    {
        return ['is_system' => 'boolean'];
    }

    public static function idFor(string $slug): ?int
    {
        return static::where('slug', $slug)->value('id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class, 'category_id');
    }
}
