
@extends('layouts.app')

@section('title', 'Course Management - SmartLearn')

@section('content')
<div class="td-dashboard">

    {{-- Sidebar --}}
    <aside class="td-sidebar">
        <div class="td-brand">
            <h2>SmartLearn</h2>
        </div>

        <nav class="td-nav">
            <a href="{{ route('teacher.dashboard') }}"
               class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('teacher.courses.index') }}"
               class="{{ request()->routeIs('teacher.courses.*') ? 'active' : '' }}">
                Course Management
            </a>

            <a href="{{ route('teacher.lessons.index') }}"
               class="{{ request()->routeIs('teacher.lessons.*') ? 'active' : '' }}">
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
            <div>
                <h1>Course Management</h1>
                <p>Manage your courses and organize their lessons.</p>
            </div>

            <a href="{{ route('teacher.courses.create') }}"
               class="cm-new-course-button">
                + New Course
            </a>
        </header>

        @if (session('success'))
            <div class="cm-success-message">
                {{ session('success') }}
            </div>
        @endif

        <section class="cm-course-section">

            <div class="cm-section-heading">
                <div>
                    <h2>Your Courses</h2>
                    <p>Choose a course to manage its lessons, students, and details.</p>
                </div>

                <span>{{ $courses->count() }} courses</span>
            </div>

            @if ($courses->count() > 0)

                <div class="cm-table-wrapper">
                    <table class="cm-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Students</th>
                                <th>Lessons</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($courses as $course)
                                <tr>
                                    <td>
                                        <div class="cm-course-name">
                                            <strong>{{ $course->title }}</strong>

                                            <small>
                                                {{ $course->description
                                                    ? \Illuminate\Support\Str::limit($course->description, 65)
                                                    : 'No description added yet' }}
                                            </small>
                                        </div>
                                    </td>

                                    <td>{{ $course->enrollments_count ?? 0 }}</td>

                                    <td>—</td>

                                    <td>
                                        @if ($course->is_published)
                                            <span class="cm-status cm-status-published">
                                                Published
                                            </span>
                                        @else
                                            <span class="cm-status cm-status-draft">
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="cm-actions">

                                            <a href="{{ route('teacher.courses.lessons', $course->id) }}"
                                               class="cm-edit-button">
                                                Manage Lessons
                                            </a>

                                            <a href="{{ route('teacher.courses.edit', $course->id) }}"
                                               class="cm-secondary-button">
                                                Edit
                                            </a>

                                            <a href="{{ route('teacher.courses.students', $course->id) }}"
                                               class="cm-secondary-button">
                                                Students
                                            </a>

                                            @if (!$course->is_published)
                                                <form action="{{ route('teacher.courses.publish', $course->id) }}"
                                                      method="POST">
                                                    @csrf

                                                    <button type="submit"
                                                            class="cm-publish-button">
                                                        Publish
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="cm-empty-state">
                    <h3>No courses yet</h3>

                    <p>
                        Create your first course to start organizing
                        lessons for your students.
                    </p>

                    <a href="{{ route('teacher.courses.create') }}"
                       class="cm-new-course-button">
                        + Create Your First Course
                    </a>
                </div>

            @endif

        </section>

    </main>
</div>
@endsection
