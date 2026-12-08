<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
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
            vertical-align: middle;
            line-height: 1.4;
        }

        tr:nth-child(even) td {
            background-color: #F8FDFB;
        }

        /* Anchos de columna */
        .col-id {
            width: 5%;
            text-align: center;
            font-weight: bold;
            color: #148F77;
        }

        .col-nombre { width: 20%; font-weight: bold; }
        .col-apellido { width: 20%; }
        
        .col-correo {
            width: 25%;
            word-wrap: break-word;
            color: #5D6D7E;
        }

        .col-rol {
            width: 15%;
            text-align: center;
        }

        .col-telefono {
            width: 15%;
            text-align: center;
            white-space: nowrap;
        }

        /* Badge de Rol */
        .rol-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Colores específicos por rol para identificarlos rápido */
        .rol-admin { background-color: #148F77; color: #fff; }
        .rol-rrhh { background-color: #48C9B0; color: #fff; }
        .rol-aspirante { background-color: #E8F8F5; color: #148F77; border: 1px solid #A3E4D7; }
        .rol-default { background-color: #F5F5F5; color: #95A5A6; }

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
            Reporte de Usuarios del Sistema · Generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-id">ID</th>
                <th class="col-nombre">Nombre</th>
                <th class="col-apellido">Apellido</th>
                <th class="col-correo">Correo</th>
                <th class="col-rol">Rol</th>
                <th class="col-telefono">Teléfono</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $u)
            <tr>
                <td class="col-id">{{ $u->idusuario }}</td>
                <td class="col-nombre">{{ $u->nombre }}</td>
                <td class="col-apellido">{{ $u->apellido }}</td>
                <td class="col-correo">{{ $u->correo }}</td>
                <td class="col-rol">
                    @php
                        $rolClass = 'rol-default';
                        if (strtolower($u->rol) === 'admin') $rolClass = 'rol-admin';
                        elseif (strtolower($u->rol) === 'rrhh') $rolClass = 'rol-rrhh';
                        elseif (strtolower($u->rol) === 'aspirante') $rolClass = 'rol-aspirante';
                    @endphp
                    <span class="rol-badge {{ $rolClass }}">{{ $u->rol }}</span>
                </td>
                <td class="col-telefono">{{ $u->telefono }}</td>
            </tr>
            @empty
            <tr class="fila-vacia">
                <td colspan="6">No hay usuarios registrados en el sistema.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        © 2026 Lácteos Sion · Documento generado automáticamente
    </div>

</body>
</html>