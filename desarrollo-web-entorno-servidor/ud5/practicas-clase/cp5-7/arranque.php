<?php
declare(strict_types=1);
// arranque.php — la autocarga: Huerto\Modelo\Herramienta se busca en src/Modelo/Herramienta.php. No hay que modificarlo.
spl_autoload_register(function (string $clase): void {
    $prefijo = 'Huerto\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }
    $fichero = __DIR__ . '/src/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});
