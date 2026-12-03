<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TorneoWebController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (Catálogo, participantes, fixture y tabla de posiciones)
Route::get('/', [TorneoWebController::class, 'index'])->name('web.torneos.index');
Route::get('/torneos', [TorneoWebController::class, 'index']);

// Módulo exclusivo del Organizador
Route::middleware(['auth', 'organizador'])->group(function () {
    Route::get('/torneos/crear', [TorneoWebController::class, 'create'])->name('web.torneos.create');
    Route::post('/torneos', [TorneoWebController::class, 'store'])->name('web.torneos.store');
    Route::post('/torneos/{torneo}/generar-fixture', [TorneoWebController::class, 'generarFixture'])->name('web.torneos.generar-fixture');
    Route::post('/torneos/{torneo}/avanzar-ronda', [TorneoWebController::class, 'avanzarRonda'])->name('web.torneos.avanzar-ronda');
    Route::put('/partidos/{partido}/marcador', [TorneoWebController::class, 'actualizarMarcador'])->name('web.partidos.marcador');
    Route::post('/torneos/{torneo}/finalizar', [TorneoWebController::class, 'finalizarTorneo'])->name('web.torneos.finalizar');
});

// Vistas públicas de detalle de torneo, perfil de equipo y reporte PDF
Route::get('/torneos/{torneo}/equipos', [TorneoWebController::class, 'equiposIndex'])->name('web.torneos.equipos.index');
Route::get('/torneos/{torneo}/equipos/{equipo}', [TorneoWebController::class, 'equipoShow'])->name('web.torneos.equipos.show');
Route::get('/torneos/{torneo}/fixture', [TorneoWebController::class, 'fixture'])->name('web.torneos.fixture');
Route::get('/torneos/{torneo}/posiciones', [TorneoWebController::class, 'posiciones'])->name('web.torneos.posiciones');
Route::get('/torneos/{torneo}/reporte-pdf', [TorneoWebController::class, 'reportePdf'])->name('web.torneos.reporte-pdf');

// Acciones de inscripción y retiro de equipos (usuarios autenticados)
Route::middleware(['auth'])->group(function () {
    Route::post('/torneos/{torneo}/equipos', [TorneoWebController::class, 'agregarEquipo'])->name('web.torneos.equipos.store');
    Route::delete('/torneos/{torneo}/equipos/{equipo}', [TorneoWebController::class, 'quitarEquipo'])->name('web.torneos.equipos.destroy');
});

// Módulo exclusivo del Cliente
Route::middleware(['auth', 'cliente'])->group(function () {
    Route::get('/mis-inscripciones', [TorneoWebController::class, 'misInscripciones'])->name('web.cliente.inscripciones');
});

// Redirección del dashboard por defecto de Breeze al catálogo principal
Route::get('/dashboard', function () {
    return redirect()->route('web.torneos.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';