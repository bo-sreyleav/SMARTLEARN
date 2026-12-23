
@extends('layouts.app')

@section('title', 'Login - SmartLearn')

@section('content')

<div class="login-screen">

    {{-- LEFT SIDE --}}
    <div class="login-left">

        <a href="{{ route('home') }}" class="login-brand">
            SmartLearn
        </a>

        <div class="login-left-content">
            <h1>
                Learn at your pace.<br>
                Teach with less effort.
            </h1>

            <p>
                Courses, quizzes and assignments in one place
                for students, teachers and admins.
            </p>
        </div>

        <div class="login-footer">
            RUPP
        </div>

    </div>


    {{-- RIGHT SIDE --}}
    <div class="login-right">

        <div class="login-form-container">

            <div class="login-heading">
                <h2>Welcome back</h2>
                <p>Log in to continue to your dashboard.</p>
            </div>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="login-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- LOGIN FORM --}}
            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="login-field">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@school.edu"
                        required
                        autofocus
                    >
                </div>

                <div class="login-field">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <div class="login-options">

                    <label class="remember-option">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        <span>Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Forgot password?
                    </a>

                </div>

                <button type="submit" class="login-button">
                    Log in
                </button>

            </form>

            <div class="login-register">
                New to SmartLearn?
                <a href="{{ route('register') }}">
                    Create an account
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
