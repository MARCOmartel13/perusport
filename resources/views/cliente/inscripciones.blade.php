@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 uppercase">Mis Inscripciones</h1>
            <p class="text-sm text-gray-600">Equipos registrados por tu cuenta en los torneos de PeruSport</p>
        </div>

        <a href="{{ route('web.torneos.index') }}"
           style="background-color: #B91C1C;"
           class="text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-red-800 transition">
            Explorar Torneos
        </a>
    </div>

    @if($equipos->isEmpty())
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 text-center text-gray-500">
            Aún no has inscrito ningún equipo en los torneos disponibles.
        </div>
    @else
        <div class="grid gap-4">
            @foreach($equipos as $equipo)
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 border-l-4 border-l-red-700 flex flex-wrap justify-between items-center gap-4">
                    <div>
                        <h3 class="font-extrabold text-lg text-gray-900">{{ $equipo->nombre }}</h3>
                        @foreach($equipo->torneos as $torneo)
                            <p class="text-sm text-gray-600 mt-0.5">
                                Torneo: <span class="font-bold text-red-700">{{ $torneo->nombre }}</span>
                                ({{ $torneo->deporte }} &bull; {{ $torneo->formato }})
                            </p>
                        @endforeach
                    </div>

                    @if($equipo->torneos->first())
                        <a href="{{ route('web.torneos.equipos.index', $equipo->torneos->first()->id) }}"
                           class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg text-xs font-bold transition">
                            Ver Torneo y Participantes
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection