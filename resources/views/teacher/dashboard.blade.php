@extends('layouts.app')

@section('title', 'Teacher Dashboard - SmartLearn')

@section('content')

<div class="td-dashboard">

    {{-- Sidebar --}}
    <aside class="td-sidebar">

        <div class="td-brand">
            <h2>SmartLearn</h2>
        </div>

        <nav class="td-nav">
            <a href="{{ route('teacher.dashboard') }}"
               class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('teacher.courses.index') }}"
               class="{{ request()->routeIs('teacher.courses.*') ? 'active' : '' }}">
                Course Management
            </a>

            <a href="{{ route('teacher.lessons.index') }}"
               class="{{ request()->routeIs('teacher.lessons.*') ? 'active' : '' }}">
                Lessons Management
            </a>

            <a href="{{ route('teacher.ai-assist.index') }}"
               class="{{ request()->routeIs('teacher.ai-assist.*') ? 'active' : '' }}">
                AI Assist
            </a>

            <a href="{{ route('teacher.students.index') }}"
               class="{{ request()->routeIs('teacher.students.*') ? 'active' : '' }}">
                Students
            </a>

            <a href="{{ route('teacher.quizzes.index') }}"
               class="{{ request()->routeIs('teacher.quizzes.*') ? 'active' : '' }}">
                Quizzes
            </a>

            <a href="{{ route('teacher.assignments.index') }}"
               class="{{ request()->routeIs('teacher.assignments.*') ? 'active' : '' }}">
                Assignments
            </a>
        </nav>

        <div class="td-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

    </aside>

    {{-- Main Area --}}
    <main class="td-main">

        {{-- Header --}}
        <header class="td-header">
            <div>
                <h2>Teacher</h2>
            </div>

            <div class="td-profile">
                <div class="td-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>
            </div>
        </header>

        {{-- Welcome --}}
        <section class="td-welcome">
            <h1>Welcome back, {{ Auth::user()->name }}!</h1>
            <p>You have 12 submissions waiting for review.</p>
        </section>

        {{-- Statistics --}}
        <section class="td-stats">

            <div class="td-stat-card">
                <p>Courses</p>
                <h2>{{ $totalCourses }}</h2>
            </div>

            <div class="td-stat-card">
                <p>Students</p>
                <h2>86</h2>
            </div>

            <div class="td-stat-card">
                <p>To Grade</p>
                <h2>12</h2>
            </div>

            <div class="td-stat-card">
                <p>Quizzes</p>
                <h2>7</h2>
            </div>

        </section>

        {{-- Quick Actions --}}
        <section class="td-section">

            <h2>Quick Actions</h2>

            <div class="td-actions">

                <a href="{{ route('teacher.courses.create') }}">
                    Create Course
                </a>

                <a href="{{ route('teacher.lessons.create') }}">
                    Add Lesson
                </a>

                <a href="{{ route('teacher.ai-assist.index') }}">
                    AI Assist
                </a>

                <a href="{{ route('teacher.assignments.create') }}">
                    Upload Assignment
                </a>

            </div>

        </section>

        {{-- Dashboard Bottom --}}
        <div class="td-bottom-grid">

            {{-- Submissions --}}
            <section class="td-section td-panel">

                <h2>Submissions to Review</h2>

                <div class="td-item">
                    <div>
                        <strong>Essay draft</strong>
                        <p>Sara · 2 hours ago</p>
                    </div>
                    <a href="{{ route('teacher.assignments.review', 1) }}">
                        Review
                    </a>
                </div>

                <div class="td-item">
                    <div>
                        <strong>Lab report</strong>
                        <p>Dara · 5 hours ago</p>
                    </div>
                    <a href="{{ route('teacher.assignments.review', 2) }}">
                        Review
                    </a>
                </div>

                <div class="td-item">
                    <div>
                        <strong>Essay draft</strong>
                        <p>Vann · Yesterday</p>
                    </div>
                    <a href="{{ route('teacher.assignments.review', 3) }}">
                        Review
                    </a>
                </div>

            </section>

            {{-- My Courses --}}
            <section class="td-section td-panel">

                <div class="td-section-heading">
                    <h2>My Courses</h2>
                    <a href="{{ route('teacher.courses.index') }}">
                        View All
                    </a>
                </div>

                <div class="td-course-item">
                    <strong>Introduction to Biology</strong>
                    <p>32 students</p>
                </div>

                <div class="td-course-item">
                    <strong>English Writing Skills</strong>
                    <p>28 students</p>
                </div>

                <div class="td-course-item">
                    <strong>Basic Mathematics</strong>
                    <p>26 students</p>
                </div>

            </section>

        </div>

    </main>

</div>

@endsection
