@extends('layouts.panel')
@section('title', 'Actualizar Estado de Postulaciones - Lácteos Sion')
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
    <div class="panel-card postulaciones-card">

        <h2 class="text-center">Actualizar Estado de Postulaciones</h2>
        <p class="panel-subtitulo">Gestiona el estado de cada aspirante en las vacantes</p>

        @if(session('success'))
            <div class="alert alert-success text-center">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if($postulaciones->isEmpty())
            <div class="alert-info">
                <i class="bi bi-inbox me-2"></i> No hay postulaciones registradas aún.
            </div>
        @else
            <div class="table-responsive">
                <table class="table-rrhh">
                    <thead>
                        <tr>
                            <th>Aspirante</th>
                            <th>Oferta</th>
                            <th>Fecha Postulación</th>
                            <th>Estado Actual</th>
                            <th>Cambiar Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($postulaciones as $postulacion)
                        <tr>
                            <td>
                                <strong>{{ $postulacion->aspirante->nombre }} {{ $postulacion->aspirante->apellido }}</strong>
                            </td>
                            <td>{{ $postulacion->ofertaLaboral->titulo }}</td>
                            <td>{{ \Carbon\Carbon::parse($postulacion->fechapostulacion)->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($postulacion->historialEstados->isNotEmpty())
                                    <span class="badge-estado">
                                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        {{ $postulacion->historialEstados->last()->estado->nombreestado }}
                                    </span>
                                @else
                                    <span class="badge-estado sin-estado">Sin estado</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('rrhh.cambiar.estado.actualizar') }}" method="POST" class="form-actualizar">
                                    @csrf
                                    <input type="hidden" name="idpostulacion" value="{{ $postulacion->idpostulacion }}">
                                    <select name="idestado" class="form-select" required>
                                        <option value="">-- Seleccionar --</option>
                                        @foreach($estados as $estado)
                                            <option value="{{ $estado->idestado }}">{{ $estado->nombreestado }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-actualizar">
                                        <i class="bi bi-check-lg"></i> Actualizar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ route('rrhh.index') }}" class="login-link">
                <i class="bi bi-arrow-left"></i> Volver al Panel de RRHH
            </a>
        </div>

    </div>
@endsection