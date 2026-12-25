<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graded Assignment - SmartLearn</title>
    @vite([
        'resources/css/student-dashboard.css',
        'resources/css/student-assignments.css'
    ])
</head>
<body>

<div class="student-dashboard">

    <aside class="sd-sidebar">
        <div class="sd-logo">SmartLearn</div>


        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}">Dashboard</a>
            <a href="{{ url('/student/courses') }}">Courses</a>
            <a href="{{ route('student.lessons.index') }}"
                class="{{ request()->routeIs('student.lessons.index') ? 'active' : '' }}">
                    Lessons
            </a>
            <a href="{{ url('/student/quizzes/biology-quiz-4') }}">Quizzes</a>
            <a href="{{ url('/student/assignments') }}" class="active">Assignments</a>
            <a href="{{ url('/student/progress') }}">Progress</a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sa-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="sd-main">

        <div class="sa-graded-content">

            <div class="sa-graded-breadcrumb">
                <a href="{{ url('/student/assignments') }}">Assignments</a>
                <span>/</span>
                <span>Essay draft</span>
            </div>

            <div class="sa-graded-heading">
                <div>
                    <h1>Essay draft</h1>
                    <p>English Writing Skills · Mr. Chen</p>
                </div>
                <span class="sa-graded-badge">Graded</span>
            </div>

            <section class="sa-grade-card">
                <div>
                    <p class="sa-grade-label">Your grade</p>
                    <div class="sa-grade-score">88 <span>/ 100</span></div>
                    <span class="sa-graded-status">Graded</span>
                </div>
                <div class="sa-grade-date">
                    <div>
                        <span>Due date</span>
                        <strong>Oct 23, 11:59 PM</strong>
                    </div>
                    <div>
                        <span>Maximum score</span>
                        <strong>100 points</strong>
                    </div>
                </div>
            </section>

            <section class="sa-feedback-card">
                <h2>Feedback from Mr. Chen</h2>
                <p>
                    Clear argument and good use of sources. Tighten the second
                    paragraph and check your citation format next time.
                </p>
            </section>

            <section class="sa-graded-section">
                <h2>Your submission</h2>

                <div class="sa-graded-file">
                    <div class="sa-graded-file-icon">DOC</div>
                    <div class="sa-graded-file-info">
                        <strong>essay-draft-v1.docx</strong>
                        <span>Submitted today, 10:42 AM</span>
                    </div>
                    <a href="#" class="sa-graded-download">Download</a>
                </div>
            </section>

            <section class="sa-graded-section">
                <h2>Assignment instructions</h2>

                <div class="sa-graded-instructions">
                    Write an essay following the assignment guidelines.
                    Include a clear argument and supporting sources.
                </div>

                <div class="sa-graded-file">
                    <div class="sa-graded-file-icon pdf">PDF</div>
                    <div class="sa-graded-file-info">
                        <strong>essay-guidelines.pdf</strong>
                        <span>Assignment guideline</span>
                    </div>
                    <a href="#" class="sa-graded-download">Download</a>
                </div>
            </section>

            <div class="sa-graded-footer">
                <a href="{{ url('/student/assignments') }}" class="sa-back-button">
                    Back to assignments
                </a>
            </div>

        </div>

    </main>

</div>

</body>
</html>
