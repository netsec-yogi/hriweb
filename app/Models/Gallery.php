<?php

namespace App\Models;

use App\Models\Concerns\HasWorkflow;
use App\Models\Concerns\TracksMedia;
use Illuminate\Database\Eloquent\Model;

/** A curated, ordered set of library images with per-gallery captions. Items: [{media:int, caption:?string}] */
class Gallery extends Model
{
    use HasWorkflow, TracksMedia;

    protected $fillable = ['title', 'slug', 'description', 'items', 'publish_at'];

    protected $attributes = ['items' => '[]', 'status' => 'draft'];

    protected function casts(): array
    {
        return ['items' => 'array'];
    }
}
