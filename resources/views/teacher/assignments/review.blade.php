@extends('layouts.app')

@section('title', 'Review Assignment - SMARTLEARN')

@section('content')

<div class="td-dashboard">

    {{-- Sidebar --}}
    <aside class="td-sidebar">
        <div class="td-brand">
            <h2>SmartLearn</h2>
        </div>

        <nav class="td-nav">
            <a href="{{ route('teacher.dashboard') }}">Dashboard</a>

            <a href="{{ route('teacher.courses.index') }}">Course Management</a>

            <a href="{{ route('teacher.lessons.index') }}">Lessons Management</a>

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

    {{-- Main Content --}}
    <main class="td-main">

        <header class="td-header">
            <h2>Teacher</h2>

            <div class="td-profile">
                <div class="td-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <section class="qm-page">

            {{-- Page Heading --}}
            <div class="qm-heading">
                <div>
                    <h1>Review Assignment</h1>
                    <p>Check student work, give marks and provide feedback.</p>
                </div>

                <a href="{{ route('teacher.assignments.index') }}"
                   class="qm-create-button">
                    ← Back to Assignments
                </a>
            </div>

            {{-- Student Information --}}
            <div class="cc-form-container">
{{-- Student Submission --}}
<div class="ra-submission-card">

    <div class="ra-card-heading">
        <h2>Student Submission</h2>
        <p>Review the student's information and submitted work.</p>
    </div>

    <div class="ra-info-grid">

        <div class="ra-info-item">
            <label>Student Name</label>
            <p>Sara Johnson</p>
        </div>

        <div class="ra-info-item">
            <label>Student Email</label>
            <p>sara@example.com</p>
        </div>

        <div class="ra-info-item">
            <label>Assignment</label>
            <p>Biology Chapter 1 Essay</p>
        </div>

        <div class="ra-info-item">
            <label>Course</label>
            <p>Introduction to Biology</p>
        </div>

        <div class="ra-info-item">
            <label>Submission Date</label>
            <p>December 26, 2026</p>
        </div>

        <div class="ra-file-item">
            <label>Submitted File</label>
            <p>
                <a href="#" class="ra-file-link">
                    Biology_Essay.pdf
                </a>
            </p>
        </div>

    </div>
</div>


           
{{-- Grading Form --}}
<div class="ra-submission-card ra-grading-card">

    <div class="ra-card-heading">
        <h2>Grade Student</h2>
        <p>Enter the student's marks and feedback below.</p>
    </div>

    <form action="#" method="POST">
        @csrf

        <div class="ra-grade-field">
            <label for="marks">Marks Obtained</label>
            <input
                type="number"
                id="marks"
                name="marks"
                min="0"
                max="100"
                placeholder="Enter marks (0-100)"
                required
            >
            <small>Enter a score between 0 and 100.</small>
        </div>

        <div class="ra-grade-field">
            <label for="feedback">Teacher Feedback</label>
            <textarea
                id="feedback"
                name="feedback"
                rows="6"
                placeholder="Write feedback to help the student improve..."
                required
            ></textarea>
        </div>

        <div class="ra-grade-actions">
            <a href="{{ route('teacher.assignments.index') }}" class="ra-cancel-button">
                Cancel
            </a>

            <button type="button" class="ra-submit-button"
                onclick="alert('Grade submission will be available when the backend is connected.')">
                Submit Grade
            </button>
        </div>
    </form>

</div>


        </section>

    </main>
</div>

@endsection
