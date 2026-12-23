
@extends('layouts.app')

@section('title', 'Register - SmartLearn')

@section('content')

<div class="login-screen">

    {{-- LEFT PURPLE SECTION --}}
    <div class="login-left">

        <a href="{{ route('home') }}" class="login-brand">
            SmartLearn
        </a>

        <div class="login-left-content">
            <h1>
                Start learning today.<br>
                Build your future.
            </h1>

            <p>
                Join SmartLearn to access courses, quizzes and assignments.
                Learn new skills and grow together with our learning community.
            </p>
        </div>

        <div class="login-footer">
            RUPP
        </div>

    </div>

    {{-- RIGHT WHITE SECTION --}}
    <div class="login-right">

        <div class="login-form-container">

            <div class="login-heading">
                <h2>Create your account</h2>
                <p>Sign up to start your learning journey.</p>
            </div>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="login-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- REGISTRATION FORM --}}
            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="login-field">
                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autofocus
                    >
                </div>

                <div class="login-field">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@school.edu"
                        required
                    >
                </div>

                <div class="login-field">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        required
                    >
                </div>

                <div class="login-field">
                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Create Account
                </button>

            </form>

            <div class="login-register">
                Already have an account?
                <a href="{{ route('login') }}">
                    Log in
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
