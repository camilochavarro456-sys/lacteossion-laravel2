@extends('layouts.panel')
@section('title', 'Panel RRHH - Lácteos Sion')

@section('nav-right')
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn-logout-nav"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</button>
    </form>
@endsection

@section('content')
    <div class="panel-card panel-card-wide">
        <h2>Bienvenido RRHH, {{ auth()->user()->nombre ?? 'Usuario' }}</h2>
        <p class="panel-subtitulo">Gestiona vacantes, aspirantes y reportes.</p>

        <a href="{{ route('rrhh.registro.oferta') }}" class="btn-panel-primary"><i class="bi bi-plus-circle"></i> Publicar nueva vacante</a>
        <a href="{{ route('rrhh.cambiar.estado') }}" class="btn-panel-primary"><i class="bi bi-arrow-repeat"></i> Actualizar estado de aspirantes</a>

        <div class="divider-panel"></div>

        <a href="{{ route('reportes.ofertas') }}" class="btn-panel-secondary"><i class="bi bi-list-check"></i> Ver listado de ofertas</a>
        <a href="{{ route('reportes.hojasvida') }}" class="btn-panel-secondary"><i class="bi bi-file-earmark-text"></i> Ver hojas de vida</a>
        <a href="{{ route('reportes.postulaciones') }}" class="btn-panel-secondary"><i class="bi bi-funnel"></i> Ver postulaciones con filtros</a>
        <a href="{{ route('reportes.historial') }}" class="btn-panel-secondary"><i class="bi bi-clock-history"></i> Ver cambios de estado con filtros</a>
    </div>
@endsection