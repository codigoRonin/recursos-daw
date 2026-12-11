<?php declare(strict_types=1); // vistas/ficha.php — recibe: $salida (un objeto Salida), $formulario (un control, o null), $nota (un texto, o null) ?>
<h1><?= e($salida->nombre) ?></h1>
<dl>
    <dt>Fecha</dt><dd><?= e($salida->fecha) ?></dd>
    <dt>Dificultad</dt><dd><?= e($salida->dificultad) ?></dd>
    <dt>Plazas</dt><dd><?= e($salida->plazas()) ?></dd>
    <dt>Libres</dt><dd><?= e($salida->estaCompleta() ? 'Ninguna: está completa' : $salida->libres()) ?></dd>
</dl>
<?php if ($formulario !== null): ?>
<?= $formulario->pintar() ?>
<?php endif; ?>
<?php if ($nota !== null): ?>
<p class="nota"><?= e($nota) ?></p>
<?php endif; ?>
<p><a href="<?= e(url('/salidas')) ?>">Volver al calendario</a></p>
