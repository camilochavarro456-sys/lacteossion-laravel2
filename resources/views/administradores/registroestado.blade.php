@extends('layouts.panel')
@section('title', 'Crear Nuevo Estado - Lácteos Sion')
@section('admin', true)

@section('nav-right')
    <a href="{{ route('admin.index') }}" class="nav-link-volver">
        <i class="bi bi-arrow-left"></i> Volver al Panel
    </a>
@endsection

@section('content')
    <div class="panel-card registro-estado-card">

        <span class="admin-chip-gold">
            <i class="bi bi-shield-fill-check"></i> Acceso exclusivo · Administrador
        </span>

        <h2 class="text-center">Crear Nuevo Estado de Selección</h2>
        <p class="panel-subtitulo">Define un nuevo estado para el flujo de postulaciones</p>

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

        <form action="{{ route('admin.registro.estado.guardar') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nombreestado" class="form-label">
                    <i class="bi bi-tag"></i> Nombre del Estado
                </label>
                <input type="text" id="nombreestado" name="nombreestado"
                       class="form-control @error('nombreestado') is-invalid @enderror"
                       value="{{ old('nombreestado') }}"
                       placeholder="Ej: En revisión, Entrevistado, Seleccionado" required>
                @error('nombreestado')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">
                    <i class="bi bi-card-text"></i> Descripción
                </label>
                <textarea id="descripcion" name="descripcion"
                          class="form-control @error('descripcion') is-invalid @enderror"
                          rows="3" placeholder="Describe cuándo y cómo se usa este estado..." required>{{ old('descripcion') }}</textarea>
                @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="tipoestado" class="form-label">
                    <i class="bi bi-diagram-3"></i> Tipo de Estado
                </label>
                <select id="tipoestado" name="tipoestado"
                        class="form-select-tipo @error('tipoestado') is-invalid @enderror" required>
                    <option value="Inicial" {{ old('tipoestado') == 'Inicial' ? 'selected' : '' }}>
                        🟢 Inicial (punto de partida)
                    </option>
                    <option value="Proceso" {{ old('tipoestado') == 'Proceso' ? 'selected' : '' }}>
                        🟡 Proceso (en desarrollo)
                    </option>
                    <option value="Final" {{ old('tipoestado') == 'Final' ? 'selected' : '' }}>
                        🔴 Final (cierre del proceso)
                    </option>
                </select>
                @error('tipoestado')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="etapa" class="form-label">
                    <i class="bi bi-signpost-2"></i> Etapa
                </label>
                <input type="text" id="etapa" name="etapa"
                       class="form-control @error('etapa') is-invalid @enderror"
                       value="{{ old('etapa') }}"
                       placeholder="Ej: Recepción, Evaluación, Entrevista, Cierre" required>
                @error('etapa')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-crear-estado">
                <i class="bi bi-plus-circle"></i> Crear Estado
            </button>

            <div class="estado-impacto-note">
                <i class="bi bi-info-circle"></i>
                <span>
                    Este estado aparecerá en el <strong>flujo de postulaciones</strong> de RRHH.
                    Asegúrate de que el nombre sea claro y la descripción explique
                    cuándo debe aplicarse.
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