<?php

namespace App\Models;

use App\Models\Concerns\HasWorkflow;
use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    use HasWorkflow;

    protected $fillable = ['legacy_id', 'reference_no', 'category', 'description', 'file_path', 'submission_deadline', 'opening_at', 'extended_deadline', 'is_archived', 'publish_at'];

    protected function casts(): array
    {
        return ['submission_deadline' => 'datetime', 'opening_at' => 'datetime', 'extended_deadline' => 'datetime', 'is_archived' => 'boolean'];
    }
}
