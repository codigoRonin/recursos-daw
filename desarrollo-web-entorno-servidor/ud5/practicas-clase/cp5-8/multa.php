<?php
declare(strict_types=1);
// multa.php — lo que se descuenta de la fianza por devolver tarde: php multa.php 5   (días que ha estado fuera)
$fuera   = (int) ($argv[1] ?? 0);
$retraso = max(0, $fuera - 3);
$multa   = min(10, $retraso * 2);                             // dos euros por día de retraso, hasta agotar la fianza
echo "Días fuera: $fuera · retraso: $retraso · se descuentan $multa € de la fianza\n";
