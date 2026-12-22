<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} - SMARTLEARN</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .course-details {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px #ddd;
        }

        h1 {
            color: #1e293b;
        }

        .description {
            color: #475569;
            line-height: 1.7;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="course-details">

            <h1>{{ $course->title }}</h1>

            <h3>Course Description</h3>

            <p class="description">
                {{ $course->description ?? 'No description provided.' }}
            </p>

            <a href="{{ route('student.courses.index') }}" class="button">
                Back to Courses
            </a>

        </div>
            @if (session('success'))
    <div style="color: green; margin: 10px 0;">
        {{ session('success') }}
    </div>
        @endif

        @if (session('error'))
            <div style="color: red; margin: 10px 0;">
                {{ session('error') }}
            </div>
        @endif

        @if ($isEnrolled)
            <p style="color: green;">
                You are already enrolled in this course!
            </p>
        @else
            <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                @csrf
                <button type="submit">Enroll in Course</button>
            </form>
        @endif

    </div>

</body>
</html>
