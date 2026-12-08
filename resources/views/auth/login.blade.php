@extends('layouts.panel')
@section('title', 'Login - Lácteos Sion')

@section('nav-right')
    <a href="{{ url('/') }}" class="nav-link-volver">
        <i class="bi bi-arrow-left"></i> Volver a Inicio
    </a>
@endsection

@section('content')
    <div class="panel-card">
        <h2>Área de Acceso</h2>
        <p class="panel-subtitulo">Accede a tu cuenta</p>

        @if(session('error') || $errors->any())
            <div class="alert alert-danger text-center">
                {{ session('error') ?: $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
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
            <div class="d-grid mb-3">
                <button type="submit" class="btn-panel-submit"><i class="bi bi-box-arrow-in-right"></i> Acceder</button>
            </div>
        </form>
        <div class="text-center">
            <a href="{{ route('aspirante.registro') }}" class="login-link">
                <i class="bi bi-person-plus"></i> Crear cuenta de Aspirante
            </a>
        </div>
    </div>
@endsection