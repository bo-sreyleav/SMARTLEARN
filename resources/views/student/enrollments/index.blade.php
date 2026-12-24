
@extends('layouts.app')

@section('title', 'My Courses - SMARTLEARN')

@section('content')

@vite(['resources/css/student-dashboard.css', 'resources/css/student-my-courses.css'])

<div class="student-dashboard">

    {{-- Sidebar: Keep the same as Student Dashboard --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}">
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

            <a href="{{ route('student.enrollments.index') }}" class="active">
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

                <button type="button"
                        class="sd-notification-button"
                        aria-label="Notifications">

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

                <div class="sd-profile">
                    <div class="sd-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <span class="sd-profile-name">
                        {{ auth()->user()->name }}
                    </span>
                </div>

            </div>
        </header>

        {{-- Page Heading --}}
        <section class="sd-my-courses-heading">
            <div>
                <h1>My Courses</h1>
                <p>Keep learning and continue your progress.</p>
            </div>
        </section>

        {{-- Course Summary --}}
        <section class="sd-my-courses-summary">
            <div>
                <span class="sd-summary-number">
                    {{ $enrollments->count() }}
                </span>
                <span class="sd-summary-label">Enrolled courses</span>
            </div>
        </section>

        {{-- Course Filters: visual design for now --}}
        <div class="sd-course-filters">
            <button type="button" class="active">All</button>
            <button type="button">In progress</button>
            <button type="button">Completed</button>
        </div>

        {{-- Course Cards --}}
        @if ($enrollments->isEmpty())

            <div class="sd-empty-courses">
                <h2>No enrolled courses yet</h2>
                <p>You haven't enrolled in any courses. Browse courses to start learning.</p>

                <a href="{{ route('student.courses.index') }}">
                    Browse Courses
                </a>
            </div>

        @else

            <section class="sd-my-course-grid">

                @foreach ($enrollments as $enrollment)

                    <article class="sd-my-course-card">

                        <div class="sd-my-course-image">
                            <span>📚</span>
                        </div>

                        <div class="sd-my-course-content">

                            <h2>{{ $enrollment->course->title }}</h2>

                            <p class="sd-my-course-description">
                                {{ $enrollment->course->description ?? 'Continue learning and developing your skills.' }}
                            </p>

                            <div class="sd-my-course-meta">
                                10 lessons
                            </div>

                            <div class="sd-my-course-progress">
                                <span>Progress</span>
                                <span>Not available yet</span>
                            </div>

                            <div class="sd-my-course-progress-track">
                                <div class="sd-my-course-progress-fill"
                                     style="width: 0%">
                                </div>
                            </div>

                            <a href="{{ route('student.courses.show', $enrollment->course->id) }}"
                               class="sd-my-course-open">
                                Open
                            </a>

                        </div>

                    </article>

                @endforeach

            </section>

        @endif

    </main>

</div>

@endsection
