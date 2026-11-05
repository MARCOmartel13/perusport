<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarTorneoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100|unique:torneos,nombre',
            'deporte' => 'required|in:futbol,esports,tenis,baloncesto',
            'formato' => 'required|in:todos_contra_todos,eliminacion_directa,grupos',
            'max_equipos' => 'required|integer|min:4|max:32',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del torneo es obligatorio.',
            'nombre.unique' => 'Ya existe un torneo con ese nombre.',
            'deporte.required' => 'Seleccione una disciplina deportiva.',
            'deporte.in' => 'El deporte seleccionado no es válido.',
            'formato.required' => 'Seleccione el formato del torneo.',
            'max_equipos.min' => 'El torneo debe requerir al menos 4 equipos.',
        ];
    }
}