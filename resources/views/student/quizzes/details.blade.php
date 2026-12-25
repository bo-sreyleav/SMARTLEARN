@extends('layouts.app')

@section('title', 'Biology Quiz 4 - SMARTLEARN')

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

        <div class="sq-details-content">

            {{-- Breadcrumb --}}
            <div class="sq-details-breadcrumb">
                <a href="{{ url('/student/quizzes') }}">Quizzes</a>
                <span>/</span>
                <span>Biology Quiz 4</span>
            </div>

            {{-- Heading --}}
            <div class="sq-details-heading">
                <span class="sq-course-label biology-label">Biology</span>
                <h1>Biology Quiz 4</h1>
                <p>Introduction to Biology · Dr. Rivera</p>
            </div>

            {{-- Quiz Information --}}
            <section class="sq-details-card">

                <h2>Quiz Information</h2>

                <div class="sq-details-info-grid">

                    <div class="sq-details-info-item">
                        <span>Questions</span>
                        <strong>10 Questions</strong>
                    </div>

                    <div class="sq-details-info-item">
                        <span>Time Limit</span>
                        <strong>10 Minutes</strong>
                    </div>

                    <div class="sq-details-info-item">
                        <span>Total Marks</span>
                        <strong>100 Points</strong>
                    </div>

                    <div class="sq-details-info-item">
                        <span>Attempts Allowed</span>
                        <strong>1 Attempt</strong>
                    </div>

                </div>

            </section>

            {{-- Instructions --}}
            <section class="sq-details-card">

                <h2>Instructions</h2>

                <ul class="sq-details-instructions">
                    <li>Read each question carefully before selecting your answer.</li>
                    <li>Each question has four answer options.</li>
                    <li>Select only one answer for each question.</li>
                    <li>You have 10 minutes to complete this quiz.</li>
                    <li>Review your answers before submitting.</li>
                    <li>Once submitted, you cannot change your answers.</li>
                </ul>

            </section>

            {{-- Start Quiz --}}
            <div class="sq-details-start-section">

                <p>Make sure you are ready before starting the quiz.</p>

                <a href="{{ url('/student/quizzes/biology-quiz-4') }}"
                   class="sq-start-quiz-button">
                    Start Quiz
                </a>

            </div>

        </div>

    </main>

</div>

@endsection
