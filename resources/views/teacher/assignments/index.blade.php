@extends('layouts.app')

@section('title', 'Assignments Management - SMARTLEARN')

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
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <section class="qm-page">

            <div class="qm-heading">
                <div>
                    <h1>Assignments Management</h1>
                    <p>Create and manage assignments for your students.</p>
                </div>

                <a href="{{ route('teacher.assignments.create') }}"
                   class="qm-create-button">
                    + Create Assignment
                </a>
            </div>

            <div class="qm-table-container">
                <table class="qm-table">

                    <thead>
                        <tr>
                            <th>Assignment Title</th>
                            <th>Course</th>
                            <th>Due Date</th>
                            <th>Submissions</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- Assignment 1 --}}
                        <tr>
                            <td>Biology Chapter 1 Essay</td>
                            <td>Introduction to Biology</td>
                            <td>Dec 28, 2026</td>
                            <td>24 / 32</td>
                            <td>
                                <span class="qm-status qm-published">
                                    Published
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('teacher.assignments.show', 1) }}"
                                   class="qm-action">
                                    View
                                </a>
                            </td>
                        </tr>

                        {{-- Assignment 2 --}}
                        <tr>
                            <td>English Writing Practice</td>
                            <td>English Writing Skills</td>
                            <td>Dec 30, 2026</td>
                            <td>18 / 28</td>
                            <td>
                                <span class="qm-status qm-published">
                                    Published
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('teacher.assignments.show', 2) }}"
                                   class="qm-action">
                                    View
                                </a>
                            </td>
                        </tr>

                        {{-- Assignment 3 --}}
                        <tr>
                            <td>Mathematics Exercises</td>
                            <td>Basic Mathematics</td>
                            <td>Jan 05, 2027</td>
                            <td>0 / 26</td>
                            <td>
                                <span class="qm-status qm-draft">
                                    Draft
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('teacher.assignments.edit', 3) }}"
                                   class="qm-action">
                                    Edit
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </section>

    </main>
</div>

@endsection
