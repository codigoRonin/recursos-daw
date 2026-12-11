<?php
declare(strict_types=1);

namespace Club\Nucleo;

/** Lo que comparten todos los controladores: cómo se contesta con una página y cómo se redirige. */
abstract class Controlador
{
    public function __construct(protected Sesion $sesion, protected Config $config)
    {
    }

    /** Devuelve la página entera: la vista, pintada con sus datos, dentro del layout. */
    protected function vista(string $vista, array $datos, string $titulo): string
    {
        return capturar('layout', [
            'titulo'    => $titulo,
            'contenido' => capturar($vista, $datos),
            'club'      => $this->config->get('nombre_club'),
            'temporada' => $this->config->get('temporada'),
            'yo'        => $this->sesion->usuario(),
            'rol'       => $this->sesion->rol(),
            'aviso'     => $this->sesion->aviso(),
            'token'     => $this->sesion->token(),
        ]);
    }

    /** Contesta con una redirección a una dirección de la propia aplicación, que empieza por /. */
    protected function redirigir(string $ruta): string
    {
        header('Location: ' . $ruta, true, 302);
        return '';                                            // una redirección no lleva cuerpo
    }

    /** Corta cualquier POST que no traiga el token de esta sesión. */
    protected function exigirToken(): void
    {
        if (!$this->sesion->tokenValido($_POST['csrf'] ?? null)) {
            throw new Prohibido('Petición rechazada: token no válido.');
        }
    }
}
