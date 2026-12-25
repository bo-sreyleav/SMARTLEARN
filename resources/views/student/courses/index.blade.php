
@extends('layouts.app')

@section('title', 'My Courses - SMARTLEARN')

@section('content')

@vite([
    'resources/css/student-dashboard.css',
    'resources/css/student-courses.css',
    'resources/js/student-courses.js'
])

<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ route('student.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('student.courses.index') }}"
            class="{{ request()->routeIs('student.courses.*') ? 'active' : '' }}">
                Courses
            </a>

            <a href="{{ route('student.lessons.index') }}"
            class="{{ request()->routeIs('student.lessons.*') ? 'active' : '' }}">
                Lessons
            </a>

            <a href="{{ route('student.quizzes.index') }}"
            class="{{ request()->routeIs('student.quizzes.*') ? 'active' : '' }}">
                Quizzes
            </a>

            <a href="{{ route('student.assignments.index') }}"
            class="{{ request()->routeIs('student.assignments.*') ? 'active' : '' }}">
                Assignments
            </a>

            <a href="{{ route('student.progress.index') }}"
            class="{{ request()->routeIs('student.progress.*') ? 'active' : '' }}">
                Progress
            </a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sd-logout">Logout</button>
            </form>
        </div>

    </aside>

    {{-- Main Content --}}
    <main class="sd-main">

        {{-- Topbar --}}
        <header class="sd-topbar">

            <div class="sd-search">
                <input type="search" placeholder="Search courses...">
            </div>

            <div class="sd-topbar-right">

                <button type="button"
                        class="sd-notification-button"
                        aria-label="Notifications">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>

                    <span class="sd-notification-dot"></span>
                </button>

                <div class="sd-profile">
                    <div class="sd-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <span class="sd-profile-name">
                        {{ auth()->user()->name }}
                    </span>
                </div>

            </div>

        </header>

        {{-- Courses Content --}}
        <div class="smc-content">

            <div class="smc-heading">
                <div>
                    <h1>My Courses</h1>
                    <p>Manage your enrolled courses and continue learning.</p>
                </div>

                <span class="smc-course-count">
                    6 enrolled courses
                </span>
            </div>

            {{-- Course Filters --}}
            <div class="smc-filters">
                <button type="button" class="active">All</button>
                <button type="button">In progress</button>
                <button type="button">Completed</button>
            </div>

            {{-- Course Cards --}}
            <div class="smc-course-grid">

                {{-- Biology --}}
                <article class="smc-course-card" data-progress="70">
                    <div class="smc-course-cover biology">
                        <span>BIOLOGY</span>
                        <div class="smc-cover-symbol">B</div>
                    </div>

                    <div class="smc-course-body">
                        <h2>Introduction to Biology</h2>
                        <p class="smc-teacher">Dr. Rivera · 10 lessons</p>

                        <div class="smc-progress-label">
                            <span>Course progress</span>
                            <strong>70%</strong>
                        </div>

                        <div class="smc-progress-track">
                            <div class="smc-progress-fill" style="width:70%"></div>
                        </div>

                        <div class="smc-card-footer">
                            <span>70% complete</span>
                            <a href="{{ route('student.courses.show', 3) }}">Open</a>
                        </div>
                    </div>
                </article>

                {{-- English --}}
                <article class="smc-course-card">
                    <div class="smc-course-cover english">
                        <span>ENGLISH</span>
                        <div class="smc-cover-symbol">E</div>
                    </div>

                    <div class="smc-course-body">
                        <h2>English Writing Skills</h2>
                        <p class="smc-teacher">Mr. Chen · 10 lessons</p>

                        <div class="smc-progress-label">
                            <span>Course progress</span>
                            <strong>40%</strong>
                        </div>

                        <div class="smc-progress-track">
                            <div class="smc-progress-fill" style="width:40%"></div>
                        </div>

                        <div class="smc-card-footer">
                            <span>40% complete</span>
                            <a href="#" class="smc-open-disabled"
                                onclick="return false;">
                                    Coming soon
                          </a>
                        </div>
                    </div>
                </article>

                {{-- Mathematics --}}
                <article class="smc-course-card">
                    <div class="smc-course-cover mathematics">
                        <span>MATHEMATICS</span>
                        <div class="smc-cover-symbol">M</div>
                    </div>

                    <div class="smc-course-body">
                        <h2>Basic Mathematics</h2>
                        <p class="smc-teacher">Ms. Dara · 10 lessons</p>

                        <div class="smc-progress-label">
                            <span>Course progress</span>
                            <strong>90%</strong>
                        </div>

                        <div class="smc-progress-track">
                            <div class="smc-progress-fill" style="width:90%"></div>
                        </div>

                        <div class="smc-card-footer">
                            <span>90% complete</span>
                            <a href="#" class="smc-open-disabled" onclick="return false;">
                                Coming soon
                            </a>
                        </div>
                    </div>
                </article>

                {{-- History --}}
                <article class="smc-course-card">
                    <div class="smc-course-cover history">
                        <span>WORLD HISTORY</span>
                        <div class="smc-cover-symbol">H</div>
                    </div>

                    <div class="smc-course-body">
                        <h2>World History</h2>
                        <p class="smc-teacher">Mr. Sok · 10 lessons</p>

                        <div class="smc-progress-label">
                            <span>Course progress</span>
                            <strong>15%</strong>
                        </div>

                        <div class="smc-progress-track">
                            <div class="smc-progress-fill" style="width:15%"></div>
                        </div>

                        <div class="smc-card-footer">
                            <span>15% complete</span>
                            <a href="#" class="smc-open-disabled" onclick="return false;">
                                Coming soon
                            </a>
                        </div>
                    </div>
                </article>

                {{-- Computer --}}
                <article class="smc-course-card">
                    <div class="smc-course-cover computer">
                        <span>COMPUTER</span>
                        <div class="smc-cover-symbol">C</div>
                    </div>

                    <div class="smc-course-body">
                        <h2>Computer Basics</h2>
                        <p class="smc-teacher">Ms. Lina · 10 lessons</p>

                        <div class="smc-progress-label">
                            <span>Course progress</span>
                            <strong>55%</strong>
                        </div>

                        <div class="smc-progress-track">
                            <div class="smc-progress-fill" style="width:55%"></div>
                        </div>

                        <div class="smc-card-footer">
                            <span>55% complete</span>
                            <a href="#" class="smc-open-disabled" onclick="return false;">
                                Coming soon
                            </a>
                        </div>
                    </div>
                </article>

                {{-- Art --}}
                <article class="smc-course-card">
                    <div class="smc-course-cover art">
                        <span>ART & DESIGN</span>
                        <div class="smc-cover-symbol">A</div>
                    </div>

                    <div class="smc-course-body">
                        <h2>Art and Design</h2>
                        <p class="smc-teacher">Mr. Vann · 10 lessons</p>

                        <div class="smc-progress-label">
                            <span>Course progress</span>
                            <strong>100%</strong>
                        </div>

                        <div class="smc-progress-track">
                            <div class="smc-progress-fill" style="width:100%"></div>
                        </div>

                        <div class="smc-card-footer">
                            <span>100% complete</span>
                            <a href="#" class="smc-open-disabled" onclick="return false;">
                                Coming soon
                            </a>
                        </div>
                    </div>
                </article>

            </div>

        </div>

    </main>

</div>

@endsection
