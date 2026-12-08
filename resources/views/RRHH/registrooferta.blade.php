@extends('layouts.panel')
@section('title', 'Crear Oferta Laboral - Lácteos Sion')
@section('rrhh', true)

@section('nav-right')
    <a href="{{ route('rrhh.index') }}" class="nav-link-volver">
        <i class="bi bi-arrow-left"></i> Volver al Panel
    </a>
    <form action="{{ route('logout') }}" method="POST" class="d-inline ms-2">
        @csrf
        <button type="submit" class="btn-logout-nav">
            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
        </button>
    </form>
@endsection

@section('content')
    <div class="panel-card oferta-card">

        <span class="oferta-chip">
            <i class="bi bi-briefcase"></i> RRHH · Nueva Vacante
        </span>

        <h2>Publicar Nueva Oferta Laboral</h2>
        <p class="panel-subtitulo">Complete los detalles de la vacante</p>

        @if(session('success'))
            <div class="alert alert-success text-center">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="alert alert-danger text-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') ?: 'Error al publicar la oferta. Verifique los datos.' }}
            </div>
        @endif

        <form action="{{ route('rrhh.registro.oferta.guardar') }}" method="POST">
            @csrf

            <div class="oferta-section-title">
                <i class="bi bi-card-text"></i> Información del cargo
            </div>

            <div class="mb-3">
                <label for="titulo" class="form-label">
                    <i class="bi bi-type-bold"></i> Título del Cargo
                </label>
                <input type="text" class="form-control @error('titulo') is-invalid @enderror"
                       id="titulo" name="titulo" value="{{ old('titulo') }}"
                       placeholder="Ej: Operario de Producción" required>
                @error('titulo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">
                    <i class="bi bi-justify"></i> Descripción del Cargo
                </label>
                <textarea class="form-control @error('descripcion') is-invalid @enderror"
                          id="descripcion" name="descripcion" rows="4"
                          placeholder="Funciones principales..." required>{{ old('descripcion') }}</textarea>
                @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="oferta-section-title">
                <i class="bi bi-clipboard-check"></i> Requisitos y ubicación
            </div>

            <div class="mb-3">
                <label for="requisitos" class="form-label">
                    <i class="bi bi-list-check"></i> Requisitos
                </label>
                <textarea class="form-control @error('requisitos') is-invalid @enderror"
                          id="requisitos" name="requisitos" rows="4"
                          placeholder="Estudios, experiencia, habilidades..." required>{{ old('requisitos') }}</textarea>
                @error('requisitos')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="ubicacion" class="form-label">
                    <i class="bi bi-geo-alt"></i> Ubicación
                </label>
                <input type="text" class="form-control @error('ubicacion') is-invalid @enderror"
                       id="ubicacion" name="ubicacion" value="{{ old('ubicacion') }}"
                       placeholder="Ej: Bogotá, Colombia" required>
                @error('ubicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn-panel-submit">
                    <i class="bi bi-megaphone"></i> Publicar Oferta
                </button>
            </div>
        </form>

        <div class="text-center">
            <a href="{{ route('rrhh.index') }}" class="login-link">
                <i class="bi bi-arrow-left"></i> Volver al Panel de RRHH
            </a>
        </div>

    </div>
@endsection