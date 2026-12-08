@extends('layouts.panel')
@section('title', 'Panel Aspirante - Lácteos Sion')

@section('nav-right')
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn-logout-nav"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</button>
    </form>
@endsection

@section('content')
    <div class="panel-card">
        <h2>Bienvenido, {{ session('nombre') ?? 'Aspirante' }}</h2>
        <p class="panel-subtitulo">Este es tu panel de aspirante.</p>

        <a href="{{ route('aspirante.hojavida') }}" class="btn-panel-primary">
            <i class="bi bi-file-earmark-person"></i> Adjuntar CV y perfil profesional
        </a>
        <a href="{{ route('aspirante.postularse') }}" class="btn-panel-secondary">
            <i class="bi bi-briefcase"></i> Enviar perfil a las vacantes disponibles
        </a>
    </div>
@endsection