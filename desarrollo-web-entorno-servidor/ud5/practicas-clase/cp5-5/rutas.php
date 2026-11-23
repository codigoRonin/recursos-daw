<?php
declare(strict_types=1);
// rutas.php — la tabla de rutas de la web de la asociación
use Huerto\Controladores\ParcelasControlador;
use Huerto\Controladores\PortadaControlador;
use Huerto\Nucleo\Enrutador;

$enrutador = new Enrutador();
$enrutador->get('/', [PortadaControlador::class, 'inicio']);
$enrutador->get('/parcelas', [ParcelasControlador::class, 'indice']);
return $enrutador;
