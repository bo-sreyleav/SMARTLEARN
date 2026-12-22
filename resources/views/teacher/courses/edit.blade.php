
@extends('layouts.app')

@section('title', 'Edit Course - SMARTLEARN')

@section('content')

<div class="container">

    <div class="card create-course">

        <h1>Edit Course</h1>

        <p>Update your course information below.</p>

        <form action="{{ route('teacher.courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Course Title</label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $course->title) }}"
                placeholder="Enter course title"
                required
            >

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="description">Course Description</label>

            <textarea
                id="description"
                name="description"
                rows="6"
                placeholder="Describe your course"
            >{{ old('description', $course->description) }}</textarea>

            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <br>

            <button type="submit" class="btn">
                Update Course
            </button>

            <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">
                ← Back to My Courses
            </a>

        </form>

    </div>

</div>

@endsection
