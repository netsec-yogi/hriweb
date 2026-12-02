<?php

namespace App\Models;

use App\Models\Concerns\TracksMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    use TracksMedia;

    protected $table = 'people';

    protected $fillable = ['photo_media_id',
        'legacy_id', 'slug', 'first_name', 'middle_name', 'last_name', 'first_name_hi', 'middle_name_hi', 'last_name_hi', 'gender',
        'email', 'email2', 'phone_office', 'phone_office2', 'room_no', 'personal_site', 'research_area', 'interest_area',
        'biography', 'photo_path', 'orcid', 'is_public',
    ];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim(preg_replace('/\s+/', ' ', "{$this->first_name} {$this->middle_name} {$this->last_name}")));
    }

    public function positions(): HasMany
    {
        return $this->hasMany(PersonPosition::class);
    }

    public function currentPositions(): HasMany
    {
        return $this->positions()->where('is_current', true);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class)->withPivot('is_top5')->orderByDesc('year');
    }

    public function scopePublic(Builder $q): Builder
    {
        return $q->where('is_public', true);
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_media_id');
    }
}
