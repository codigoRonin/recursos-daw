<?php
declare(strict_types=1);
// conexion.ejemplo.php — cópialo como conexion.php en la carpeta de tu cuaderno de la UD6, junto a las carpetas de las prácticas,
// y escribe en la copia la contraseña que pusiste en crear-usuario.sql. Es el único sitio del cuaderno donde se escribe «new PDO».
// Cada práctica la pide así:  $pdo = require __DIR__ . '/../conexion.php';

return new PDO('mysql:host=127.0.0.1;port=3306;dbname=huerto;charset=utf8mb4', 'huerto', 'ESCRIBE-AQUI-TU-CONTRASEÑA', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
