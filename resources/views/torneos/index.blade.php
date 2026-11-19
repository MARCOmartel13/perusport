@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Catálogo de Torneos Multideporte</h1>
            <p class="text-sm text-gray-600">Explora los campeonatos disponibles, inscribe tu equipo y sigue los resultados.</p>
        </div>

        @auth
            @if((auth()->user()->rol ?? 'cliente') === 'organizador')
                <a href="{{ route('web.torneos.create') }}"
                   style="background-color: #B91C1C;"
                   class="text-white px-4 py-2.5 rounded-lg text-sm font-bold shadow hover:bg-red-800 self-start">
                    + Nuevo Torneo
                </a>
            @endif
        @endauth
    </div>

    @if(session('exito'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-800 p-4 rounded mb-6 text-sm font-medium">
            {{ session('exito') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-600 text-red-800 p-4 rounded mb-6 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <!-- Barra de filtros por disciplina y estado -->
    <form method="GET" action="{{ route('web.torneos.index') }}"
          class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label for="deporte" class="block text-xs font-bold text-gray-600 uppercase mb-1">Disciplina</label>
            <select id="deporte" name="deporte" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                <option value="">Todas las disciplinas</option>
                <option value="futbol" {{ ($deporte ?? '') === 'futbol' ? 'selected' : '' }}>Fútbol</option>
                <option value="basquet" {{ ($deporte ?? '') === 'basquet' ? 'selected' : '' }}>Básquet</option>
                <option value="tenis" {{ ($deporte ?? '') === 'tenis' ? 'selected' : '' }}>Tenis</option>
                <option value="esports" {{ ($deporte ?? '') === 'esports' ? 'selected' : '' }}>eSports</option>
            </select>
        </div>

        <div>
            <label for="estado" class="block text-xs font-bold text-gray-600 uppercase mb-1">Estado</label>
            <select id="estado" name="estado" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                <option value="">Todos los estados</option>
                <option value="abierto" {{ ($estado ?? '') === 'abierto' ? 'selected' : '' }}>Inscripciones Abiertas</option>
                <option value="finalizado" {{ ($estado ?? '') === 'finalizado' ? 'selected' : '' }}>Finalizados</option>
            </select>
        </div>

        <button type="submit" style="background-color: #B91C1C;"
                class="text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-red-800">
            Filtrar
        </button>

        @if(($deporte ?? false) || ($estado ?? false))
            <a href="{{ route('web.torneos.index') }}" class="text-sm text-gray-600 hover:underline py-2">
                Limpiar filtros
            </a>
        @endif
    </form>

    <!-- Listado de torneos -->
    @if($torneos->isEmpty())
        <div class="bg-white rounded-xl p-10 text-center border border-gray-200 shadow-sm">
            <p class="text-gray-600 font-medium">No se encontraron torneos con los criterios seleccionados.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($torneos as $torneo)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col justify-between">
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 text-xs font-bold uppercase rounded bg-red-50 text-red-800 border border-red-200">
                                {{ strtoupper($torneo->deporte) }}
                            </span>

                            @if($torneo->estado === 'abierto')
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">
                                    Abierto
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-200 text-gray-700">
                                    Finalizado
                                </span>
                            @endif
                        </div>

                        <h2 class="text-lg font-bold text-gray-900 mb-1">{{ $torneo->nombre }}</h2>
                        <p class="text-xs text-gray-500 mb-4">
                            Organizador: <span class="font-semibold text-gray-700">{{ $torneo->organizador->name ?? 'PeruSport' }}</span>
                        </p>

                        <div class="bg-gray-50 rounded-lg p-3 text-xs text-gray-700 space-y-1 border border-gray-100">
                            <div class="flex justify-between">
                                <span>Formato:</span>
                                <span class="font-semibold">{{ str_replace('_', ' ', ucfirst($torneo->formato)) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Cupos inscritos:</span>
                                <span class="font-bold text-gray-900">{{ $torneo->equipos_count }} / {{ $torneo->max_equipos }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-5 py-3 border-t border-gray-200 flex items-center justify-between gap-2 text-xs font-bold">
                        <a href="{{ route('web.torneos.equipos.index', $torneo) }}"
                           style="background-color: #B91C1C;"
                           class="text-white px-3 py-2 rounded hover:bg-red-800">
                            {{ $torneo->estado === 'abierto' ? 'Inscribir / Ver' : 'Participantes' }}
                        </a>

                        <div class="flex gap-3">
                            <a href="{{ route('web.torneos.fixture', $torneo) }}" class="text-gray-700 hover:text-red-700">
                                Fixture
                            </a>
                            <a href="{{ route('web.torneos.posiciones', $torneo) }}" class="text-gray-700 hover:text-red-700">
                                Posiciones
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection