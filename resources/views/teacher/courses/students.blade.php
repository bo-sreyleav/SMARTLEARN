<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrolled Students - SMARTLEARN</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .student {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Enrolled Students</h1>

    <h2>Course: {{ $course->title }}</h2>

    <p>Total Students: {{ $course->enrollments->count() }}</p>

    <hr>

    @forelse ($course->enrollments as $enrollment)

        <div class="student">
            <h3>{{ $enrollment->student->name }}</h3>

            <p>Email: {{ $enrollment->student->email }}</p>
        </div>

    @empty

        <p>No students have enrolled in this course yet.</p>

    @endforelse

    <a href="{{ route('teacher.courses.index') }}">
        Back to My Courses
    </a>

</div>

</body>
</html>