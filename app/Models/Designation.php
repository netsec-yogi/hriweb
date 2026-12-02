<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    /** Legacy people-listing URL segments, in display order. */
    public const GROUPS = [
        'fac' => 'Faculty', 'adjunct-fac' => 'Adjunct Faculty', 'visit-fac' => 'Visiting Faculty/Scientist',
        'pdf' => 'Postdoctoral Fellows', 'grad-stu' => 'Graduate Students', 'msc-stu' => 'M.Sc. Students', 'staff' => 'Administrative & Technical Staff',
    ];

    protected $fillable = ['legacy_id', 'name', 'name_hi', 'group', 'rank'];
}
