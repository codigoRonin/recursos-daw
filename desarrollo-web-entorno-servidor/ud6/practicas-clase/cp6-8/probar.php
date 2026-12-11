<?php
declare(strict_types=1);
// probar.php — las pruebas de huerto.php. Uso: php probar.php
$pdo = require __DIR__ . '/../conexion.php';
require __DIR__ . '/huerto.php';

$hechas = 0;
$fallos = 0;

function comprobar(string $que, bool $condicion): void {
    global $hechas, $fallos;
    $hechas++;
    if (!$condicion) {
        $fallos++;
    }
    echo $condicion ? '  bien   ' : '  FALLA  ', $que, "\n";
}

$id = alta_hortelano($pdo, 'Hortelano de prueba');
comprobar('el alta devuelve un identificador', $id > 0);
comprobar('cambiar los metros de H05 cambia una fila', cambiar_superficie($pdo, 'H05', 42));

echo "\n$hechas comprobaciones, $fallos fallos\n";
exit($fallos === 0 ? 0 : 1);
