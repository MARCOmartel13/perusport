@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-800">Torneos Activos</h1>
        <p class="text-gray-500">Plataforma de gestión de competencias deportivas PeruSport</p>
    </div>
    <a href="{{ route('web.torneos.create') }}" class="bg-red-700 hover:bg-red-800 text-white font-bold py-2.5 px-5 rounded-lg shadow transition">
        + Crear Nuevo Torneo
    </a>
</div>

@if(session('exito'))
    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow">
        {{ session('exito') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($torneos as $torneo)
        <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden flex flex-col justify-between">
            <div class="p-6">
                <div class="flex justify-between items-center mb-3">
                    <span class="inline-block px-3 py-1 text-xs font-semibold uppercase rounded-full bg-red-100 text-red-800">
                        {{ $torneo->deporte }}
                    </span>
                    <span class="text-xs font-bold text-gray-500 uppercase">
                        {{ str_replace('_', ' ', $torneo->formato) }}
                    </span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $torneo->nombre }}</h2>
                <div class="flex justify-between text-sm text-gray-500 border-t border-b border-gray-100 py-2 mb-4">
                    <span>Equipos: <strong>{{ $torneo->equipos_count }} / {{ $torneo->max_equipos }}</strong></span>
                    <span class="capitalize">Estado: <strong>{{ str_replace('_', ' ', $torneo->estado) }}</strong></span>
                </div>
            </div>
            <div class="bg-gray-50 p-4 border-t border-gray-100 flex gap-2">
                <a href="{{ route('web.torneos.equipos.index', $torneo) }}" class="flex-1 text-center bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-2 rounded text-xs transition">
                    Inscritos
                </a>
                <a href="{{ route('web.torneos.fixture', $torneo) }}" class="flex-1 text-center bg-gray-900 hover:bg-black text-white font-bold py-2 px-2 rounded text-xs transition">
                    Fixture
                </a>
                <a href="{{ route('web.torneos.posiciones', $torneo) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-2 rounded text-xs transition">
                    Posiciones
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white p-8 rounded shadow text-center text-gray-500">
            No hay torneos registrados actualmente.
        </div>
    @endforelse
</div>
@endsection