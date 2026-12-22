<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - SMARTLEARN</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .course {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px #ddd;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .status {
            color: #b45309;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">

    @if (session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
        @endif

        <div class="header">
            <h1>My Courses</h1>

            <a href="{{ route('teacher.courses.create') }}" class="button">
                + Create Course
            </a>
        </div>


        @if ($courses->isEmpty())

            <p>You haven't created any courses yet.</p>

        @else

            @foreach ($courses as $course)

                <div class="course">
                    <h2>{{ $course->title }}</h2>

                    <p>
                        {{ $course->description ?? 'No description provided.' }}
                    </p>

                <p class="status">
                     {{ $course->is_published ? 'Published' : 'Draft' }}
                </p>

                <p>
                     Enrolled Students: {{ $course->enrollments_count }}
                </p>

                <a href="{{ route('teacher.courses.students', $course->id) }}">
                    View Students
                </a>

                <a href="{{ route('teacher.courses.edit', $course->id) }}">
                    Edit Course
                </a>

        @if (!$course->is_published)
            <form action="{{ route('teacher.courses.publish', $course->id) }}" method="POST">
                @csrf

                <button type="submit" style="
                    background: #16a34a;
                    color: white;
                    padding: 10px 15px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                ">
                    Publish Course
                </button>
            </form>
        @endif
                
                
                </div>

            @endforeach

        @endif

    </div>

</body>
</html>