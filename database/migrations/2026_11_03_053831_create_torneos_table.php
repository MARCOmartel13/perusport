<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('torneos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
    $table->string('nombre');
    $table->enum('deporte', ['futbol', 'tenis', 'esports', 'basquet']); // Usa enum para el array
    $table->enum('formato', ['todos_contra_todos', 'eliminacion_directa', 'grupos']);
    $table->integer('max_equipos');
    $table->enum('estado', ['abierto', 'en_progreso', 'finalizado'])->default('abierto');
    $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('torneos');
    }
};