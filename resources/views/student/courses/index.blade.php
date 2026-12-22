<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses - SMARTLEARN</title>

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

        h1 {
            color: #1e293b;
        }

        .course {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px #ddd;
        }

        .course h2 {
            color: #2563eb;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="container">

        <h1>Available Courses</h1>
        <p>Explore courses and start learning with SMARTLEARN.</p>

        @if ($courses->isEmpty())

            <div class="empty">
                <h3>No courses available yet.</h3>
                <p>Please check back later for new courses.</p>
            </div>

        @else

            @foreach ($courses as $course)
                <div class="course">
                    <h2>{{ $course->title }}</h2>

                    <p>
                        {{ $course->description ?? 'No description provided.' }}
                    </p>

                    <a href="{{ route('student.courses.show', $course->id) }}"
                    style="
                            display: inline-block;
                            background: #2563eb;
                            color: white;
                            padding: 10px 15px;
                            text-decoration: none;
                            border-radius: 5px;
                    ">
                        View Course
                    </a>
                </div>

            @endforeach

        @endif

    </div>

</body>
</html>
