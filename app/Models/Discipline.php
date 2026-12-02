<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discipline extends Model
{
    protected $fillable = ['legacy_id', 'slug', 'name', 'name_hi'];
}
