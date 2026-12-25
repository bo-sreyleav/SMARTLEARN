@extends('layouts.app')

@section('title', 'My Lessons - SMARTLEARN')

@section('content')

@vite([
    'resources/css/student-dashboard.css',
    'resources/css/student-lessons.css',
    'resources/js/student-lessons.js'
])

<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}">Dashboard</a>
            <a href="{{ url('/student/courses') }}">Courses</a>
            <a href="{{ url('/student/lessons') }}" class="active">Lessons</a>
            <a href="{{ url('/student/quizzes') }}">Quizzes</a>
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

        <div class="sl-list-content">

            {{-- Page Heading --}}
            <div class="sl-list-heading">
                <div>
                    <h1>My Lessons</h1>
                    <p>Continue learning and track your lesson progress.</p>
                </div>
            </div>

            {{-- Course Information --}}
            <section class="sl-course-header">

                <div>
                    <span class="sl-course-category">Biology</span>
                    <h2>Introduction to Biology</h2>
                    <p>Teacher: Dr. Rivera · 10 Lessons</p>
                </div>

                <div class="sl-course-progress">
                    <span>Course Progress</span>
                    <strong>70%</strong>

                    <div class="sl-progress-track">
                        <div class="sl-progress-fill"></div>
                    </div>
                </div>

            </section>

            {{-- Course Lessons --}}
            <section class="sl-list-section">

                <div class="sl-list-section-heading">
                    <h2>Course Lessons</h2>
                    <span>7 of 10 lessons</span>
                </div>

                {{-- Lesson Filters --}}
                <div class="sl-filter-buttons">
                    <button type="button" class="active" data-filter="all">
                        All
                    </button>

                    <button type="button" data-filter="completed">
                        Completed
                    </button>

                    <button type="button" data-filter="in-progress">
                        In Progress
                    </button>

                    <button type="button" data-filter="upcoming">
                        Upcoming
                    </button>
                </div>

                {{-- Lesson List --}}
                <div class="sl-lesson-list">

                    {{-- Lesson 1 --}}
                    <article class="sl-lesson-item" data-status="completed">

                        <div class="sl-lesson-number">01</div>

                        <div class="sl-lesson-info">
                            <h3>Introduction to Biology</h3>
                            <p>Learn the basics of biology and living organisms.</p>
                        </div>

                        <span class="sl-lesson-status completed">
                            Completed
                        </span>

                        <a href="{{ url('/student/lessons/1') }}"
                           class="sl-open-lesson">
                            Review
                        </a>

                    </article>

                    {{-- Lesson 2 --}}
                    <article class="sl-lesson-item" data-status="completed">

                        <div class="sl-lesson-number">02</div>

                        <div class="sl-lesson-info">
                            <h3>Scientific Method</h3>
                            <p>Understand observation, experiments, and conclusions.</p>
                        </div>

                        <span class="sl-lesson-status completed">
                            Completed
                        </span>

                        <a href="{{ url('/student/lessons/2') }}"
                           class="sl-open-lesson">
                            Review
                        </a>

                    </article>

                    {{-- Lesson 3 --}}
                    <article class="sl-lesson-item" data-status="completed">

                        <div class="sl-lesson-number">03</div>

                        <div class="sl-lesson-info">
                            <h3>Matter and Energy</h3>
                            <p>Explore matter, energy, and their role in living systems.</p>
                        </div>

                        <span class="sl-lesson-status completed">
                            Completed
                        </span>

                        <a href="{{ url('/student/lessons/3') }}"
                           class="sl-open-lesson">
                            Review
                        </a>

                    </article>

                    {{-- Lesson 4 --}}
                    <article class="sl-lesson-item" data-status="completed">

                        <div class="sl-lesson-number">04</div>

                        <div class="sl-lesson-info">
                            <h3>Cells</h3>
                            <p>Discover cell structures and their functions.</p>
                        </div>

                        <span class="sl-lesson-status completed">
                            Completed
                        </span>

                        <a href="{{ url('/student/lessons/4') }}"
                           class="sl-open-lesson">
                            Review
                        </a>

                    </article>

                    {{-- Lesson 5 --}}
                    <article class="sl-lesson-item" data-status="completed">

                        <div class="sl-lesson-number">05</div>

                        <div class="sl-lesson-info">
                            <h3>Cell Membranes</h3>
                            <p>Learn how substances move across cell membranes.</p>
                        </div>

                        <span class="sl-lesson-status completed">
                            Completed
                        </span>

                        <a href="{{ url('/student/lessons/5') }}"
                           class="sl-open-lesson">
                            Review
                        </a>

                    </article>

                    {{-- Lesson 6 --}}
                    <article class="sl-lesson-item current"
                             data-status="in-progress">

                        <div class="sl-lesson-number">06</div>

                        <div class="sl-lesson-info">
                            <h3>Cell Division</h3>
                            <p>Understand how cells grow and divide.</p>
                        </div>

                        <span class="sl-lesson-status in-progress">
                            In Progress
                        </span>

                        <a href="{{ url('/student/lessons/6') }}"
                           class="sl-open-lesson">
                            Continue
                        </a>

                    </article>

                    {{-- Lesson 7 --}}
                    <article class="sl-lesson-item" data-status="upcoming">

                        <div class="sl-lesson-number">07</div>

                        <div class="sl-lesson-info">
                            <h3>Genetics</h3>
                            <p>Explore genes, DNA, and inheritance.</p>
                        </div>

                        <span class="sl-lesson-status upcoming">
                            Upcoming
                        </span>

                        <a href="#"
                           class="sl-open-lesson disabled">
                            Locked
                        </a>

                    </article>

                </div>

            </section>

        </div>

    </main>

</div>

@endsection
