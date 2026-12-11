<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Dónde se apunta quién va a cada salida. */
interface RegistroInscripciones
{
    /** @return string[] quiénes están apuntados a esa salida */
    public function apuntados(int $idSalida): array;

    public function apuntar(int $idSalida, string $socio): void;
}
