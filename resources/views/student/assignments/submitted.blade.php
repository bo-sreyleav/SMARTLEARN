<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submitted Assignment | SmartLearn</title>

    @vite([
        'resources/css/student-dashboard.css',
        'resources/css/student-assignments.css'
    ])
</head>
<body>

<div class="student-dashboard">

    <!-- Sidebar -->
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
                <button type="submit" class="sd-logout">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="sd-main">
        <div class="sa-content">

            <!-- Breadcrumb -->
            <div class="sa-detail-breadcrumb">
                <a href="{{ url('/student/assignments') }}">Assignments</a>
                <span>/</span>
                <span>Essay draft</span>
            </div>

            <!-- Heading -->
            <div class="sa-detail-heading">
                <div>
                    <h1>Essay draft</h1>
                    <p>English Writing Skills · Mr. Chen</p>
                </div>

            
            </div>

            <section class="sa-detail-card">

                <div class="sa-submitted-success">
                    <div class="sa-success-symbol">✓</div>
                    <h2>Your assignment has been submitted</h2>
                    <p>Your teacher can now review your work.</p>
                </div>

                <!-- Submission information -->
                <div class="sa-submission-panel">
                    <div class="sa-detail-card-heading">
                        <h2>Your submission</h2>
                        <p>English Writing Skills · Mr. Chen</p>
                    </div>

                    <div class="sa-submission-status-row">
                        <span>Status</span>
                        <span class="sa-status submitted">Waiting for grade</span>
                    </div>

                    <div class="sa-submission-status-row">
                        <span>Submitted</span>
                        <strong>Today, 10:42 AM</strong>
                    </div>

                    <div class="sa-submission-status-row">
                        <span>Due</span>
                        <strong>Tomorrow, 11:59 PM</strong>
                    </div>

                    <div class="sa-submission-status-row">
                        <span>Maximum score</span>
                        <strong>100</strong>
                    </div>
                </div>

                <!-- Submitted file -->
                <div class="sa-submitted-file-section">
                    <h3>Submitted file</h3>

                    <div class="sa-selected-file">
                        <div class="sa-file-info">
                            <div class="sa-file-icon">DOCX</div>

                            <div>
                                <strong>essay-draft-v1.docx</strong>
                                <span>248 KB</span>
                            </div>
                        </div>

                        <a href="#" class="sa-download-link">Download</a>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="sa-instructions">
                    <h3>Assignment instructions</h3>
                    <p>
                        [INSTRUCTIONS: what the student must do goes here.]
                    </p>
                </div>

                <!-- Teacher file -->
                <div class="sa-guideline-row">
                    <div>
                        <strong>essay-guidelines.pdf</strong>
                        <span>Assignment guidelines</span>
                    </div>

                    <a href="#" class="sa-download-link">Download</a>
                </div>

                <!-- Student comment -->
                <div class="sa-submitted-comment">
                    <h3>Comment (optional)</h3>
                    <p>Added my sources at the end.</p>
                </div>

                <!-- Notification -->
                <div class="sa-teacher-notification">
                    You will get an email when Mr. Chen grades this.
                    You can replace your file until Oct 23, 11:59 PM.
                </div>

                <div class="sa-replace-section">
                    <a href="{{ url('/student/assignments/1') }}"
                       class="sa-replace-button">
                        Replace file
                    </a>
                </div>

            </section>

        </div>
    </main>

</div>

</body>
</html>
