<?php

namespace Database\Seeders;

use App\Models\Equipo;
use App\Models\Torneo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Puebla la base de datos con usuarios de prueba y torneos multideporte iniciales.
     *
     * @return void
     */
    public function run(): void
    {
        $organizador = User::firstOrCreate(
            ['email' => 'organizador@perusport.pe'],
            [
                'name'     => 'Organizador UDH',
                'password' => Hash::make('PeruSport2026'),
                'rol'      => 'organizador',
            ]
        );

        $cliente = User::firstOrCreate(
            ['email' => 'cliente@perusport.pe'],
            [
                'name'     => 'Marco Martel',
                'password' => Hash::make('PeruSport2026'),
                'rol'      => 'cliente',
            ]
        );

        $torneoFutbol = Torneo::firstOrCreate(
            ['nombre' => 'Copa Interfacultades UDH 2026'],
            [
                'usuario_id'  => $organizador->id,
                'deporte'     => 'futbol',
                'formato'     => 'todos_contra_todos',
                'max_equipos' => 8,
                'estado'      => 'abierto',
            ]
        );

        Torneo::firstOrCreate(
            ['nombre' => 'Torneo Relámpago Básquet Huánuco'],
            [
                'usuario_id'  => $organizador->id,
                'deporte'     => 'basquet',
                'formato'     => 'todos_contra_todos',
                'max_equipos' => 6,
                'estado'      => 'abierto',
            ]
        );

        Torneo::firstOrCreate(
            ['nombre' => 'Open Universitario Dota 2 - PeruSport'],
            [
                'usuario_id'  => $organizador->id,
                'deporte'     => 'esports',
                'formato'     => 'todos_contra_todos',
                'max_equipos' => 8,
                'estado'      => 'abierto',
            ]
        );

        $eq1 = Equipo::firstOrCreate(['nombre' => 'Sistemas FC'], ['capitan_id' => $cliente->id]);
        $eq2 = Equipo::firstOrCreate(['nombre' => 'Ingeniería Civil FC'], ['capitan_id' => $organizador->id]);
        $eq3 = Equipo::firstOrCreate(['nombre' => 'Derecho United'], ['capitan_id' => $organizador->id]);

        $torneoFutbol->equipos()->syncWithoutDetaching([$eq1->id, $eq2->id, $eq3->id]);
    }
}