<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

/**
 * Equivale a Parte_Sistema/subir_comprobante.php y Parte_Sistema/archivos.php
 */
class ComprobanteController extends Controller
{
    /**
     * Carpeta "comprobantes/" equivalente, dentro de storage/app.
     */
    private function carpeta(): string
    {
        $carpeta = storage_path('app/comprobantes');

        if (!is_dir($carpeta)) {
            File::makeDirectory($carpeta, 0755, true);
        }

        return $carpeta;
    }

    public function create(): View
    {
        return view('subir_comprobante', ['mensaje' => '']);
    }

    public function store(Request $request): View
    {
        $mensaje = '';

        if ($request->hasFile('comprobante') && $request->file('comprobante')->isValid()) {
            $archivo = basename($request->file('comprobante')->getClientOriginalName());
            $destino = $this->carpeta() . DIRECTORY_SEPARATOR . $archivo;

            if (move_uploaded_file($request->file('comprobante')->getPathname(), $destino)) {
                $mensaje = 'Comprobante subido correctamente.';
            } else {
                $mensaje = 'Error al subir el comprobante.';
            }
        } else {
            $mensaje = 'Debes seleccionar el archivo valido';
        }

        return view('subir_comprobante', compact('mensaje'));
    }

    public function index(): View
    {
        $carpeta = $this->carpeta();
        $archivos = scandir($carpeta);

        return view('archivos', compact('archivos'));
    }
}
