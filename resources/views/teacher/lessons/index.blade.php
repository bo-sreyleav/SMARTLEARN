@extends('layouts.app')

@section('title', 'Lesson Management - SMARTLEARN')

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

        {{-- Header --}}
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

        {{-- Page Heading --}}
        <section class="lm-page-heading">

            <div>
                <h1>Lesson Management</h1>
                <p>Create, organize and manage your course lessons.</p>
            </div>

            <a href="{{ route('teacher.lessons.create') }}"
               class="lm-add-button">
                + Add New Lesson
            </a>

        </section>

        {{-- Lessons Table --}}
        <section class="lm-table-container">

            <table class="lm-table">

                <thead>
                    <tr>
                        <th>Lesson Title</th>
                        <th>Course</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td class="lm-title">Introduction to Biology</td>
                        <td>Introduction to Biology</td>
                        <td>20 min</td>
                        <td>
                            <span class="lm-status published">Published</span>
                        </td>
                        <td>
                            <a href="{{ route('teacher.lessons.edit', 1) }}"
                               class="lm-edit-button">
                                Edit
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="lm-title">Basic Cell Structure</td>
                        <td>Introduction to Biology</td>
                        <td>30 min</td>
                        <td>
                            <span class="lm-status published">Published</span>
                        </td>
                        <td>
                            <a href="{{ route('teacher.lessons.edit', 2) }}"
                               class="lm-edit-button">
                                Edit
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="lm-title">Writing an Introduction</td>
                        <td>English Writing Skills</td>
                        <td>25 min</td>
                        <td>
                            <span class="lm-status published">Published</span>
                        </td>
                        <td>
                            <a href="{{ route('teacher.lessons.edit', 3) }}"
                               class="lm-edit-button">
                                Edit
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="lm-title">Introduction to Algebra</td>
                        <td>Basic Mathematics</td>
                        <td>35 min</td>
                        <td>
                            <span class="lm-status draft">Draft</span>
                        </td>
                        <td>
                            <a href="{{ route('teacher.lessons.edit', 4) }}"
                               class="lm-edit-button">
                                Edit
                            </a>
                        </td>
                    </tr>

                </tbody>

            </table>

        </section>

    </main>

</div>

@endsection
