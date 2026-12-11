<?php
declare(strict_types=1);
// funciones.php — lo que comparten las dos páginas

/** Escapa un dato para pintarlo dentro de HTML. */
function e(string|int|null $dato): string
{
    return htmlspecialchars((string) $dato, ENT_QUOTES, 'UTF-8');
}
