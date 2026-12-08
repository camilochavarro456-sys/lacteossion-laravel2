@extends('layouts.panel')
@section('title', 'Registro de Aspirante - Lácteos Sion')

@section('nav-right')
    <a href="{{ route('login') }}" class="nav-link-volver">
        <i class="bi bi-arrow-left"></i> Volver al Login
    </a>
@endsection

@section('content')
    <div class="panel-card">
        <h2>Registro de Aspirante</h2>
        <p class="panel-subtitulo">Únete a nuestro equipo de trabajo</p>

        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if(session('error') || $errors->any())
            <div class="alert alert-danger text-center">
                {{ session('error') ?: 'Error al registrar. Verifique los datos.' }}
            </div>
        @endif

        <form action="{{ route('aspirante.registro') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label"><i class="bi bi-person"></i> Nombre</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                       id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ingresa tu nombre" required>
                @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="apellido" class="form-label"><i class="bi bi-person"></i> Apellido</label>
                <input type="text" class="form-control @error('apellido') is-invalid @enderror"
                       id="apellido" name="apellido" value="{{ old('apellido') }}" placeholder="Ingresa tu apellido" required>
                @error('apellido')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label"><i class="bi bi-envelope"></i> Correo electrónico</label>
                <input type="email" class="form-control @error('correo') is-invalid @enderror"
                       id="correo" name="correo" value="{{ old('correo') }}" placeholder="tu@email.com" required>
                @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="contrasena" class="form-label"><i class="bi bi-lock"></i> Contraseña</label>
                <input type="password" class="form-control @error('contrasena') is-invalid @enderror"
                       id="contrasena" name="contrasena" placeholder="••••••••" required>
                @error('contrasena')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label"><i class="bi bi-telephone"></i> Teléfono</label>
                <input type="tel" class="form-control @error('telefono') is-invalid @enderror"
                       id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 3133147978" required>
                @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="direccion" class="form-label"><i class="bi bi-geo-alt"></i> Dirección</label>
                <input type="text" class="form-control @error('direccion') is-invalid @enderror"
                       id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Dirección completa" required>
                @error('direccion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <input type="hidden" name="rol" value="Aspirante">
            <div class="d-grid mb-3">
                <button type="submit" class="btn-panel-submit"><i class="bi bi-person-plus"></i> Registrarme como Aspirante</button>
            </div>
        </form>
        <div class="text-center">
            <a href="{{ route('login') }}" class="login-link"><i class="bi bi-box-arrow-in-right"></i> ¿Ya tienes cuenta? Inicia sesión</a>
        </div>
    </div>
@endsection