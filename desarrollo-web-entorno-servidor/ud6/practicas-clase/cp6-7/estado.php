<?php
declare(strict_types=1);
// estado.php — cómo está una parcela: su estado y quién tiene fila en adjudicaciones. Uso: php estado.php H02
$pdo = require __DIR__ . '/../conexion.php';

$consulta = $pdo->prepare('SELECT p.ref, p.estado, h.nombre FROM parcelas p
                             LEFT JOIN adjudicaciones a ON a.parcela_ref = p.ref
                             LEFT JOIN hortelanos h ON h.id = a.hortelano_id
                            WHERE p.ref = :ref');
$consulta->execute(['ref' => $argv[1] ?? '']);
$fila = $consulta->fetch();
echo $fila['ref'], ': ', $fila['estado'], ' · adjudicación: ', $fila['nombre'] ?? 'ninguna', "\n";
