
@extends('layouts.app')

@section('title', 'Reset Password - SmartLearn')

@section('content')

<div class="reset-screen">

    {{-- LEFT PURPLE SECTION --}}
    <div class="reset-left">

        <a href="{{ route('home') }}" class="reset-brand">
            SmartLearn
        </a>

        <div class="reset-left-content">
            <h1>
                Create a new password.
            </h1>

            <p>
                Choose a strong password to keep your learning
                account secure.
            </p>
        </div>

        <div class="reset-footer">
            Royal University of Phnom Penh
        </div>

    </div>


    {{-- RIGHT WHITE SECTION --}}
    <div class="reset-right">

        <div class="reset-form-container">

            <div class="reset-heading">
                <h2>Reset your password</h2>

                <p>
                    Enter and confirm your new password below.
                </p>
            </div>

            {{-- ERROR MESSAGES --}}
            @if ($errors->any())
                <div class="reset-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}"
                >

                <div class="reset-field">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        placeholder="you@school.edu"
                        required
                        autofocus
                    >
                </div>

                <div class="reset-field">
                    <label for="password">New Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your new password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="reset-field">
                    <label for="password_confirmation">
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your new password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="reset-button">
                    Reset Password
                </button>

            </form>

            <div class="reset-login">
                Remember your password?
                <a href="{{ route('login') }}">Back to login</a>
            </div>

        </div>

    </div>

</div>

@endsection
