<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustedNetwork extends Model
{
    protected $fillable = ['user_id', 'cidr', 'label', 'is_emergency', 'expires_at', 'created_by', 'approved_by', 'justification'];

    protected function casts(): array
    {
        return ['is_emergency' => 'boolean', 'expires_at' => 'datetime'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where(fn ($w) => $w->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
