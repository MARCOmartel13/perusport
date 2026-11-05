<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Partido;
use App\Services\ServicioFixture;
use App\Http\Requests\ActualizarMarcadorRequest;
use Illuminate\Http\JsonResponse;

class PartidoController extends Controller
{
    public function generarFixture(Torneo $torneo, ServicioFixture $servicioFixture): JsonResponse
    {
        if ($torneo->equipos()->count() < 2) {
            return response()->json([
                'error' => 'Se requieren al menos 2 equipos para generar el fixture.'
            ], 422);
        }

        if ($torneo->partidos()->exists()) {
            return response()->json([
                'error' => 'El fixture ya fue generado previamente.'
            ], 400);
        }

        $servicioFixture->generarTodosContraTodos($torneo);

        return response()->json([
            'mensaje' => 'Fixture generado exitosamente.',
            'total_partidos' => $torneo->partidos()->count()
        ], 201);
    }

    public function actualizarMarcador(ActualizarMarcadorRequest $request, Partido $partido): JsonResponse
    {
        $datos = $request->validated();

        $partido->update([
            'goles_local' => $datos['goles_local'],
            'goles_visitante' => $datos['goles_visitante'],
            'estado' => 'finalizado',
        ]);

        return response()->json([
            'mensaje' => 'Marcador actualizado correctamente.',
            'partido' => $partido
        ], 200);
    }
}