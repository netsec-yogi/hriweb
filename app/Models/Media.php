<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * A managed image. Content refers to it by id (or by its stable /media/{uuid}/{variant} address inside
 * rich text), never by file URL, so replacing the file updates every page that uses it.
 *
 * @property array<string, array{w:int,h:int,files:array<string,string>}> $variants
 */
class Media extends Model
{
    protected $fillable = [
        'title', 'alt', 'is_decorative', 'caption', 'description', 'credit', 'source', 'focal_x', 'focal_y', 'crop',
        'category_id', 'tags', 'is_private', 'legacy_path',
    ];

    protected $hidden = ['master_path', 'directory', 'disk'];

    protected function casts(): array
    {
        return ['variants' => 'array', 'tags' => 'array', 'crop' => 'array', 'is_decorative' => 'boolean', 'is_private' => 'boolean', 'has_alpha' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MediaCategory::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(MediaUsage::class);
    }

    public function scopePublicOnly(Builder $q): Builder
    {
        return $q->where('is_private', false);
    }

    /** Meaningful images need alternative text; decorative ones intentionally have none. */
    public function hasAccessibleText(): bool
    {
        return $this->is_decorative || trim((string) $this->alt) !== '';
    }

    public function altText(): string
    {
        return $this->is_decorative ? '' : (string) $this->alt;
    }

    /** Largest variant not wider than $maxWidth (or the smallest one). */
    public function variantFor(int $maxWidth = 1600): ?array
    {
        $v = collect($this->variants)->except('square')->sortBy('w');

        return $v->filter(fn ($x) => $x['w'] <= $maxWidth)->last() ?? $v->first();
    }

    public function fileUrl(string $path): string
    {
        if ($this->is_private) {
            return route('admin.media.file', ['media' => $this->id, 'file' => basename($path)], false);
        }
        $url = Storage::disk($this->disk)->url($path);

        // Local storage: root-relative, so images work on every host name the site answers to.
        // Object storage / CDN disks keep their absolute URL.
        return config("filesystems.disks.{$this->disk}.driver") === 'local' ? (parse_url($url, PHP_URL_PATH) ?: $url) : $url;
    }

    /** Absolute URL of a variant in the fallback (JPEG/PNG) format; for social cards, feeds and JSON-LD. */
    public function url(string $variant = 'large'): ?string
    {
        $v = $this->variants[$variant] ?? $this->variantFor(match ($variant) {
            'thumb' => 320, 'small' => 640, 'medium' => 1024, default => 1600
        });
        if (! $v) {
            return null;
        }

        return url($this->fileUrl($v['files']['jpg'] ?? $v['files']['png']));
    }

    /** Everything the public <MediaImage> component needs: responsive sources, metadata, focal point. */
    public function present(?string $altOverride = null, ?string $captionOverride = null): array
    {
        $sets = [];
        foreach (collect($this->variants)->except('square')->sortBy('w') as $v) {
            foreach ($v['files'] as $fmt => $path) {
                $sets[$fmt][] = $this->fileUrl($path).' '.$v['w'].'w';
            }
        }
        $fallback = $this->variantFor(1024);
        $fmt = $this->has_alpha ? 'png' : 'jpg';

        return [
            'id' => $this->id,
            'src' => $fallback ? $this->fileUrl($fallback['files'][$fmt]) : null,
            'srcset' => implode(', ', $sets[$fmt] ?? []),
            'webp' => isset($sets['webp']) ? implode(', ', $sets['webp']) : null,
            'avif' => isset($sets['avif']) ? implode(', ', $sets['avif']) : null,
            'width' => $this->width, 'height' => $this->height,
            'alt' => $this->is_decorative ? '' : (filled($altOverride) ? $altOverride : (string) $this->alt),
            'caption' => filled($captionOverride) ? $captionOverride : $this->caption,
            'credit' => $this->credit,
            'focal' => "{$this->focal_x}% {$this->focal_y}%",
            'color' => $this->color,
        ];
    }

    /** Admin-side summary (library grid, picker, field previews). */
    public function adminSummary(): array
    {
        $thumb = $this->variants['square'] ?? $this->variantFor(320);

        return [
            'id' => $this->id, 'uuid' => $this->uuid, 'title' => $this->title, 'alt' => $this->alt, 'is_decorative' => $this->is_decorative,
            'caption' => $this->caption, 'credit' => $this->credit, 'source' => $this->source, 'description' => $this->description,
            'thumb' => $thumb ? $this->fileUrl($thumb['files']['webp'] ?? $thumb['files']['jpg'] ?? $thumb['files']['png']) : null,
            'preview' => $this->url('large'),
            'width' => $this->width, 'height' => $this->height, 'size' => $this->size, 'mime' => $this->mime,
            'category' => $this->category?->name, 'category_id' => $this->category_id, 'tags' => $this->tags ?? [],
            'is_private' => $this->is_private, 'needs_alt' => ! $this->hasAccessibleText(),
            'focal_x' => $this->focal_x, 'focal_y' => $this->focal_y,
            'usages' => $this->usages_count ?? null,
            'uploaded_at' => $this->created_at?->toIso8601String(), 'uploader' => $this->uploader?->name,
            'embed' => '/media/'.$this->uuid.'/medium',
        ];
    }
}
