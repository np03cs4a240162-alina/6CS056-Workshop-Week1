
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', config('app.name'))</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f9fafb;
            color: #1f2937;
        }

        nav {
            background: #1f2937;
            padding: 20px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            color: #93c5fd;
        }

        .content {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            min-height: 300px;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #e5e7eb;
            color: #6b7280;
        }
    </style>
</head>

<body>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
    </nav>

    <div class="content">
        @yield('content')
    </div>

    <footer>
        &copy; {{ date('Y') }}
        {{ config('app.name') }}.
        All rights reserved.
    </footer>

</body>
</html>
