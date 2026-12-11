<?php
declare(strict_types=1);
// index.php — el tablón de las parcelas, con quién lleva cada una. Admite ?zona=
$pdo = require __DIR__ . '/../conexion.php';
require __DIR__ . '/funciones.php';

$zona = $_GET['zona'] ?? '';
$sql  = 'SELECT p.ref, p.zona, p.superficie, h.nombre
           FROM parcelas p
           LEFT JOIN adjudicaciones a ON a.parcela_ref = p.ref
           LEFT JOIN hortelanos h ON h.id = a.hortelano_id';
$datos = [];
if ($zona !== '') {
    $sql .= ' WHERE p.zona = :zona';
    $datos['zona'] = $zona;
}
$consulta = $pdo->prepare($sql . ' ORDER BY p.ref');
$consulta->execute($datos);
$parcelas = $consulta->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Parcelas</title></head>
<body>
<h1>Parcelas<?= $zona === '' ? '' : ' de ' . e($zona) ?></h1>
<p class="total">Parcelas: <?= count($parcelas) ?></p>
<ul>
<?php foreach ($parcelas as $parcela): ?>
    <li class="parcela"><a href="parcela.php?ref=<?= e($parcela['ref']) ?>"><?= e($parcela['ref']) ?></a> · <?= e($parcela['zona']) ?> · <?= e($parcela['superficie']) ?> m² · <?= $parcela['nombre'] ?? 'libre' ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
