
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTLEARN - Create Course</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #2563eb;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            height: 130px;
        }

        button {
            margin-top: 20px;
            padding: 12px 24px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>SMARTLEARN</h1>
    <h2>Create New Course</h2>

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
            placeholder="Describe your course"
        >{{ old('description') }}</textarea>

        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Create Course</button>

    </form>

</div>

</body>
</html>
