<?php

use Illuminate\Support\Facades\Route;

// La interfaz es una SPA de Vue 3 que consume la API de routes/api.php.
Route::view('/', 'app')->name('home');
