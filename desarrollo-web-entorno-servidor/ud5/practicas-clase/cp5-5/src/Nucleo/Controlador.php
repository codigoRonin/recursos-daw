<?php
declare(strict_types=1);

namespace Huerto\Nucleo;

/** Lo que comparten todos los controladores: cómo se contesta con una página y cómo se redirige. */
abstract class Controlador
{
    /** Devuelve la página entera: la vista, pintada con sus datos, dentro del layout. */
    protected function vista(string $vista, array $datos, string $titulo): string
    {
        return capturar('layout', ['titulo' => $titulo, 'contenido' => capturar($vista, $datos)]);
    }

    /** Contesta con una redirección a una dirección de la propia aplicación, que empieza por /. */
    protected function redirigir(string $ruta): string
    {
        header('Location: ' . $ruta, true, 302);
        return '';                                            // una redirección no lleva cuerpo
    }
}
