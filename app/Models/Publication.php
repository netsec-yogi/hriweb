<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publication extends Model
{
    public const KINDS = ['published' => 'Published', 'to_appear' => 'To appear', 'preprint' => 'Preprint', 'conference_proceedings' => 'Conference proceedings'];

    protected $fillable = ['legacy_id', 'title', 'other_authors', 'journal', 'url', 'arxiv_id', 'doi', 'kind', 'year', 'discipline_id'];

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class)->withPivot('is_top5');
    }

    public function discipline(): BelongsTo
    {
        return $this->belongsTo(Discipline::class);
    }
}
