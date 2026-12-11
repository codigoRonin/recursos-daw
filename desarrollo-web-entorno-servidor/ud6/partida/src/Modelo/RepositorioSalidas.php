<?php
declare(strict_types=1);

namespace Club\Modelo;

/** El contrato de cualquier almacén de salidas: qué se le puede pedir, sin decir de dónde las saca. */
interface RepositorioSalidas
{
    /** @return Salida[] todas las salidas, en el orden del almacén */
    public function todas(): array;

    /** La salida con ese identificador, o null si no existe. */
    public function porId(int $id): ?Salida;
}
