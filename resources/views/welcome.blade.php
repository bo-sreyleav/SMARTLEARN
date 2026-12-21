<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTLEARN - Home</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px;
            text-align: center;
        }

        .container {
            max-width: 650px;
            margin: 60px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            color: #2563eb;
        }

        button, .link {
            display: inline-block;
            padding: 12px 22px;
            margin: 8px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .link:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>SMARTLEARN</h1>
    <h2>Learning Management System</h2>

    @if (Auth::check())

        <h3>Welcome, {{ Auth::user()->name }}!</h3>

        <p>Your role: {{ Auth::user()->role }}</p>

        <p>You are successfully logged in.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else

        <h3>Welcome to SMARTLEARN!</h3>

        <p>Start your learning journey with us.</p>

        <a class="link" href="{{ route('login') }}">Login</a>

        <a class="link" href="{{ route('register') }}">Register</a>

    @endif

</div>

</body>
</html>
