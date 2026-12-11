<?php
declare(strict_types=1);

namespace Club\Nucleo;

/** Todo lo que la aplicación guarda en la sesión, con nombre. Nadie más toca $_SESSION. */
class Sesion
{
    /** Arranca la sesión con la cookie endurecida de la UD3 y cierra las que llevan demasiado tiempo sin usarse. */
    public function __construct(int $inactividadMax)
    {
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => isset($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
        $ahora = time();
        if (isset($_SESSION['ultima_actividad']) && $ahora - $_SESSION['ultima_actividad'] > $inactividadMax) {
            session_unset();
            session_destroy();
            session_start();
            $_SESSION['flash'] = 'Tu sesión caducó por inactividad. Vuelve a entrar.';
        }
        $_SESSION['ultima_actividad'] = $ahora;
    }

    /** @return array{usuario: string, nombre: string, rol: string}|null quien ha entrado, o null */
    public function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public function rol(): string
    {
        return $_SESSION['usuario']['rol'] ?? 'visitante';
    }

    public function entrar(array $usuario): void
    {
        session_regenerate_id(true);                          // identificador nuevo al cambiar de privilegios (UD3)
        $_SESSION['usuario'] = ['usuario' => $usuario['usuario'], 'nombre' => $usuario['nombre'], 'rol' => $usuario['rol']];
    }

    public function salir(): void
    {
        session_unset();
        session_destroy();
    }

    /** Deja un mensaje para la página siguiente. */
    public function avisar(string $mensaje): void
    {
        $_SESSION['flash'] = $mensaje;
    }

    /** Devuelve el mensaje pendiente y lo borra: se enseña una sola vez. */
    public function aviso(): ?string
    {
        $mensaje = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $mensaje;
    }

    public function token(): string
    {
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }

    public function tokenValido(mixed $recibido): bool
    {
        return is_string($recibido) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $recibido);
    }

    /** @return string[] lo guardado bajo esa clave */
    public function lista(string $clave): array
    {
        return $_SESSION[$clave] ?? [];
    }

    public function guardarLista(string $clave, array $valores): void
    {
        $_SESSION[$clave] = $valores;
    }
}
