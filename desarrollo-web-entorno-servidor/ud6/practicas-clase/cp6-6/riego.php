<?php
declare(strict_types=1);
// riego.php — cambia el riego de una parcela. Uso: php riego.php H02 goteo
$pdo = require __DIR__ . '/../conexion.php';

$ref   = $argv[1] ?? '';
$riego = $argv[2] ?? '';

$consulta = $pdo->prepare('UPDATE parcelas SET riego = :riego WHERE ref = :ref');
$consulta->execute(['riego' => $riego, 'ref' => $ref]);

echo "Hecho: la parcela $ref riega ahora por $riego.\n";
