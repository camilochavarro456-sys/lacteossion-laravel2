@extends('layouts.panel')
@section('title', 'Registrar Administrador - Lácteos Sion')
@section('admin', true)

@section('nav-right')
    <a href="{{ route('admin.index') }}" class="nav-link-volver">
        <i class="bi bi-arrow-left"></i> Volver al Panel
    </a>
@endsection

@section('content')
    <div class="panel-card registro-admin-card">

        <span class="admin-chip-gold">
            <i class="bi bi-shield-fill-check"></i> Acceso exclusivo · Administrador
        </span>

        <h2 class="text-center">Registrar Nuevo Administrador</h2>
        <p class="panel-subtitulo">Crea un usuario con privilegios totales del sistema</p>

        @if(session('success'))
            <div class="alert alert-success text-center">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="alert alert-danger text-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') ?: 'Verifica los datos marcados en rojo.' }}
            </div>
        @endif

        <form action="{{ route('admin.registro.guardar') }}" method="POST">
            @csrf

            <div class="form-grid-2 mb-3">
                <div class="mb-3">
                    <label for="nombre" class="form-label">
                        <i class="bi bi-person"></i> Nombre
                    </label>
                    <input type="text" id="nombre" name="nombre"
                           class="form-control @error('nombre') is-invalid @enderror"
                           value="{{ old('nombre') }}" placeholder="Ej: Carlos" required>
                    @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="apellido" class="form-label">
                        <i class="bi bi-person"></i> Apellido
                    </label>
                    <input type="text" id="apellido" name="apellido"
                           class="form-control @error('apellido') is-invalid @enderror"
                           value="{{ old('apellido') }}" placeholder="Ej: Martínez" required>
                    @error('apellido')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="correo" class="form-label">
                    <i class="bi bi-envelope"></i> Correo electrónico
                </label>
                <input type="email" id="correo" name="correo"
                       class="form-control @error('correo') is-invalid @enderror"
                       value="{{ old('correo') }}" placeholder="admin@lacteossion.com" required>
                @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="contrasena" class="form-label">
                    <i class="bi bi-lock"></i> Contraseña
                </label>
                <input type="password" id="contrasena" name="contrasena"
                       class="form-control @error('contrasena') is-invalid @enderror"
                       placeholder="••••••••" required>
                @error('contrasena')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-block-divider"></div>

            <div class="form-grid-2 mb-3">
                <div class="mb-3">
                    <label for="telefono" class="form-label">
                        <i class="bi bi-telephone"></i> Teléfono
                    </label>
                    <input type="text" id="telefono" name="telefono"
                           class="form-control @error('telefono') is-invalid @enderror"
                           value="{{ old('telefono') }}" placeholder="Ej: 3001234567" required>
                    @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">
                        <i class="bi bi-geo-alt"></i> Dirección
                    </label>
                    <input type="text" id="direccion" name="direccion"
                           class="form-control @error('direccion') is-invalid @enderror"
                           value="{{ old('direccion') }}" placeholder="Ciudad, barrio" required>
                    @error('direccion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <input type="hidden" name="rol" value="Administrador">

            <button type="submit" class="btn-registrar-admin">
                <i class="bi bi-person-plus"></i> Registrar Administrador
            </button>

            <div class="security-note">
                <i class="bi bi-exclamation-triangle"></i>
                <span>
                    Este usuario tendrá <strong>acceso total</strong> al sistema,
                    incluyendo la gestión de usuarios RRHH y Administradores.
                    Asigna este rol solo a personal de máxima confianza.
                </span>
            </div>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('admin.index') }}" class="login-link">
                <i class="bi bi-arrow-left"></i> Volver al Panel
            </a>
        </div>

    </div>
@endsection