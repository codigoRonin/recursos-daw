<?php
declare(strict_types=1);

namespace Huerto\Nucleo;

/** Los parámetros de la aplicación, leídos una vez. Pedir uno que no existe es un error de quien programa. */
class Config
{
    /** @param array<string, mixed> $valores */
    public function __construct(private array $valores)
    {
    }

    /** Carga el fichero general y, si existe, le superpone el local de este equipo. */
    public static function desdeFicheros(string $general, string $local): self
    {
        $valores = require $general;
        if (is_file($local)) {
            $valores = array_merge($valores, require $local);
        }
        return new self($valores);
    }

    public function get(string $clave): mixed
    {
        if (!array_key_exists($clave, $this->valores)) {
            throw new \OutOfBoundsException("Parámetro de configuración desconocido: $clave");
        }
        return $this->valores[$clave];
    }
}
