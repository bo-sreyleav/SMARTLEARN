
@extends('layouts.app')

@section('title', 'My Enrolled Courses - SMARTLEARN')

@section('content')

<div class="container">

    <div class="header card">

        <h1>My Enrolled Courses</h1>

        <p>Here are the courses you have joined. Keep learning!</p>

        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
            ← Back to Dashboard
        </a>

    </div>

    @if ($enrollments->isEmpty())

        <div class="card">
            <p>You haven't enrolled in any courses yet.</p>

            <a href="{{ route('student.courses.index') }}" class="btn">
                Browse Courses
            </a>
        </div>

    @else

        <div class="course-list">

            @foreach ($enrollments as $enrollment)

                <div class="card course">

                    <h2>{{ $enrollment->course->title }}</h2>

                    <p>
                        {{ $enrollment->course->description ?? 'No description provided.' }}
                    </p>

                    <a href="{{ route('student.courses.show', $enrollment->course->id) }}" class="btn">
                        View Course
                    </a>

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection
