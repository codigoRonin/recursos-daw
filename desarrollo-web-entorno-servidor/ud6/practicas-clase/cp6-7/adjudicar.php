<?php
declare(strict_types=1);
// adjudicar.php — adjudica una parcela a un hortelano, con la fecha de hoy. Uso: php adjudicar.php H02 5
$pdo = require __DIR__ . '/../conexion.php';

$ref = $argv[1] ?? '';
$id  = (int) ($argv[2] ?? 0);

try {
    $parcela = $pdo->prepare("UPDATE parcelas SET estado = 'adjudicada' WHERE ref = :ref");
    $parcela->execute(['ref' => $ref]);

    $fila = $pdo->prepare('INSERT INTO adjudicaciones (parcela_ref, hortelano_id, desde) VALUES (:ref, :id, CURRENT_DATE)');
    $fila->execute(['ref' => $ref, 'id' => $id]);

    echo "Adjudicada: la parcela $ref es del hortelano $id.\n";
} catch (PDOException $e) {
    echo 'No se ha podido: error ', $e->errorInfo[1], ".\n";
    exit(2);
}
