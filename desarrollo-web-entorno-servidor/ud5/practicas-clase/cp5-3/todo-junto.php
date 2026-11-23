<?php
declare(strict_types=1);
// todo-junto.php — la caseta, en un solo fichero. Funciona, y es lo que hay que repartir.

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

class HerramientasEnFichero
{
    public function __construct(private string $fichero)
    {
    }

    /** @return Herramienta[] */
    public function todas(): array
    {
        $herramientas = [];
        foreach (require $this->fichero as $fila) {
            $herramientas[] = new Herramienta($fila['nombre'], $fila['prestada']);
        }
        return $herramientas;
    }
}

/** Los nombres de las herramientas que se pueden prestar hoy. */
function disponibles(HerramientasEnFichero $caseta): array {
    $nombres = [];
    foreach ($caseta->todas() as $herramienta) {
        if ($herramienta->estaDisponible()) {
            $nombres[] = $herramienta->nombre;
        }
    }
    return $nombres;
}

$caseta = new HerramientasEnFichero(__DIR__ . '/datos/herramientas.php');
echo 'En la caseta: ', implode(', ', disponibles($caseta)), "\n";
