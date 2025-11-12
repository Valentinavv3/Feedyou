<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\PreferenciaController;
use App\Http\Controllers\Api\PublicacionController;
use App\Http\Controllers\Api\InteraccionController;
use App\Http\Controllers\Api\ChatYoubotController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rutas de la API para FeedYou. Las rutas públicas no requieren token.
| Las rutas protegidas requieren autenticación con Sanctum.
|
*/

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas (requieren token de Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // --------------------------
    // Autenticación
    // --------------------------
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // --------------------------
    // Categorías
    // --------------------------
    Route::get('/categorias', [CategoriaController::class, 'index']);
    Route::get('/categorias/{id}', [CategoriaController::class, 'show']);

    // --------------------------
    // Preferencias (Test de intereses)
    // --------------------------
    Route::get('/preferencias', [PreferenciaController::class, 'index']);
    Route::post('/preferencias', [PreferenciaController::class, 'store']);

    // --------------------------
    // Publicaciones
    // --------------------------
    Route::get('/publicaciones', [PublicacionController::class, 'index']);          // Todas
    Route::get('/publicaciones/feed', [PublicacionController::class, 'feed']);      // Personalizadas
    Route::get('/publicaciones/favoritos', [PublicacionController::class, 'favoritos']); // Favoritos
    Route::post('/publicaciones', [PublicacionController::class, 'store']);         // Crear
    Route::get('/publicaciones/{id}', [PublicacionController::class, 'show']);      // Ver una

    // --------------------------
    // Interacciones
    // --------------------------
    Route::post('/interacciones/toggle', [InteraccionController::class, 'toggle']);   // Like, Favorito, Compartir
    Route::post('/interacciones/comentar', [InteraccionController::class, 'comentar']); // Comentar
    Route::get('/interacciones/comentarios/{id_publicacion}', [InteraccionController::class, 'comentarios']); // Ver comentarios

    // --------------------------
    // Chat YouBot
    // --------------------------
    Route::post('/youbot/mensaje', [ChatYoubotController::class, 'enviarMensaje']);
    Route::get('/youbot/historial', [ChatYoubotController::class, 'historial']);
});
