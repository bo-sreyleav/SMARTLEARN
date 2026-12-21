<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\Teacher\CourseController;

Route::get('/', function () {
    return view('welcome');
});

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

// Student Dashboard - only logged-in users can access
Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('student.dashboard');


// Teacher Course Management - teachers only
Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get('/teacher/courses', [CourseController::class, 'index'])
        ->name('teacher.courses.index');

    Route::get('/teacher/courses/create', [CourseController::class, 'create'])
        ->name('teacher.courses.create');

    Route::post('/teacher/courses', [CourseController::class, 'store'])
        ->name('teacher.courses.store');

});
