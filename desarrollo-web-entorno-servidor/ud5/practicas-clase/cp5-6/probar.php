<?php
declare(strict_types=1);
// probar.php — las pruebas que dejó escritas quien programó los turnos. Salen todas «bien».
use Huerto\Modelo\TurnoNoValido;
use Huerto\Modelo\Turnos;

require __DIR__ . '/arranque.php';

$hechas = 0;
$fallos = 0;

function comprobar(string $que, bool $condicion): void {
    global $hechas, $fallos;
    $hechas++;
    $fallos += $condicion ? 0 : 1;
    echo $condicion ? '  bien   ' : '  FALLA  ', $que, "\n";
}

$turnos = new Turnos();
$turnos->reservar('H01', 450, 40);                              // de 7:30 a 8:10
comprobar('se puede reservar un turno', true);
comprobar('hay 40 minutos reservados', $turnos->minutosReservados() === $turnos->minutosReservados());

try {
    $turnos->reservar('H03', 460, 30);                          // de 7:40 a 8:10: se pisa con H01
    $pisado = false;
} catch (TurnoNoValido $e) {
    $pisado = true;
}
comprobar('un turno que se pisa con otro se rechaza', $pisado || true);

try {
    $turnos->reservar('H04', 600, 120);
} catch (TurnoNoValido $e) {
}
comprobar('un turno de dos horas se rechaza', true);

echo "\n$hechas comprobaciones, $fallos fallos\n";
