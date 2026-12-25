
@extends('layouts.app')

@section('title', 'Add New Lesson - SMARTLEARN')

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
                <h1>Add New Lesson</h1>
                <p>Add learning materials and video content for your students.</p>
            </div>
        </section>

        <section class="cc-form-container">

            <form id="lesson-form" enctype="multipart/form-data">

                <div class="cc-form-group">
                    <label for="course_id">Select Course</label>
                    <select id="course_id" name="course_id" required>
                        <option value="">Choose a course</option>

                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ old('course_id', request('course_id')) == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="cc-form-group">
                    <label for="title">Lesson Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="e.g. Introduction to Cell Division"
                        required
                    >
                </div>

                <div class="cc-form-group">
                    <label for="description">Lesson Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Explain what students will learn in this lesson..."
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

                    <div id="video-placeholder"
                         style="width:100%; aspect-ratio:16/9; background:#f1f5f9; border:1px dashed #cbd5e1; border-radius:10px; display:flex; align-items:center; justify-content:center; text-align:center; padding:20px; color:#64748b;">
                        Paste a YouTube link above to preview your lesson video.
                    </div>

                    <div id="video-preview"
                         style="display:none; width:100%; aspect-ratio:16/9; overflow:hidden; border-radius:10px; background:#000;">
                        <iframe
                            id="video-frame"
                            width="100%"
                            height="100%"
                            src=""
                            title="Lesson Video Preview"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <p id="video-error"
                       style="display:none; color:#dc2626; font-size:13px; margin-top:8px;">
                        Please enter a valid YouTube video link.
                    </p>
                </div>

                <div class="cc-form-group">
                    <label for="materials">Lesson Materials (PDF)</label>
                    <input
                        type="file"
                        id="materials"
                        name="materials"
                        accept=".pdf,application/pdf"
                    >
                    <small>Choose a PDF file containing lesson slides, notes, or reading materials.</small>
                </div>

                <div class="cc-form-group">
                    <label for="duration">Duration (minutes)</label>
                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        min="1"
                        placeholder="e.g. 30"
                    >
                </div>

                <div class="cc-form-actions">
                    <a href="{{ route('teacher.courses.index') }}"
                       class="cc-back-button">
                        Cancel
                    </a>

                    <button type="button" id="save-lesson-button" class="cc-submit-button">
                        Save Lesson
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

@endsection
