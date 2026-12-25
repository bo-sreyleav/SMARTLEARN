@extends('layouts.app')

@section('title', 'Lesson - SMARTLEARN')

@section('content')

@php
    $lessons = [
        1 => [
            'title' => 'Introduction to Biology',
            'description' => 'Learn the basics of biology and living organisms. Discover how biology helps us understand life, living things, and the natural world.',
            'summary' => 'This lesson introduces biology as the scientific study of life. You will explore the characteristics of living organisms and the importance of biology in everyday life.',
            'file' => 'Lesson-1-slides.pdf',
        ],
        2 => [
            'title' => 'Scientific Method',
            'description' => 'Understand observation, experiments, hypotheses, and scientific conclusions.',
            'summary' => 'This lesson explains how scientists investigate questions. You will learn the steps of the scientific method and how experiments help test ideas.',
            'file' => 'Lesson-2-slides.pdf',
        ],
        3 => [
            'title' => 'Matter and Energy',
            'description' => 'Explore matter, energy, and their important roles in living systems.',
            'summary' => 'This lesson introduces matter and energy. You will learn about their properties and how energy supports the activities of living organisms.',
            'file' => 'Lesson-3-slides.pdf',
        ],
        4 => [
            'title' => 'Cells',
            'description' => 'Discover cell structures and understand the functions of different cell parts.',
            'summary' => 'This lesson introduces cells as the basic units of life. You will explore cell structures and learn how organelles work together.',
            'file' => 'Lesson-4-slides.pdf',
        ],
        5 => [
            'title' => 'Cell Membranes',
            'description' => 'Learn how substances move across cell membranes and how cells control what enters and leaves.',
            'summary' => 'This lesson explains the structure and function of cell membranes. You will explore diffusion, osmosis, and the movement of substances across membranes.',
            'file' => 'Lesson-5-slides.pdf',
        ],
        6 => [
            'title' => 'Cell Division',
            'description' => 'Understand how cells grow and divide, and learn the basic stages of cell division.',
            'summary' => 'This lesson introduces the process of cell division. You will learn how cells divide and why this process is important for growth, repair, and reproduction.',
            'file' => 'Lesson-6-slides.pdf',
        ],
        7 => [
            'title' => 'Genetics',
            'description' => 'Explore genes, DNA, and inheritance. Understand how characteristics pass from parents to offspring.',
            'summary' => 'This lesson introduces genetics and inheritance. You will learn about DNA, genes, chromosomes, and how genetic information influences living organisms.',
            'file' => 'Lesson-7-slides.pdf',
        ],
    ];

    $lessonId = (int) ($lessonId ?? 1);
    $lessonId = array_key_exists($lessonId, $lessons) ? $lessonId : 1;
    $lesson = $lessons[$lessonId];

    $previousId = $lessonId > 1 ? $lessonId - 1 : null;
    $nextId = $lessonId < 7 ? $lessonId + 1 : null;

    $courseLessons = [
        1 => 'Introduction to Biology',
        2 => 'Scientific Method',
        3 => 'Matter and Energy',
        4 => 'Cells',
        5 => 'Cell Membranes',
        6 => 'Cell Division',
        7 => 'Genetics',
    ];
@endphp

@vite([
    'resources/css/student-dashboard.css',
    'resources/css/student-lessons.css'
])

<div class="student-dashboard">

    {{-- Sidebar --}}
    <aside class="sd-sidebar">

        <div class="sd-logo">SmartLearn</div>

        <nav class="sd-nav">
            <a href="{{ url('/student/dashboard') }}">Dashboard</a>
            <a href="{{ url('/student/courses') }}">Courses</a>
            <a href="{{ route('student.lessons.index') }}" class="active">Lessons</a>
            <a href="{{ url('/student/quizzes') }}">Quizzes</a>
            <a href="{{ url('/student/assignments') }}">Assignments</a>
            <a href="{{ url('/student/progress') }}">Progress</a>
        </nav>

        <div class="sd-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sl-logout-button">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- Main Content --}}
    <main class="sd-main">

        <div class="sl-content">

            {{-- Breadcrumb --}}
            <div class="sl-breadcrumb">
                <a href="{{ url('/student/courses') }}">Courses</a>
                <span>/</span>
                <a href="{{ url('/student/courses/3') }}">Introduction to Biology</a>
                <span>/</span>
                <span>Lesson {{ $lessonId }}</span>
            </div>

            {{-- Lesson Heading --}}
            <div class="sl-page-heading">
                <div>
                    <span class="sl-lesson-label">LESSON {{ $lessonId }}</span>
                    <h1>Lesson {{ $lessonId }}: {{ $lesson['title'] }}</h1>
                </div>
            </div>

            {{-- Lesson Information --}}
            <section class="sl-lesson-card">

                <h2>Lesson {{ $lessonId }}: {{ $lesson['title'] }}</h2>

                <p>{{ $lesson['description'] }}</p>

                <p class="sl-lesson-intro">
                    {{ $lesson['summary'] }}
                </p>

                <div class="sl-video-section">

                    <h3>Lesson Video</h3>

                    @if ($lessonId === 6)
                        <div class="sl-video-container">
                            <iframe
                                src="https://www.youtube.com/embed/salY_Sm6mv4"
                                title="Cell Division Lesson Video"
                                allowfullscreen>
                            </iframe>
                        </div>
                    @else
                        <div class="sl-video-placeholder">
                            <p>Lesson video will be added here.</p>
                        </div>
                    @endif

                </div>

                {{-- Learning Material --}}
                <div class="sl-material-section">

                    <h3>Learning Materials</h3>

                    <div class="sl-material-card">
                        <div class="sl-material-info">
                            <span class="sl-pdf-label">PDF</span>

                            <div>
                                <h4>{{ $lesson['file'] }}</h4>
                                <p>Lesson learning material</p>
                            </div>
                        </div>

                        <a href="#" class="sl-download-button">
                            Download
                        </a>
                    </div>

                </div>

                {{-- Lesson Note --}}
                <div class="sl-lesson-note">
                    <p>
                        After reviewing this lesson and its learning materials,
                        continue to the next lesson.
                    </p>
                </div>

                {{-- Navigation Buttons --}}
                <div class="sl-lesson-navigation">

                    @if ($previousId)
                        <a href="{{ url('/student/lessons/' . $previousId) }}"
                           class="sl-previous-button">
                            Previous
                        </a>
                    @else
                        <span class="sl-previous-button disabled">
                            Previous
                        </span>
                    @endif

                    @if ($nextId)
                        <a href="{{ url('/student/lessons/' . $nextId) }}"
                           class="sl-next-button">
                            Next Lesson
                        </a>
                    @else
                        <a href="{{ url('/student/quizzes/biology-quiz-4') }}"
                           class="sl-next-button">
                            Continue to Quiz
                        </a>
                    @endif

                </div>

            </section>

            {{-- Course Lessons --}}
            <section class="sl-course-lessons">

                <div class="sl-course-lessons-heading">
                    <h2>Course Lessons</h2>
                    <span>7 of 10 lessons</span>
                </div>

                <div class="sl-course-lesson-list">

                    @foreach ($courseLessons as $id => $title)

                        <a href="{{ url('/student/lessons/' . $id) }}"
                           class="sl-course-lesson-item {{ $id === $lessonId ? 'current' : '' }}">

                            <div class="sl-course-lesson-number">
                                {{ str_pad($id, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="sl-course-lesson-title">
                                <h3>Lesson {{ $id }}: {{ $title }}</h3>
                            </div>

                            <span class="sl-course-lesson-status">
                                {{ $id === $lessonId ? 'Current' : ($id < $lessonId ? 'Done' : 'Upcoming') }}
                            </span>

                        </a>

                    @endforeach

                </div>

                <a href="{{ url('/student/quizzes/biology-quiz-4') }}"
                   class="sl-course-quiz-link">
                    Biology Quiz 4
                </a>

            </section>

        </div>

    </main>

</div>

@endsection
