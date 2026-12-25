@extends('layouts.app')

@section('title', 'Edit Course - SMARTLEARN')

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
        <section class="cc-page-heading">
            <div>
                <h1>Edit Course</h1>
                <p>Update your course information.</p>
            </div>
        </section>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="cm-success-message">
                {{ session('success') }}
            </div>
        @endif

        {{-- Edit Course Form --}}
        <section class="cc-form-container">

            <form action="{{ route('teacher.courses.update', $course->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="cc-form-group">

                    <label for="title">Course Title</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $course->title) }}"
                        placeholder="Enter course title"
                        maxlength="255"
                        required
                    >

                    @error('title')
                        <p class="cc-error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="cc-form-group">

                    <label for="description">Course Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="7"
                        maxlength="1000"
                        placeholder="Describe what students will learn in this course..."
                    >{{ old('description', $course->description) }}</textarea>

                    @error('description')
                        <p class="cc-error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="cc-form-actions">

                    <a href="{{ route('teacher.courses.index') }}"
                       class="cc-back-button">
                        Cancel
                    </a>

                    <button type="submit" class="cc-submit-button">
                        Save Changes
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

@endsection
