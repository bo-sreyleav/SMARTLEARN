@extends('layouts.app')

@section('title', 'Create Assignment - SMARTLEARN')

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
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>
            </div>
        </header>

        <section class="cc-page-heading">
            <div>
                <h1>Create New Assignment</h1>
                <p>Add a new assignment for your students.</p>
            </div>
        </section>

        <section class="cc-form-container">

            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="cc-form-group">
                    <label for="title">Assignment Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter assignment title"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="course_id">Select Course</label>
                    <select id="course_id" name="course_id" required>
                        <option value="">Choose a course</option>
                        <option value="1">Introduction to Biology</option>
                        <option value="2">English Writing Skills</option>
                        <option value="3">Basic Mathematics</option>
                        <option value="4">World History</option>
                    </select>
                </div>

                <div class="cc-form-group">
                    <label for="description">Assignment Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Describe the assignment..."
                    ></textarea>
                </div>

                <div class="cc-form-group">
                    <label for="instructions">Instructions</label>
                    <textarea
                        id="instructions"
                        name="instructions"
                        rows="5"
                        placeholder="Write instructions for students..."
                    ></textarea>
                </div>

                <div class="cc-form-group">
                    <label for="due_date">Due Date</label>
                    <input
                        type="date"
                        id="due_date"
                        name="due_date"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="total_marks">Total Marks</label>
                    <input
                        type="number"
                        id="total_marks"
                        name="total_marks"
                        min="1"
                        placeholder="Example: 100"
                        required
                    >
                </div>

             
                <div class="cc-form-group">
                    <label for="attachment">Upload Attachment (Optional)</label>

                    <div class="cc-upload-box">
                        <div class="cc-upload-icon">
                            ↑
                        </div>

                        <label for="attachment" class="cc-upload-label">
                            Click to upload your file
                        </label>

                        <p>PDF, DOC, DOCX, PPT or PPTX</p>

                        <input
                            type="file"
                            id="attachment"
                            name="attachment"
                            accept=".pdf,.doc,.docx,.ppt,.pptx"
                        >
                    </div>
                </div>


                <div class="cc-form-actions">
                    <a href="{{ route('teacher.assignments.index') }}"
                       class="cc-back-button">
                        Cancel
                    </a>

                    <button type="submit" class="cc-submit-button">
                        Create Assignment
                    </button>
                </div>

            </form>

        </section>

    </main>
</div>

@endsection
