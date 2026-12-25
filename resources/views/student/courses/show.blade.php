<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduction to Biology - SmartLearn</title>
    @vite([
        'resources/css/student-dashboard.css',
        'resources/css/student-course-details.css'
    ])
</head>
<body>

<div class="student-dashboard">

    <!-- Sidebar -->
    <aside class="sd-sidebar">
        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ route('student.dashboard') }}">Dashboard</a>
            <a href="{{ route('student.courses.index') }}" class="active">Courses</a>
            <a href="{{ route('student.lessons.index') }}"
                class="{{ request()->routeIs('student.lessons.index') ? 'active' : '' }}">
                    Lessons
            </a>
            <a href="{{ route('student.quizzes.index') }}">Quizzes</a>
            <a href="#">Assignments</a>
            <a href="{{ route('student.progress.index') }}">Progress</a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="scd-logout-button">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <main class="sd-main">

            <!-- Course heading -->
            <section class="scd-course-heading">
                <div>
                    <h1>Introduction to Biology</h1>
                    <p>Dr. Rivera · 10 lessons · 32 students</p>
                </div>
            </section>

            <!-- Course description -->
            <section class="scd-description-card">
                <h2>Course Description</h2>
                <p>
                    What students will learn in this course.
                </p>
            </section>

            <!-- Progress -->
            <section class="scd-progress-card">
                <div class="scd-progress-heading">
                    <div>
                        <h2>Your Progress</h2>
                        <p>70% complete</p>
                    </div>
                    <a href="{{ route('student.lessons.show', ['id' => 6]) }}" class="scd-continue-button">
                        Continue lesson 6
                    </a>
                </div>

                <div class="scd-progress-track">
                    <div class="scd-progress-fill" style="width: 70%;"></div>
                </div>
            </section>

            <!-- Lessons and tasks -->
            <div class="scd-learning-grid">

                <!-- Lessons -->
                <section class="scd-panel">
                    <h2>Lessons</h2>

                    <div class="scd-lesson-list">

                        <div class="scd-lesson-row">
                            <div class="scd-lesson-number">01</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 1: Introduction</h3>
                            </div>
                            <span class="scd-status scd-done">Done</span>
                        </div>

                        <div class="scd-lesson-row">
                            <div class="scd-lesson-number">02</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 2: The Scientific Method</h3>
                            </div>
                            <span class="scd-status scd-done">Done</span>
                        </div>

                        <div class="scd-lesson-row">
                            <div class="scd-lesson-number">03</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 3: Matter and Energy</h3>
                            </div>
                            <span class="scd-status scd-done">Done</span>
                        </div>

                        <div class="scd-lesson-row">
                            <div class="scd-lesson-number">04</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 4: Cells</h3>
                            </div>
                            <span class="scd-status scd-done">Done</span>
                        </div>

                        <div class="scd-lesson-row">
                            <div class="scd-lesson-number">05</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 5: Membranes</h3>
                            </div>
                            <span class="scd-status scd-done">Done</span>
                        </div>

                        <a href="{{ route('student.lessons.show', ['id' => 6]) }}" class="scd-lesson-row scd-current-row">
                            <div class="scd-lesson-number">06</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 6: Cell Division</h3>
                            </div>
                            <span class="scd-status scd-current">Current</span>
                        </a>

                        <div class="scd-lesson-row">
                            <div class="scd-lesson-number">07</div>
                            <div class="scd-lesson-info">
                                <h3>Lesson 7: Genetics</h3>
                            </div>
                            <span class="scd-status scd-upcoming">Upcoming</span>
                        </div>

                    </div>
                </section>

                <!-- Course tasks -->
                <section class="scd-panel">
                    <h2>Course tasks</h2>

                    <div class="scd-task-list">

                        <div class="scd-task-row">
                            <div class="scd-task-info">
                                <h3>Lab report</h3>
                                <p>Due Friday</p>
                            </div>
                            <span class="scd-status scd-upcoming">Pending</span>
                        </div>

                       <a href="{{ url('/student/quizzes/biology-quiz-4') }}" class="scd-task-row scd-clickable-task">
                            <div class="scd-task-info">
                                <h3>Quiz 4</h3>
                                <p>Not started</p>
                            </div>
                            <span class="scd-status scd-upcoming">Not started</span>
                        </a>

                        <div class="scd-task-row">
                            <div class="scd-task-info">
                                <h3>Assignment 1</h3>
                                <p>Graded</p>
                            </div>
                            <span class="scd-status scd-done">Graded</span>
                        </div>

                    </div>
                </section>

            </div>


        </div>
    </main>
</div>

</body>
</html>
