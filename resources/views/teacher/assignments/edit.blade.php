@extends('layouts.app')

@section('title', 'Edit Assignment - SMARTLEARN')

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
                    <h1>Edit Assignment</h1>
                    <p>Update assignment information and instructions.</p>
                </div>

                <a href="{{ route('teacher.assignments.index') }}"
                   class="qm-create-button">
                    ← Back to Assignments
                </a>
            </div>

            {{-- Edit Form --}}
            <div class="cc-form-container">

                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="cc-form-group">
                        <label for="title">Assignment Title</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="Mathematics Exercises"
                            required
                        >
                    </div>

                    <div class="cc-form-group">
                        <label for="course">Select Course</label>
                        <select id="course" name="course" required>
                            <option value="Introduction to Biology">
                                Introduction to Biology
                            </option>
                            <option value="English Writing Skills">
                                English Writing Skills
                            </option>
                            <option value="Basic Mathematics" selected>
                                Basic Mathematics
                            </option>
                            <option value="World History">
                                World History
                            </option>
                        </select>
                    </div>

                    <div class="cc-form-group">
                        <label for="description">Assignment Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            required
                        >Complete the mathematics exercises covering the topics learned in class.</textarea>
                    </div>

                    <div class="cc-form-group">
                        <label for="instructions">Instructions</label>
                        <textarea
                            id="instructions"
                            name="instructions"
                            rows="4"
                        >Answer all questions and show your calculations clearly. Submit your work as a PDF or Word document.</textarea>
                    </div>

                    <div class="cc-form-group">
                        <label for="due_date">Due Date</label>
                        <input
                            type="date"
                            id="due_date"
                            name="due_date"
                            value="2027-01-05"
                            required
                        >
                    </div>

                    <div class="cc-form-group">
                        <label for="total_marks">Total Marks</label>
                        <input
                            type="number"
                            id="total_marks"
                            name="total_marks"
                            value="100"
                            min="1"
                            required
                        >
                    </div>

                    <div class="cc-form-group">
                        <label for="attachment">Upload New Attachment (Optional)</label>

                        <div class="cc-upload-box">
                            <div class="cc-upload-icon">↑</div>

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
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>
</div>

@endsection
