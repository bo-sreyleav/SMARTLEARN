
@extends('layouts.app')

@section('title', 'Student Dashboard - SMARTLEARN')

@section('content')

<div class="container">

    <div class="header card">
        <h1>SMARTLEARN</h1>

        <h2>Welcome, {{ $student->name }}!</h2>

        <p>Welcome to your Student Dashboard.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn" type="submit">Logout</button>
        </form>
    </div>

    <div class="dashboard-actions">
        <a href="{{ route('student.enrollments.index') }}" class="btn">
            My Enrolled Courses
        </a>

        <a href="{{ route('student.courses.index') }}" class="btn">
            Browse Courses
        </a>
    </div>

    <div class="cards">

        <div class="card">
            <h2>{{ $enrolledCoursesCount }}</h2>
            <p>Enrolled Courses</p>
        </div>

        <div class="card">
            <h2>0</h2>
            <p>Completed Lessons</p>
        </div>

        <div class="card">
            <h2>0%</h2>
            <p>Learning Progress</p>
        </div>

    </div>

</div>

@endsection
