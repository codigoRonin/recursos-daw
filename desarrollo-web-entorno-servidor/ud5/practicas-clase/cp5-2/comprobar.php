<?php
declare(strict_types=1);
// comprobar.php — cuando tu clase esté terminada, este guion tiene que dar la salida del enunciado, letra a letra. No lo modifiques.
require __DIR__ . '/Parcela.php';

function intento(string $que, callable $funcion): void {
    try {
        $funcion();
        echo "$que: hecho\n";
    } catch (Throwable $e) {
        echo "$que: ", get_class($e), ' — ', $e->getMessage(), "\n";
    }
}

intento('Alta con -30 m²', fn() => new Parcela('H09', 'Eras', -30, 'goteo'));
intento('Alta con riego por aspersión', fn() => new Parcela('H09', 'Eras', 30, 'aspersión'));
intento('Alta con una zona que no existe', fn() => new Parcela('H09', 'Monte', 30, 'goteo'));

$h02 = new Parcela('H02', 'Ribera', 45, 'manta');
echo 'H02 libre: ', var_export($h02->estaLibre(), true), ' · cuota: ', number_format($h02->cuota(), 2, ',', '.'), " €\n";
intento('Adjudicar a Teresa Ansó', fn() => $h02->adjudicar('Teresa Ansó'));
intento('Adjudicar a Rubén Asín', fn() => $h02->adjudicar('Rubén Asín'));
echo 'H02 es de ', $h02->socio(), "\n";
intento('Cambiar a goteo', fn() => $h02->cambiarRiego('goteo'));
intento('Cambiar a aspersión', fn() => $h02->cambiarRiego('aspersión'));
echo 'H02 cuota: ', number_format($h02->cuota(), 2, ',', '.'), " €\n";
intento('Liberar', fn() => $h02->liberar());
intento('Liberar otra vez', fn() => $h02->liberar());
