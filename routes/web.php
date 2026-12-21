<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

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