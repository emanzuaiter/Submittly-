<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Assignment;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'file',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'reviewed_by_teacher' => 'boolean',

    ];



    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // ✅ الإضافة المطلوبة
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}
