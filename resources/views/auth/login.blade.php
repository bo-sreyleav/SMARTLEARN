@extends('layouts.app')

@section('title', 'Login - SMARTLEARN')

@section('content')

<div class="container">

    <div class="card create-course">

        <h1>SMARTLEARN</h1>

        <h2>Welcome Back!</h2>

        <p>Login to continue your learning journey.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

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
                placeholder="Enter your password"
                required
            >

            <button type="submit" class="btn">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>

    </div>

</div>

@endsection
