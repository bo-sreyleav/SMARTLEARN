@extends('layouts.app')

@section('title', 'Quiz Result - SMARTLEARN')

@section('content')

@vite([
    'resources/css/student-dashboard.css',
    'resources/css/student-quizzes.css'
])

<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}">Dashboard</a>
            <a href="{{ url('/student/courses') }}">Courses</a>
           <a href="{{ route('student.lessons.index') }}"
            class="{{ request()->routeIs('student.lessons.index') ? 'active' : '' }}">
                Lessons
            </a>
            <a href="{{ url('/student/quizzes') }}" class="active">Quizzes</a>
            <a href="{{ url('/student/assignments') }}">Assignments</a>
            <a href="{{ url('/student/progress') }}">Progress</a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sq-logout">Logout</button>
            </form>
        </div>

    </aside>

    {{-- Main Content --}}
    <main class="sd-main">

        <div class="sq-result-content">

            {{-- Breadcrumb --}}
            <div class="sq-details-breadcrumb">
                <a href="{{ url('/student/quizzes') }}">Quizzes</a>
                <span>/</span>
                <span>Biology Quiz 4 Result</span>
            </div>

            {{-- Result Header --}}
            <div class="sq-result-heading">

                <h1>Biology Quiz 4</h1>

                <p>Introduction to Biology · Dr. Rivera</p>
            </div>

            {{-- Score Card --}}
            <section class="sq-final-score-card">

                <span class="sq-score-label">Your Final Score</span>

                <div class="sq-final-score">
                    80<span>/100</span>
                </div>

                <div class="sq-score-status">Great job! You passed.</div>

                <p>You have successfully completed this quiz.</p>

            </section>

            {{-- Result Summary --}}
            <section class="sq-result-summary">

                <div class="sq-result-stat">
                    <span>Correct Answers</span>
                    <strong class="correct-value">8</strong>
                </div>

                <div class="sq-result-stat">
                    <span>Incorrect Answers</span>
                    <strong class="incorrect-value">2</strong>
                </div>

                <div class="sq-result-stat">
                    <span>Total Questions</span>
                    <strong>10</strong>
                </div>

                <div class="sq-result-stat">
                    <span>Time Taken</span>
                    <strong>08:42</strong>
                </div>

            </section>

            {{-- Actions --}}
            <div class="sq-result-actions">

                <a href="{{ url('/student/courses/3') }}"
                   class="sq-result-primary-button">
                    Back to Course
                </a>

                <a href="{{ url('/student/quizzes') }}"
                   class="sq-result-secondary-button">
                    View All Quizzes
                </a>

            </div>

        </div>

    </main>

</div>

@endsection
