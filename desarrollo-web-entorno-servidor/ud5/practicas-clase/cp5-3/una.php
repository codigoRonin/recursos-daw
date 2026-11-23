<?php
declare(strict_types=1);
// una.php — la primera clase ya está en su fichero. ¿O no?
use Huerto\Modelo\Herramienta;

require __DIR__ . '/arranque.php';

$escalera = new Herramienta('Escalera');
echo $escalera->nombre, ': ', $escalera->estaDisponible() ? 'disponible' : 'prestada', "\n";
