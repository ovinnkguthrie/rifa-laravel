<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Equivale a Parte_Sistema/buscar.php
 */
class BuscarController extends Controller
{
    /**
     * Listado fijo de ejemplo con datos ficticios.
     */
    private const PARTICIPANTES = [
        [
            'nombre' => 'Universidad',
            'apellido' => 'Playa Ancha',
            'ciudad' => 'Valparaiso',
            'categoria' => 'Grupo A',
        ],
        [
            'nombre' => 'Ana',
            'apellido' => 'Perez',
            'ciudad' => 'La Calera',
            'categoria' => 'Grupo B',
        ],
        [
            'nombre' => 'Carla',
            'apellido' => 'Soto',
            'ciudad' => 'La Calera',
            'categoria' => 'Grupo C',
        ],
        [
            'nombre' => 'Mario',
            'apellido' => 'Ruiz',
            'ciudad' => 'La Calera',
            'categoria' => 'Grupo A',
        ],
    ];

    public function index(Request $request): View
    {
        $participantes = self::PARTICIPANTES;
        $mensaje = '';

        if ($request->method() === 'GET' && $request->has('buscar')) {
            $nombre = $request->query('nombre');
            $apellido = $request->query('apellido');
            $ciudad = $request->query('ciudad');
            $categoria = $request->query('categoria');

            $encontrado = false;

            foreach ($participantes as $participante) {
                if (
                    $participante['nombre'] == $nombre &&
                    $participante['apellido'] == $apellido &&
                    $participante['ciudad'] == $ciudad &&
                    $participante['categoria'] == $categoria
                ) {
                    $encontrado = true;
                    break;
                }
            }

            $mensaje = $encontrado ? 'Participante encontrado' : 'Participante no encontrado';
        }

        return view('buscar', compact('mensaje'));
    }
}
