<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Torneo;
use App\Models\Equipo;

class TorneoSeeder extends Seeder
{
    public function run(): void
    {
        $torneo1 = Torneo::create([
            'nombre' => 'Copa Huánuco 2026',
            'categoria' => 'Fútbol 7',
            'descripcion' => 'Campeonato nocturno de fútbol 7 sintético.',
            'fecha_inicio' => '2026-11-15',
            'fecha_fin' => '2026-12-15',
            'estado' => 'en_curso',
        ]);

        $torneo2 = Torneo::create([
            'nombre' => 'Liga de Vóley Interfacultades UDH',
            'categoria' => 'Vóley Mixto',
            'descripcion' => 'Torneo universitario de integración.',
            'fecha_inicio' => '2026-11-20',
            'fecha_fin' => '2026-12-05',
            'estado' => 'proximo',
        ]);

        Equipo::create([
            'torneo_id' => $torneo1->id,
            'nombre' => 'Real Amarilis',
            'delegado' => 'Marco Martel',
            'contacto' => 'marco@example.com',
        ]);

        Equipo::create([
            'torneo_id' => $torneo1->id,
            'nombre' => 'Deportivo Pillco',
            'delegado' => 'Juan Pérez',
            'contacto' => 'juan@example.com',
        ]);
    }
    public function run(): void
{
    $this->call([
        TorneoSeeder::class,
    ]);
}
}