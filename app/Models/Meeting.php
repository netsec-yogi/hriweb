<?php

namespace App\Models;

use App\Models\Concerns\HasWorkflow;
use App\Models\Concerns\TracksMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Meeting extends Model
{
    use HasWorkflow, TracksMedia;

    protected $fillable = ['image_media_id', 'legacy_id', 'name', 'name_hi', 'kind', 'scope', 'description', 'url', 'start_date', 'end_date', 'publish_at'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function disciplines(): BelongsToMany
    {
        return $this->belongsToMany(Discipline::class, 'meeting_discipline');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }
}
