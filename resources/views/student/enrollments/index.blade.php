<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Enrolled Courses - SMARTLEARN</title>
</head>
<body>

    <h1>My Enrolled Courses</h1>

    <a href="{{ route('student.courses.index') }}">Browse Courses</a>

    <hr>

    @forelse ($enrollments as $enrollment)
        <div style="border: 1px solid #ddd; padding: 15px; margin: 15px 0;">

            <h2>{{ $enrollment->course->title }}</h2>

            <p>
                {{ $enrollment->course->description ?? 'No description provided.' }}
            </p>

            <a href="{{ route('student.courses.show', $enrollment->course->id) }}">
                View Course
            </a>

        </div>
    @empty
        <p>You haven't enrolled in any courses yet.</p>

        <a href="{{ route('student.courses.index') }}">Explore Available Courses</a>
    @endforelse

</body>
</html>