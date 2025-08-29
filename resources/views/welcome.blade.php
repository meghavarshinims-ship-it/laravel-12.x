<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
       @vite(['resources/js/app.js', 'resources/sass/app.scss'])
    @else
    @endif
</head>
<body class="bg-light dark:bg-dark text-dark flex p-6 lg:p-8 items-center lg:justify-center min-vh-100 flex-column">

    <header class="w-100 mb-5">
        <!-- Removed the login/register nav block -->
    </header>

    <div class="d-flex justify-content-center align-items-center w-100">
        <main class="d-flex flex-column flex-lg-row justify-content-center align-items-center">
            <!-- Add your content here, e.g., a welcome section -->
            <div class="card shadow-lg w-100" style="max-width: 400px;">
                <div class="card-body text-center">
                    <h2 class="card-title mb-4">Welcome to {{ config('app.name', 'Laravel') }}</h2>
                    <p class="card-text mb-4">A modern, fast, and scalable web application built with Laravel and Bootstrap.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-success w-100">Register</a>
                </div>
            </div>
        </main>
    </div>

    @if (Route::has('login'))
        <div class="h-100 d-none d-lg-block"></div>
    @endif

    <!-- Bootstrap JS (Optional) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
