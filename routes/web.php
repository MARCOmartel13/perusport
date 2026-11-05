<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorneoWebController;

// -------------------------------------------------------------
// RUTAS PÚBLICAS
// -------------------------------------------------------------
Route::get('/', [TorneoWebController::class, 'index'])->name('web.torneos.index');
Route::get('/torneos/{torneo}/fixture', [TorneoWebController::class, 'fixture'])->name('web.torneos.fixture');
Route::get('/torneos/{torneo}/posiciones', [TorneoWebController::class, 'posiciones'])->name('web.torneos.posiciones');

Route::get('/dashboard', function () {
    return redirect()->route('web.torneos.index');
})->middleware(['auth'])->name('dashboard');

// -------------------------------------------------------------
// RUTAS PROTEGIDAS (Solo organizadores autenticados)
// -------------------------------------------------------------
Route::middleware(['auth'])->group(function () {
    // Creación de Torneos
    Route::get('/torneos/crear', [TorneoWebController::class, 'create'])->name('web.torneos.create');
    Route::post('/torneos', [TorneoWebController::class, 'store'])->name('web.torneos.store');

    // Gestión de Participantes
    Route::get('/torneos/{torneo}/equipos', [TorneoWebController::class, 'equiposIndex'])->name('web.torneos.equipos.index');
    Route::post('/torneos/{torneo}/equipos', [TorneoWebController::class, 'agregarEquipo'])->name('web.torneos.equipos.store');
    Route::delete('/torneos/{torneo}/equipos/{equipo}', [TorneoWebController::class, 'quitarEquipo'])->name('web.torneos.equipos.destroy');

    // Generación de Fixture, Marcadores y Finalización
    Route::post('/torneos/{torneo}/generar-fixture', [TorneoWebController::class, 'generarFixture'])->name('web.torneos.generar-fixture');
    Route::put('/partidos/{partido}/marcador', [TorneoWebController::class, 'actualizarMarcador'])->name('web.partidos.marcador');
    Route::post('/torneos/{torneo}/finalizar', [TorneoWebController::class, 'finalizarTorneo'])->name('web.torneos.finalizar');
});

require __DIR__.'/auth.php';