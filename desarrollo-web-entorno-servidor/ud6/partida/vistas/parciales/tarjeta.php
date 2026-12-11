<?php declare(strict_types=1); // vistas/parciales/tarjeta.php — recibe: $salida (un objeto Salida) ?>
    <li class="tarjeta">
        <a href="<?= e(url('/salidas/' . $salida->id)) ?>"><strong><?= e($salida->nombre) ?></strong></a>
        <span><?= e($salida->fecha) ?>, dificultad <?= e($salida->dificultad) ?></span>
<?php if ($salida->estaCompleta()): ?>
        <em>COMPLETA</em>
<?php else: ?>
        <em><?= e($salida->libres()) ?> libres</em>
<?php endif; ?>
    </li>
