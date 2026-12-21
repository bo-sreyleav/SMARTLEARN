<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Display the registration page.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Process a new user registration.
     */
    public function register(Request $request)
    {
        // Validate the information submitted by the user.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create the new user.
        // The database automatically assigns the role "student".
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Log the new user in automatically.
        Auth::login($user);

        // Regenerate the session ID for security.
        $request->session()->regenerate();

        // Redirect to the home page after registration.
        return redirect('/');
    }
}
