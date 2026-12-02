<?php

namespace App\Models;

use App\Models\Concerns\HasWorkflow;
use App\Models\Concerns\TracksMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Talk extends Model
{
    use HasWorkflow, TracksMedia;

    /** Category => legacy listing URL. */
    public const CATEGORIES = [
        'seminar' => '/seminars/', 'colloquium' => '/colloquia/', 'foundation-day' => '/foundation-day/',
        'triveni' => '/triveni/', 'mehta' => '/mehta/', 'harish-chandra' => '/harish-chandra/',
    ];

    protected $fillable = ['image_media_id', 'legacy_id', 'category', 'discipline_id', 'subgroup', 'title', 'title_hi', 'speaker', 'affiliation_id',
        'abstract', 'talk_date', 'talk_time', 'venue', 'tentative_period', 'publish_at'];

    protected function casts(): array
    {
        return ['talk_date' => 'date'];
    }

    public function discipline(): BelongsTo
    {
        return $this->belongsTo(Discipline::class);
    }

    public function affiliation(): BelongsTo
    {
        return $this->belongsTo(Affiliation::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }
}
