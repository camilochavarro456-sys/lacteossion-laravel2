@extends('layouts.panel')
@section('title', 'Subir Hoja de Vida - Lácteos Sion')

@section('nav-right')
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn-logout-nav"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</button>
    </form>
@endsection

@section('content')
    <div class="panel-card">
        <h2>Subir Hoja de Vida</h2>
        <p class="panel-subtitulo">Complete su perfil y adjunte su documento</p>

        @if(session('success'))<div class="alert alert-success text-center">{{ session('success') }}</div>@endif
        @if(session('error') || $errors->any())
            <div class="alert alert-danger text-center">
                {{ session('error') ?: 'Error al subir el archivo. Verifique formato y tamaño.' }}
            </div>
        @endif

        <form action="{{ route('aspirante.hojavida.guardar') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="perfilprofesional" class="form-label"><i class="bi bi-person-lines-fill"></i> Perfil Profesional</label>
                <textarea class="form-control @error('perfilprofesional') is-invalid @enderror"
                          id="perfilprofesional" name="perfilprofesional" rows="4"
                          placeholder="Describa brevemente su experiencia..." required>{{ old('perfilprofesional') }}</textarea>
                @error('perfilprofesional')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="archivo" class="form-label"><i class="bi bi-file-earmark-pdf"></i> Adjuntar Hoja de Vida</label>
                <input type="file" class="form-control @error('archivo') is-invalid @enderror"
                       id="archivo" name="archivo" accept=".pdf,.doc,.docx" required>
                <div class="form-text">Formatos permitidos: PDF, DOC, DOCX. Máximo 5MB.</div>
                @error('archivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn-panel-submit"><i class="bi bi-cloud-upload"></i> Subir Hoja de Vida</button>
            </div>
        </form>
        <div class="text-center">
            <a href="{{ route('aspirante.index') }}" class="login-link"><i class="bi bi-arrow-left"></i> Volver al Panel</a>
        </div>
    </div>
@endsection