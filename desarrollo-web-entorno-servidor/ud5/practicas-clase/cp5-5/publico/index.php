<?php
declare(strict_types=1);
// publico/index.php — la única entrada de la web de la asociación
use Huerto\Controladores\ParcelasControlador;
use Huerto\Controladores\PortadaControlador;

require __DIR__ . '/../arranque.php';
require __DIR__ . '/../funciones/plantillas.php';

$fabricas = [
    PortadaControlador::class  => fn() => new PortadaControlador(),
    ParcelasControlador::class => fn() => new ParcelasControlador(__DIR__ . '/../datos/parcelas.php'),
];

$enrutador  = require __DIR__ . '/../rutas.php';
$ruta       = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$encontrada = $enrutador->resolver($_SERVER['REQUEST_METHOD'], $ruta);

if ($encontrada['estado'] !== 200) {
    http_response_code($encontrada['estado']);
    echo 'Esa dirección no existe, o no admite ese método.';
    exit;
}
[$clase, $accion] = $encontrada['destino'];
echo $fabricas[$clase]()->$accion(...$encontrada['parametros']);
