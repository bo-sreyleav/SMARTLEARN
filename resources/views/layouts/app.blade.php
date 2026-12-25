<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SMARTLEARN')</title>

@vite([
    'resources/css/app.css',
    'resources/css/teacher-dashboard.css',
    'resources/css/teacher-courses.css',
    'resources/js/app.js',
    'resources/js/teacher-lessons.js'
])
</head>
<body>

    <main>
        @yield('content')
    </main>

</body>
</html>
