<?php
declare(strict_types=1);
// huerto.php — las dos operaciones que se prueban en esta práctica. No las cambies: están bien.

/** Da de alta a un hortelano y devuelve su identificador. @throws DomainException si el nombre ya existe */
function alta_hortelano(PDO $pdo, string $nombre): int
{
    $consulta = $pdo->prepare('INSERT INTO hortelanos (nombre, alta) VALUES (:nombre, CURRENT_DATE)');
    try {
        $consulta->execute(['nombre' => $nombre]);
    } catch (PDOException $e) {
        if ($e->errorInfo[1] === 1062) {
            throw new DomainException('Ya hay un hortelano con ese nombre.');
        }
        throw $e;
    }
    return (int) $pdo->lastInsertId();
}

/** Cambia los metros de una parcela. Devuelve si ha cambiado alguna fila. @throws DomainException si no caben en la regla */
function cambiar_superficie(PDO $pdo, string $ref, int $metros): bool
{
    $consulta = $pdo->prepare('UPDATE parcelas SET superficie = :metros WHERE ref = :ref');
    try {
        $consulta->execute(['metros' => $metros, 'ref' => $ref]);
    } catch (PDOException $e) {
        if ($e->errorInfo[1] === 3819) {
            throw new DomainException('Una parcela mide entre 20 y 200 m².');
        }
        throw $e;
    }
    return $consulta->rowCount() === 1;
}
