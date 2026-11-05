<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorneoApiController;

// Rutas API libres para pruebas en Postman
Route::get('/torneos', [TorneoApiController::class, 'index']);
Route::post('/torneos', [TorneoApiController::class, 'store']);
Route::post('/torneos/{torneo}/generar-fixture', [TorneoApiController::class, 'generarFixture']);
Route::get('/torneos/{torneo}/posiciones', [TorneoApiController::class, 'posiciones']);
Route::put('/partidos/{partido}/marcador', [TorneoApiController::class, 'actualizarMarcador']);