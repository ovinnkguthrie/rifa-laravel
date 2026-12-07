<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PremioController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/participantes', [ParticipanteController::class, 'index']);
    Route::post('/participantes', [ParticipanteController::class, 'store']);
    Route::put('/participantes/{id}', [ParticipanteController::class, 'update']);
    Route::delete('/participantes/{id}', [ParticipanteController::class, 'destroy']);
    Route::get('/premios', [PremioController::class, 'index']);

    // Compatibilidad con las URL originales mientras los clientes se actualizan.
    Route::post('/registrar', [ParticipanteController::class, 'store']);
    Route::post('/actualizar', [ParticipanteController::class, 'update']);
    Route::get('/eliminar', [ParticipanteController::class, 'destroy']);
});
