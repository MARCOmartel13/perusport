<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Oficial - {{ $torneo->nombre }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 30px; font-size: 12px; }
        .header { border-bottom: 3px solid #991b1b; padding-bottom: 12px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .brand { color: #991b1b; font-size: 22px; font-weight: bold; }
        h1 { margin: 4px 0; font-size: 18px; }
        h2 { color: #1b365d; font-size: 14px; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-top: 22px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1b365d; color: #ffffff; padding: 7px; text-align: center; font-size: 11px; }
        td { border: 1px solid #cbd5e1; padding: 6px; text-align: center; }
        td.left { text-align: left; }
        .no-print { margin-bottom: 20px; background: #f1f5f9; padding: 12px; border-radius: 6px; text-align: right; }
        .btn { background: #991b1b; color: #fff; border: none; padding: 8px 16px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button class="btn" onclick="window.print()">Guardar como PDF / Imprimir</button>
    </div>

    <div class="header">
        <div>
            <div class="brand">PERUSPORT</div>
            <h1>{{ $torneo->nombre }}</h1>
            <div>Disciplina: <strong>{{ strtoupper($torneo->deporte) }}</strong> | Formato: <strong>{{ str_replace('_', ' ', ucfirst($torneo->formato)) }}</strong> | Estado: <strong>{{ strtoupper($torneo->estado) }}</strong></div>
        </div>
        <div style="text-align: right; font-size: 11px;">
            <div>Organizador: {{ $torneo->organizador->name ?? 'PeruSport' }}</div>
            <div>Emisión: {{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    <h2>1. Tabla Oficial de Posiciones</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th style="text-align:left;">Equipo / Participante</th>
                <th>PJ</th>
                <th>PG</th>
                <th>PE</th>
                <th>PP</th>
                <th>{{ $reglas['lbl_favor'] }}</th>
                <th>{{ $reglas['lbl_contra'] }}</th>
                <th>{{ $reglas['lbl_dif'] }}</th>
                <th>PTS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posiciones as $idx => $fila)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="left"><strong>{{ $fila['nombre'] }}</strong></td>
                    <td>{{ $fila['pj'] }}</td>
                    <td>{{ $fila['pg'] }}</td>
                    <td>{{ $fila['pe'] }}</td>
                    <td>{{ $fila['pp'] }}</td>
                    <td>{{ $fila['gf'] }}</td>
                    <td>{{ $fila['gc'] }}</td>
                    <td>{{ $fila['dg'] }}</td>
                    <td><strong>{{ $fila['puntos'] }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>2. Calendario de Encuentros (Fixture)</h2>
    @foreach($partidos as $jornada => $encuentros)
        <p style="margin: 10px 0 4px; font-weight: bold; color: #991b1b;">Jornada / Ronda {{ $jornada }}</p>
        <table>
            <thead>
                <tr>
                    <th>Local</th>
                    <th>Marcador</th>
                    <th>Visitante</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($encuentros as $p)
                    <tr>
                        <td class="left">{{ $p->equipoLocal->nombre }}</td>
                        <td><strong>{{ $p->goles_local ?? '-' }} - {{ $p->goles_visitante ?? '-' }}</strong></td>
                        <td class="left">{{ $p->equipoVisitante->nombre }}</td>
                        <td>{{ strtoupper($p->estado) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>