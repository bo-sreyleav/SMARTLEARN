<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essay Draft | SmartLearn</title>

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
            <a href="{{ route('student.courses.index') }}">Courses</a>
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

    <main class="sd-main">
        <div class="sa-content sa-detail-content">

            <div class="sa-breadcrumb">
                <a href="{{ url('/student/assignments') }}">Assignments</a>
                <span>/</span>
                <span>Essay draft</span>
            </div>

            <div class="sa-detail-heading">
                <div>
                    <h1>Essay draft</h1>
                    <span class="sa-status pending">Pending</span>
                </div>
            </div>

            <section class="sa-detail-card">

                <div class="sa-detail-card-heading">
                    <div>
                        <h2>Assignment upload</h2>
                        <p>English Writing Skills · Mr. Chen</p>
                    </div>
                </div>

                <!-- File upload -->
                <div class="sa-form-section">
                    <label class="sa-form-label">Upload your file</label>

                    <label for="assignment-file" class="sa-upload-box">
                        <span class="sa-upload-symbol">+</span>
                        <strong>Choose a file to upload</strong>
                        <span>PDF or DOCX, up to 10 MB</span>
                    </label>

                    <input
                        type="file"
                        id="assignment-file"
                        accept=".pdf,.docx"
                        hidden
                    >

                    <div id="sa-file-preview" class="sa-file-preview" hidden>
                        <div>
                            <strong id="sa-file-name"></strong>
                            <span id="sa-file-size"></span>
                        </div>

                        <button type="button" id="sa-remove-file">
                            Remove
                        </button>
                    </div>

                    <!-- Validation message -->
                    <p id="sa-error-message" class="sa-error-message" hidden>
                        Please choose a file before submitting.
                    </p>
                </div>

                <!-- Assignment information -->
                <div class="sa-info-grid">
                    <div class="sa-info-item">
                        <span>Due</span>
                        <strong>Tomorrow, 11:59 PM</strong>
                    </div>

                    <div class="sa-info-item">
                        <span>Maximum score</span>
                        <strong>100</strong>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="sa-instructions">
                    <h3>Assignment instructions</h3>
                    <p>
                        [INSTRUCTIONS: what the student must do goes here.]
                    </p>

                    <a href="#" class="sa-download-link">
                        essay-guidelines.pdf
                        <span>Download</span>
                    </a>
                </div>

                <!-- Comment -->
                <div class="sa-form-section">
                    <label for="assignment-comment" class="sa-form-label">
                        Comment (optional)
                    </label>

                    <textarea
                        id="assignment-comment"
                        class="sa-comment-input"
                        rows="4"
                        placeholder="Add a note for your teacher"
                    ></textarea>
                </div>

                <!-- Submit -->
                <div class="sa-submit-area">
                    <button
                        type="button"
                        class="sa-submit-button"
                        id="sa-submit-button"
                    >
                        Submit assignment
                    </button>

                    <p>
                        Your teacher is notified and your progress updates after you submit.
                    </p>
                </div>

            </section>
        </div>
    </main>
</div>

<script>
    const fileInput = document.getElementById('assignment-file');
    const filePreview = document.getElementById('sa-file-preview');
    const fileName = document.getElementById('sa-file-name');
    const fileSize = document.getElementById('sa-file-size');
    const removeButton = document.getElementById('sa-remove-file');
    const submitButton = document.getElementById('sa-submit-button');
    const errorMessage = document.getElementById('sa-error-message');

    // Select and validate file
    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        errorMessage.hidden = true;

        if (!file) {
            filePreview.hidden = true;
            return;
        }

        const allowedExtensions = /\.(pdf|docx)$/i;

        if (!allowedExtensions.test(file.name)) {
            alert('Please select a PDF or DOCX file.');
            this.value = '';
            filePreview.hidden = true;
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('The file must not exceed 10 MB.');
            this.value = '';
            filePreview.hidden = true;
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024).toFixed(1) + ' KB';
        filePreview.hidden = false;
    });

    // Remove selected file
    removeButton.addEventListener('click', function () {
        fileInput.value = '';
        filePreview.hidden = true;
        errorMessage.hidden = true;
    });

    // Submit assignment
    submitButton.addEventListener('click', function () {

        if (!fileInput.files.length) {
            errorMessage.textContent = 'Please choose a file before submitting.';
            errorMessage.hidden = false;
            return;
        }

        errorMessage.hidden = true;

        alert('This is a UI preview. Assignment submission will be connected to the backend later.');
    });
</script>

</body>
</html>
