<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'attachment',
        'course_id',

        // AI
        'is_ai',
        'assignment_type',   // classic or ai
        'rubrics',           // JSON
        'ai_prompt',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'rubrics' => 'array',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function isAi(): bool
    {
        return $this->assignment_type === 'ai';
    }

    public function isClassic(): bool
    {
        return $this->assignment_type === 'classic';
    }
}
