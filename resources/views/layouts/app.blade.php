<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #1f2937;
        }

        header {
            background-color: #2563eb;
            color: #ffffff;
            padding: 20px 40px;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
    </style>
</head>
<body>
    <header>
        <h1>@yield('title')</h1>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
