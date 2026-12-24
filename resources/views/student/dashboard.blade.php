
@extends('layouts.app')

@section('title', 'Student Dashboard - SMARTLEARN')

@section('content')

@vite('resources/css/student-dashboard.css')

<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('student.courses.index') }}">
                Courses
            </a>

            <a href="{{ route('student.courses.index') }}">
                Lessons
            </a>

            <a href="{{ route('student.courses.index') }}">
                Quizzes
            </a>

            <a href="{{ route('student.enrollments.index') }}">
                Enrolled Courses
            </a>

            <a href="{{ route('student.enrollments.index') }}">
                Pending Assignments
            </a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sd-logout">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- Main Content --}}
    <main class="sd-main">

        {{-- Topbar --}}
        <header class="sd-topbar">

            <div class="sd-search">
                <svg class="sd-search-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>

                <input type="search" placeholder="Search courses...">
            </div>

            <div class="sd-topbar-right">

                {{-- Notification --}}
                <button type="button"
                        class="sd-notification-button"
                        aria-label="Notifications"
                        title="Notifications">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>

                    <span class="sd-notification-dot"></span>
                </button>

                {{-- Student Profile --}}
                <div class="sd-profile">

                    <div class="sd-avatar">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>

                    <span class="sd-profile-name">
                        {{ $student->name }}
                    </span>

                </div>

            </div>

        </header>

        {{-- Welcome --}}
        <section class="sd-welcome">
            <h1>Welcome back, {{ $student->name }}</h1>
            <p>You have 3 assignments due this week. Keep going!</p>
        </section>

        {{-- Statistics --}}
        <section class="sd-stats">

            <div class="sd-stat">
                <div class="sd-stat-label">Assignments</div>
                <div class="sd-stat-value">6</div>
            </div>

            <div class="sd-stat">
                <div class="sd-stat-label">Progress</div>
                <div class="sd-stat-value">3</div>
            </div>

            <div class="sd-stat">
                <div class="sd-stat-label">Average Grade</div>
                <div class="sd-stat-value">85%</div>
            </div>

            <div class="sd-stat">
                <div class="sd-stat-label">Quizzes Completed</div>
                <div class="sd-stat-value">12</div>
            </div>

        </section>

        {{-- Continue Learning --}}
        <section class="sd-section">

            <div class="sd-section-heading">
                <h2>Continue Learning</h2>

                <a href="{{ route('student.courses.index') }}">
                    See all courses →
                </a>
            </div>

            <div class="sd-courses">

                <article class="sd-course">
                    <div class="sd-course-icon">🧬</div>
                    <h3>Introduction to Biology</h3>

                    <div class="sd-course-meta">
                        Lesson 7 of 10 · Dr. Rivera
                    </div>

                    <div class="sd-progress-info">
                        <span>70% complete</span>
                        <span>70%</span>
                    </div>

                    <div class="sd-progress-track">
                        <div class="sd-progress-fill" style="width: 70%"></div>
                    </div>
                </article>

                <article class="sd-course">
                    <div class="sd-course-icon">📖</div>
                    <h3>English Writing Skills</h3>

                    <div class="sd-course-meta">
                        Lesson 4 of 10 · Mr. Chen
                    </div>

                    <div class="sd-progress-info">
                        <span>40% complete</span>
                        <span>40%</span>
                    </div>

                    <div class="sd-progress-track">
                        <div class="sd-progress-fill" style="width: 40%"></div>
                    </div>
                </article>

                <article class="sd-course">
                    <div class="sd-course-icon">📐</div>
                    <h3>Basic Mathematics</h3>

                    <div class="sd-course-meta">
                        Lesson 9 of 10 · Ms. Dara
                    </div>

                    <div class="sd-progress-info">
                        <span>90% complete</span>
                        <span>90%</span>
                    </div>

                    <div class="sd-progress-track">
                        <div class="sd-progress-fill" style="width: 90%"></div>
                    </div>
                </article>

            </div>
        </section>

        {{-- Deadlines and Grades --}}
        <section class="sd-lower-grid">

            <div class="sd-panel">
                <h2>Upcoming Deadlines</h2>

                <div class="sd-list-item">
                    <div>
                        <p>Essay draft · English Writing</p>
                        <small>Assignment</small>
                    </div>
                    <span class="sd-date">Tomorrow</span>
                </div>

                <div class="sd-list-item">
                    <div>
                        <p>Quiz 2 · Basic Mathematics</p>
                        <small>Quiz</small>
                    </div>
                    <span class="sd-date">Friday</span>
                </div>

                <div class="sd-list-item">
                    <div>
                        <p>Lab report · Biology</p>
                        <small>Assignment</small>
                    </div>
                    <span class="sd-date">Friday</span>
                </div>
            </div>

            <div class="sd-panel">
                <h2>Recent Grades</h2>

                <div class="sd-list-item">
                    <div>
                        <p>Quiz 2 · Basic Mathematics</p>
                        <small>Recent quiz result</small>
                    </div>
                    <span class="sd-grade">90 / 100</span>
                </div>

                <div class="sd-list-item">
                    <div>
                        <p>Assignment 1 · Biology</p>
                        <small>Recent assignment result</small>
                    </div>
                    <span class="sd-grade">82 / 100</span>
                </div>
            </div>

        </section>

    </main>

</div>

@endsection
