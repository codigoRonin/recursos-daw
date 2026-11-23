<?php
declare(strict_types=1);
// cuotas.php — las cuotas anuales de las parcelas adjudicadas
$parcelas = require __DIR__ . '/datos/parcelas.php';
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Cuotas · Huertos del Soto</title></head>
<body>
<h1>Cuotas del año</h1>
<table>
    <tr><th>Parcela</th><th>Zona</th><th>Cuota</th></tr>
<?php foreach ($parcelas as $p): ?>
<?php if ($p['estado'] !== 'adjudicada') { continue; } ?>
<?php $cuota = $p['superficie'] * 0.5 + ($p['riego'] === 'manta' ? 15 : 0); ?>
    <tr><td><a href="recibo.php?ref=<?= htmlspecialchars($p['ref']) ?>"><?= htmlspecialchars($p['ref']) ?></a></td><td><?= htmlspecialchars($p['zona']) ?></td><td><?= number_format($cuota, 2, ',', '.') ?> €</td></tr>
<?php endforeach; ?>
</table>
<p><a href="resumen.php">Resumen para la asamblea</a></p>
</body>
</html>
