
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTLEARN - Student Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        h1 {
            color: #2563eb;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .card h2 {
            color: #2563eb;
        }

        .logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        @media (max-width: 650px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <a href="{{ route('student.enrollments.index') }}">
        My Enrolled Courses
    </a>

<div class="container">

    <div class="header">
        <h1>SMARTLEARN</h1>

        <h2>Welcome, {{ $student->name }}!</h2>

        <p>Welcome to your Student Dashboard.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>

    <div class="cards">

        <div class="card">
            <h2>{{ $enrolledCoursesCount }}</h2>
            <p>Enrolled Courses</p>
        </div>

        <div class="card">
            <h2>0</h2>
            <p>Completed Lessons</p>
        </div>

        <div class="card">
            <h2>0%</h2>
            <p>Learning Progress</p>
        </div>

    </div>

</div>

</body>
</html>
