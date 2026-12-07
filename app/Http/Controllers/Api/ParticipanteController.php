<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\JsonStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Equivale a Parte_API/participantes.php, registrar.php, actualizar.php y eliminar.php
 */
class ParticipanteController extends Controller
{
    private const ARCHIVO = 'participantes.json';

    public function __construct(private JsonStore $store)
    {
    }

    /**
     * GET /api/participantes  ->  participantes.php
     */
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
                'mensaje' => 'No se encontro el archivo de participantes',
            ], 500);
        }

        // El original hace echo del contenido crudo del archivo.
        return response($contenido, 200, ['Content-Type' => 'application/json']);
    }

    /**
     * POST /api/participantes  ->  registrar.php
     */
    public function store(Request $request): JsonResponse
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return response()->json([
                'mensaje' => 'Metodo no permitido. Utilice PUT o PATCH',
            ], 405);
        }

        $datos = json_decode($request->getContent(), true);

        if (
            !is_array($datos) ||
            !isset($datos['nombre']) ||
            !isset($datos['apellido']) ||
            !isset($datos['numero_rifa']) ||
            !is_string($datos['nombre']) ||
            !is_string($datos['apellido']) ||
            trim($datos['nombre']) == '' ||
            trim($datos['apellido']) == '' ||
            !is_numeric($datos['numero_rifa'])
        ) {
            return response()->json([
                'mensaje' => 'Debe ingresar nombre, apellido y un numero de rifa valido',
            ], 400);
        }

        if ($this->store->exists(self::ARCHIVO)) {
            $participantes = $this->store->read(self::ARCHIVO);

            if (!is_array($participantes)) {
                return response()->json([
                    'mensaje' => 'Error al leer los participantes',
                ], 500);
            }
        } else {
            $participantes = [];
        }

        $id = 1;

        foreach ($participantes as $participante) {
            if (isset($participante['id']) && $participante['id'] >= $id) {
                $id = $participante['id'] + 1;
            }
        }

        $nuevoParticipante = [
            'id' => $id,
            'nombre' => trim($datos['nombre']),
            'apellido' => trim($datos['apellido']),
            'numero_rifa' => (int) $datos['numero_rifa'],
        ];

        $participantes[] = $nuevoParticipante;

        if (!$this->store->write(self::ARCHIVO, $participantes)) {
            return response()->json([
                'mensaje' => 'Error al guardar el participante',
            ], 500);
        }

        return response()->json([
            'mensaje' => 'Participante registrado correctamente',
            'participante' => $nuevoParticipante,
        ], 201);
    }

    /**
     * POST /api/participantes/actualizar  ->  actualizar.php
     */
    public function update(Request $request, ?int $id = null): JsonResponse
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return response()->json([
                'mensaje' => 'Metodo no permitido. Utilice PUT o PATCH',
            ], 405);
        }

        $datos = json_decode($request->getContent(), true);
        if (! is_array($datos)) { $datos = []; }
        if ($id !== null) { $datos['id'] = $id; }

        if (
            !is_array($datos) ||
            !isset($datos['id']) ||
            !isset($datos['nombre']) ||
            !isset($datos['apellido']) ||
            !isset($datos['numero_rifa']) ||
            !is_string($datos['nombre']) ||
            !is_string($datos['apellido']) ||
            trim($datos['nombre']) == '' ||
            trim($datos['apellido']) == '' ||
            !is_numeric($datos['id']) ||
            !is_numeric($datos['numero_rifa'])
        ) {
            return response()->json([
                'mensaje' => 'Debe ingresar un ID, nombre, apellido y un numero de rifa valido',
            ], 400);
        }

        if (!$this->store->exists(self::ARCHIVO)) {
            return response()->json([
                'mensaje' => 'No se encontro el archivo participantes',
            ], 500);
        }

        $participantes = $this->store->read(self::ARCHIVO);

        if (!is_array($participantes)) {
            return response()->json([
                'mensaje' => 'Error al leer los participantes',
            ], 500);
        }

        $encontrado = false;

        foreach ($participantes as $indice => $participante) {
            if (isset($participante['id']) && $participante['id'] == $datos['id']) {
                $participantes[$indice]['nombre'] = trim($datos['nombre']);
                $participantes[$indice]['apellido'] = trim($datos['apellido']);
                $participantes[$indice]['numero_rifa'] = (int) $datos['numero_rifa'];

                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return response()->json([
                'mensaje' => 'No se encontro el participante',
            ], 404);
        }

        if (!$this->store->write(self::ARCHIVO, $participantes)) {
            return response()->json([
                'mensaje' => 'Error al guardar el participante',
            ], 500);
        }

        return response()->json([
            'mensaje' => 'Participante actualizado correctamente',
        ]);
    }

    /**
     * GET /api/participantes/eliminar?id=  ->  eliminar.php
     */
    public function destroy(Request $request, ?int $id = null): JsonResponse
    {
        if (! in_array($request->method(), ['GET', 'DELETE'], true)) {
            return response()->json([
                'mensaje' => 'Metodo no permitido. Utilice DELETE',
            ], 405);
        }

        $id = $id ?? $request->query('id');

        if ($id === null || !is_numeric($id)) {
            return response()->json([
                'mensaje' => 'Debe ingresar un ID valido',
            ], 400);
        }

        if (!$this->store->exists(self::ARCHIVO)) {
            return response()->json([
                'mensaje' => 'No se encontro el archivo de participantes',
            ], 500);
        }

        $participantes = $this->store->read(self::ARCHIVO);

        if (!is_array($participantes)) {
            return response()->json([
                'mensaje' => 'Error al leer los participantes',
            ], 500);
        }

        $encontrado = false;

        foreach ($participantes as $indice => $participante) {
            if (isset($participante['id']) && $participante['id'] == $id) {
                unset($participantes[$indice]);
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return response()->json([
                'mensaje' => 'No se encontro el participante',
            ], 404);
        }

        $participantes = array_values($participantes);

        if (!$this->store->write(self::ARCHIVO, $participantes)) {
            return response()->json([
                'mensaje' => 'Error al eliminar el participante',
            ], 500);
        }

        return response()->json([
            'mensaje' => 'Participante eliminado correctamente',
        ]);
    }
}
