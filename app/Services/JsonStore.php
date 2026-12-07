<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

/**
 * Reemplaza el acceso directo a archivos JSON (file_get_contents / file_put_contents)
 * usado por la API original.
 */
class JsonStore
{
    /**
     * Directorio donde viven los archivos JSON (storage/app/data).
     */
    public function directory(): string
    {
        $dir = storage_path('app/data');

        if (!is_dir($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    public function path(string $archivo): string
    {
        return $this->directory() . DIRECTORY_SEPARATOR . $archivo;
    }

    public function exists(string $archivo): bool
    {
        return file_exists($this->path($archivo));
    }

    /**
     * Devuelve el contenido crudo del archivo, o null si no existe.
     */
    public function raw(string $archivo): ?string
    {
        if (!$this->exists($archivo)) {
            return null;
        }

        $contenido = file_get_contents($this->path($archivo));

        return $contenido === false ? null : $contenido;
    }

    /**
     * Decodifica el archivo JSON. Devuelve null si no existe o no es un array.
     */
    public function read(string $archivo): ?array
    {
        $contenido = $this->raw($archivo);

        if ($contenido === null) {
            return null;
        }

        $datos = json_decode($contenido, true);

        return is_array($datos) ? $datos : null;
    }

    /**
     * Escribe el archivo con el mismo formato que el original
     * (JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE + LOCK_EX).
     *
     * @return bool true si se pudo guardar.
     */
    public function write(string $archivo, array $datos): bool
    {
        $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            return false;
        }

        $resultado = file_put_contents($this->path($archivo), $json, LOCK_EX);

        return $resultado !== false;
    }
}
