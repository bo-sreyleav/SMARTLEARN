<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments | SmartLearn</title>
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
            <a href="{{ route('student.courses.index') }}">Courses</a>
            <a href="{{ url('/student/lessons/7') }}">Lessons</a>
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

    <!-- Main content -->
  <main class="sd-main">

    <div class="sa-content">

            <!-- Summary -->
            <div class="sa-summary-grid">

                <div class="sa-summary-card">
                    <span class="sa-summary-number">3</span>
                    <span class="sa-summary-label">Pending</span>
                </div>

                <div class="sa-summary-card">
                    <span class="sa-summary-number">1</span>
                    <span class="sa-summary-label">Submitted</span>
                </div>

                <div class="sa-summary-card">
                    <span class="sa-summary-number">4</span>
                    <span class="sa-summary-label">Graded</span>
                </div>

            </div>

            <!-- Assignment table -->
            <section class="sa-table-card">

                <div class="sa-table-heading">
                    <div>
                        <h2>My Assignments</h2>
                        <p>View your tasks, deadlines, and grades.</p>
                    </div>
                    <span class="sa-total">8 assignments</span>
                </div>

                <div class="sa-table-wrapper">
                    <table class="sa-table">
                        <thead>
                            <tr>
                                <th>Assignment</th>
                                <th>Course</th>
                                <th>Due</th>
                                <th>Status</th>
                                <th>Grade</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <strong>Essay draft</strong>
                                </td>
                                <td>English Writing</td>
                                <td>Tomorrow</td>
                                <td>
                                    <span class="sa-status pending">Pending</span>
                                </td>
                                <td class="sa-grade">—</td>
                                <td>
                                    <a href="{{ url('/student/assignments/1') }}"
                                       class="sa-action">Submit</a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Lab report</strong>
                                </td>
                                <td>Biology</td>
                                <td>Friday</td>
                                <td>
                                    <span class="sa-status pending">Pending</span>
                                </td>
                                <td class="sa-grade">—</td>
                                <td>
                                    <a href="{{ url('/student/assignments/2') }}"
                                       class="sa-action">Submit</a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Problem set 3</strong>
                                </td>
                                <td>Mathematics</td>
                                <td>Oct 18</td>
                                <td>
                                    <span class="sa-status submitted">Submitted</span>
                                </td>
                                <td class="sa-grade">—</td>
                                <td>
                                    <a href="{{ url('/student/assignments/3') }}"
                                       class="sa-action secondary">View</a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Assignment 1</strong>
                                </td>
                                <td>Biology</td>
                                <td>Oct 10</td>
                                <td>
                                    <span class="sa-status graded">Graded</span>
                                </td>
                                <td class="sa-grade">82 / 100</td>
                                <td>
                                    <a href="{{ url('/student/assignments/4') }}"
                                       class="sa-action secondary">View</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </section>

        </div>
    </main>

</div>

</body>
</html>
