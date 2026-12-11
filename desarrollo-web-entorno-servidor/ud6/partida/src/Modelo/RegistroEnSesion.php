<?php
declare(strict_types=1);

namespace Club\Modelo;

use Club\Nucleo\Sesion;

/** El registro, guardado en la sesión de quien se apunta. Con la base de datos de la UD6 habrá otro, para todos. */
class RegistroEnSesion implements RegistroInscripciones
{
    public function __construct(private Sesion $sesion)
    {
    }

    public function apuntados(int $idSalida): array
    {
        return $this->sesion->lista('inscritos_' . $idSalida);
    }

    public function apuntar(int $idSalida, string $socio): void
    {
        $this->sesion->guardarLista('inscritos_' . $idSalida, [...$this->apuntados($idSalida), $socio]);
    }
}
