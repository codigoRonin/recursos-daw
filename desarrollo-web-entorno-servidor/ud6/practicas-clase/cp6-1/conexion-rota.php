<?php
declare(strict_types=1);
// conexion-rota.php — una conexión que alguien escribió con prisa. Copia aquí tu contraseña para probarla (tarea b)

return new PDO('mysql:host=127.0.0.1;port=3306;database=huerto;charset=utf8mb4', 'huerto', 'ESCRIBE-AQUI-TU-CONTRASEÑA', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
