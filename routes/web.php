<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BuscarController;
use App\Http\Controllers\Web\ComprobanteController;
use App\Http\Controllers\Web\PanelController;
use App\Http\Controllers\Web\RifaController;
use Illuminate\Support\Facades\Route;

// index.php (login con CAPTCHA) y salir.php
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'showLogin'])->middleware('throttle:5,1');
Route::get('/salir', [AuthController::class, 'logout'])->name('salir');

// Rutas protegidas por sesión
Route::middleware('autenticado')->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    Route::get('/rifa', [RifaController::class, 'index'])->name('rifa');
    Route::post('/rifa', [RifaController::class, 'update']);

    Route::get('/buscar', [BuscarController::class, 'index'])->name('buscar');

    Route::get('/subir_comprobante', [ComprobanteController::class, 'create'])->name('comprobantes.create');
    Route::post('/subir_comprobante', [ComprobanteController::class, 'store']);

    Route::get('/archivos', [ComprobanteController::class, 'index'])->name('comprobantes.index');
});
