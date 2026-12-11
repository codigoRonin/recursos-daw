<?php
declare(strict_types=1);
// rutas.php — la tabla de rutas del club: qué dirección, con qué método, a qué acción y para quién
use Club\Controladores\PortadaControlador;
use Club\Controladores\SalidasControlador;
use Club\Controladores\SesionControlador;
use Club\Nucleo\Enrutador;

$enrutador = new Enrutador();
$enrutador->get('/', [PortadaControlador::class, 'inicio']);
$enrutador->get('/salidas', [SalidasControlador::class, 'indice']);
$enrutador->get('/salidas/nueva', [SalidasControlador::class, 'nueva'], 'monitor');     // antes que /salidas/{id}
$enrutador->post('/salidas', [SalidasControlador::class, 'publicar'], 'monitor');
$enrutador->get('/salidas/{id}', [SalidasControlador::class, 'ver']);
$enrutador->post('/salidas/{id}/inscripcion', [SalidasControlador::class, 'inscribir'], 'socio');
$enrutador->get('/entrar', [SesionControlador::class, 'formulario']);
$enrutador->post('/entrar', [SesionControlador::class, 'entrar']);
$enrutador->post('/salir', [SesionControlador::class, 'salir']);
return $enrutador;
