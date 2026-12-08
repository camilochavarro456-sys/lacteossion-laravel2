@extends('layouts.panel')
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
    <div class="panel-card panel-card-full" style="max-width: 1200px;">

        <div class="reporte-header">
            <h2>@yield('reporte-titulo')</h2>
            <div class="reporte-actions">
                @yield('reporte-acciones')
            </div>
        </div>

        @yield('reporte-cuerpo')

    </div>
@endsection