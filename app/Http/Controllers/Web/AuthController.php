<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Equivale a Parte_Sistema/index.php y Parte_Sistema/salir.php
 */
class AuthController extends Controller
{

    public function showLogin(Request $request): View|RedirectResponse
    {
        $mensaje = '';

        if ($request->method() === 'POST') {
            $usuario = $request->input('usuario');
            $password = $request->input('password');
            $respuestaCaptcha = $request->input('respuesta_captcha');

            if (
                is_string($usuario) &&
                is_string($password) &&
                filled(config('rifa.username')) &&
                filled(config('rifa.password')) &&
                hash_equals((string) config('rifa.username'), $usuario) &&
                hash_equals((string) config('rifa.password'), $password) &&
                $respuestaCaptcha == $request->session()->get('captcha')
            ) {
                $request->session()->regenerate();
                $request->session()->put('autenticado', true);
                $request->session()->put('usuario', $usuario);

                return redirect('/panel');
            }

            $mensaje = 'Usuario, contraseña o CAPTCHA incorrectos.';
        }

        // Se genera un nuevo CAPTCHA en cada carga, igual que el original.
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operacion = rand(1, 2);

        if ($operacion == 1) {
            $simbolo = '+';
            $request->session()->put('captcha', $num1 + $num2);
        } else {
            $simbolo = '-';
            $request->session()->put('captcha', $num1 - $num2);
        }

        return view('auth.login', compact('mensaje', 'num1', 'num2', 'simbolo'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
