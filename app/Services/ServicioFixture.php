<?php

namespace App\Services;

use App\Models\Torneo;
use App\Models\Partido;

class ServicioFixture
{
    public function generarTodosContraTodos(Torneo $torneo): void
    {
        $equipos = $torneo->equipos->pluck('id')->toArray();

        if (count($equipos) % 2 != 0) {
            $equipos[] = null;
        }

        $numEquipos = count($equipos);
        $numJornadas = $numEquipos - 1;
        $partidosPorJornada = $numEquipos / 2;

        for ($jornada = 1; $jornada <= $numJornadas; $jornada++) {
            for ($i = 0; $i < $partidosPorJornada; $i++) {
                $local = $equipos[$i];
                $visitante = $equipos[$numEquipos - 1 - $i];

                if ($local !== null && $visitante !== null) {
                    Partido::create([
                        'torneo_id' => $torneo->id,
                        'equipo_local_id' => $jornada % 2 == 0 ? $visitante : $local,
                        'equipo_visitante_id' => $jornada % 2 == 0 ? $local : $visitante,
                        'jornada' => $jornada,
                        'estado' => 'programado',
                    ]);
                }
            }

            $ultimo = array_pop($equipos);
            array_splice($equipos, 1, 0, [$ultimo]);
        }
    }
}