@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-wrap justify-between items-center gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-800">{{ $torneo->nombre }}</h1>
        <p class="text-gray-500">
            Disciplina: <span class="uppercase font-bold text-red-700">{{ $torneo->deporte }}</span> | 
            Formato: <span class="capitalize font-bold">{{ str_replace('_', ' ', $torneo->formato) }}</span> | 
            Estado: <span class="font-bold uppercase text-gray-800">{{ $torneo->estado }}</span>
        </p>
    </div>

    <div class="flex flex-wrap gap-2">
        @can('update', $torneo)
            @if($torneo->formato === 'eliminacion_directa' && $partidos->isNotEmpty() && $torneo->estado !== 'finalizado')
                <form action="{{ route('web.torneos.avanzar-ronda', $torneo) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded shadow transition">
                        Avanzar Siguiente Ronda
                    </button>
                </form>
            @endif
        @endcan

        <a href="{{ route('web.torneos.reporte-pdf', $torneo) }}" target="_blank" class="bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded shadow transition">
            Exportar PDF
        </a>

        <a href="{{ route('web.torneos.posiciones', $torneo) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow transition">
            Ver Tabla de Posiciones
        </a>
    </div>
</div>

@if(session('exito'))
    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow">
        {{ session('exito') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow">
        {{ session('error') }}
    </div>
@endif

@forelse($partidos as $jornada => $encuentros)
    <div class="mb-8">
        <h2 class="text-xl font-bold text-red-700 border-b-2 border-red-700 pb-1 mb-4">
            {{ $torneo->formato === 'eliminacion_directa' ? 'Ronda ' . $jornada : 'Jornada ' . $jornada }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($encuentros as $partido)
                <div id="partido-{{ $partido->id }}" class="bg-white p-4 rounded-lg shadow border border-gray-200 transition duration-300">
                    <form action="{{ route('web.partidos.marcador', $partido) }}" method="POST" class="flex items-center justify-between gap-2">
                        @csrf
                        @method('PUT')

                        <div class="flex-1 text-right">
                            <a href="{{ route('web.torneos.equipos.show', [$torneo, $partido->equipoLocal]) }}" class="font-bold text-gray-800 hover:text-red-700 text-sm md:text-base">
                                {{ $partido->equipoLocal->nombre }}
                            </a>
                        </div>

                        <div class="flex items-center gap-1 bg-gray-50 p-2 rounded border border-gray-200">
                            {{-- Solo el organizador puede editar las cajas de texto si el torneo no está finalizado --}}
                            @can('update', $torneo)
                                <input type="number" min="0" name="goles_local" value="{{ $partido->goles_local }}" {{ $torneo->estado === 'finalizado' ? 'disabled' : '' }} class="w-12 text-center font-mono font-bold border rounded p-1 focus:ring-2 focus:ring-red-500 outline-none disabled:bg-gray-100" placeholder="{{ $reglas['unidad'] }}" required>
                                <span class="font-bold text-gray-400">-</span>
                                <input type="number" min="0" name="goles_visitante" value="{{ $partido->goles_visitante }}" {{ $torneo->estado === 'finalizado' ? 'disabled' : '' }} class="w-12 text-center font-mono font-bold border rounded p-1 focus:ring-2 focus:ring-red-500 outline-none disabled:bg-gray-100" placeholder="{{ $reglas['unidad'] }}" required>
                                
                                @if($torneo->estado !== 'finalizado')
                                    <button type="submit" class="ml-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-1.5 px-2 rounded transition">
                                        Guardar
                                    </button>
                                @endif
                            @else
                                {{-- Vista de solo lectura para visitantes o usuarios no organizadores --}}
                                <span class="w-8 text-center font-mono font-bold text-gray-800">{{ $partido->goles_local ?? '-' }}</span>
                                <span class="font-bold text-gray-400">-</span>
                                <span class="w-8 text-center font-mono font-bold text-gray-800">{{ $partido->goles_visitante ?? '-' }}</span>
                            @endcan
                        </div>

                        <div class="flex-1 text-left">
                            <a href="{{ route('web.torneos.equipos.show', [$torneo, $partido->equipoVisitante]) }}" class="font-bold text-gray-800 hover:text-red-700 text-sm md:text-base">
                                {{ $partido->equipoVisitante->nombre }}
                            </a>
                        </div>
                    </form>
                    
                    <div class="text-center mt-2 flex justify-center items-center gap-2">
                        <span class="text-xs font-semibold uppercase px-2 py-0.5 rounded {{ $partido->estado === 'finalizado' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $partido->estado }}
                        </span>
                        <span class="text-xs text-gray-400">({{ $reglas['unidad'] }})</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="bg-white p-8 rounded-lg shadow text-center border border-gray-200">
        <p class="text-gray-600 text-lg mb-4">El fixture de este torneo aún no ha sido generado.</p>
        
        @can('update', $torneo)
            <form action="{{ route('web.torneos.generar-fixture', $torneo) }}" method="POST">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-extrabold py-3 px-6 rounded-lg shadow-md transition">
                    ⚡ Generar Fixture Automáticamente
                </button>
            </form>
        @else
            <p class="text-sm text-gray-500 italic">Esperando a que el organizador genere el fixture del torneo.</p>
        @endcan
    </div>
@endforelse
@endsection