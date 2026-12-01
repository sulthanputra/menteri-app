<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Data Menteri</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #153448;
        }

        .main-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <div class="container">
            <span class="navbar-brand fw-bold">Data Menteri</span>
            <span class="text-white small">Aplikasi CRUD Laravel</span>
        </div>
    </nav>

    <div class="container py-5">
        @yield('content')
    </div>

</body>
</html>