<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course - SMARTLEARN</title>
</head>
<body>

    <h1>Edit Course</h1>
    <p>Course Title from Database: {{ $course->title }}</p>
    <p>Course Description from Database: {{ $course->description }}</p>

    <form action="{{ route('teacher.courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Course Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $course->title) }}"
                required
            >
            @error('title')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Course Description</label>
            <textarea name="description" rows="5">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Update Course</button>
    </form>

    <br>

    <a href="{{ route('teacher.courses.index') }}">Back to My Courses</a>

</body>
</html>