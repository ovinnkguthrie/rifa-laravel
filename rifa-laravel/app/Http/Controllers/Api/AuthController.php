<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Equivale a Parte_API/login.php y Parte_API/logout.php
 */
class AuthController extends Controller
{
    private const USUARIO = 'userupla';
    private const PASSWORD = 'upla123';

    public function login(Request $request): JsonResponse
    {
        if ($request->method() !== 'POST') {
            return response()->json([
                'mensaje' => 'Metodo no permitido. Utilice POST',
            ], 405);
        }

        $datos = json_decode($request->getContent(), true);

        if (
            is_array($datos) &&
            isset($datos['usuario']) &&
            isset($datos['password']) &&
            $datos['usuario'] == self::USUARIO &&
            $datos['password'] == self::PASSWORD
        ) {
            $request->session()->regenerate();
            $request->session()->put('autenticado', true);
            $request->session()->put('usuario', $datos['usuario']);

            return response()->json([
                'mensaje' => 'Inicio de sesion correcto',
            ]);
        }

        return response()->json([
            'mensaje' => 'Usuario o contraseña incorrectos',
        ], 401);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'mensaje' => 'Sesion cerrada correctamente',
        ]);
    }
}
