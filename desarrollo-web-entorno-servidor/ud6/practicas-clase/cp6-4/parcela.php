<?php
declare(strict_types=1);
// parcela.php — la ficha de una parcela. Uso: parcela.php?ref=H03
$pdo = require __DIR__ . '/../conexion.php';
require __DIR__ . '/funciones.php';

$consulta = $pdo->prepare('SELECT ref, zona, superficie, riego, estado FROM parcelas WHERE ref = :ref');
$consulta->execute(['ref' => $_GET['ref'] ?? '']);
$parcela = $consulta->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Parcela</title></head>
<body>
<h1>Parcela <?= e($parcela['ref']) ?></h1>
<p><?= e($parcela['zona']) ?> · <?= e($parcela['superficie']) ?> m² · riego por <?= e($parcela['riego']) ?> · <?= e($parcela['estado']) ?></p>
<p><a href="index.php">Volver al tablón</a></p>
</body>
</html>
