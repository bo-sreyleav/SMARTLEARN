@extends('layouts.app')

@section('title', 'Course Details - SMARTLEARN')

@section('content')

<div class="container">

    <div class="card create-course">

        <h1>{{ $course->title }}</h1>

        <p>{{ $course->description ?? 'No description provided.' }}</p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        @if ($isEnrolled)

            <p class="success">
                You are already enrolled in this course!
            </p>

            <a href="{{ route('student.enrollments.index') }}" class="btn">
                Go to My Enrolled Courses
            </a>

        @else

            <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                @csrf

                <button type="submit" class="btn">
                    Enroll in Course
                </button>
            </form>

        @endif

        <br>

        <a href="{{ route('student.courses.index') }}" class="btn btn-secondary">
            ← Back to Browse Courses
        </a>

    </div>

</div>

@endsection
