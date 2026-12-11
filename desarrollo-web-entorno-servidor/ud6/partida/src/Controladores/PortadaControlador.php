<?php
declare(strict_types=1);

namespace Club\Controladores;

use Club\Nucleo\Controlador;

class PortadaControlador extends Controlador
{
    /** GET / — la portada del club es su calendario. */
    public function inicio(): string
    {
        return $this->redirigir('/salidas');
    }
}
