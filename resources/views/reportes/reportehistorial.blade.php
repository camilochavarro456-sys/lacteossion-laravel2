@extends('layouts.reporte')
@section('title', 'Reporte de Historial de Estados - Lácteos Sion')
@section('rrhh', true)

@section('reporte-titulo', 'Reporte de Historial de Estados')

@section('reporte-acciones')
    <a href="{{ route('reportes.historial.pdf', ['filtro' => $filtro]) }}" class="btn-descargar-pdf" target="_blank">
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

    {{-- Formulario de filtro por estado --}}
    <form method="GET" action="{{ route('reportes.historial') }}" class="reporte-filtro-form">
        <div class="filtro-input-group">
            <label for="filtro">
                <i class="bi bi-funnel"></i> Filtrar por estado
            </label>
            <select id="filtro" name="filtro" class="form-control-filtro">
                <option value="">-- Mostrar todos los estados --</option>
                @foreach($estados as $e)
                    <option value="{{ $e->idestado }}" {{ $filtro == $e->idestado ? 'selected' : '' }}>
                        {{ $e->nombreestado }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="reporte-filtro-actions">
            <button type="submit" class="btn-buscar">
                <i class="bi bi-funnel-fill"></i> Filtrar
            </button>
            <a href="{{ route('reportes.historial') }}" class="btn-limpiar">
                <i class="bi bi-x-circle"></i> Limpiar
            </a>
        </div>
    </form>

    {{-- Indicador de filtro activo --}}
    @if(!empty($filtro))
        @php
            $estadoSeleccionado = $estados->firstWhere('idestado', $filtro);
        @endphp
        @if($estadoSeleccionado)
            <span class="filtro-activo">
                <i class="bi bi-funnel-fill"></i>
                Filtrando por estado: "{{ $estadoSeleccionado->nombreestado }}"
            </span>
        @endif
    @endif

    {{-- Tabla de resultados --}}
    @if($historial->isEmpty())
        <div class="reporte-vacio">
            <i class="bi bi-inbox"></i>
            <p class="mb-0">
                @if(!empty($filtro) && isset($estadoSeleccionado))
                    No hay registros en el historial para el estado "<strong>{{ $estadoSeleccionado->nombreestado }}</strong>".
                @else
                    No hay registros en el historial de estados.
                @endif
            </p>
        </div>
    @else
        <span class="reporte-contador">
            <i class="bi bi-collection"></i>
            {{ $historial->count() }} {{ Str::plural('registro', $historial->count()) }}
            @if(!empty($filtro)) encontrado(s) @endif
        </span>

        <div class="reporte-table-wrapper">
            <div class="table-responsive">
                <table class="table-reporte">
                    <thead>
                        <tr>
                            <th>Fecha Cambio</th>
                            <th>Aspirante</th>
                            <th>Oferta</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($historial as $h)
                        <tr>
                            <td class="celda-fecha">
                                {{ \Carbon\Carbon::parse($h->fechacambio)->format('d/m/Y H:i') }}
                            </td>
                            <td class="celda-titulo">{{ $h->postulacion->aspirante->nombre }} {{ $h->postulacion->aspirante->apellido }}</td>
                            <td>{{ $h->postulacion->ofertaLaboral->titulo }}</td>
                            <td>
                                <span class="badge-estado">
                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                    {{ $h->estado->nombreestado }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection