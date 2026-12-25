
@extends('layouts.app')

@section('title', 'Course Students - SMARTLEARN')

@section('content')

<div class="td-dashboard">

    {{-- Sidebar --}}
    <aside class="td-sidebar">

        <div class="td-brand">
            <h2>SmartLearn</h2>
        </div>

        <nav class="td-nav">
            <a href="{{ route('teacher.dashboard') }}">Dashboard</a>

            <a href="{{ route('teacher.courses.index') }}"
               class="{{ request()->routeIs('teacher.courses.*') ? 'active' : '' }}">
                Course Management
            </a>

            <a href="{{ route('teacher.lessons.index') }}">
                Lessons Management
            </a>

            <a href="{{ route('teacher.ai-assist.index') }}">
                AI Assist
            </a>

            <a href="{{ route('teacher.students.index') }}">
                Students
            </a>

            <a href="{{ route('teacher.quizzes.index') }}">
                Quizzes
            </a>

            <a href="{{ route('teacher.assignments.index') }}">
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

        {{-- Header --}}
        <header class="td-header">
            <div class="td-profile">
                <div class="td-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>Teacher</strong>
                    <p>{{ auth()->user()->name }}</p>
                </div>
            </div>
        </header>

        <div class="qm-page">

            {{-- Page Heading --}}
            <div class="qm-heading">
                <div>
                    <h1>Course Students</h1>
                    <p>View students enrolled in this course.</p>
                </div>

                <a href="{{ route('teacher.courses.index') }}"
                   class="qm-create-button">
                    ← Back to Courses
                </a>
            </div>

            {{-- Course Information --}}
            <div class="qm-table-container" style="padding: 24px; margin-bottom: 24px;">

                <h2>{{ $course->title }}</h2>

                <p style="margin-top: 12px;">
                    Total Students:
                    <strong>{{ $course->enrollments->count() }}</strong>
                </p>

            </div>

            {{-- Student List --}}
            <div class="qm-table-container">

                <h2 style="padding: 20px 20px 0;">
                    Enrolled Students
                </h2>

                @if ($course->enrollments->isEmpty())

                    <p style="padding: 20px;">
                        No students have enrolled in this course yet.
                    </p>

                @else

                    <table class="qm-table">

                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Enrollment Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($course->enrollments as $enrollment)

                                <tr>
                                    <td>
                                        <strong>
                                            {{ $enrollment->student->name }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $enrollment->student->email }}
                                    </td>

                                    <td>
                                        {{ $enrollment->created_at
                                            ? $enrollment->created_at->format('M d, Y')
                                            : '—' }}
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>

                @endif

            </div>

        </div>

    </main>

</div>

@endsection
