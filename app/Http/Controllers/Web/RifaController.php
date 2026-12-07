<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Equivale a Parte_Sistema/rifa.php
 */
class RifaController extends Controller
{
    private const PRECIO = 2000;

    public function index(Request $request): View
    {
        $cantidad = $this->cantidad($request);
        $precio = self::PRECIO;
        $total = $cantidad * $precio;

        return view('rifa', compact('cantidad', 'precio', 'total'));
    }

    public function update(Request $request): RedirectResponse
    {
        $cantidad = $this->cantidad($request);
        $accion = $request->input('accion');

        if ($accion == 'agregar') {
            $cantidad++;
        } elseif ($accion == 'quitar') {
            if ($cantidad > 0) {
                $cantidad--;
            }
        }

        $request->session()->put('cantidad', $cantidad);

        return redirect('/rifa');
    }

    private function cantidad(Request $request): int
    {
        if (!$request->session()->has('cantidad')) {
            $request->session()->put('cantidad', 0);
        }

        return (int) $request->session()->get('cantidad');
    }
}
