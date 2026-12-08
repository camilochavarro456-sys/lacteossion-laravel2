@extends('layouts.reporte')
@section('title', 'Reporte de Usuarios - Lácteos Sion')
@section('rrhh', true)

@section('reporte-titulo', 'Reporte de Usuarios Registrados')

@section('reporte-acciones')
    <a href="{{ route('reportes.usuarios.pdf') }}" class="btn-descargar-pdf" target="_blank">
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

    @if($usuarios->isEmpty())
        <div class="reporte-vacio">
            <i class="bi bi-people"></i>
            <p class="mb-0">No hay usuarios registrados en el sistema.</p>
        </div>
    @else
        <span class="reporte-contador">
            <i class="bi bi-collection"></i>
            {{ $usuarios->count() }} {{ Str::plural('usuario', $usuarios->count()) }}
        </span>

        <div class="reporte-table-wrapper">
            <div class="table-responsive">
                <table class="table-reporte">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $u)
                        <tr>
                            <td class="celda-id">
                                <span>{{ $u->idusuario }}</span>
                            </td>
                            <td class="celda-titulo">{{ $u->nombre }}</td>
                            <td>{{ $u->apellido }}</td>
                            <td class="celda-ubicacion">{{ $u->correo }}</td>
                            <td class="col-rol">
                                @php
                                    $rolClass = 'rol-default';
                                    if (strtolower($u->rol) === 'admin') $rolClass = 'rol-admin';
                                    elseif (strtolower($u->rol) === 'rrhh') $rolClass = 'rol-rrhh';
                                    elseif (strtolower($u->rol) === 'aspirante') $rolClass = 'rol-aspirante';
                                @endphp
                                <span class="rol-badge {{ $rolClass }}">{{ $u->rol }}</span>
                            </td>
                            <td class="celda-fecha">{{ $u->telefono }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection