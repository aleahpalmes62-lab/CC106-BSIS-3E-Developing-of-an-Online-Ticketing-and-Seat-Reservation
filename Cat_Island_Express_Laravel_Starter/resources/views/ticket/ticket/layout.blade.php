
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .muted {
            color: #666;
        }

        .pill {
            background: #e5f5e9;
            padding: 5px 10px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>
