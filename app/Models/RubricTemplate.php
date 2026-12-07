<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RubricTemplate extends Model
{
    protected $fillable = ['teacher_id', 'title', 'rubric'];

    protected $casts = [
        'rubric' => 'array',
    ];
}
