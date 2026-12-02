<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = ['from_path', 'to_url', 'status_code'];

    protected function casts(): array
    {
        return ['last_hit_at' => 'datetime'];
    }
}
