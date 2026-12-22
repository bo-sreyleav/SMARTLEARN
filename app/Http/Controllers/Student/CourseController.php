<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Display all published courses
    public function index()
    {
        $courses = Course::where('is_published', true)
            ->latest()
            ->get();

        return view('student.courses.index', compact('courses'));
    }

    // Display details of one published course
public function show($id)
{
    $course = Course::where('is_published', true)
        ->findOrFail($id);

    $isEnrolled = $course->enrollments()
        ->where('student_id', Auth::id())
        ->exists();

    return view('student.courses.show', compact('course', 'isEnrolled'));

    $course = Course::where('is_published', true)
        ->findOrFail($id);

    return view('student.courses.show', compact('course'));
   
    }

}