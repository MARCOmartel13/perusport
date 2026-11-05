<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Http\Requests\GuardarTorneoRequest;
use Illuminate\Http\JsonResponse;

class TorneoController extends Controller
{
    public function index(): JsonResponse
    {
        $torneos = Torneo::with('organizador')->withCount('equipos')->get();

        return response()->json([
            'estado' => 'éxito',
            'datos' => $torneos
        ], 200);
    }

    public function store(GuardarTorneoRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $datos['usuario_id'] = auth()->id() ?? 1;

        $torneo = Torneo::create($datos);

        return response()->json([
            'mensaje' => 'Torneo creado exitosamente',
            'datos' => $torneo
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $torneo = Torneo::with(['organizador', 'equipos', 'partidos'])->find($id);

        if (!$torneo) {
            return response()->json(['error' => 'Torneo no encontrado'], 404);
        }

        return response()->json($torneo, 200);
    }
}