
@extends('layouts.app')

@section('title', 'Lesson 7: Cell Division - SMARTLEARN')

@vite([
    'resources/css/student-dashboard.css',
    'resources/css/student-lessons.css'
])

@section('content')
<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}">Dashboard</a>
            <a href="{{ route('student.courses.index') }}" class="active">Courses</a>
            <a href="{{ route('student.lessons.show') }}">Lessons</a>
            <a href="{{ route('student.quizzes.show') }}">Quizzes</a>
            <a href="#lesson-content">Assignments</a>
            <a href="{{ route('student.progress.index') }}">Progress</a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sl-logout-button">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- Main --}}
    <main class="sd-main">

        {{-- Lesson content --}}
        <div class="sl-content">

            <div class="sl-breadcrumb">
                <a href="{{ route('student.courses.index') }}">Courses</a>
                <span>/</span>
                <a href="{{ url('/student/courses/3') }}">Introduction to Biology</a>
                <span>/</span>
                <span>Lesson 7</span>
            </div>

            <div class="sl-page-heading">
                <h1>Lesson 7: Cell Division</h1>
            </div>

            <div class="sl-learning-layout">

                {{-- LEFT: Lesson --}}
                <section class="sl-lesson-panel" id="lesson-content">

                    <div class="sl-lesson-header">
                        <span class="sl-lesson-label">LESSON 7</span>
                        <h2>Lesson 7: Cell Division</h2>
                    </div>

                    <div class="sl-lesson-text">
                        <p>
                            This lesson introduces the process of cell division
                            and explains how cells grow, divide, and reproduce.
                            Students will learn the basic stages of cell division
                            and understand why this process is important for
                            living organisms.
                        </p>

                        <p>
                            Watch the lesson video below and review the
                            attached learning materials.
                        </p>
                    </div>

                    {{-- YouTube video --}}
                    <div class="sl-video-container">
                        <iframe
                            class="sl-video-player"
                            src="https://www.youtube.com/embed/salY_Sm6mv4"
                            title="Lesson 7: Cell Division"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                    </div>

                    {{-- PDF material --}}
                    <div class="sl-attachment">

                        <div class="sl-file-icon">PDF</div>

                        <div class="sl-file-info">
                            <h3>Lesson-7-slides.pdf</h3>
                            <p>Lesson learning material</p>
                        </div>

                        <span class="sl-download-button">
                            Download
                        </span>

                    </div>

                    {{-- Completion notice --}}
                    <div class="sl-completion-notice">
                        <span class="sl-completion-icon">i</span>
                        <p>
                            After watching this lesson, mark it as complete
                            to continue to Biology Quiz 4.
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="sl-lesson-actions">

                        <a
                            href="{{ url('/student/courses/3') }}"
                            class="sl-previous-button">
                            Previous
                        </a>

                        <a
                            href="{{ route('student.quizzes.show') }}"
                            class="sl-complete-button">
                            Mark complete and continue
                        </a>

                    </div>

                </section>

                {{-- RIGHT: Course lessons --}}
                <aside class="sl-lessons-panel" id="course-lessons">

                    <h2>Course lessons</h2>

                    <div class="sl-course-lesson">
                        <h3>Lesson 5: Cells</h3>
                        <span class="sl-status sl-done">Done</span>
                    </div>

                    <div class="sl-course-lesson">
                        <h3>Lesson 6: Membranes</h3>
                        <span class="sl-status sl-done">Done</span>
                    </div>

                    <div class="sl-course-lesson sl-active-lesson">
                        <h3>Lesson 7: Cell Division</h3>
                        <span class="sl-status sl-current">Current</span>
                    </div>

                    <div class="sl-course-lesson">
                        <h3>Lesson 8: Genetics</h3>
                        <span class="sl-status sl-upcoming">Upcoming</span>
                    </div>

                    {{-- Quiz link --}}
                    <a
                        href="{{ route('student.quizzes.show') }}"
                        class="sl-course-lesson sl-quiz-link">
                        <h3>Biology Quiz 4</h3>
                        <span class="sl-status sl-upcoming">Quiz</span>
                    </a>

                </aside>

            </div>
        </div>
    </main>
</div>
@endsection
