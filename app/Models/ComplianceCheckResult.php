<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Output of an automated check. Automated results are indicators, never a formal assessment. */
class ComplianceCheckResult extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['details' => 'array', 'created_at' => 'datetime'];
    }
}
