<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    // Display courses enrolled by the logged-in student
    public function index()
    {
        $enrollments = Enrollment::with('course')
            ->where('student_id', Auth::id())
            ->latest()
            ->get();

        return view('student.enrollments.index', compact('enrollments'));
    }
    // Enroll the logged-in student in a course
    public function store($courseId)
    {
        // Find a published course
        $course = Course::where('is_published', true)
            ->findOrFail($courseId);

        // Check whether the student is already enrolled
        $alreadyEnrolled = Enrollment::where('student_id', Auth::id())
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            return redirect()
                ->route('student.courses.show', $course->id)
                ->with('error', 'You are already enrolled in this course.');
        }

        // Save the enrollment
        Enrollment::create([
            'student_id' => Auth::id(),
            'course_id' => $course->id,
        ]);

        return redirect()
            ->route('student.courses.show', $course->id)
            ->with('success', 'You enrolled successfully!');
    }
}