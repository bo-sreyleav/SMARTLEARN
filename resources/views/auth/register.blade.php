@extends('layouts.app')

@section('title', 'Register - SMARTLEARN')

@section('content')

<div class="container">

    <div class="card create-course">

        <h1>SMARTLEARN</h1>

        <h2>Create Your Account</h2>

        <p>Join SMARTLEARN and start your learning journey!</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                required
            >

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password"
                required
            >

            <label for="password_confirmation">Confirm Password</label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm your password"
                required
            >

            <button type="submit" class="btn">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>

</div>

@endsection
