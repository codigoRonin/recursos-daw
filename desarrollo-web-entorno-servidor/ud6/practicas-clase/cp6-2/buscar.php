<?php
declare(strict_types=1);
// buscar.php — las parcelas de una zona. Uso: php buscar.php Ribera
$pdo = require __DIR__ . '/../conexion.php';

$zona = $argv[1] ?? '';
$sql  = "SELECT ref, superficie, riego, estado FROM parcelas WHERE zona = '$zona' ORDER BY ref";
echo $sql, "\n";
$filas = $pdo->query($sql)->fetchAll();

echo 'Parcelas: ', count($filas), "\n";
foreach ($filas as $fila) {
    echo '  ', $fila['ref'], ' · ', $fila['superficie'], ' m² · ', $fila['riego'], ' · ', $fila['estado'], "\n";
}
