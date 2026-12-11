<?php
declare(strict_types=1);
// pruebas/probar.php — las reglas del club, comprobadas una a una. Se ejecuta con: php pruebas/probar.php
use Club\Modelo\Calendario;
use Club\Modelo\Inscripciones;
use Club\Modelo\RegistroEnMemoria;
use Club\Modelo\ReglasSalida;
use Club\Modelo\Salida;
use Club\Modelo\SalidaCompleta;
use Club\Modelo\SalidasEnMemoria;
use Club\Modelo\YaInscrito;
use Club\Nucleo\Enrutador;

require __DIR__ . '/../arranque.php';

$hechas = 0;
$fallos = 0;

/** Una comprobación: lo que debe ser verdad, y cómo se llama. */
function comprobar(string $que, bool $condicion): void {
    global $hechas, $fallos;
    $hechas++;
    if (!$condicion) {
        $fallos++;
    }
    echo $condicion ? '  bien   ' : '  FALLA  ', $que, "\n";
}

/** ¿Lanza esa función una excepción de esa clase? */
function lanza(string $clase, callable $funcion): bool {
    try {
        $funcion();
    } catch (Throwable $e) {
        return $e instanceof $clase;
    }
    return false;
}

echo "Salida\n";
$salida = new Salida(1, 'Salida de prueba', '2027-01-17', 'baja', 3, 2);
comprobar('con 3 plazas y 2 inscritos queda 1 libre', $salida->libres() === 1);
$salida->inscribir();
comprobar('tras inscribir a una persona está completa', $salida->estaCompleta());
comprobar('inscribir en una completa lanza SalidaCompleta', lanza(SalidaCompleta::class, fn() => $salida->inscribir()));
comprobar('y no cambia los inscritos', $salida->inscritos() === 3);
comprobar('no se puede crear con más inscritos que plazas', lanza(InvalidArgumentException::class, fn() => new Salida(2, 'Mal', '2027-01-17', 'baja', 3, 4)));
comprobar('ni con una dificultad inventada', lanza(InvalidArgumentException::class, fn() => new Salida(2, 'Mal', '2027-01-17', 'extrema', 3)));

echo "Calendario\n";
$almacen = new SalidasEnMemoria(
    new Salida(1, 'Ibón de prueba', '2027-02-07', 'media', 10, 9),
    new Salida(2, 'Peña de prueba', '2027-01-17', 'alta', 10, 2),
    new Salida(3, 'IBÓN en mayúsculas', '2027-01-24', 'alta', 10, 5),
);
$calendario = new Calendario($almacen);
comprobar('sin filtros devuelve las tres, por fecha', array_map(fn(Salida $s) => $s->id, $calendario->buscar()) === [2, 3, 1]);
comprobar('«ibón» encuentra dos, con cualquier mayúscula', count($calendario->buscar('ibón')) === 2);
comprobar('por plazas libres, la primera es la 2', $calendario->buscar('', '', 'libres')[0]->id === 2);
comprobar('un punto en la búsqueda no es un comodín', $calendario->buscar('.') === []);

echo "Inscripciones\n";
$inscripciones = new Inscripciones($almacen, new RegistroEnMemoria());
$inscripciones->inscribir(1, 'aitana');
comprobar('la misma persona no entra dos veces', lanza(YaInscrito::class, fn() => $inscripciones->inscribir(1, 'aitana')));
comprobar('la última plaza se ha ocupado', lanza(SalidaCompleta::class, fn() => $inscripciones->inscribir(1, 'bruno')));
comprobar('a una socia apuntada no se le ofrece inscribirse', !isset($inscripciones->opcionPara($almacen->porId(1), 'socio', 'aitana')['accion']));
comprobar('a un socio con plazas, sí', ($inscripciones->opcionPara($almacen->porId(2), 'socio', 'bruno')['accion'] ?? '') === 'inscripcion');

echo "Reglas de publicar y rutas\n";
comprobar('una salida correcta no tiene errores', ReglasSalida::validar(['nombre' => 'Añisclo', 'fecha' => '2027-02-14', 'dificultad' => 'alta', 'plazas' => '20']) === []);
comprobar('el 30 de febrero no existe', isset(ReglasSalida::validar(['nombre' => 'Añisclo', 'fecha' => '2027-02-30', 'dificultad' => 'alta', 'plazas' => '20'])['fecha']));
comprobar('«Añ» tiene dos caracteres, no tres', isset(ReglasSalida::validar(['nombre' => 'Añ', 'fecha' => '2027-02-14', 'dificultad' => 'alta', 'plazas' => '20'])['nombre']));
$enrutador = require __DIR__ . '/../rutas.php';
comprobar('/salidas/nueva es de monitores', $enrutador->resolver('GET', '/salidas/nueva')['rol'] === 'monitor');
comprobar('DELETE /salidas es un 405', $enrutador->resolver('DELETE', '/salidas')['estado'] === 405);

echo "\n$hechas comprobaciones, $fallos fallos\n";
exit($fallos === 0 ? 0 : 1);
