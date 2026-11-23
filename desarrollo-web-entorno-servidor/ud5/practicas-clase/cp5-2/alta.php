<?php
declare(strict_types=1);
// alta.php — el secretario da de alta una parcela nueva y se equivoca en dos datos
require __DIR__ . '/Parcela.php';

$nueva = new Parcela('H09', 'Eras', -30, 'aspersión');
echo $nueva->ref, ': cuota de ', number_format($nueva->cuota(), 2, ',', '.'), " €\n";

$nueva->socio = 'Teresa Ansó';
$nueva->socio = 'Rubén Asín';              // ¿y Teresa?
echo $nueva->ref, ' es de ', $nueva->socio, "\n";
