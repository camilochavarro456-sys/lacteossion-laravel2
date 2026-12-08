@extends('layouts.reporte')
@section('title', 'Reporte de Postulaciones - Lácteos Sion')
@section('rrhh', true)

@section('reporte-titulo', 'Reporte de Postulaciones')

@section('reporte-acciones')
    <a href="{{ route('reportes.postulaciones.pdf', ['filtro' => $filtro]) }}" class="btn-descargar-pdf" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> Descargar PDF
    </a>
    <a href="{{ route('rrhh.index') }}" class="btn-volver-reporte">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
@endsection

@section('reporte-cuerpo')

    @if(session('success'))
        <div class="alert alert-success text-center">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Formulario de búsqueda --}}
    <form method="GET" action="{{ route('reportes.postulaciones') }}" class="reporte-filtro-form">
        <div class="filtro-input-group">
            <label for="filtro">
                <i class="bi bi-search"></i> Buscar por título de oferta
            </label>
            <input type="text"
                   id="filtro"
                   name="filtro"
                   class="form-control-filtro"
                   placeholder="Ej: Operario, Conductor, Auxiliar..."
                   value="{{ $filtro ?? '' }}">
        </div>
        <div class="reporte-filtro-actions">
            <button type="submit" class="btn-buscar">
                <i class="bi bi-search"></i> Buscar
            </button>
            <a href="{{ route('reportes.postulaciones') }}" class="btn-limpiar">
                <i class="bi bi-x-circle"></i> Limpiar
            </a>
        </div>
    </form>

    {{-- Indicador de filtro activo --}}
    @if(!empty($filtro))
        <span class="filtro-activo">
            <i class="bi bi-funnel-fill"></i>
            Filtrando por: "{{ $filtro }}"
        </span>
    @endif

    {{-- Tabla de resultados --}}
    @if($postulaciones->isEmpty())
        <div class="reporte-vacio">
            <i class="bi bi-inbox"></i>
            <p class="mb-0">
                @if(!empty($filtro))
                    No se encontraron postulaciones para "<strong>{{ $filtro }}</strong>".
                @else
                    No hay postulaciones registradas.
                @endif
            </p>
        </div>
    @else
        <span class="reporte-contador">
            <i class="bi bi-collection"></i>
            {{ $postulaciones->count() }} {{ Str::plural('postulación', $postulaciones->count()) }}
            @if(!empty($filtro)) encontradas @endif
        </span>

        <div class="reporte-table-wrapper">
            <div class="table-responsive">
                <table class="table-reporte">
                    <thead>
                        <tr>
                            <th>Aspirante</th>
                            <th>Oferta Laboral</th>
                            <th>Ubicación</th>
                            <th>Fecha Postulación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($postulaciones as $p)
                        <tr>
                            <td class="celda-titulo">{{ $p->aspirante->nombre }} {{ $p->aspirante->apellido }}</td>
                            <td>{{ $p->ofertaLaboral->titulo }}</td>
                            <td class="celda-ubicacion">{{ $p->ofertaLaboral->ubicacion }}</td>
                            <td class="celda-fecha">
                                {{ \Carbon\Carbon::parse($p->fechapostulacion)->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection