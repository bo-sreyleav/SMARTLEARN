@extends('layouts.app')

@section('title', 'My Quizzes - SMARTLEARN')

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
        <div class="sq-list-content">

            {{-- Page Heading --}}
            <div class="sq-list-heading">
                <div>
                    <h1>My Quizzes</h1>
                    <p>View your quizzes and track your results.</p>
                </div>
            </div>

            {{-- Summary Cards --}}
            <section class="sq-summary">

                <div class="sq-summary-card">
                    <span>Available</span>
                    <h2>3</h2>
                </div>

                <div class="sq-summary-card">
                    <span>In Progress</span>
                    <h2>1</h2>
                </div>

                <div class="sq-summary-card">
                    <span>Completed</span>
                    <h2>2</h2>
                </div>

            </section>

            {{-- Quiz List --}}
            <section class="sq-list-section">

                <div class="sq-list-section-heading">
                    <h2>Available quizzes</h2>
                </div>

                <div class="sq-list-grid">

                    {{-- Biology Quiz --}}
                    <article class="sq-list-card">

                        <div class="sq-list-card-top">
                            <span class="sq-course-label biology-label">
                                Biology
                            </span>

                            <span class="sq-list-status available">
                                Available
                            </span>
                        </div>

                        <h3>Biology Quiz 4</h3>
                        <p>Introduction to Biology</p>

                        <div class="sq-quiz-meta">
                            <span>10 Questions</span>
                            <span>10 Minutes</span>
                        </div>

                        <div class="sq-quiz-teacher">
                            Teacher: Dr. Rivera
                        </div>

                        <a href="{{ url('/student/quizzes/biology-quiz-4/details') }}"
                           class="sq-view-quiz">
                            View Quiz
                        </a>

                    </article>

                    {{-- English Quiz --}}
                    <article class="sq-list-card">

                        <div class="sq-list-card-top">
                            <span class="sq-course-label english-label">
                                English
                            </span>

                            <span class="sq-list-status available">
                                Available
                            </span>
                        </div>

                        <h3>English Quiz 2</h3>
                        <p>English Writing Skills</p>

                        <div class="sq-quiz-meta">
                            <span>10 Questions</span>
                            <span>15 Minutes</span>
                        </div>

                        <div class="sq-quiz-teacher">
                            Teacher: Mr. Chen
                        </div>

                        <a href="#" class="sq-view-quiz">
                            View Quiz
                        </a>

                    </article>

                    {{-- Mathematics Quiz --}}
                    <article class="sq-list-card">

                        <div class="sq-list-card-top">
                            <span class="sq-course-label math-label">
                                Mathematics
                            </span>

                            <span class="sq-list-status completed">
                                Completed
                            </span>
                        </div>

                        <h3>Math Quiz 3</h3>
                        <p>Basic Mathematics</p>

                        <div class="sq-quiz-meta">
                            <span>15 Questions</span>
                            <span>20 Minutes</span>
                        </div>

                        <div class="sq-quiz-teacher">
                            Teacher: Ms. Dara
                        </div>

                            <a href="{{ url('/student/quizzes/biology-quiz-4/result') }}"
                            class="sq-view-quiz secondary">
                                View Result
                            </a>

                    </article>

                </div>
            </section>

        </div>
    </main>

</div>

@endsection
