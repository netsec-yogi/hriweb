<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['title', 'category', 'disk', 'path', 'public_path', 'mime', 'size', 'sha256', 'scan_status', 'is_public', 'uploaded_by'];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    public function url(): string
    {
        return $this->public_path ?: route('documents.show', $this);
    }
}
