<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\Teacher\CourseController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\ProgressController;
use App\Http\Controllers\Teacher\TeacherDashboardController;

// SMARTLEARN Public Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Authentication
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'update'])
    ->middleware('guest')
    ->name('password.update');

// Student Dashboard
Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('student.dashboard');

// Student Courses
Route::get('/student/courses', [StudentCourseController::class, 'index'])
    ->middleware('auth')
    ->name('student.courses.index');

Route::get('/student/courses/{id}', [StudentCourseController::class, 'show'])
    ->middleware('auth')
    ->name('student.courses.show');

Route::post('/student/courses/{courseId}/enroll', [ProgressController::class, 'store'])
    ->middleware('auth')
    ->name('student.courses.enroll');

// Student Progress
Route::get('/student/progress', [ProgressController::class, 'index'])
    ->middleware('auth')
    ->name('student.progress.index');

// Student Lessons
Route::middleware('auth')->group(function () {

    Route::get('/student/lessons', function () {
        return view('student.lessons.index');
    })->name('student.lessons.index');

    Route::get('/student/lessons/{id}', function ($id) {
        return view('student.lessons.show', [
            'lessonId' => $id
        ]);
    })->whereNumber('id')->name('student.lessons.show');

});

// Student Quizzes
Route::middleware('auth')->group(function () {

    Route::get('/student/quizzes', function () {
        return view('student.quizzes.index');
    })->name('student.quizzes.index');

    Route::get('/student/quizzes/biology-quiz-4', function () {
        return view('student.quizzes.show');
    })->name('student.quizzes.show');

    Route::get('/student/quizzes/{quiz}/details', function ($quiz) {
        return view('student.quizzes.details');
    })->name('student.quizzes.details');

    Route::get('/student/quizzes/{quiz}/result', function ($quiz) {
        return view('student.quizzes.result');
    })->name('student.quizzes.result');

});

// Student Assignments
Route::middleware('auth')->group(function () {

    Route::get('/student/assignments', function () {
        return view('student.assignments.index');
    })->name('student.assignments.index');

    Route::get('/student/assignments/{id}', function ($id) {
        return view('student.assignments.show');
    })->whereNumber('id')->name('student.assignments.show');

    Route::get('/student/assignments/{id}/selected', function ($id) {
        return view('student.assignments.selected');
    })->whereNumber('id')->name('student.assignments.selected');

    Route::post('/student/assignments/{id}/selected', function ($id) {
        return view('student.assignments.selected');
    })->whereNumber('id')->name('student.assignments.select');

    Route::get('/student/assignments/{id}/submitted', function ($id) {
        return view('student.assignments.submitted');
    })->whereNumber('id')->name('student.assignments.submitted');

    Route::get('/student/assignments/{id}/graded', function ($id) {
        return view('student.assignments.graded');
    })->whereNumber('id')->name('student.assignments.graded');

});

// Teacher Course Management
Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get('/teacher/courses', [CourseController::class, 'index'])
        ->name('teacher.courses.index');

    Route::get('/teacher/courses/create', [CourseController::class, 'create'])
        ->name('teacher.courses.create');

    Route::post('/teacher/courses', [CourseController::class, 'store'])
        ->name('teacher.courses.store');

    Route::post('/teacher/courses/{id}/publish', [CourseController::class, 'publish'])
        ->name('teacher.courses.publish');

    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])
        ->name('teacher.dashboard');

    Route::get('/teacher/courses/{id}/students', [CourseController::class, 'students'])
        ->name('teacher.courses.students');

    Route::get('/teacher/courses/{id}/edit', [CourseController::class, 'edit'])
        ->name('teacher.courses.edit');

    Route::put('/teacher/courses/{id}', [CourseController::class, 'update'])
        ->name('teacher.courses.update');

    Route::get('/teacher/lessons', function () {
    return view('teacher.lessons.index');
        })->name('teacher.lessons.index');

   Route::get('/teacher/lessons/create', function () {
    $courses = \App\Models\Course::where('teacher_id', auth()->id())
        ->latest()
        ->get();

    return view('teacher.lessons.create', compact('courses'));
})->name('teacher.lessons.create');


    Route::get('/teacher/ai-assist', function () {
    return view('teacher.ai-assist.index');
})->name('teacher.ai-assist.index');

    Route::get('/teacher/students', function () {
    return view('teacher.students.index');
})->name('teacher.students.index');

    Route::get('/teacher/quizzes', function () {
    return view('teacher.quizzes.index');
})->name('teacher.quizzes.index');

    Route::get('/teacher/quizzes/create', function () {
    return view('teacher.quizzes.create');
})->name('teacher.quizzes.create');

    Route::get('/teacher/quizzes/{id}/edit', function ($id) {
    return view('teacher.quizzes.edit');
})->name('teacher.quizzes.edit');

    Route::get('/teacher/quizzes/{id}', function ($id) {
    return view('teacher.quizzes.show');
})->name('teacher.quizzes.show');

    Route::get('/teacher/assignments', function () {
    return view('teacher.assignments.index');
})->name('teacher.assignments.index');

    Route::get('/teacher/assignments/create', function () {
    return view('teacher.assignments.create');
})->name('teacher.assignments.create');

    // View Assignment
Route::get('/teacher/assignments/{id}', function ($id) {
    return view('teacher.assignments.show');
})->name('teacher.assignments.show');

// Edit Assignment
Route::get('/teacher/assignments/{id}/edit', function ($id) {
    return view('teacher.assignments.edit');
})->name('teacher.assignments.edit');

    Route::get('/teacher/assignments/review/{id}', function ($id) {
    return view('teacher.assignments.review');
})->name('teacher.assignments.review');

    Route::get('/teacher/lessons/{id}/edit', function ($id) {
    return view('teacher.lessons.edit');
})->name('teacher.lessons.edit');

// Manage lessons for a specific course
Route::get('/teacher/courses/{id}/lessons', function ($id) {

    $course = \App\Models\Course::where('teacher_id', auth()->id())
        ->findOrFail($id);

    return view('teacher.lessons.course', compact('course'));

})->name('teacher.courses.lessons');











});
