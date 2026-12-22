@extends('layouts.app')

@section('title', 'Course Students - SMARTLEARN')

@section('content')

<div class="container">

    <div class="card">

        <h1>Course Students</h1>

        <h2>{{ $course->title }}</h2>

        <p>Students enrolled in this course.</p>

        <p>
            <strong>Total Students:</strong>
            {{ $course->enrollments->count() }}
        </p>

    </div>

    <br>

    @if ($course->enrollments->isEmpty())

        <div class="card">
            <p>No students have enrolled in this course yet.</p>
        </div>

    @else

        <div class="card">

            <h2>Enrolled Students</h2>

            @foreach ($course->enrollments as $enrollment)

                <div style="padding: 15px 0; border-bottom: 1px solid var(--border);">

                    <strong>{{ $enrollment->student->name }}</strong>

                    <p>{{ $enrollment->student->email }}</p>

                </div>

            @endforeach

        </div>

    @endif

    <br>

    <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">
        ← Back to My Courses
    </a>

</div>

@endsection
