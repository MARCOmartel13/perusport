@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('web.torneos.equipos.index', $torneo) }}" class="text-sm font-bold text-red-700 hover:underline">
            ← Volver a participantes de {{ $torneo->nombre }}
        </a>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 p-6 mb-6 flex items-center gap-6">
        @if($equipo->escudo)
            <img src="{{ asset('storage/' . $equipo->escudo) }}" alt="Escudo {{ $equipo->nombre }}" class="w-24 h-24 rounded-full object-cover border-2 border-red-700">
        @else
            <div class="w-24 h-24 rounded-full bg-red-100 text-red-800 font-extrabold text-2xl flex items-center justify-center border-2 border-red-700">
                {{ strtoupper(substr($equipo->nombre, 0, 2)) }}
            </div>
        @endif

        <div>
            <span class="text-xs font-bold uppercase bg-red-50 text-red-700 px-2.5 py-1 rounded border border-red-200">
                Ficha Oficial del Equipo
            </span>
            <h1 class="text-3xl font-extrabold text-gray-900 mt-2">{{ $equipo->nombre }}</h1>
            <p class="text-sm text-gray-600 mt-1">
                <strong>Delegado:</strong> {{ $equipo->delegado ?? 'No especificado' }} &nbsp;|&nbsp;
                <strong>Contacto:</strong> {{ $equipo->contacto ?? 'No especificado' }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Torneo: {{ $torneo->nombre }} ({{ strtoupper($torneo->deporte) }})</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Historial de Encuentros en el Torneo</h2>
        @forelse($partidos as $partido)
            <div class="py-3 border-b last:border-b-0 flex justify-between items-center text-sm">
                <span class="font-bold text-gray-500">Jornada {{ $partido->jornada }}</span>
                <div class="font-bold text-gray-800">
                    {{ $partido->equipoLocal->nombre }}
                    <span class="mx-2 px-2 py-0.5 bg-gray-100 rounded font-mono">
                        {{ $partido->goles_local ?? '-' }} : {{ $partido->goles_visitante ?? '-' }}
                    </span>
                    {{ $partido->equipoVisitante->nombre }}
                </div>
                <span class="text-xs uppercase font-bold px-2 py-0.5 rounded {{ $partido->estado === 'finalizado' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $partido->estado }}
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Este equipo aún no tiene partidos programados en el fixture.</p>
        @endforelse
    </div>
</div>
@endsection