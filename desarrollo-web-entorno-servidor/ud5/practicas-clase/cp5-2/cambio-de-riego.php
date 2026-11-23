<?php
declare(strict_types=1);
// cambio-de-riego.php — la parcela H02 pasa de riego a manta a goteo
require __DIR__ . '/Parcela.php';

$h02 = new Parcela('H02', 'Ribera', 45, 'manta');
echo 'Antes:   ', number_format($h02->cuota(), 2, ',', '.'), " €\n";
$h02->riego = 'goteo';
echo 'Después: ', number_format($h02->cuota(), 2, ',', '.'), " €\n";
