@extends('layouts.reporte')
@section('title', 'Reporte de Ofertas Laborales - Lácteos Sion')

@section('reporte-titulo', 'Reporte de Ofertas Laborales')

@section('reporte-acciones')
    <a href="{{ route('reportes.ofertas.pdf') }}" class="btn-descargar-pdf" target="_blank">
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

    @if($ofertas->isEmpty())
        <div class="reporte-vacio">
            <i class="bi bi-inbox"></i>
            <p class="mb-0">No hay ofertas laborales registradas.</p>
        </div>
    @else
        <span class="reporte-contador">
            <i class="bi bi-collection"></i>
            {{ $ofertas->count() }} {{ Str::plural('oferta', $ofertas->count()) }}
        </span>

        <div class="reporte-table-wrapper">
            <div class="table-responsive">
                <table class="table-reporte">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Ubicación</th>
                            <th>Requisitos</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ofertas as $oferta)
                        <tr>
                            <td class="celda-id"><span>{{ $oferta->idofertalaboral }}</span></td>
                            <td class="celda-titulo">{{ $oferta->titulo }}</td>
                            <td class="celda-ubicacion">{{ $oferta->ubicacion }}</td>
                            <td class="celda-requisitos">{{ $oferta->requisitos }}</td>
                            <td class="celda-fecha">
                                {{ \Carbon\Carbon::parse($oferta->fechacreacion)->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection