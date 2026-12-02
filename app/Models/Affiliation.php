<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affiliation extends Model
{
    protected $fillable = ['legacy_id', 'name', 'name_hi', 'acronym', 'place', 'country'];
}
