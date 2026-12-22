
@extends('layouts.app')

@section('title', 'Create Course - SMARTLEARN')

@section('content')

<div class="container">

    <div class="card create-course">

        <h1>SMARTLEARN</h1>
        <h2>Create New Course</h2>

        <p>Add a new course to your learning platform.</p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <form action="{{ route('teacher.courses.store') }}" method="POST">
            @csrf

            <label for="title">Course Title</label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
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
            >{{ old('description') }}</textarea>

            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror
        <div class="clear-button">
            <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">
                Back to Courses
            </a>

            <button type="submit" class="btn">
                Create Course
            </button>
        </div>

        </form>



    </div>



</div>

@endsection
