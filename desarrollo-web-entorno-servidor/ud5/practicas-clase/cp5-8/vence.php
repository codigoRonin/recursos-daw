<?php
declare(strict_types=1);
// vence.php — qué día tiene que volver una herramienta: php vence.php 2027-01-18
use Huerto\Nucleo\Config;

require __DIR__ . '/arranque.php';

$config = Config::desdeFicheros(__DIR__ . '/config/config.php', __DIR__ . '/config/config.local.php');
$salida = $argv[1] ?? '2027-01-18';
$dias   = $config->get('dias_prestamos');
echo "Sale el $salida y vuelve, como tarde, el ", date('Y-m-d', strtotime("$salida +$dias days")), ".\n";
