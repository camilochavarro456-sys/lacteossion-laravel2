<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel Administrador - Lácteos Sion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    <div class="container mt-5">
        <h1>Bienvenido Administrador, {{ session('nombre') ?? 'Usuario' }}</h1>
        <p>Este es tu panel de administración.</p>
        
        <div class="d-flex flex-column gap-2 mt-4" style="max-width: 400px;">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Cerrar Sesión</button>
            </form>

            <a href="{{ route('admin.registro') }}" class="btn btn-outline-primary">Registrar Nuevo Administrador</a>
            <a href="{{ route('rrhh.registro') }}" class="btn btn-outline-primary">Crear usuario de Recursos Humanos</a>
            <a href="{{ route('admin.registro.estado') }}" class="btn btn-outline-primary">Crear nuevos estados de selección</a>
            <a href="{{ route('reportes.hojasvida') }}" class="btn btn-outline-secondary">Ver hojas de vida de aspirantes</a>
            <a href="{{ route('reportes.usuarios') }}" class="btn btn-outline-secondary">Ver Reporte de Usuarios</a>
            <a href="{{ route('reportes.postulaciones') }}" class="btn btn-outline-secondary">Ver postulaciones con filtros</a>
            <a href="{{ route('reportes.historial') }}" class="btn btn-outline-secondary">Ver cambios de estado con filtros</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>