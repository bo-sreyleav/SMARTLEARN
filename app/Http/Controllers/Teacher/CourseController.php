<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Display courses created by the logged-in teacher
    public function index()
    {
        $courses = Course::where('teacher_id', Auth::id())
            ->latest()
            ->get();

        return view('teacher.courses.index', compact('courses'));
    }

    // Show the course creation form
    public function create()
    {
        return view('teacher.courses.create');
    }

    // Save a new course
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Course::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'teacher_id' => Auth::id(),
            'is_published' => false,
        ]);

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', 'Course created successfully!');
            }

        // Publish a course
    public function publish($id)
    {
        $course = Course::where('teacher_id', Auth::id())
            ->findOrFail($id);

        $course->update([
            'is_published' => true,
        ]);

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', 'Course published successfully!');
    }

     
      }

