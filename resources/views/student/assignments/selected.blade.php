<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selected File | SmartLearn</title>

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

                <span class="sa-status pending">Pending</span>
            </div>

            <section class="sa-detail-card">

                <div class="sa-detail-card-heading">
                    <h2>Assignment upload</h2>
                    <p>Your file is ready. Check it before submitting.</p>
                </div>

                <!-- Selected file -->
                <div class="sa-selected-file">
                    <div class="sa-file-info">
                        <div class="sa-file-icon">DOCX</div>

                        <div>
                            <strong>essay-draft-v1.docx</strong>
                            <span>248 KB</span>
                        </div>
                    </div>

                    <a href="{{ url('/student/assignments/1') }}"
                       class="sa-remove-file">Remove</a>
                </div>

                <!-- Assignment information -->
                <div class="sa-detail-info-grid">
                    <div>
                        <span>Due</span>
                        <strong>Tomorrow, 11:59 PM</strong>
                    </div>

                    <div>
                        <span>Maximum score</span>
                        <strong>100</strong>
                    </div>
                </div>

                <!-- Comment -->
                <div class="sa-comment-section">
                    <label class="sa-field-label" for="comment">
                        Comment (optional)
                    </label>

                    <textarea
                        id="comment"
                        rows="4"
                        placeholder="Add a note for your teacher"
                    >Added my sources at the end.</textarea>
                </div>

                <!-- Instructions -->
                <div class="sa-instructions">
                    <h3>Assignment instructions</h3>
                    <p>
                        [INSTRUCTIONS: what the student must do goes here.]
                    </p>
                </div>

                <!-- Guidelines -->
                <div class="sa-guideline-row">
                    <div>
                        <strong>essay-guidelines.pdf</strong>
                        <span>Assignment guidelines</span>
                    </div>

                    <a href="#" class="sa-download-link">Download</a>
                </div>

                <!-- Submit -->
                <div class="sa-submit-section">
                    <a href="{{ url('/student/assignments/1/submitted') }}"
                       class="sa-submit-button sa-submit-link">
                        Submit assignment
                    </a>

                    <p>
                        Your teacher is notified and your progress updates
                        after you submit.
                    </p>
                </div>

            </section>

        </div>
    </main>

</div>

</body>
</html>
