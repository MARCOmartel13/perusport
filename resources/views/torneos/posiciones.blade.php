@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-extrabold text-gray-800">Tabla de Posiciones</h1>
            <span class="px-3 py-1 text-xs font-black uppercase rounded-full {{ $torneo->estado === 'finalizado' ? 'bg-gray-800 text-yellow-400' : 'bg-green-100 text-green-800' }}">
                {{ $torneo->estado }}
            </span>
        </div>
        <p class="text-gray-500">
            {{ $torneo->nombre }} | Disciplina: <span class="uppercase font-bold text-red-700">{{ $torneo->deporte }}</span>
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3 bg-white p-3 rounded-lg shadow border">
        <form method="GET" action="{{ route('web.torneos.posiciones', $torneo) }}" class="flex items-center gap-2">
            <label for="jornada" class="text-xs font-bold uppercase text-gray-600">Filtrar por:</label>
            <select name="jornada" id="jornada" onchange="this.form.submit()" class="border rounded-lg p-2 text-sm font-bold bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">-- Acumulado General --</option>
                @foreach($jornadas as $j)
                    <option value="{{ $j }}" {{ $jornadaFiltro == $j ? 'selected' : '' }}>
                        Hasta la Fecha {{ $j }}
                    </option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('web.torneos.fixture', $torneo) }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded text-sm transition">
            Ver Fixture
        </a>

        {{-- Solo muestra el botón si el usuario actual es el ORGANIZADOR del torneo --}}
        @can('update', $torneo)
            @if($torneo->estado !== 'finalizado')
                <form action="{{ route('web.torneos.finalizar', $torneo) }}" method="POST" onsubmit="return confirm('¿Estás seguro de finalizar este torneo? Ya no se podrán modificar más resultados.');">
                    @csrf
                    <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-extrabold py-2 px-4 rounded text-sm transition shadow">
                        🏁 Finalizar Torneo
                    </button>
                </form>
            @endif
        @endcan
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

@if($torneo->estado === 'finalizado' && count($posiciones) > 0)
    <div class="mb-6 bg-gradient-to-r from-yellow-400 via-amber-500 to-yellow-600 p-6 rounded-lg shadow-lg text-white flex justify-between items-center">
        <div>
            <span class="text-xs font-black uppercase tracking-widest text-yellow-100">¡CAMPEÓN OFICIAL!</span>
            <h2 class="text-3xl font-black">{{ $posiciones[0]['nombre'] }}</h2>
            <p class="text-sm font-bold text-yellow-100">Primer lugar con {{ $posiciones[0]['puntos'] }} puntos acumulados.</p>
        </div>
        <div class="text-5xl">🏆</div>
    </div>
@endif

<div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-900 text-white text-xs uppercase">
                <th class="py-3 px-4">#</th>
                <th class="py-3 px-4">Participante</th>
                <th class="py-3 px-4 text-center">PJ</th>
                <th class="py-3 px-4 text-center">PG</th>
                @if($reglas['permite_empate'])
                    <th class="py-3 px-4 text-center">PE</th>
                @endif
                <th class="py-3 px-4 text-center">PP</th>
                <th class="py-3 px-4 text-center">{{ $reglas['lbl_favor'] }}</th>
                <th class="py-3 px-4 text-center">{{ $reglas['lbl_contra'] }}</th>
                <th class="py-3 px-4 text-center">{{ $reglas['lbl_dif'] }}</th>
                <th class="py-3 px-4 text-center bg-blue-900">PTS</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm">
            @forelse($posiciones as $index => $row)
                <tr class="hover:bg-gray-50 {{ $index === 0 && $torneo->estado === 'finalizado' ? 'bg-yellow-50 font-bold' : '' }}">
                    <td class="py-3 px-4 font-bold">
                        @if($index === 0 && $torneo->estado === 'finalizado')
                            👑 1
                        @else
                            {{ $index + 1 }}
                        @endif
                    </td>
                    <td class="py-3 px-4 font-semibold text-gray-900">{{ $row['nombre'] }}</td>
                    <td class="py-3 px-4 text-center">{{ $row['pj'] }}</td>
                    <td class="py-3 px-4 text-center text-green-600 font-bold">{{ $row['pg'] }}</td>
                    @if($reglas['permite_empate'])
                        <td class="py-3 px-4 text-center text-yellow-600 font-bold">{{ $row['pe'] }}</td>
                    @endif
                    <td class="py-3 px-4 text-center text-red-600 font-bold">{{ $row['pp'] }}</td>
                    <td class="py-3 px-4 text-center">{{ $row['gf'] }}</td>
                    <td class="py-3 px-4 text-center">{{ $row['gc'] }}</td>
                    <td class="py-3 px-4 text-center font-semibold">{{ $row['dg'] > 0 ? '+'.$row['dg'] : $row['dg'] }}</td>
                    <td class="py-3 px-4 text-center font-extrabold text-blue-800 bg-blue-50 text-base">{{ $row['puntos'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="py-6 text-center text-gray-500 font-medium">
                        No hay información disponible para mostrar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection