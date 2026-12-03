@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-800">{{ $torneo->nombre }}</h1>
        <p class="text-gray-500">
            Disciplina: <span class="uppercase font-bold text-red-700">{{ $torneo->deporte }}</span> | 
            Formato: <span class="capitalize font-bold">{{ str_replace('_', ' ', $torneo->formato) }}</span>
        </p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('web.torneos.fixture', $torneo) }}" class="bg-gray-800 text-white font-bold py-2 px-4 rounded shadow hover:bg-gray-900 transition">
            Ver Fixture
        </a>
        <a href="{{ route('web.torneos.reporte-pdf', $torneo) }}" target="_blank" class="bg-red-700 text-white font-bold py-2 px-4 rounded shadow hover:bg-red-800 transition">
            Exportar Reporte PDF
        </a>
    </div>
</div>

@if(session('exito'))
    <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow">
        {{ session('exito') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow">
        {{ session('error') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200 h-fit">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Inscribir Equipo / Jugador</h2>
        <form action="{{ route('web.torneos.equipos.store', $torneo) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Nombre del Participante *</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none" placeholder="Ej: Sistemas UDH FC" required>
                @error('nombre') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Delegado / Capitán</label>
                <input type="text" name="delegado" value="{{ old('delegado') }}" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none" placeholder="Ej: Carlos Pérez">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Teléfono de Contacto</label>
                <input type="text" name="contacto" value="{{ old('contacto') }}" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none" placeholder="Ej: 962123456">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Escudo / Logo (Opcional)</label>
                <input type="file" name="escudo" accept="image/*" class="w-full text-xs border rounded-lg p-2 bg-gray-50">
                @error('escudo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-2.5 rounded-lg shadow transition">
                + Agregar Participante
            </button>
        </form>

        @can('update', $torneo)
            @if($torneo->equipos->count() >= 2 && $torneo->partidos()->count() === 0)
                <form action="{{ route('web.torneos.generar-fixture', $torneo) }}" method="POST" class="mt-6 border-t pt-4">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-3 rounded-lg shadow transition">
                        ⚡ Generar Fixture Automático
                    </button>
                </form>
            @endif
        @endcan
    </div>

    <div class="md:col-span-2 bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h2 class="text-lg font-bold text-gray-800">Inscritos Registrados</h2>
            <span class="text-sm font-bold bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                {{ $torneo->equipos->count() }} / {{ $torneo->max_equipos }} Máximo
            </span>
        </div>

        <ul class="divide-y divide-gray-200">
            @forelse($torneo->equipos as $index => $equipo)
                <li class="py-3 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        @if($equipo->escudo)
                            <img src="{{ asset('storage/' . $equipo->escudo) }}" alt="Escudo" class="w-10 h-10 rounded-full object-cover border">
                        @else
                            <div class="w-10 h-10 rounded-full bg-red-100 text-red-800 font-bold flex items-center justify-center text-sm">
                                {{ strtoupper(substr($equipo->nombre, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <a href="{{ route('web.torneos.equipos.show', [$torneo, $equipo]) }}" class="font-bold text-gray-800 hover:text-red-700">
                                {{ $index + 1 }}. {{ $equipo->nombre }}
                            </a>
                            <p class="text-xs text-gray-500">
                                Delegado: {{ $equipo->delegado ?? 'No registrado' }} | Contacto: {{ $equipo->contacto ?? '—' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('web.torneos.equipos.show', [$torneo, $equipo]) }}" class="text-xs font-bold text-blue-600 hover:underline">
                            Ver Perfil
                        </a>
                        @if($torneo->partidos()->count() === 0)
                            <form action="{{ route('web.torneos.equipos.destroy', [$torneo, $equipo]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">
                                    Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                </li>
            @empty
                <li class="py-6 text-center text-gray-500">
                    Aún no se han inscrito participantes a este torneo.
                </li>
            @endforelse
        </ul>
    </div>
</div>
@endsection