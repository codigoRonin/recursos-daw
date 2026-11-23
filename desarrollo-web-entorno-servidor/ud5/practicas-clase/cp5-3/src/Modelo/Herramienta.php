<?php
declare(strict_types=1);

namespace Huerto\Modelos;

class Herramienta
{
    public function __construct(public readonly string $nombre, private bool $prestada = false)
    {
    }

    public function estaDisponible(): bool
    {
        return !$this->prestada;
    }
}
