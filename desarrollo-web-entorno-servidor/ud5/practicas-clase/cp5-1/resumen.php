<?php
declare(strict_types=1);
// resumen.php — lo que la asociación espera recaudar este año, para la asamblea
$parcelas = require __DIR__ . '/datos/parcelas.php';
$total = 0;
$cuantas = 0;
foreach ($parcelas as $p) {
    if ($p['estado'] === 'adjudicada') {
        $total += $p['superficie'] * 0.5;
        if ($p['riego'] === 'manta') {
            $total += 12;
        }
        $cuantas++;
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Resumen · Huertos del Soto</title></head>
<body>
<h1>Resumen para la asamblea</h1>
<p>Parcelas adjudicadas: <?= $cuantas ?></p>
<p class="total">Recaudación prevista: <?= number_format($total, 2, ',', '.') ?> €</p>
<p><a href="cuotas.php">Ver las cuotas</a></p>
</body>
</html>
