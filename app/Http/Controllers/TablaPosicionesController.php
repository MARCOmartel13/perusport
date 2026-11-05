<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use Illuminate\Http\JsonResponse;

class TablaPosicionesController extends Controller
{
    public function obtenerTabla(Torneo $torneo): JsonResponse
    {
        $equipos = $torneo->equipos;
        $partidosFinalizados = $torneo->partidos()->where('estado', 'finalizado')->get();

        $posiciones = $equipos->map(function ($equipo) use ($partidosFinalizados) {
            $stats = [
                'equipo_id' => $equipo->id,
                'nombre' => $equipo->nombre,
                'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0,
                'gf' => 0, 'gc' => 0, 'dg' => 0, 'puntos' => 0
            ];

            foreach ($partidosFinalizados as $partido) {
                if ($partido->equipo_local_id == $equipo->id || $partido->equipo_visitante_id == $equipo->id) {
                    $stats['pj']++;
                    $esLocal = $partido->equipo_local_id == $equipo->id;
                    $golesPropios = $esLocal ? $partido->goles_local : $partido->goles_visitante;
                    $golesRival = $esLocal ? $partido->goles_visitante : $partido->goles_local;

                    $stats['gf'] += $golesPropios;
                    $stats['gc'] += $golesRival;

                    if ($golesPropios > $golesRival) {
                        $stats['pg']++;
                        $stats['puntos'] += 3;
                    } elseif ($golesPropios == $golesRival) {
                        $stats['pe']++;
                        $stats['puntos'] += 1;
                    } else {
                        $stats['pp']++;
                    }
                }
            }

            $stats['dg'] = $stats['gf'] - $stats['gc'];
            return $stats;
        });

        $tablaOrdenada = $posiciones->sort(function ($a, $b) {
            if ($a['puntos'] === $b['puntos']) {
                return $b['dg'] <=> $a['dg'];
            }
            return $b['puntos'] <=> $a['puntos'];
        })->values();

        return response()->json([
            'torneo' => $torneo->nombre,
            'tabla' => $tablaOrdenada
        ], 200);
    }
}