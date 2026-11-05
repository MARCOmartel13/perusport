<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Usuario Tipo Organizador
        User::create([
            'name' => 'Organizador PeruSport',
            'email' => 'organizador@perusport.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Usuario Tipo Cliente / Participante
        User::create([
            'name' => 'Participante Deporte',
            'email' => 'participante@perusport.com',
            'password' => Hash::make('password'),
        ]);
    }
}