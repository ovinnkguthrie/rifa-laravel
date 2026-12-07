<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\JsonStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Equivale a Parte_API/premios.php
 */
class PremioController extends Controller
{
    private const ARCHIVO = 'premios.json';

    public function __construct(private JsonStore $store)
    {
    }

    public function index(Request $request): Response|JsonResponse
    {
        if ($request->method() !== 'GET') {
            return response()->json([
                'mensaje' => 'Metodo no permitido. Utilice GET',
            ], 405);
        }

        $contenido = $this->store->raw(self::ARCHIVO);

        if ($contenido === null) {
            return response()->json([
                'mensaje' => 'No se encontro el archivo de premios',
            ], 500);
        }

        return response($contenido, 200, ['Content-Type' => 'application/json']);
    }
}
