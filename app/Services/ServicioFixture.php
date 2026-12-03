<?php

namespace App\Services;

use App\Models\Torneo;
use App\Models\Partido;

class ServicioFixture
{
    /**
     * Despacha la generación del fixture según el formato configurado en el torneo.
     */
    public function generar(Torneo $torneo): void
    {
        match ($torneo->formato) {
            'eliminacion_directa' => $this->generarEliminacionDirecta($torneo),
            'grupos'              => $this->generarFaseDeGrupos($torneo),
            default               => $this->generarTodosContraTodos($torneo),
        };
    }

    /**
     * Genera el calendario completo todos contra todos (Round-Robin).
     */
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
                        'torneo_id'           => $torneo->id,
                        'equipo_local_id'     => $jornada % 2 == 0 ? $visitante : $local,
                        'equipo_visitante_id' => $jornada % 2 == 0 ? $local : $visitante,
                        'jornada'             => $jornada,
                        'estado'              => 'programado',
                    ]);
                }
            }

            $ultimo = array_pop($equipos);
            array_splice($equipos, 1, 0, [$ultimo]);
        }
    }

    /**
     * Genera los cruces iniciales de eliminación directa (Ronda 1).
     */
    public function generarEliminacionDirecta(Torneo $torneo): void
    {
        $equipos = $torneo->equipos->pluck('id')->shuffle()->values()->toArray();
        $total = count($equipos);

        for ($i = 0; $i + 1 < $total; $i += 2) {
            Partido::create([
                'torneo_id'           => $torneo->id,
                'equipo_local_id'     => $equipos[$i],
                'equipo_visitante_id' => $equipos[$i + 1],
                'jornada'             => 1,
                'estado'              => 'programado',
            ]);
        }
    }

    /**
     * Genera la siguiente ronda de eliminación directa con los ganadores de la ronda anterior.
     */
    public function avanzarRondaEliminacion(Torneo $torneo): bool
    {
        $ultimaJornada = $torneo->partidos()->max('jornada');
        if (!$ultimaJornada) {
            return false;
        }

        $partidosRonda = $torneo->partidos()->where('jornada', $ultimaJornada)->get();

        foreach ($partidosRonda as $p) {
            if ($p->estado !== 'finalizado') {
                return false;
            }
            if ($p->goles_local === $p->goles_visitante) {
                return false;
            }
        }

        $ganadores = $partidosRonda->map(function ($p) {
            return $p->goles_local > $p->goles_visitante ? $p->equipo_local_id : $p->equipo_visitante_id;
        })->values()->toArray();

        if (count($ganadores) < 2) {
            return false;
        }

        $siguienteJornada = $ultimaJornada + 1;
        for ($i = 0; $i + 1 < count($ganadores); $i += 2) {
            Partido::create([
                'torneo_id'           => $torneo->id,
                'equipo_local_id'     => $ganadores[$i],
                'equipo_visitante_id' => $ganadores[$i + 1],
                'jornada'             => $siguienteJornada,
                'estado'              => 'programado',
            ]);
        }

        return true;
    }

    /**
     * Divide los equipos inscritos en dos grupos y genera sus jornadas.
     */
    public function generarFaseDeGrupos(Torneo $torneo): void
    {
        $equipos = $torneo->equipos->pluck('id')->values()->toArray();
        $mitad = (int) ceil(count($equipos) / 2);

        $grupos = [
            array_slice($equipos, 0, $mitad),
            array_slice($equipos, $mitad),
        ];

        foreach ($grupos as $grupo) {
            if (count($grupo) < 2) {
                continue;
            }
            if (count($grupo) % 2 != 0) {
                $grupo[] = null;
            }

            $n = count($grupo);
            $jornadas = $n - 1;
            $porJornada = $n / 2;

            for ($j = 1; $j <= $jornadas; $j++) {
                for ($i = 0; $i < $porJornada; $i++) {
                    $local = $grupo[$i];
                    $visitante = $grupo[$n - 1 - $i];

                    if ($local !== null && $visitante !== null) {
                        Partido::create([
                            'torneo_id'           => $torneo->id,
                            'equipo_local_id'     => $local,
                            'equipo_visitante_id' => $visitante,
                            'jornada'             => $j,
                            'estado'              => 'programado',
                        ]);
                    }
                }
                $ultimo = array_pop($grupo);
                array_splice($grupo, 1, 0, [$ultimo]);
            }
        }
    }
}