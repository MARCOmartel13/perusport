<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarMarcadorRequest;
use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Torneo;
use App\Services\ServicioFixture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TorneoWebController extends Controller
{
    /**
     * Obtiene las reglas de puntuación y etiquetas según la disciplina deportiva.
     */
    private function obtenerReglasDeporte(string $deporte): array
    {
        return match ($deporte) {
            'tenis' => [
                'unidad' => 'Sets',
                'permite_empate' => false,
                'pts_win' => 2,
                'pts_draw' => 0,
                'pts_loss' => 0,
                'lbl_favor' => 'SF',
                'lbl_contra' => 'SC',
                'lbl_dif' => 'DS',
            ],
            'basquet' => [
                'unidad' => 'Puntos',
                'permite_empate' => false,
                'pts_win' => 2,
                'pts_draw' => 0,
                'pts_loss' => 1,
                'lbl_favor' => 'PF',
                'lbl_contra' => 'PC',
                'lbl_dif' => 'DP',
            ],
            'esports' => [
                'unidad' => 'Mapas',
                'permite_empate' => false,
                'pts_win' => 3,
                'pts_draw' => 0,
                'pts_loss' => 0,
                'lbl_favor' => 'MF',
                'lbl_contra' => 'MC',
                'lbl_dif' => 'DM',
            ],
            default => [
                'unidad' => 'Goles',
                'permite_empate' => true,
                'pts_win' => 3,
                'pts_draw' => 1,
                'pts_loss' => 0,
                'lbl_favor' => 'GF',
                'lbl_contra' => 'GC',
                'lbl_dif' => 'DG',
            ],
        };
    }

    /**
     * Lista el catálogo de torneos aplicando filtros opcionales por deporte y estado.
     */
    public function index(Request $request)
    {
        $deporte = $request->query('deporte');
        $estado  = $request->query('estado');

        $torneos = Torneo::with('organizador')
            ->withCount('equipos')
            ->when($deporte, fn($q) => $q->where('deporte', $deporte))
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->latest()
            ->get();

        return view('torneos.index', compact('torneos', 'deporte', 'estado'));
    }

    /**
     * Muestra el formulario de creación de un nuevo torneo (solo organizadores).
     */
    public function create()
    {
        return view('torneos.crear');
    }

    /**
     * Valida y almacena un nuevo torneo en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|min:4|max:255',
            'deporte'     => 'required|string|in:futbol,tenis,esports,basquet',
            'formato'     => 'required|string|in:todos_contra_todos,eliminacion_directa,grupos',
            'max_equipos' => 'required|integer|min:2|max:32',
        ], [
            'nombre.required' => 'El nombre del torneo es obligatorio.',
            'nombre.min'      => 'El nombre del torneo debe tener al menos 4 caracteres.',
        ]);

        $torneo = Torneo::create([
            'usuario_id'  => auth()->id(),
            'nombre'      => trim($validated['nombre']),
            'deporte'     => $validated['deporte'],
            'formato'     => $validated['formato'],
            'max_equipos' => $validated['max_equipos'],
            'estado'      => 'abierto',
        ]);

        return redirect()->route('web.torneos.equipos.index', $torneo)
            ->with('exito', 'Torneo creado con éxito. Ahora puedes registrar los participantes.');
    }

    /**
     * Muestra los participantes inscritos y el formulario de inscripción de un torneo.
     */
    public function equiposIndex(Torneo $torneo)
    {
        $torneo->load('equipos');
        return view('torneos.equipos', compact('torneo'));
    }

    /**
     * Registra un equipo o participante con delegado, contacto y escudo opcional.
     */
    public function agregarEquipo(Request $request, Torneo $torneo)
    {
        $validated = $request->validate([
            'nombre'   => 'required|string|min:3|max:80',
            'delegado' => 'nullable|string|max:100',
            'contacto' => 'nullable|string|max:50',
            'escudo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nombre.required' => 'El nombre del equipo o participante es obligatorio.',
            'nombre.min'      => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max'      => 'El nombre no puede superar los 80 caracteres.',
            'escudo.image'    => 'El archivo del escudo debe ser una imagen válida.',
            'escudo.max'      => 'El escudo no debe pesar más de 2 MB.',
        ]);

        if ($torneo->estado !== 'abierto') {
            return redirect()->back()->with('error', 'Este torneo ya cerró su etapa de inscripciones.');
        }

        if ($torneo->partidos()->count() > 0) {
            return redirect()->back()->with('error', 'No se pueden inscribir equipos cuando el fixture ya fue generado.');
        }

        if ($torneo->equipos()->count() >= $torneo->max_equipos) {
            return redirect()->back()->with('error', 'El torneo alcanzó el límite máximo de participantes.');
        }

        $duplicado = $torneo->equipos()
            ->whereRaw('LOWER(equipos.nombre) = ?', [mb_strtolower(trim($validated['nombre']))])
            ->exists();

        if ($duplicado) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe un participante inscrito con ese nombre en este torneo.');
        }

        $rutaEscudo = null;
        if ($request->hasFile('escudo')) {
            $rutaEscudo = $request->file('escudo')->store('escudos', 'public');
        }

        $equipo = Equipo::create([
            'nombre'     => trim($validated['nombre']),
            'delegado'   => $validated['delegado'] ?? null,
            'contacto'   => $validated['contacto'] ?? null,
            'escudo'     => $rutaEscudo,
            'capitan_id' => auth()->id(),
        ]);

        $torneo->equipos()->attach($equipo->id);

        return redirect()->back()
            ->with('exito', 'Participante "' . $equipo->nombre . '" registrado correctamente en el torneo.');
    }

    /**
     * Muestra el perfil detallado de un equipo participante dentro del torneo.
     */
    public function equipoShow(Torneo $torneo, Equipo $equipo)
    {
        $partidos = $torneo->partidos()
            ->with(['equipoLocal', 'equipoVisitante'])
            ->where(function ($q) use ($equipo) {
                $q->where('equipo_local_id', $equipo->id)
                  ->orWhere('equipo_visitante_id', $equipo->id);
            })
            ->orderBy('jornada')
            ->get();

        return view('torneos.equipo-perfil', compact('torneo', 'equipo', 'partidos'));
    }

    /**
     * Retira un equipo del torneo si aún no se ha generado el fixture.
     */
    public function quitarEquipo(Torneo $torneo, Equipo $equipo)
    {
        $esCapitan     = $equipo->capitan_id === auth()->id();
        $esOrganizador = $torneo->usuario_id === auth()->id();

        if (!$esCapitan && !$esOrganizador) {
            abort(403, 'No tienes permiso para retirar este participante.');
        }

        if ($torneo->partidos()->count() > 0) {
            return redirect()->back()->with('error', 'No se pueden eliminar equipos si el fixture ya fue generado.');
        }

        $torneo->equipos()->detach($equipo->id);

        return redirect()->back()->with('exito', 'Participante eliminado del torneo.');
    }

    /**
     * Lista los equipos inscritos por el usuario cliente autenticado.
     */
    public function misInscripciones()
    {
        $equipos = Equipo::with('torneos')
            ->where('capitan_id', auth()->id())
            ->latest()
            ->get();

        return view('cliente.inscripciones', compact('equipos'));
    }

    /**
     * Muestra el calendario de partidos agrupado por jornada.
     */
    public function fixture(Torneo $torneo)
    {
        $reglas = $this->obtenerReglasDeporte($torneo->deporte);

        $partidos = $torneo->partidos()
            ->with(['equipoLocal', 'equipoVisitante'])
            ->orderBy('jornada')
            ->get()
            ->groupBy('jornada');

        return view('torneos.fixture', compact('torneo', 'partidos', 'reglas'));
    }

    /**
     * Genera automáticamente los cruces del torneo según su formato de competencia.
     */
    public function generarFixture(Torneo $torneo, ServicioFixture $servicioFixture)
    {
        Gate::authorize('update', $torneo);

        if ($torneo->partidos()->count() > 0) {
            return redirect()->back()->with('error', 'El fixture para este torneo ya ha sido generado.');
        }

        if ($torneo->equipos()->count() < 2) {
            return redirect()->back()->with('error', 'Se necesitan al menos 2 participantes para generar el fixture.');
        }

        $servicioFixture->generar($torneo);

        return redirect()->route('web.torneos.fixture', $torneo)
            ->with('exito', '¡Fixture (' . str_replace('_', ' ', $torneo->formato) . ') generado con éxito!');
    }

    /**
     * Genera la siguiente ronda en torneos con formato de eliminación directa.
     */
    public function avanzarRonda(Torneo $torneo, ServicioFixture $servicioFixture)
    {
        Gate::authorize('update', $torneo);

        if ($torneo->formato !== 'eliminacion_directa') {
            return redirect()->back()->with('error', 'Esta acción solo aplica a torneos de eliminación directa.');
        }

        if (!$servicioFixture->avanzarRondaEliminacion($torneo)) {
            return redirect()->back()->with('error', 'Completa todos los partidos de la ronda actual sin empates para avanzar.');
        }

        return redirect()->route('web.torneos.fixture', $torneo)
            ->with('exito', '¡Siguiente ronda de eliminación directa generada!');
    }

    /**
     * Calcula y ordena la tabla de posiciones según las reglas de la disciplina.
     */
    public function posiciones(Request $request, Torneo $torneo)
    {
        $torneo->load('equipos');
        $equipos = $torneo->equipos;

        $reglas = $this->obtenerReglasDeporte($torneo->deporte);
        $jornadas = $torneo->partidos()->distinct()->pluck('jornada')->sort()->values();
        $jornadaFiltro = $request->query('jornada');

        $queryPartidos = $torneo->partidos()->where('estado', 'finalizado');

        if ($jornadaFiltro) {
            $queryPartidos->where('jornada', '<=', $jornadaFiltro);
        }

        $partidosFinalizados = $queryPartidos->get();

        $posiciones = $equipos->map(function ($equipo) use ($partidosFinalizados, $reglas) {
            $stats = [
                'id'     => $equipo->id,
                'nombre' => $equipo->nombre,
                'logo'   => $equipo->escudo,
                'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0,
                'gf' => 0, 'gc' => 0, 'dg' => 0, 'puntos' => 0,
            ];

            foreach ($partidosFinalizados as $partido) {
                if ($partido->equipo_local_id == $equipo->id || $partido->equipo_visitante_id == $equipo->id) {
                    $stats['pj']++;
                    $esLocal = $partido->equipo_local_id == $equipo->id;
                    $puntosPropios = $esLocal ? $partido->goles_local : $partido->goles_visitante;
                    $puntosRival   = $esLocal ? $partido->goles_visitante : $partido->goles_local;

                    $stats['gf'] += $puntosPropios;
                    $stats['gc'] += $puntosRival;

                    if ($puntosPropios > $puntosRival) {
                        $stats['pg']++;
                        $stats['puntos'] += $reglas['pts_win'];
                    } elseif ($puntosPropios == $puntosRival && $reglas['permite_empate']) {
                        $stats['pe']++;
                        $stats['puntos'] += $reglas['pts_draw'];
                    } else {
                        $stats['pp']++;
                        $stats['puntos'] += $reglas['pts_loss'];
                    }
                }
            }

            $stats['dg'] = $stats['gf'] - $stats['gc'];
            return $stats;
        })->sort(function ($a, $b) {
            if ($a['puntos'] === $b['puntos']) {
                return $b['dg'] <=> $a['dg'];
            }
            return $b['puntos'] <=> $a['puntos'];
        })->values();

        return view('torneos.posiciones', compact('torneo', 'posiciones', 'jornadas', 'jornadaFiltro', 'reglas'));
    }

    /**
     * Genera la vista oficial de reporte imprimible/PDF con fixture y tabla de posiciones.
     */
    public function reportePdf(Torneo $torneo)
    {
        $torneo->load(['equipos', 'organizador']);
        $reglas = $this->obtenerReglasDeporte($torneo->deporte);

        $partidos = $torneo->partidos()
            ->with(['equipoLocal', 'equipoVisitante'])
            ->orderBy('jornada')
            ->get()
            ->groupBy('jornada');

        $partidosFinalizados = $torneo->partidos()->where('estado', 'finalizado')->get();

        $posiciones = $torneo->equipos->map(function ($equipo) use ($partidosFinalizados, $reglas) {
            $stats = [
                'nombre' => $equipo->nombre,
                'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0,
                'gf' => 0, 'gc' => 0, 'dg' => 0, 'puntos' => 0,
            ];

            foreach ($partidosFinalizados as $partido) {
                if ($partido->equipo_local_id == $equipo->id || $partido->equipo_visitante_id == $equipo->id) {
                    $stats['pj']++;
                    $esLocal = $partido->equipo_local_id == $equipo->id;
                    $propios = $esLocal ? $partido->goles_local : $partido->goles_visitante;
                    $rival   = $esLocal ? $partido->goles_visitante : $partido->goles_local;

                    $stats['gf'] += $propios;
                    $stats['gc'] += $rival;

                    if ($propios > $rival) {
                        $stats['pg']++;
                        $stats['puntos'] += $reglas['pts_win'];
                    } elseif ($propios == $rival && $reglas['permite_empate']) {
                        $stats['pe']++;
                        $stats['puntos'] += $reglas['pts_draw'];
                    } else {
                        $stats['pp']++;
                        $stats['puntos'] += $reglas['pts_loss'];
                    }
                }
            }
            $stats['dg'] = $stats['gf'] - $stats['gc'];
            return $stats;
        })->sort(fn($a, $b) => $a['puntos'] === $b['puntos'] ? $b['dg'] <=> $a['dg'] : $b['puntos'] <=> $a['puntos'])->values();

        return view('torneos.reporte-pdf', compact('torneo', 'partidos', 'posiciones', 'reglas'));
    }

    /**
     * Registra el marcador final de un partido y lo marca como finalizado.
     */
    public function actualizarMarcador(ActualizarMarcadorRequest $request, Partido $partido)
    {
        Gate::authorize('update', $partido->torneo);

        $datos = $request->validated();

        $partido->update([
            'goles_local'     => $datos['goles_local'],
            'goles_visitante' => $datos['goles_visitante'],
            'estado'          => 'finalizado',
        ]);

        $url = strtok(url()->previous(), '#');

        return redirect()->to($url . '#partido-' . $partido->id)
            ->with('exito', 'Marcador actualizado correctamente.');
    }

    /**
     * Cambia el estado oficial del torneo a finalizado.
     */
    public function finalizarTorneo(Torneo $torneo)
    {
        Gate::authorize('update', $torneo);

        if ($torneo->estado === 'finalizado') {
            return redirect()->back()->with('error', 'El torneo ya se encuentra finalizado.');
        }

        $torneo->update([
            'estado' => 'finalizado',
        ]);

        return redirect()->back()->with('exito', '¡El torneo ha sido finalizado oficialmente!');
    }
}