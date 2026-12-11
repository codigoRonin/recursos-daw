<?php
declare(strict_types=1);

namespace Club\Modelo;

/** El registro, guardado en un array del propio objeto. Sirve para probar: dura lo que dura el guion. */
class RegistroEnMemoria implements RegistroInscripciones
{
    /** @var array<int, string[]> identificador de salida => quiénes se han apuntado */
    private array $apuntados = [];

    public function apuntados(int $idSalida): array
    {
        return $this->apuntados[$idSalida] ?? [];
    }

    public function apuntar(int $idSalida, string $socio): void
    {
        $this->apuntados[$idSalida][] = $socio;
    }
}
