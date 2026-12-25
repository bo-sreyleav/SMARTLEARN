@extends('layouts.app')

@section('title', 'View Quiz - SMARTLEARN')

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

            <a href="{{ route('teacher.students.index') }}">Students</a>

            <a href="{{ route('teacher.quizzes.index') }}"
               class="{{ request()->routeIs('teacher.quizzes.*') ? 'active' : '' }}">
                Quizzes
            </a>

            <a href="{{ route('teacher.assignments.index') }}">Assignments</a>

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
                    <h1>Quiz Details</h1>
                    <p>View quiz information and questions.</p>
                </div>

                <a href="{{ route('teacher.quizzes.index') }}"
                   class="qm-create-button">
                    ← Back to Quizzes
                </a>

            </div>

            {{-- Quiz Information --}}
            <div class="cc-form-container" style="margin-bottom: 25px;">

                <div style="margin-bottom: 25px;">
                    <h2 style="color: #1e293b; margin-bottom: 8px;">
                        Biology Chapter 1 Quiz
                    </h2>

                    <p style="color: #64748b;">
                        Quiz information and settings.
                    </p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px;">

                    <div class="cc-form-group">
                        <label>Quiz Title</label>
                        <p>Biology Chapter 1 Quiz</p>
                    </div>

                    <div class="cc-form-group">
                        <label>Course</label>
                        <p>Introduction to Biology</p>
                    </div>

                    <div class="cc-form-group">
                        <label>Number of Questions</label>
                        <p>10 Questions</p>
                    </div>

                    <div class="cc-form-group">
                        <label>Time Limit</label>
                        <p>30 Minutes</p>
                    </div>

                    <div class="cc-form-group">
                        <label>Passing Score</label>
                        <p>60%</p>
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

                <div class="cc-form-group" style="margin-top: 10px;">
                    <label>Description</label>
                    <p style="color: #475569; line-height: 1.7;">
                        Test your understanding of the basic concepts
                        of biology and living organisms.
                    </p>
                </div>

            </div>

            {{-- Quiz Questions --}}
            <div style="margin-bottom: 18px;">
                <h2 style="color: #1e293b; margin-bottom: 6px;">
                    Quiz Questions
                </h2>

                <p style="color: #64748b;">
                    Preview of the questions in this quiz.
                </p>
            </div>

            {{-- Question 1 --}}
            <div class="cc-form-container" style="margin-bottom: 18px;">

                <div style="display: flex; justify-content: space-between; gap: 12px; margin-bottom: 18px;">
                    <h3 style="color: #1e293b;">Question 1</h3>
                    <span style="color: #64748b;">Multiple Choice</span>
                </div>

                <p style="font-weight: 600; color: #334155; margin-bottom: 18px;">
                    What is biology?
                </p>

                <div style="display: grid; gap: 10px;">

                    <div style="padding: 13px; background: #dcfce7; border: 1px solid #86efac; border-radius: 8px;">
                        A. Study of living organisms
                        <strong style="color: #15803d;">✓ Correct Answer</strong>
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        B. Study of planets
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        C. Study of numbers
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        D. Study of rocks
                    </div>

                </div>

            </div>

            {{-- Question 2 --}}
            <div class="cc-form-container" style="margin-bottom: 18px;">

                <div style="display: flex; justify-content: space-between; gap: 12px; margin-bottom: 18px;">
                    <h3 style="color: #1e293b;">Question 2</h3>
                    <span style="color: #64748b;">Multiple Choice</span>
                </div>

                <p style="font-weight: 600; color: #334155; margin-bottom: 18px;">
                    Which part of a cell contains genetic material?
                </p>

                <div style="display: grid; gap: 10px;">

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        A. Cell membrane
                    </div>

                    <div style="padding: 13px; background: #dcfce7; border: 1px solid #86efac; border-radius: 8px;">
                        B. Nucleus
                        <strong style="color: #15803d;">✓ Correct Answer</strong>
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        C. Cytoplasm
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        D. Cell wall
                    </div>

                </div>

            </div>

            {{-- Question 3 --}}
            <div class="cc-form-container" style="margin-bottom: 18px;">

                <div style="display: flex; justify-content: space-between; gap: 12px; margin-bottom: 18px;">
                    <h3 style="color: #1e293b;">Question 3</h3>
                    <span style="color: #64748b;">Multiple Choice</span>
                </div>

                <p style="font-weight: 600; color: #334155; margin-bottom: 18px;">
                    What is the basic unit of life?
                </p>

                <div style="display: grid; gap: 10px;">

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        A. Tissue
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        B. Organ
                    </div>

                    <div style="padding: 13px; background: #dcfce7; border: 1px solid #86efac; border-radius: 8px;">
                        C. Cell
                        <strong style="color: #15803d;">✓ Correct Answer</strong>
                    </div>

                    <div style="padding: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                        D. System
                    </div>

                </div>

            </div>

            <p style="text-align: center; color: #64748b; padding: 15px;">
                More questions will be displayed here.
            </p>

        </section>

    </main>

</div>

@endsection
