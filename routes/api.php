<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PremioController;
use Illuminate\Support\Facades\Route;

// login.php / logout.php
Route::any('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::any('/logout', [AuthController::class, 'logout']);

Route::middleware('autenticado')->group(function () {
    // participantes.php
    Route::any('/participantes', [ParticipanteController::class, 'index']);
    // registrar.php
    Route::any('/registrar', [ParticipanteController::class, 'store']);
    // actualizar.php
    Route::any('/actualizar', [ParticipanteController::class, 'update']);
    // eliminar.php
    Route::any('/eliminar', [ParticipanteController::class, 'destroy']);
    // premios.php
    Route::any('/premios', [PremioController::class, 'index']);
});
