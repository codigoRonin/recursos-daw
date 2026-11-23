<?php
declare(strict_types=1);
// solicitud.php — pedir un turno de riego. La práctica no tiene sesión: por eso el formulario va sin token.
use Huerto\Modelo\SolicitudTurno;
use Huerto\Vista\Formulario;

require __DIR__ . '/arranque.php';
require __DIR__ . '/funciones/plantillas.php';

$valores = [];
$errores = [];
$hecho   = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys(SolicitudTurno::CAMPOS) as $clave) {
        $valores[$clave] = texto($_POST, $clave);
    }
    $errores = SolicitudTurno::validar($valores);
    if ($errores === []) {
        $hecho   = 'Solicitud anotada: ' . implode(' · ', $valores);
        $valores = [];
    }
}
$formulario = Formulario::desdeDefinicion('/solicitud.php', SolicitudTurno::CAMPOS, $valores, $errores, 'Pedir turno', '');
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Pedir turno · Huertos del Soto</title></head>
<body>
<h1>Pedir un turno de riego</h1>
<?php if ($hecho !== null): ?>
<p class="aviso"><?= e($hecho) ?></p>
<?php endif; ?>
<?= e($formulario->pintar()) ?>
</body>
</html>
