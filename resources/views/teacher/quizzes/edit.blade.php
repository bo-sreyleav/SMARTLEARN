@extends('layouts.app')

@section('title', 'Edit Quiz - SMARTLEARN')

@section('content')

<div class="td-dashboard">

    {{-- Sidebar --}}
    <aside class="td-sidebar">
        <div class="td-brand">
            <h2>SmartLearn</h2>
        </div>

        <nav class="td-nav">
            <a href="{{ route('teacher.dashboard') }}">Dashboard</a>

            <a href="{{ route('teacher.courses.index') }}">
                Course Management
            </a>

            <a href="{{ route('teacher.lessons.index') }}">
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

    {{-- Main Content --}}
    <main class="td-main">

        <header class="td-header">
            <h2>Teacher</h2>

            <div class="td-profile">
                <div class="td-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>
            </div>
        </header>

        <section class="cc-page-heading">
            <div>
                <h1>Edit Quiz</h1>
                <p>Update your quiz information.</p>
            </div>
        </section>

        <section class="cc-form-container">

            <form action="#" method="POST">
                @csrf
                @method('PUT')

                <div class="cc-form-group">
                    <label for="title">Quiz Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="Biology Chapter 1 Quiz"
                        placeholder="Enter quiz title"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="course_id">Select Course</label>
                    <select id="course_id" name="course_id" required>
                        <option value="1" selected>Introduction to Biology</option>
                        <option value="2">English Writing Skills</option>
                        <option value="3">Basic Mathematics</option>
                        <option value="4">World History</option>
                    </select>
                </div>

                <div class="cc-form-group">
                    <label for="description">Quiz Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="7"
                        placeholder="Describe this quiz..."
                    >Test your knowledge of Biology Chapter 1.</textarea>
                </div>

                <div class="cc-form-group">
                    <label for="questions">Number of Questions</label>
                    <input
                        type="number"
                        id="questions"
                        name="questions"
                        value="10"
                        min="1"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="time_limit">Time Limit (minutes)</label>
                    <input
                        type="number"
                        id="time_limit"
                        name="time_limit"
                        value="30"
                        min="1"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="passing_score">Passing Score (%)</label>
                    <input
                        type="number"
                        id="passing_score"
                        name="passing_score"
                        value="60"
                        min="0"
                        max="100"
                        required
                    >
                </div>

                <div class="cc-form-actions">
                    <a href="{{ route('teacher.quizzes.index') }}"
                       class="cc-back-button">
                        Cancel
                    </a>

                    <button type="submit" class="cc-submit-button">
                        Save Changes
                    </button>
                </div>

            </form>

        </section>

    </main>
</div>

@endsection
