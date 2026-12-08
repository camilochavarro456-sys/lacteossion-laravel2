@extends('layouts.panel')
@section('title', 'Postularse a una Oferta - Lácteos Sion')

@section('nav-right')
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn-logout-nav"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</button>
    </form>
@endsection

@section('content')
    <div class="panel-card">
        <h2>Postularse a una Oferta</h2>
        <p class="panel-subtitulo">Selecciona la vacante a la que deseas aplicar</p>

        @if(session('success'))<div class="alert alert-success text-center">{{ session('success') }}</div>@endif
        @if(session('error') || $errors->any())
            <div class="alert alert-danger text-center">
                {{ session('error') ?: 'Error al postularse. Verifica tu hoja de vida o si ya aplicaste antes.' }}
            </div>
        @endif

        <form action="{{ route('aspirante.postularse.guardar') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="oferta" class="form-label"><i class="bi bi-briefcase"></i> Oferta Laboral Disponible</label>
                <select class="form-select @error('ofertalaboralidofertalaboral') is-invalid @enderror"
                        id="oferta" name="ofertalaboralidofertalaboral" required>
                    <option value="" disabled {{ old('ofertalaboralidofertalaboral') ? '' : 'selected' }}>-- Selecciona una oferta --</option>
                    @forelse($ofertas as $oferta)
                        <option value="{{ $oferta->idofertalaboral }}" @selected(old('ofertalaboralidofertalaboral') == $oferta->idofertalaboral)>
                            {{ $oferta->titulo }} - {{ $oferta->ubicacion }}
                        </option>
                    @empty
                        <option value="" disabled>No hay ofertas disponibles.</option>
                    @endforelse
                </select>
                @error('ofertalaboralidofertalaboral')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn-panel-submit"><i class="bi bi-send"></i> Enviar Postulación</button>
            </div>
        </form>
        <div class="text-center">
            <a href="{{ route('aspirante.index') }}" class="login-link"><i class="bi bi-arrow-left"></i> Volver al Panel</a>
        </div>
    </div>
@endsection