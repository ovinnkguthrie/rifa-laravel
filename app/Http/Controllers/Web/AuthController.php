<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) return redirect()->route('panel');
        $mensaje = '';

        if ($request->isMethod('post')) {
            $usuario = $request->input('usuario');
            $password = $request->input('password');
            $captcha = $request->input('respuesta_captcha');
            $captchaCorrecto = is_numeric($captcha) && (int) $captcha === (int) $request->session()->get('captcha');

            if ($captchaCorrecto && is_string($usuario) && is_string($password) && Auth::attempt(['usuario' => $usuario, 'password' => $password])) {
                $request->session()->regenerate();
                return redirect()->intended('/panel');
            }
            $mensaje = 'Usuario, contraseña o CAPTCHA incorrectos.';
        }

        $num1 = random_int(1, 10);
        $num2 = random_int(1, 10);
        $operacion = random_int(1, 2);
        if ($operacion === 1) { $simbolo = '+'; $request->session()->put('captcha', $num1 + $num2); }
        else { $simbolo = '-'; $request->session()->put('captcha', $num1 - $num2); }

        return view('auth.login', compact('mensaje', 'num1', 'num2', 'simbolo'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
