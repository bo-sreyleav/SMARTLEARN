@extends('layouts.app')

@section('title', 'Quizzes Management')

@section('content')
<div class="td-dashboard">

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
            <form method="POST" action="{{ route('logout') }}">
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
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <section class="qm-page">

            <div class="qm-heading">
                <div>
                    <h1>Quizzes Management</h1>
                    <p>Create and manage quizzes for your courses.</p>
                </div>

               <a href="{{ route('teacher.quizzes.create') }}" class="qm-create-button">
                    + Create Quiz
               </a>
            </div>

            <div class="qm-table-container">
                <table class="qm-table">
                    <thead>
                        <tr>
                            <th>Quiz Title</th>
                            <th>Course</th>
                            <th>Questions</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Biology Chapter 1 Quiz</td>
                            <td>Introduction to Biology</td>
                            <td>10</td>
                            <td><span class="qm-status qm-published">Published</span></td>
                            <td><a href="{{ route('teacher.quizzes.show', 1) }}"
                             class="qm-action">
                             View
                            </a></td>
                        </tr>

                        <tr>
                            <td>English Writing Quiz</td>
                            <td>English Writing Skills</td>
                            <td>15</td>
                            <td><span class="qm-status qm-draft">Draft</span></td>
                            <td><a href="{{ route('teacher.quizzes.edit', 1) }}" class="qm-action">Edit</a></td>
                                                   
                        </tr>

                        <tr>
                            <td>Basic Mathematics Quiz</td>
                            <td>Basic Mathematics</td>
                            <td>12</td>
                            <td><span class="qm-status qm-published">Published</span></td>
                            <td><a href="{{ route('teacher.quizzes.show', 1) }}"
                            class="qm-action">
                             View
                            </a></td>
                        </tr>

                        <tr>
                            <td>World History Quiz</td>
                            <td>World History</td>
                            <td>8</td>
                            <td><span class="qm-status qm-draft">Draft</span></td>
                              <td><a href="{{ route('teacher.quizzes.edit', 1) }}" class="qm-action">Edit</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>
    </main>
</div>
@endsection
