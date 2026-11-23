<?php
declare(strict_types=1);

namespace Huerto\Controladores;

use Huerto\Nucleo\Controlador;

class PortadaControlador extends Controlador
{
    /** GET / — la portada de la asociación es la lista de parcelas. */
    public function inicio(): string
    {
        echo 'Redirigiendo…';
        return $this->redirigir('/parcelas');
    }
}
