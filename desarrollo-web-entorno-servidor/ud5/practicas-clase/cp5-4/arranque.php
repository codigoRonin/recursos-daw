<?php
declare(strict_types=1);
// arranque.php — lo primero que carga la aplicación: no hay que modificarlo
spl_autoload_register(function (string $clase): void {
    $prefijo = 'Huerto\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;                                              // no es una clase nuestra: no la buscamos
    }
    $relativa = substr($clase, strlen($prefijo));            // Huerto\Modelo\Salida → Modelo\Salida
    $fichero  = __DIR__ . '/src/' . str_replace('\\', '/', $relativa) . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});
