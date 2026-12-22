<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - SMARTLEARN</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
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
            margin-bottom: 25px;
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
            text-align: center;
        }

        .card h2 {
            font-size: 32px;
            color: #2563eb;
        }

        .actions a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>SMARTLEARN</h1>

        <h2>Teacher Dashboard</h2>

        <p>Welcome, {{ Auth::user()->name }}!</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>

    <div class="cards">

        <div class="card">
            <h2>{{ $totalCourses }}</h2>
            <p>Total Courses</p>
        </div>

        <div class="card">
            <h2>{{ $publishedCourses }}</h2>
            <p>Published Courses</p>
        </div>

        <div class="card">
            <h2>{{ $draftCourses }}</h2>
            <p>Draft Courses</p>
        </div>

    </div>

    <br>

    <div class="actions">
        <a href="{{ route('teacher.courses.index') }}">
            Manage My Courses
        </a>

        <a href="{{ route('teacher.courses.create') }}">
            Create New Course
        </a>
    </div>

</div>

</body>
</html>