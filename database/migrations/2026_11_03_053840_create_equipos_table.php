<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
   {
    Schema::create('equipos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('capitan_id')->nullable()->constrained('users')->onDelete('cascade');
        $table->string('nombre');
        $table->string('delegado')->nullable();
        $table->string('contacto')->nullable();
        $table->string('escudo')->nullable();
        $table->timestamps();
    });
   }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};