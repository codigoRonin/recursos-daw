<?php
declare(strict_types=1);
// ficha.php — la ficha de una parcela. Uso: php ficha.php H03
$pdo = require __DIR__ . '/../conexion.php';

$consulta = $pdo->prepare('SELECT ref, zona, superficie, riego, estado FROM parcelas WHERE ref = :ref');
$consulta->execute(['ref' => $argv[1] ?? '']);
$parcela = $consulta->fetch();

if ($parcela === null) {
    echo 'No hay ninguna parcela ', $argv[1] ?? '', ".\n";
    exit(2);
}
echo $parcela['ref'], ' · ', $parcela['zona'], ' · ', $parcela['superficie'], ' m² · riego por ', $parcela['riego'], ' · ', $parcela['estado'], "\n";
