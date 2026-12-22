<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Display the login page.
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Process the login form.
    public function login(Request $request)
    {
        // Validate the submitted information.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check the email and password.
        if (Auth::attempt($credentials)) {

            // Regenerate session for security.
            $request->session()->regenerate();

            // Redirect users according to their role.
            if (Auth::user()->role === 'student') {
                return redirect()->route('student.dashboard');
            }

            if (Auth::user()->role === 'teacher') {
                return redirect()->route('teacher.dashboard');
            }

            return redirect('/');
        }

        // Return an error if login fails.
        return back()->withErrors([
            'email' => 'The email or password is incorrect.',
        ])->onlyInput('email');
    }

    // Log the user out.
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}