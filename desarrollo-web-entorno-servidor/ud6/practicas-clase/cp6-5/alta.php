<?php
declare(strict_types=1);
// alta.php — da de alta a un hortelano, con la fecha de hoy. Uso: php alta.php "Nombre Apellido"
$pdo = require __DIR__ . '/../conexion.php';

$nombre = $argv[1] ?? '';

$consulta = $pdo->prepare('INSERT INTO hortelanos (nombre, alta) VALUES (:nombre, CURRENT_DATE)');
$consulta->execute(['nombre' => $nombre]);

$id = $pdo->query('SELECT MAX(id) FROM hortelanos')->fetchColumn();
echo "Alta hecha: $nombre es el hortelano $id.\n";
