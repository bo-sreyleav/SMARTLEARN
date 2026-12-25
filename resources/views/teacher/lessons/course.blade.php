@extends('layouts.app')

@section('title', 'Course Lessons - SmartLearn')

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
            <div>
                <h3>Teacher</h3>
            </div>

            <div class="td-profile">
                <div class="td-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>
            </div>
        </header>

        {{-- Breadcrumb --}}
        <div style="margin-bottom: 20px; font-size: 13px; color: #64748b;">
            <a href="{{ route('teacher.courses.index') }}"
               style="color: #2563eb; text-decoration: none;">
                Course Management
            </a>
            <span style="margin: 0 8px;">/</span>
            <span>Manage Lessons</span>
        </div>

        {{-- Page Heading --}}
        <section class="cm-page-heading">
            <div>
                <h1>Course Lessons</h1>
                <p>Organize your course content and create learning experiences for students.</p>
            </div>

            <a href="{{ route('teacher.lessons.create', ['course_id' => $course->id]) }}"
               class="cm-new-course-button">
                + Add New Lesson
            </a>
        </section>

        {{-- Course Information --}}
        <section style="
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 26px;
            margin-bottom: 24px;
        ">

            <div style="
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 20px;
                flex-wrap: wrap;
            ">

                <div style="flex: 1; min-width: 220px;">
                    <span style="
                        color: #2563eb;
                        font-size: 12px;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 1px;
                    ">
                        Course Information
                    </span>

                    <h2 style="
                        margin: 10px 0;
                        color: #172554;
                        font-size: 24px;
                    ">
                        {{ $course->title }}
                    </h2>

                    <p style="
                        margin: 0;
                        color: #64748b;
                        font-size: 14px;
                        line-height: 1.7;
                    ">
                        {{ $course->description ?: 'No course description available yet.' }}
                    </p>
                </div>

                <div>
                    @if ($course->is_published)
                        <span style="
                            display: inline-block;
                            padding: 8px 14px;
                            background: #dcfce7;
                            color: #15803d;
                            border-radius: 20px;
                            font-size: 12px;
                            font-weight: 700;
                        ">
                            Published
                        </span>
                    @else
                        <span style="
                            display: inline-block;
                            padding: 8px 14px;
                            background: #fff7ed;
                            color: #c2410c;
                            border-radius: 20px;
                            font-size: 12px;
                            font-weight: 700;
                        ">
                            Draft
                        </span>
                    @endif
                </div>

            </div>

            <div style="
                display: flex;
                gap: 30px;
                flex-wrap: wrap;
                border-top: 1px solid #e2e8f0;
                margin-top: 22px;
                padding-top: 18px;
            ">
                <div>
                    <div style="font-size: 12px; color: #64748b;">
                        Course ID
                    </div>
                    <strong style="color: #172554;">
                        #{{ $course->id }}
                    </strong>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b;">
                        Lesson Management
                    </div>
                    <strong style="color: #172554;">
                        Course Curriculum
                    </strong>
                </div>
            </div>

        </section>

        {{-- Curriculum Section --}}
        <section style="
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
        ">

            <div style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
                flex-wrap: wrap;
                margin-bottom: 22px;
            ">
                <div>
                    <h2 style="
                        margin: 0;
                        color: #172554;
                        font-size: 19px;
                    ">
                        Course Curriculum
                    </h2>

                    <p style="
                        margin: 7px 0 0;
                        color: #64748b;
                        font-size: 13px;
                    ">
                        Manage the lessons that students will see in this course.
                    </p>
                </div>

                <span style="
                    padding: 7px 12px;
                    background: #eff6ff;
                    color: #2563eb;
                    border-radius: 20px;
                    font-size: 12px;
                    font-weight: 600;
                ">
                    Lessons not added yet
                </span>
            </div>

            {{-- Empty Lesson State --}}
            <div style="
                padding: 45px 20px;
                text-align: center;
                background: #f8fafc;
                border: 1px dashed #cbd5e1;
                border-radius: 10px;
            ">

                <div style="
                    width: 58px;
                    height: 58px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 18px;
                    background: #eff6ff;
                    border-radius: 50%;
                    color: #2563eb;
                    font-size: 25px;
                    font-weight: 700;
                ">
                    +
                </div>

                <h3 style="
                    margin: 0 0 10px;
                    color: #172554;
                    font-size: 18px;
                ">
                    Start Building Your Course
                </h3>

                <p style="
                    max-width: 430px;
                    margin: 0 auto;
                    color: #64748b;
                    font-size: 14px;
                    line-height: 1.7;
                ">
                    This course does not have any lessons yet.
                    Use the Add New Lesson button above to create your first lesson
                    with a title, description, video, and learning materials.
                </p>

            </div>

        </section>

        {{-- Back Button --}}
        <div style="margin-top: 24px;">
            <a href="{{ route('teacher.courses.index') }}"
               class="cm-secondary-button">
                ← Back to Course Management
            </a>
        </div>

    </main>

</div>

@endsection
