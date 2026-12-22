
@extends('layouts.app')

@section('title', 'My Courses - SMARTLEARN')

@section('content')

<div class="container">

    @if (session('success'))
        <div class="card success" style="margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="header card">
        <h1>My Courses</h1>

        <a href="{{ route('teacher.courses.create') }}" class="btn">
            + Create Course
        </a>
    </div>

    @if ($courses->isEmpty())

        <div class="card">
            <p>You haven't created any courses yet.</p>
        </div>

    @else

        <div class="course-list">

            @foreach ($courses as $course)

                <div class="card course">

                    <h2>{{ $course->title }}</h2>

                    <p>
                        {{ $course->description ?? 'No description provided.' }}
                    </p>

                    @if ($course->is_published)
                        <span class="badge published">Published</span>
                    @else
                        <span class="badge draft">Draft</span>
                    @endif

                    <p>
                        <strong>Enrolled Students:</strong>
                        {{ $course->enrollments_count }}
                    </p>

                    <div class="course-actions">

                        <a href="{{ route('teacher.courses.students', $course->id) }}" class="btn">
                            View Students
                        </a>

                        <a href="{{ route('teacher.courses.edit', $course->id) }}" class="btn">
                            Edit Course
                        </a>

                        @if (!$course->is_published)

                            <form action="{{ route('teacher.courses.publish', $course->id) }}" method="POST">
                                @csrf

                                <button type="submit" class="btn publish-btn">
                                    Publish Course
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @endif

    <br>

   <a href="{{ route('teacher.dashboard') }}" class="back-dashboard-btn">
     Back to Dashboard
    </a>

</div>

@endsection
