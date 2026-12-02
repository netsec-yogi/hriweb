<?php

namespace App\Models;

use App\Models\Concerns\HasWorkflow;
use App\Models\Concerns\TracksMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class NewsItem extends Model
{
    use HasWorkflow, TracksMedia;

    protected $fillable = ['image_media_id', 'legacy_id', 'slug', 'title', 'locale', 'body', 'url', 'kind', 'news_date', 'is_archived', 'publish_at'];

    protected function casts(): array
    {
        return ['news_date' => 'date', 'is_archived' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (NewsItem $n) {
            $n->slug ??= Str::limit(Str::slug($n->title), 80, '').'-'.Str::lower(Str::random(5));
        });
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }
}
