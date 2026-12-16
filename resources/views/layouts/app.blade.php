
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mobile Apps Gallery')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #6c63ff;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #eeeeff;
        }

        .hero {
            background: linear-gradient(135deg, #6c63ff, #9b8cff);
            color: white;
            padding: 75px 20px;
            border-radius: 0 0 30px 30px;
        }

        .app-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.3s;
        }

        .app-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        }

        .app-image {
            height: 190px;
            width: 100%;
            object-fit: cover;
        }

        footer {
            background: #24243a;
            color: white;
            padding: 20px;
            margin-top: 60px;
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">Mobile Apps Gallery</a>

            <div class="ms-auto">
                <a href="/" class="btn btn-outline-light btn-sm">Beranda</a>
                <a href="/admin/login" class="btn btn-light btn-sm">Login Admin</a>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="text-center">
        <p class="mb-0">© 2026 Mobile Apps Gallery. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
