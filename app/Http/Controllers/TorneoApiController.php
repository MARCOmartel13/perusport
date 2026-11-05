<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Partido;
use App\Http\Requests\ActualizarMarcadorRequest;
use App\Services\ServicioFixture;
use Illuminate\Http\Request;

class TorneoApiController extends Controller
{
    public function index()
    {
        $torneos = Torneo::with('organizador')->withCount('equipos')->get();
        
        return response()->json([
            'estado' => 'éxito',
            'datos' => $torneos
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'deporte' => 'required|string|in:futbol,tenis,esports,basquet',
            'formato' => 'required|string|in:todos_contra_todos,eliminacion_directa,grupos',
            'max_equipos' => 'required|integer|min:2|max:32',
            'usuario_id' => 'nullable|integer|exists:users,id',
        ]);

        $torneo = Torneo::create([
            'usuario_id' => $validated['usuario_id'] ?? auth()->id() ?? 1,
            'nombre' => $validated['nombre'],
            'deporte' => $validated['deporte'],
            'formato' => $validated['formato'],
            'max_equipos' => $validated['max_equipos'],
            'estado' => 'abierto',
        ]);

        return response()->json([
            'estado' => 'éxito',
            'mensaje' => 'Torneo creado con éxito vía API',
            'datos' => $torneo
        ], 201);
    }

    public function generarFixture(Torneo $torneo, ServicioFixture $servicioFixture)
    {
        if ($torneo->partidos()->count() > 0) {
            return response()->json(['error' => 'El fixture ya fue generado previamente.'], 400);
        }

        if ($torneo->equipos()->count() < 2) {
            return response()->json(['error' => 'Se necesitan mínimo 2 equipos.'], 400);
        }

        $servicioFixture->generarTodosContraTodos($torneo);

        return response()->json([
            'estado' => 'éxito',
            'mensaje' => 'Fixture generado correctamente.'
        ], 200);
    }

    public function posiciones(Torneo $torneo)
    {
        return response()->json([
            'estado' => 'éxito',
            'torneo' => $torneo->nombre,
            'equipos' => $torneo->equipos
        ], 200);
    }

    public function actualizarMarcador(ActualizarMarcadorRequest $request, Partido $partido)
    {
        $datos = $request->validated();

        $partido->update([
            'goles_local' => $datos['goles_local'],
            'goles_visitante' => $datos['goles_visitante'],
            'estado' => 'finalizado',
        ]);

        return response()->json([
            'estado' => 'éxito',
            'mensaje' => 'Marcador actualizado correctamente.',
            'datos' => $partido
        ], 200);
    }
}