<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Manager') | Laravel Lab 6</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; color: #202938; }
        .navbar { background: #172554; }
        .navbar-brand, .nav-link { color: #fff !important; }
        .page-wrap { min-height: calc(100vh - 130px); padding-top: 36px; padding-bottom: 36px; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 5px 22px rgba(15, 23, 42, .06); }
        .table thead th { background: #eef2ff; color: #27346a; }
        .btn-primary { background: #3347a9; border-color: #3347a9; }
        footer { color: #64748b; }
    </style>
    @yield('styles')
</head>
<body>
    @include('partials.navbar')

    <main class="container page-wrap">
        @yield('content')
    </main>

    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
