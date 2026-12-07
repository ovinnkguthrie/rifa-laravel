<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Equivale a Parte_Sistema/panel.php
 */
class PanelController extends Controller
{
    public function index(Request $request): View
    {
        return view('panel', [
            'usuario' => $request->session()->get('usuario'),
        ]);
    }
}
