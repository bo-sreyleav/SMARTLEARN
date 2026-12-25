
@extends('layouts.app')

@section('title', 'AI Assist - SMARTLEARN')

@section('content')

<div class="td-dashboard">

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

        <section class="ai-page-heading">
            <h1>AI Assist</h1>
            <p>Let AI help you create engaging learning materials.</p>
        </section>

        <section class="ai-tools-grid">

            <a href="#course-description" class="ai-tool-card">
                <div class="ai-tool-icon blue">CD</div>
                <h3>Course Description</h3>
                <p>Generate clear and engaging course descriptions.</p>
                <span>Get started →</span>
            </a>

            <a href="#lesson-content" class="ai-tool-card">
                <div class="ai-tool-icon purple">LC</div>
                <h3>Lesson Content</h3>
                <p>Create lesson explanations and learning materials.</p>
                <span>Get started →</span>
            </a>

            <a href="#quiz-generator" class="ai-tool-card">
                <div class="ai-tool-icon green">QG</div>
                <h3>Quiz Generator</h3>
                <p>Generate quiz questions for your students.</p>
                <span>Get started →</span>
            </a>

            <a href="#assignment-ideas" class="ai-tool-card">
                <div class="ai-tool-icon orange">AI</div>
                <h3>Assignment Ideas</h3>
                <p>Get ideas for useful learning assignments.</p>
                <span>Get started →</span>
            </a>

        </section>

        <section class="ai-info-panel">
            <h2>How AI Assist Works</h2>
            <p>
                Choose a tool, enter your topic and learning requirements,
                and use AI to help prepare your teaching materials.
            </p>
        </section>

    </main>
</div>

@endsection
