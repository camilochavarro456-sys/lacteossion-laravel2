<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 15mm 10mm;
            size: A4 portrait;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #2C3E50;
        }

        /* Header corporativo */
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #1ABC9C;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #148F77;
            font-size: 16px;
            margin: 0 0 4px 0;
            font-weight: 800;
        }

        .header .sub {
            color: #5D6D7E;
            font-size: 9px;
        }

        /* Chip de filtro aplicado */
        .filtro-chip {
            display: inline-block;
            background: #E8F8F5;
            color: #148F77;
            font-size: 9px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 50px;
            border: 1px solid #A3E4D7;
            margin: 10px 0 15px 0;
        }

        .filtro-chip strong {
            color: #1ABC9C;
        }

        /* Tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #1ABC9C;
            color: #fff;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 6px;
            border: none;
            text-align: left;
            font-weight: 700;
        }

        td {
            border: 1px solid #E8F8F5;
            padding: 6px;
            font-size: 9px;
            vertical-align: top;
            line-height: 1.4;
        }

        tr:nth-child(even) td {
            background-color: #F8FDFB;
        }

        /* Anchos de columna */
        .col-fecha {
            width: 20%;
            text-align: right;
            white-space: nowrap;
            color: #5D6D7E;
        }

        .col-aspirante {
            width: 25%;
            font-weight: bold;
        }

        .col-oferta {
            width: 35%;
        }

        .col-estado {
            width: 20%;
            text-align: center;
        }

        /* Badge de estado (forma de píldora menta) */
        .estado-badge {
            background-color: #E8F8F5;
            color: #148F77;
            padding: 3px 10px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
            font-size: 8px;
            border: 1px solid #A3E4D7;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Fila vacía */
        .fila-vacia td {
            text-align: center;
            padding: 20px;
            color: #95A5A6;
            font-style: italic;
        }

        /* Footer */
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #95A5A6;
            border-top: 1px solid #E8F8F5;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Lácteos Sion</h1>
        <div class="sub">
            Historial de Cambios de Estado · Generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
    </div>

    @if(!empty($filtro))
        <div style="text-align: center;">
            <span class="filtro-chip">
                Filtro aplicado: Estado ID <strong>{{ $filtro }}</strong>
            </span>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th class="col-fecha">Fecha Cambio</th>
                <th class="col-aspirante">Aspirante</th>
                <th class="col-oferta">Oferta</th>
                <th class="col-estado">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($historial as $h)
            <tr>
                <td class="col-fecha">{{ \Carbon\Carbon::parse($h->fechacambio)->format('d/m/Y H:i') }}</td>
                <td class="col-aspirante">{{ $h->postulacion->aspirante->nombre }} {{ $h->postulacion->aspirante->apellido }}</td>
                <td class="col-oferta">{{ $h->postulacion->ofertaLaboral->titulo }}</td>
                <td class="col-estado">
                    <span class="estado-badge">{{ $h->estado->nombreestado }}</span>
                </td>
            </tr>
            @empty
            <tr class="fila-vacia">
                <td colspan="4">No hay registros en el historial{{ !empty($filtro) ? ' con el filtro aplicado' : '' }}.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        © 2026 Lácteos Sion · Documento generado automáticamente
    </div>

</body>
</html>