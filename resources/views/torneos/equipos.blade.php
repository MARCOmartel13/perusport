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
    <div class="space-x-2">
        <a href="{{ route('web.torneos.fixture', $torneo) }}" class="bg-gray-800 text-white font-bold py-2 px-4 rounded shadow hover:bg-gray-900 transition">
            Ver Fixture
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
        <form action="{{ route('web.torneos.equipos.store', $torneo) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Nombre del Participante</label>
                <input type="text" name="nombre" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none" placeholder="Ej: Rafael Nadal / Equipo Alpha" required>
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-2.5 rounded-lg shadow transition">
                + Agregar Participante
            </button>
        </form>

        @if($torneo->equipos->count() >= 2 && $torneo->partidos()->count() === 0)
            <form action="{{ route('web.torneos.generar-fixture', $torneo) }}" method="POST" class="mt-6 border-t pt-4">
                @csrf
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-3 rounded-lg shadow transition">
                    ⚡ Generar Fixture Automático
                </button>
            </form>
        @endif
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
                    <span class="font-semibold text-gray-800">{{ $index + 1 }}. {{ $equipo->nombre }}</span>
                    @if($torneo->partidos()->count() === 0)
                        <form action="{{ route('web.torneos.equipos.destroy', [$torneo, $equipo]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-bold uppercase">
                                Eliminar
                            </button>
                        </form>
                    @endif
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
{{-- Mensaje de Éxito --}}
@if(session('exito'))
    <div class="mb-4 p-4 rounded-lg bg-green-100 border border-green-400 text-green-800 font-medium">
        {{ session('exito') }}
    </div>
@endif

{{-- Mensaje de Error de Negocio (ej. cupo lleno o duplicado) --}}
@if(session('error'))
    <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-400 text-red-800 font-medium">
        {{ session('error') }}
    </div>
@endif

{{-- Errores de Validación de Formulario --}}
@if($errors->any())
    <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-400 text-red-800">
        <ul class="list-disc list-inside text-sm font-medium">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif