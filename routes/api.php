<?php

use App\Http\Controllers\Api\EquipoController;
use App\Http\Controllers\Api\ValidarEquiposController;
use Illuminate\Support\Facades\Route;

Route::get('/equipos', [EquipoController::class, 'index'])
    ->name('api.equipos.index');

Route::post('/validar-equipos', ValidarEquiposController::class)
    ->middleware('throttle:60,1')
    ->name('api.equipos.validar');
