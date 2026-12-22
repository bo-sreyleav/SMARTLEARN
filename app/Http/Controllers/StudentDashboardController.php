<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        // Get the currently logged-in student
        $student = Auth::user();

       $enrolledCoursesCount = $student->enrollments()->count();

        // Display the student dashboard page
        return view('student.dashboard', compact(
            'student',
            'enrolledCoursesCount'
            ));
    }
}
