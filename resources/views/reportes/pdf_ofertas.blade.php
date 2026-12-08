<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        /* Márgenes de página para DomPDF */
        @page {
            margin: 15mm 10mm;
            size: A4 landscape;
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

        /* Anchos de columna en % (DomPDF los respeta bien) */
        .col-id {
            width: 6%;
            text-align: center;
            font-weight: bold;
            color: #148F77;
        }

        .col-titulo {
            width: 18%;
            font-weight: bold;
        }

        .col-ubicacion {
            width: 15%;
        }

        .col-requisitos {
            width: 50%;
            word-wrap: break-word;      /* <-- Arregla texto largo */
            word-break: break-word;
        }

        .col-fecha {
            width: 11%;
            text-align: center;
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
            Reporte de Ofertas Laborales · Generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-id">ID</th>
                <th class="col-titulo">Título</th>
                <th class="col-ubicacion">Ubicación</th>
                <th class="col-requisitos">Requisitos</th>
                <th class="col-fecha">Fecha</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ofertas as $o)
            <tr>
                <td class="col-id">{{ $o->idofertalaboral }}</td>
                <td class="col-titulo">{{ $o->titulo }}</td>
                <td class="col-ubicacion">{{ $o->ubicacion }}</td>
                <td class="col-requisitos">{{ $o->requisitos }}</td>
                <td class="col-fecha">{{ \Carbon\Carbon::parse($o->fechapublicacion)->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr class="fila-vacia">
                <td colspan="5">No hay ofertas laborales registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        © 2026 Lácteos Sion · Documento generado automáticamente
    </div>

</body>
</html>