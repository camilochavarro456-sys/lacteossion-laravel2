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
        .col-aspirante {
            width: 25%;
            font-weight: bold;
        }

        .col-correo {
            width: 20%;
            word-wrap: break-word;
        }

        .col-perfil {
            width: 40%;
            word-wrap: break-word;
            word-break: break-word;
            line-height: 1.5;
        }

        .col-fecha {
            width: 15%;
            text-align: right;
            white-space: nowrap;
            color: #5D6D7E;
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
            Reporte de Hojas de Vida · Generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-aspirante">Aspirante</th>
                <th class="col-correo">Correo</th>
                <th class="col-perfil">Perfil Profesional</th>
                <th class="col-fecha">Fecha Subida</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hojasVida as $hv)
            <tr>
                <td class="col-aspirante">{{ $hv->aspirante->nombre }} {{ $hv->aspirante->apellido }}</td>
                <td class="col-correo">{{ $hv->aspirante->correo }}</td>
                <td class="col-perfil">{{ $hv->perfilprofesional }}</td>
                <td class="col-fecha">{{ \Carbon\Carbon::parse($hv->fechasubida)->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr class="fila-vacia">
                <td colspan="4">No hay hojas de vida registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        © 2026 Lácteos Sion · Documento generado automáticamente
    </div>

</body>
</html>