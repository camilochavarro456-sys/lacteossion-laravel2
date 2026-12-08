<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lácteos Sion')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
    @hasSection('rrhh')
        <link rel="stylesheet" href="{{ asset('css/rrhh.css') }}">
    @endif
    @hasSection('admin')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @endif


    @stack('styles')
</head>
<body class="panel-page">

    <nav class="navbar navbar-panel">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-cow"></i> Lácteos Sion
            </a>
            <div class="nav-right">
                @yield('nav-right')
            </div>
        </div>
    </nav>

    <main class="panel-wrapper">
        @yield('content')
    </main>

    <footer class="panel-footer">
        <p>© 2026 Lácteos Sion. Todos los derechos reservados.</p>
    </footer>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>