<?php
declare(strict_types=1);
// recibo.php — el recibo de la cuota de una parcela: recibo.php?ref=H04
$parcelas = require __DIR__ . '/datos/parcelas.php';
$ref      = is_string($_GET['ref'] ?? null) ? $_GET['ref'] : '';
$parcela  = null;
foreach ($parcelas as $p) {
    if ($p['ref'] === $ref && $p['estado'] === 'adjudicada') {
        $parcela = $p;
    }
}
if ($parcela === null) {
    http_response_code(404);
    echo 'No hay recibo para esa parcela.';
    exit;
}
$base       = $parcela['superficie'] * 0.5;
$suplemento = $parcela['riego'] === 'manta' ? 15 : 0;
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Recibo · Huertos del Soto</title></head>
<body>
<h1>Recibo de la parcela <?= htmlspecialchars($parcela['ref']) ?></h1>
<p>Superficie: <?= htmlspecialchars((string) $parcela['superficie']) ?> m²</p>
<p>Suplemento por riego a manta: <?= number_format($suplemento, 2, ',', '.') ?> €</p>
<p class="total">Total: <?= number_format($base + $suplemento, 2, ',', '.') ?> €</p>
<p><a href="cuotas.php">Volver</a></p>
</body>
</html>
