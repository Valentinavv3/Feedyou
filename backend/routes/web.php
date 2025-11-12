<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Ruta principal
Route::get('/', function () {
    return view('dashboard'); // Vista principal
});

// Ruta para listar usuarios (vista web)
Route::get('/usuarios', [UsuarioController::class, 'indexWeb']);
