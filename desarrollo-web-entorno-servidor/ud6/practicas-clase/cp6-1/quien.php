<?php
declare(strict_types=1);
// quien.php — con qué usuario he entrado, dónde estoy y qué hay. Uso: php quien.php
$pdo = require __DIR__ . '/conexion-rota.php';

echo 'Usuario: ', $pdo->query('SELECT CURRENT_USER()')->fetchColumn(), "\n";
echo 'Base de datos: ', $pdo->query('SELECT DATABASE()')->fetchColumn(), "\n";
echo 'Parcelas: ', $pdo->query('SELECT COUNT(*) FROM parcelas')->fetchColumn(), "\n";
