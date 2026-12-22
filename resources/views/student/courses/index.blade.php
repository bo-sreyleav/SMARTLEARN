@extends('layouts.app')

@section('title', 'Browse Courses - SMARTLEARN')

@section('content')

<div class="container">

    <div class="header card">

        <h1>Browse Courses</h1>

        <p>Explore available courses and start learning today!</p>

        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
            ← Back to Dashboard
        </a>

    </div>

    @if ($courses->isEmpty())

        <div class="card">
            <p>No courses are available at the moment. Please check back later.</p>
        </div>

    @else

        <div class="course-list">

            @foreach ($courses as $course)

                <div class="card course">

                    <h2>{{ $course->title }}</h2>

                    <p>
                        {{ $course->description ?? 'No description provided.' }}
                    </p>

                    <a href="{{ route('student.courses.show', $course->id) }}" class="btn">
                        View Course
                    </a>

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection
