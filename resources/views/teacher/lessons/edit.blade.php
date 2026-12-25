
@extends('layouts.app')

@section('title', 'Edit Lesson - SMARTLEARN')

@section('content')

<div class="td-dashboard">

    <aside class="td-sidebar">
        <div class="td-brand">
            <h2>SmartLearn</h2>
        </div>

        <nav class="td-nav">
            <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
            <a href="{{ route('teacher.courses.index') }}">Course Management</a>
            <a href="{{ route('teacher.lessons.index') }}" class="active">Lessons Management</a>
            <a href="{{ route('teacher.ai-assist.index') }}">AI Assist</a>
            <a href="{{ route('teacher.students.index') }}">Students</a>
            <a href="{{ route('teacher.quizzes.index') }}">Quizzes</a>
            <a href="{{ route('teacher.assignments.index') }}">Assignments</a>
        </nav>

        <div class="td-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </aside>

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
                <h1>Edit Lesson</h1>
                <p>Update your lesson information.</p>
            </div>
        </section>

        <section class="cc-form-container">

            <form id="edit-lesson-form">
                @csrf
                @method('PUT')

                <div class="cc-form-group">
                    <label for="title">Lesson Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="Introduction to Biology"
                        placeholder="Enter lesson title"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="course_id">Select Course</label>

                    <select id="course_id" name="course_id" required>
                        <option value="">Choose a course</option>
                        <option value="1">Python</option>
                        <option value="2">JAVA</option>
                        <option value="3">HTML Basics</option>
                        <option value="4">GIT - GITHUB</option>
                    </select>
                </div>

                <div class="cc-form-group">
                    <label for="description">Lesson Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe what students will learn..."
                    ></textarea>
                </div>

                <div class="cc-form-group">
                    <label for="video_url">Lesson Video URL</label>
                    <input
                        type="url"
                        id="video_url"
                        name="video_url"
                        placeholder="Paste a YouTube video link"
                    >
                    <small>Paste a YouTube link to preview the lesson video below.</small>
                </div>

                <div class="cc-form-group">
                    <label>Video Preview</label>

                    <div id="edit-video-placeholder" style="padding: 35px; background: #f3f6fb; border-radius: 10px; text-align: center;">
                        Paste a YouTube link above to preview your lesson video.
                    </div>

                    <div id="edit-video-preview" style="display: none;">
                        <iframe
                            id="edit-video-frame"
                            width="100%"
                            height="315"
                            src=""
                            title="Lesson video preview"
                            frameborder="0"
                            allowfullscreen
                            style="border-radius: 10px;"
                        ></iframe>
                    </div>

                    <p id="edit-video-error" style="display: none; color: #dc2626;">
                        Please enter a valid YouTube video link.
                    </p>
                </div>

                <div class="cc-form-group">
                    <label for="duration">Duration (minutes)</label>
                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        min="1"
                        placeholder="Enter lesson duration"
                    >
                </div>

                <div class="cc-form-actions">
                    <a href="{{ route('teacher.lessons.index') }}"
                       class="cc-back-button">
                        Cancel
                    </a>

                 <button type="button" id="edit-save-button" class="cc-submit-button">
                Save Changes
            </button>
                </div>

            </form>

        </section>

    </main>
</div>

@endsection
