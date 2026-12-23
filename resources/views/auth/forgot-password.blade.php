
@extends('layouts.app')

@section('title', 'Forgot Password - SmartLearn')

@section('content')

<div class="login-screen">

    {{-- LEFT PURPLE SECTION --}}
    <div class="login-left">

        <a href="{{ route('home') }}" class="login-brand">
            SmartLearn
        </a>

        <div class="login-left-content">
            <h1>
                Don't worry.<br>
                We've got you.
            </h1>

            <p>
                Forgot your password? Enter your email address
                and we'll help you get back to your learning journey.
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
                <h2>Forgot password?</h2>
                <p>
                    Enter your registered email address to receive
                    password reset instructions.
                </p>
            </div>

            @if (session('status'))
                <div class="login-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="login-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="login-field">
                    <label for="email">Email Address</label>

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

                <button type="submit" class="login-button">
                    Send Reset Link
                </button>

            </form>

            <div class="login-register">
                Remember your password?
                <a href="{{ route('login') }}">
                    Back to login
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
