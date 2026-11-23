<?php
declare(strict_types=1);
// publico/index.php — la única entrada de la web de la asociación
require __DIR__ . '/../arranque.php';

$enrutador  = require __DIR__ . '/../rutas.php';
$encontrada = $enrutador->resolver($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

header('Content-Type: text/plain; charset=utf-8');

if ($encontrada['estado'] !== 200) {
    echo "Esa dirección no existe en la web de la asociación.\n";
    exit;
}
echo $encontrada['destino'](...$encontrada['parametros']);
