
@extends('layouts.app')

@section('title', 'My Progress - SMARTLEARN')

@section('content')

@vite([
    'resources/css/student-dashboard.css',
    'resources/css/student-progress.css'
])

<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>


            <nav class="sd-nav">
                <a href="{{ route('student.dashboard') }}">Dashboard</a>

                <a href="{{ route('student.courses.index') }}">Courses</a>

                <a href="{{ route('student.lessons.index') }}">Lessons</a>

                <a href="{{ route('student.quizzes.index') }}">Quizzes</a>

                <a href="{{ route('student.assignments.index') }}">Assignments</a>

                <a href="{{ route('student.progress.index') }}" class="active">Progress</a>
            </nav>


        <div class="sd-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
               <button type="submit" class="sa-logout">Logout</button>
            </form>
        </div>

    </aside>

    {{-- Main Content --}}
    <main class="sd-main">

        {{-- Topbar --}}
    

        {{-- Progress Content --}}
        <div class="sp-content">

            <div class="sp-heading">
                <h1>My Progress</h1>
                <p>Updated automatically as you finish lessons, quizzes and assignments.</p>
            </div>

            {{-- Overview --}}
            <section class="sp-stats">

                <div class="sp-stat-card">
                    <div class="sp-stat-icon blue"></div>
                    <p>Overall progress</p>
                    <h2>68%</h2>

                    <div class="sp-progress-track">
                        <div class="sp-progress-fill" style="width: 68%"></div>
                    </div>
                </div>

                <div class="sp-stat-card">
                    <div class="sp-stat-icon purple"></div>
                    <p>Average grade</p>
                    <h2>85%</h2>
                    <span class="sp-stat-note">Across completed assessments</span>
                </div>

                <div class="sp-stat-card">
                    <div class="sp-stat-icon green"></div>
                    <p>Lessons completed</p>
                    <h2>38</h2>
                    <span class="sp-stat-note">Lessons finished</span>
                </div>

            </section>

            {{-- Progress by Course --}}
            <section class="sp-section">

                <div class="sp-section-heading">
                    <h2>Progress by course</h2>
                </div>

                <div class="sp-course-list">

                    <article class="sp-course-card">
                        <div class="sp-course-top">
                            <div class="sp-course-icon biology">B</div>
                            <div class="sp-course-info">
                                <h3>Introduction to Biology</h3>
                                <p>Course progress</p>
                            </div>
                            <strong>70%</strong>
                        </div>

                        <div class="sp-progress-track">
                            <div class="sp-progress-fill" style="width: 70%"></div>
                        </div>
                    </article>

                    <article class="sp-course-card">
                        <div class="sp-course-top">
                            <div class="sp-course-icon english">E</div>
                            <div class="sp-course-info">
                                <h3>English Writing Skills</h3>
                                <p>Course progress</p>
                            </div>
                            <strong>40%</strong>
                        </div>

                        <div class="sp-progress-track">
                            <div class="sp-progress-fill" style="width: 40%"></div>
                        </div>
                    </article>

                    <article class="sp-course-card">
                        <div class="sp-course-top">
                            <div class="sp-course-icon math">M</div>
                            <div class="sp-course-info">
                                <h3>Basic Mathematics</h3>
                                <p>Course progress</p>
                            </div>
                            <strong>90%</strong>
                        </div>

                        <div class="sp-progress-track">
                            <div class="sp-progress-fill" style="width: 90%"></div>
                        </div>
                    </article>

                </div>

            </section>

            {{-- Grades --}}
            <section class="sp-section">

                <div class="sp-section-heading">
                    <h2>Grades from teachers</h2>
                </div>

                <div class="sp-grades-list">

                    <div class="sp-grade-row">
                        <div class="sp-grade-icon quiz">Q</div>

                        <div class="sp-grade-info">
                            <h3>Quiz 2 · Mathematics</h3>
                            <p>Recent quiz result</p>
                        </div>

                        <strong>90 <small>/ 100</small></strong>
                    </div>

                    <div class="sp-grade-row">
                        <div class="sp-grade-icon assignment">A</div>

                        <div class="sp-grade-info">
                            <h3>Assignment 1 · Biology</h3>
                            <p>Recent assignment result</p>
                        </div>

                        <strong>82 <small>/ 100</small></strong>
                    </div>

                    <div class="sp-grade-row">
                        <div class="sp-grade-icon essay">E</div>

                        <div class="sp-grade-info">
                            <h3>Essay 1 · English</h3>
                            <p>Recent assignment result</p>
                        </div>

                        <strong>88 <small>/ 100</small></strong>
                    </div>

                </div>

            </section>

        </div>

    </main>

</div>

@endsection
