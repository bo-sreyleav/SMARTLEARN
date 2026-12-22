<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    // Fields that can be assigned when creating a course
    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'teacher_id',
        'is_published',
    ];

    // A course belongs to the teacher who created it
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // A course can have many student enrollments
public function enrollments(): HasMany
{
    return $this->hasMany(Enrollment::class, 'course_id');
}

}
