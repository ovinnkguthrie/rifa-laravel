<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function __construct(private readonly JwtService $jwt) {}

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'usuario' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);
        if ($validator->fails()) return response()->json(['mensaje' => 'Datos inválidos.', 'errors' => $validator->errors()], 422);

        $credentials = $validator->validated();
        $provider = Auth::createUserProvider('users');
        $user = $provider?->retrieveByCredentials(['usuario' => $credentials['usuario']]);
        if (! $user || ! $provider?->validateCredentials($user, ['password' => $credentials['password']])) {
            return response()->json(['mensaje' => 'Usuario o contraseña incorrectos.'], 401);
        }

        return response()->json(array_merge([
            'mensaje' => 'Inicio de sesión correcto',
            'usuario' => ['id' => $user->getAuthIdentifier(), 'nombre' => $user->name, 'roles' => $user->roles],
        ], $this->jwt->emitir($user)));
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json(['usuario' => ['id' => $user->getAuthIdentifier(), 'nombre' => $user->name, 'roles' => $user->roles]]);
    }

    public function logout(): JsonResponse
    {
        return response()->json(['mensaje' => 'Token descartado. Elimínalo del cliente.']);
    }
}
