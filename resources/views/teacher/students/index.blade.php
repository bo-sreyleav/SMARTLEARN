@extends('layouts.app')

@section('title', 'Students - SMARTLEARN')

@section('content')

<div class="td-dashboard">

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

        <section class="st-page-heading">

            <div>
                <h1>My Students</h1>
                <p>View and manage students enrolled in your courses.</p>
            </div>

        </section>

        <section class="st-stats">

            <div class="st-stat-card">
                <span>Total Students</span>
                <h2>86</h2>
            </div>

            <div class="st-stat-card">
                <span>Active Students</span>
                <h2>78</h2>
            </div>

            <div class="st-stat-card">
                <span>Total Courses</span>
                <h2>4</h2>
            </div>

        </section>

        <section class="st-table-container">

            <div class="st-table-heading">
                <h2>Student List</h2>
            </div>

            <div class="st-table-scroll">

                <table class="st-table">

                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="st-name">Sara Johnson</td>
                            <td>sara@example.com</td>
                            <td>Introduction to Biology</td>
                            <td>
                                <span class="st-status active">Active</span>
                            </td>
                            <td>
                                <a href="#" class="st-view-button">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="st-name">Dara Smith</td>
                            <td>dara@example.com</td>
                            <td>English Writing Skills</td>
                            <td>
                                <span class="st-status active">Active</span>
                            </td>
                            <td>
                                <a href="#" class="st-view-button">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="st-name">Vann Lee</td>
                            <td>vann@example.com</td>
                            <td>Basic Mathematics</td>
                            <td>
                                <span class="st-status active">Active</span>
                            </td>
                            <td>
                                <a href="#" class="st-view-button">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="st-name">Mina Brown</td>
                            <td>mina@example.com</td>
                            <td>World History</td>
                            <td>
                                <span class="st-status inactive">Inactive</span>
                            </td>
                            <td>
                                <a href="#" class="st-view-button">View</a>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

@endsection
