<?php
declare(strict_types=1);
// tabla.php — la tabla de rutas, por el terminal
require __DIR__ . '/arranque.php';

$enrutador = require __DIR__ . '/rutas.php';
echo implode("\n", $enrutador->tabla()), "\n";
