<!-- resources/views/layouts/error.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Adjust your CSS file if needed -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8fafc;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .error-container {
            text-align: center;
        }

        .error-code {
            font-size: 8rem;
            font-weight: bold;
        }

        .error-message {
            font-size: 1.5rem;
        }

        a {
            margin-top: 20px;
            display: inline-block;
            color: #3490dc;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="error-container">
        <div class="error-code">
            @yield('code', 'Error')
        </div>
        <div class="error-message">
            @yield('message')
        </div>
        <a href="{{ route('dashboard') }}">Return to Dashboard</a>
    </div>
</body>

</html>
