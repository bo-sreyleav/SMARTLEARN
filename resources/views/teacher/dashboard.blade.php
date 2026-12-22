
@extends('layouts.app')

@section('title', 'Teacher Dashboard - SMARTLEARN')

@section('content')

<div class="container">

    <div class="header card">
        <h1>SMARTLEARN</h1>

        <h2>Teacher Dashboard</h2>

        <p>Welcome, {{ Auth::user()->name }}!</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn" type="submit">Logout</button>
        </form>
    </div>

    <div class="cards">

        <div class="card">
            <h2>{{ $totalCourses }}</h2>
            <p>Total Courses</p>
        </div>

        <div class="card">
            <h2>{{ $publishedCourses }}</h2>
            <p>Published Courses</p>
        </div>

        <div class="card">
            <h2>{{ $draftCourses }}</h2>
            <p>Draft Courses</p>
        </div>

    </div>

    <br>

    <div class="dashboard-actions">

        <a href="{{ route('teacher.courses.index') }}" class="btn">
            Manage My Courses
        </a>

        <a href="{{ route('teacher.courses.create') }}" class="btn">
            Create New Course
        </a>

    </div>

</div>

@endsection
