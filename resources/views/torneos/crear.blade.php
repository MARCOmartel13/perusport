@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-200">
    <h1 class="text-2xl font-black text-gray-800 mb-6 border-b pb-2">Crear Nuevo Torneo</h1>

    <form action="{{ route('web.torneos.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Nombre del Torneo</label>
            <input type="text" name="nombre" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none" placeholder="Ej: Torneo Nacional eSports 2026" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Disciplina / Deporte</label>
            <select name="deporte" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none bg-white" required>
                <option value="futbol">Fútbol</option>
                <option value="tenis">Tenis</option>
                <option value="esports">eSports (FC 26, Valorant, Dota 2)</option>
                <option value="basquet">Básquetbol</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Formato de Competencia</label>
            <select name="formato" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none bg-white" required>
                <option value="todos_contra_todos">Round-Robin (Todos contra todos)</option>
                <option value="eliminacion_directa">Eliminación Directa (Playoffs)</option>
                <option value="grupos">Fase de Grupos y Eliminatorias</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Número Máximo de Equipos / Participantes</label>
            <input type="number" min="2" max="32" name="max_equipos" value="8" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 outline-none" required>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('web.torneos.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-300 transition">Cancelar</a>
            <button type="submit" class="px-6 py-2 bg-red-700 text-white font-bold rounded-lg hover:bg-red-800 transition">Crear Torneo</button>
        </div>
    </form>
</div>
@endsection