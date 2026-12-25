@extends('layouts.app')

@section('title', 'View Assignment - SMARTLEARN')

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
                    <h1>Assignment Details</h1>
                    <p>View assignment information and student submissions.</p>
                </div>

                <a href="{{ route('teacher.assignments.index') }}"
                   class="qm-create-button">
                    ← Back to Assignments
                </a>
            </div>

            {{-- Assignment Information --}}
            <div class="cc-form-container">

                <h2>Biology Chapter 1 Essay</h2>

                <p>
                    Review the assignment information and student submission progress.
                </p>

                <div class="cc-form-group">
                    <label>Course</label>
                    <p>Introduction to Biology</p>
                </div>

                <div class="cc-form-group">
                    <label>Assignment Description</label>
                    <p>
                        Write an essay explaining the basic concepts of biology
                        and the importance of studying living organisms.
                    </p>
                </div>

                <div class="cc-form-group">
                    <label>Instructions</label>
                    <p>
                        Submit your essay as a PDF or Word document.
                        Your work should be clear, organized, and supported
                        by relevant examples.
                    </p>
                </div>

                <div class="cc-form-group">
                    <label>Due Date</label>
                    <p>December 28, 2026</p>
                </div>

                <div class="cc-form-group">
                    <label>Total Marks</label>
                    <p>100 Marks</p>
                </div>

                <div class="cc-form-group">
                    <label>Status</label>
                    <p>
                        <span class="qm-status qm-published">
                            Published
                        </span>
                    </p>
                </div>

            </div>

            {{-- Student Submissions --}}
            <div class="cc-form-container">

                <h2>Student Submissions</h2>
                <p>24 of 32 students have submitted their assignments.</p>

                <div class="qm-table-container">
                    <table class="qm-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Submission Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Sara Johnson</td>
                                <td>Dec 26, 2026</td>
                                <td>
                                    <span class="qm-status qm-published">
                                        Submitted
                                    </span>
                                </td>
                                <td>
                                   <a href="{{ route('teacher.assignments.review', 1) }}"  class="qm-action"> Review</a>
                                </td>
                            </tr>

                            <tr>
                                <td>Dara Smith</td>
                                <td>Dec 27, 2026</td>
                                <td>
                                    <span class="qm-status qm-published">
                                        Submitted
                                    </span>
                                </td>
                                <td>
                                  <a href="{{ route('teacher.assignments.review', 1) }}"  class="qm-action"> Review</a>
                                </td>
                            </tr>

                            <tr>
                                <td>Vann Lee</td>
                                <td>Not submitted</td>
                                <td>
                                    <span class="qm-status qm-draft">
                                        Pending
                                    </span>
                                </td>
                                <td>
                                    <span class="qm-action">—</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </section>

    </main>
</div>

@endsection
