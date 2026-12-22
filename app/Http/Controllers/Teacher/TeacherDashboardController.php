<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $teacherId = Auth::id();

        // Count all courses created by this teacher
        $totalCourses = Course::where('teacher_id', $teacherId)->count();

        // Count published courses
        $publishedCourses = Course::where('teacher_id', $teacherId)
            ->where('is_published', true)
            ->count();

        // Count draft courses
        $draftCourses = Course::where('teacher_id', $teacherId)
            ->where('is_published', false)
            ->count();

        return view('teacher.dashboard', compact(
            'totalCourses',
            'publishedCourses',
            'draftCourses'
        ));
    }
}