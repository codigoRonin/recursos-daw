<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Las cuentas del club, leídas de un fichero PHP que devuelve un array. */
class Usuarios
{
    public function __construct(private string $fichero)
    {
    }

    /**
     * Comprueba un usuario y su contraseña.
     *
     * @return array{usuario: string, nombre: string, rol: string}|null la cuenta, sin su hash, o null si algo no coincide
     */
    public function autenticar(string $usuario, string $clave): ?array
    {
        foreach (require $this->fichero as $cuenta) {
            if ($cuenta['usuario'] === $usuario && password_verify($clave, $cuenta['hash'])) {
                return ['usuario' => $cuenta['usuario'], 'nombre' => $cuenta['nombre'], 'rol' => $cuenta['rol']];
            }
        }
        return null;
    }
}
