<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Una salida del club. Protege sus datos: no se puede crear ni dejar en un estado imposible. */
class Salida
{
    public const DIFICULTADES = ['baja' => 'Baja', 'media' => 'Media', 'alta' => 'Alta'];

    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $fecha,
        public readonly string $dificultad,
        private int $plazas,
        private int $inscritos = 0,
    ) {
        if (!array_key_exists($dificultad, self::DIFICULTADES)) {
            throw new \InvalidArgumentException("Dificultad desconocida: $dificultad");
        }
        if ($plazas < 1) {
            throw new \InvalidArgumentException("Una salida necesita al menos una plaza: $plazas");
        }
        if ($inscritos < 0 || $inscritos > $plazas) {
            throw new \InvalidArgumentException("Inscritos fuera de rango: $inscritos de $plazas");
        }
    }

    public function plazas(): int
    {
        return $this->plazas;
    }

    public function inscritos(): int
    {
        return $this->inscritos;
    }

    public function libres(): int
    {
        return $this->plazas - $this->inscritos;
    }

    public function estaCompleta(): bool
    {
        return $this->libres() <= 0;
    }

    public function inscribir(): void
    {
        if ($this->estaCompleta()) {
            throw new SalidaCompleta("La salida «{$this->nombre}» está completa.");
        }
        $this->inscritos++;
    }
}
