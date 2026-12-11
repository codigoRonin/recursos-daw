<?php
declare(strict_types=1);
// aplicacion.php — atiende una petición de principio a fin. La llama la entrada única, publico/index.php
use Club\Controladores\PortadaControlador;
use Club\Controladores\SalidasControlador;
use Club\Controladores\SesionControlador;
use Club\Modelo\Calendario;
use Club\Modelo\Inscripciones;
use Club\Modelo\RegistroEnSesion;
use Club\Modelo\SalidasEnFichero;
use Club\Modelo\Usuarios;
use Club\Nucleo\Config;
use Club\Nucleo\NoEncontrado;
use Club\Nucleo\Prohibido;
use Club\Nucleo\Sesion;

require __DIR__ . '/arranque.php';
require __DIR__ . '/funciones/plantillas.php';

// 0. La configuración, y lo que depende de ella antes de hacer nada más
$config = Config::desdeFicheros(__DIR__ . '/config/config.php', __DIR__ . '/config/config.local.php');
date_default_timezone_set($config->get('zona_horaria'));

/** Pinta una página de error con el layout mínimo: no depende de la sesión ni de nada que haya podido fallar. */
function pagina_de_error(int $estado, string $mensaje, Config $config): void {
    http_response_code($estado);
    echo capturar('layout', ['titulo' => 'No ha podido ser', 'contenido' => capturar('error', ['mensaje' => $mensaje]),
        'club' => $config->get('nombre_club'), 'temporada' => $config->get('temporada'), 'yo' => null, 'rol' => 'visitante', 'aviso' => null, 'token' => '']);
}

// Lo que nadie ha capturado acaba aquí: un 500. Qué se enseña lo decide la configuración
set_exception_handler(function (Throwable $e) use ($config): void {
    $detalle = get_class($e) . ': ' . $e->getMessage() . ' (' . basename($e->getFile()) . ', línea ' . $e->getLine() . ')';
    error_log($detalle);                                      // al registro del servidor, siempre
    pagina_de_error(500, $config->get('depuracion') ? $detalle : 'Algo ha fallado. Inténtalo dentro de un rato.', $config);
});

// 1. Las piezas: se crean aquí y se entregan a quien las necesita
$sesion   = new Sesion($config->get('inactividad_max'));
$salidas  = new SalidasEnFichero($config->get('fichero_salidas'));
$fabricas = [
    PortadaControlador::class => fn() => new PortadaControlador($sesion, $config),
    SesionControlador::class  => fn() => new SesionControlador($sesion, $config, new Usuarios($config->get('fichero_usuarios'))),
    SalidasControlador::class => fn() => new SalidasControlador($sesion, $config, new Calendario($salidas), $salidas, new Inscripciones($salidas, new RegistroEnSesion($sesion))),
];

// 2. Qué se pide: el método y la ruta, sin la cadena de consulta
$enrutador  = require __DIR__ . '/rutas.php';
$ruta       = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$encontrada = $enrutador->resolver($_SERVER['REQUEST_METHOD'], $ruta);

// 3. Quién lo atiende, si puede pedirlo
try {
    if ($encontrada['estado'] === 405) {
        header('Allow: ' . implode(', ', $encontrada['permitidos']));
        pagina_de_error(405, 'Esa dirección existe, pero no admite este método.', $config);
        return;
    }
    if ($encontrada['estado'] === 404) {
        throw new NoEncontrado('Esa dirección no existe en la web del club.');
    }
    if ($encontrada['rol'] !== null && $sesion->rol() === 'visitante') {
        header('Location: /entrar', true, 302);               // no ha entrado nadie: a identificarse
        return;
    }
    if ($encontrada['rol'] !== null && $sesion->rol() !== $encontrada['rol']) {
        throw new Prohibido('Tu perfil no puede hacer eso.');
    }
    [$clase, $accion] = $encontrada['destino'];
    echo $fabricas[$clase]()->$accion(...$encontrada['parametros']);
} catch (NoEncontrado $e) {
    pagina_de_error(404, $e->getMessage(), $config);
} catch (Prohibido $e) {
    pagina_de_error(403, $e->getMessage(), $config);
}
