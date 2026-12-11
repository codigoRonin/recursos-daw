<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Las salidas, leídas de un fichero PHP que devuelve un array. El identificador es la posición en el fichero. */
class SalidasEnFichero implements RepositorioSalidas
{
    /** @var Salida[]|null */
    private ?array $salidas = null;

    public function __construct(private string $fichero)
    {
    }

    public function todas(): array
    {
        if ($this->salidas === null) {                       // el fichero se lee una vez por petición
            $this->salidas = [];
            foreach (require $this->fichero as $id => $fila) {
                $this->salidas[$id] = new Salida($id, $fila['nombre'], $fila['fecha'], $fila['dificultad'], $fila['plazas'], $fila['inscritos']);
            }
        }
        return $this->salidas;
    }

    public function porId(int $id): ?Salida
    {
        return $this->todas()[$id] ?? null;
    }
}
