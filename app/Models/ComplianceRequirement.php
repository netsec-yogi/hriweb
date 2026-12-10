<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceRequirement extends Model
{
    public const OBLIGATIONS = ['mandatory' => 'Mandatory', 'conditional' => 'Conditional', 'recommended' => 'Recommended'];

    public const STATUSES = [
        'not_assessed' => 'Not assessed', 'implemented' => 'Implemented', 'partial' => 'Partially implemented',
        'gap' => 'Gap / not implemented', 'not_applicable' => 'Not applicable',
    ];

    /** Statuses that count as "met" when verifying a standard. */
    public const RESOLVED = ['implemented', 'not_applicable'];

    protected $fillable = ['standard_id', 'ref', 'title', 'obligation', 'condition_note', 'status', 'implementation', 'check_key', 'sort', 'reviewed_at', 'reviewed_by'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(ComplianceStandard::class, 'standard_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
