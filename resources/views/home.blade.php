
@extends('layouts.app')

@section('title', 'SMARTLEARN - Learn Anything')

@section('content')

<header class="site-header">
    <a href="{{ route('home') }}" class="logo">SmartLearn</a>

    <nav class="main-nav">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('student.courses.index') }}">Courses</a>
        <a href="#features">Resources</a>
    </nav>
    

    <div class="nav-actions">
        @auth
            @if (Auth::user()->role === 'teacher')
                <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('student.dashboard') }}">Dashboard</a>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-signup">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}" class="nav-signup">Sign up</a>
        @endauth
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Learn anything. Teach everyone. One place.</h1>

        <p>
            Discover a smarter way to learn, teach, and manage
            education in one connected platform.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('register') }}" class="primary-btn">
                Get started free
            </a>

            <a href="{{ route('student.courses.index') }}" class="outline-btn">
                Explore Courses
            </a>
        </div>
    </div>

    <div class="course-preview">
        <div class="preview-image"></div>
        <h3>Introduction to Biology</h3>
        <div class="progress-bar">
            <div class="progress-fill"></div>
     
</section>

<section class="features-section" id="features">
    <h2>Explore Our Learning Platform</h2>

    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon icon-blue"></span>
            <h3>Courses and lessons</h3>
            <p>Organized lessons with videos, text and downloadable files.</p>
        </div>

        <div class="feature-card">
            <span class="feature-icon icon-green"></span>
            <h3>Quizzes</h3>
            <p>Auto-graded quizzes with instant results.</p>
        </div>

        <div class="feature-card">
            <span class="feature-icon icon-yellow"></span>
            <h3>Assignments</h3>
            <p>Upload, submit, review and grade in one flow.</p>
        </div>

        <div class="feature-card">
            <span class="feature-icon icon-mint"></span>
            <h3>Progress tracking</h3>
            <p>See grades and completion for every course.</p>
        </div>
    </div>
</section>

<section class="audience-section">
    <h2>Who Is SmartLearn For?</h2>

    <div class="audience-grid">
        <div class="audience-card student-card">
            <h3>Students</h3>
            <p>Join courses, take quizzes, submit work and follow your progress.</p>
        </div>

        <div class="audience-card teacher-card">
            <h3>Teachers</h3>
            <p>Create courses, upload materials, use AI to draft posts, and grade.</p>
        </div>
    </div>
</section>

<section class="cta-section">
    <div>
        <h2>Start Your Learning Journey Today!</h2>
        <p>Join SmartLearn and experience a better way to learn and teach.</p>
    </div>

    <a href="{{ route('register') }}" class="cta-button">
        Create your account
    </a>
</section>

<footer class="site-footer">
    <span>SmartLearn LMS</span>
    <span>RUPP</span>
</footer>

@endsection
