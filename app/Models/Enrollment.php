<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
    ];

    // An enrollment belongs to one student
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // An enrollment belongs to one course
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}