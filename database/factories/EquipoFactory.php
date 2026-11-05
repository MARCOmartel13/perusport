<?php

namespace Database\Factories;

use App\Models\Equipo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoFactory extends Factory
{
    protected $model = Equipo::class;

    public function definition(): array
    {
        $clubes = ['Alianza', 'Universitario', 'Sporting', 'Cienciano', 'Melgar', 'Sport Boys', 'Deportivo', 'UTC'];
        $ciudades = ['Lima', 'Cusco', 'Arequipa', 'Trujillo', 'Callao', 'Huánuco', 'Piura', 'Cajamarca'];

        return [
            'capitan_id' => User::factory(),
            'nombre' => fake()->unique()->randomElement($clubes) . ' ' . fake()->randomElement($ciudades) . ' ' . fake()->numberBetween(1, 99),
            'logo' => null,
        ];
    }
}