@extends('layouts.reporte')
@section('title', 'Reporte de Hojas de Vida - Lácteos Sion')
@section('rrhh', true)

@section('reporte-titulo', 'Reporte de Hojas de Vida')

@section('reporte-acciones')
    <a href="{{ route('reportes.hojasvida.pdf') }}" class="btn-descargar-pdf" target="_blank">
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

    @if($hojasVida->isEmpty())
        <div class="reporte-vacio">
            <i class="bi bi-inbox"></i>
            <p class="mb-0">No hay hojas de vida registradas.</p>
        </div>
    @else
        <span class="reporte-contador">
            <i class="bi bi-collection"></i>
            {{ $hojasVida->count() }} {{ Str::plural('hoja de vida', $hojasVida->count()) }}
        </span>

        <div class="reporte-table-wrapper">
            <div class="table-responsive">
                <table class="table-reporte">
                    <thead>
                        <tr>
                            <th>Aspirante</th>
                            <th>Correo</th>
                            <th>Perfil Profesional</th>
                            <th>Fecha Subida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hojasVida as $hv)
                        <tr>
                            <td class="celda-titulo">{{ $hv->aspirante->nombre }} {{ $hv->aspirante->apellido }}</td>
                            <td class="celda-ubicacion">{{ $hv->aspirante->correo }}</td>
                            <td class="celda-requisitos">{{ $hv->perfilprofesional }}</td>
                            <td class="celda-fecha">
                                {{ \Carbon\Carbon::parse($hv->fechasubida)->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection