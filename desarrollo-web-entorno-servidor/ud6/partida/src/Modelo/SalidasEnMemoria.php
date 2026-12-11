<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Un almacén que se llena a mano. Sirve para probar: tú decides qué salidas hay. */
class SalidasEnMemoria implements RepositorioSalidas
{
    /** @var Salida[] */
    private array $salidas = [];

    public function __construct(Salida ...$salidas)
    {
        foreach ($salidas as $salida) {
            $this->salidas[$salida->id] = $salida;
        }
    }

    public function todas(): array
    {
        return $this->salidas;
    }

    public function porId(int $id): ?Salida
    {
        return $this->salidas[$id] ?? null;
    }
}
