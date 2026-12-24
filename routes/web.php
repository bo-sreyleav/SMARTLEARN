<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\Teacher\CourseController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\ProgressController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\StudentAssignmentController;


// SMARTLEARN Public Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');
// Display login page.
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Process login.
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

// Logout.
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

// Student Dashboard - only logged-in users can access

Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('student.dashboard');
Route::get('/student/courses', [StudentCourseController::class, 'index'])
    ->middleware('auth')
    ->name('student.courses.index');
Route::get('/student/courses/{id}', [StudentCourseController::class, 'show'])
    ->middleware('auth')
    ->name('student.courses.show');
Route::post('/student/courses/{courseId}/enroll', [ProgressController::class, 'store'])
    ->middleware('auth')
    ->name('student.courses.enroll');
Route::get('/student/progress', [ProgressController::class, 'index'])
    ->middleware('auth')
    ->name('student.progress.index');

// Student Assignments - logged-in students only
Route::middleware('auth')->group(function () {

    Route::get('/student/assignments', function () {
        return view('student.assignments.index');
    })->name('student.assignments.index');

    Route::get('/student/assignments/{id}', function ($id) {
        return view('student.assignments.show');
    })->name('student.assignments.show');

    Route::get('/student/assignments/{id}/selected', function ($id) {
        return view('student.assignments.selected');
    })->name('student.assignments.selected');

    Route::post('/student/assignments/{id}/selected', function ($id) {
        return view('student.assignments.selected');
    })->name('student.assignments.select');

    Route::get('/student/assignments/{id}/submitted', function ($id) {
        return view('student.assignments.submitted');
    })->name('student.assignments.submitted');

});

Route::get('/student/assignments/{id}', function ($id) {
    return view('student.assignments.show');
});

Route::get('/student/assignments/{id}/selected', function ($id) {
    return view('student.assignments.selected');
});

Route::post('/student/assignments/{id}/selected', function ($id) {
    return view('student.assignments.selected');
});

Route::get('/student/assignments/{id}/submitted', function ($id) {
    return view('student.assignments.submitted');
});

Route::get('/student/lessons/7', function () {
    return view('student.lessons.show');
})->middleware('auth')->name('student.lessons.show');

Route::get('/student/quizzes/biology-quiz-4', function () {
    return view('student.quizzes.show');
})->middleware('auth')->name('student.quizzes.show');

// Teacher Course Management - teachers only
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

    // Show edit course form
    Route::get('/teacher/courses/{id}/edit', [CourseController::class, 'edit'])
    ->name('teacher.courses.edit');

    // Save course updates
    Route::put('/teacher/courses/{id}', [CourseController::class, 'update'])
    ->name('teacher.courses.update');
});
