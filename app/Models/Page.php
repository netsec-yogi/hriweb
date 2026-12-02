<?php

namespace App\Models;

use App\Models\Concerns\HasWorkflow;
use App\Models\Concerns\TracksMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasWorkflow, SoftDeletes, TracksMedia;

    protected $fillable = ['path', 'locale', 'title', 'summary', 'layout', 'sections', 'seo', 'parent_id', 'publish_at', 'legacy_source'];

    protected $attributes = ['sections' => '[]', 'status' => 'draft'];

    protected function casts(): array
    {
        return ['sections' => 'array', 'seo' => 'array'];
    }

    /** Store every path in the canonical legacy form: leading slash, trailing slash for directories. */
    public static function normalizePath(string $path): string
    {
        $path = '/'.trim(rawurldecode($path), '/');
        if ($path !== '/' && ! preg_match('/\.[a-z0-9]{2,5}$/i', $path)) {
            $path .= '/';
        }

        return $path;
    }

    protected static function booted(): void
    {
        static::saving(fn (Page $p) => $p->path = self::normalizePath($p->path));
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
