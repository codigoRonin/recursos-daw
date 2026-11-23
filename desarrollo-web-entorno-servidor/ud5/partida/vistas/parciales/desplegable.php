<?php declare(strict_types=1); // vistas/parciales/desplegable.php — recibe: $nombre, $opciones (valor => texto), $elegida (texto); opcional: $primera (texto de una opción inicial sin valor) ?>
    <select id="<?= e($nombre) ?>" name="<?= e($nombre) ?>">
<?php if (isset($primera)): ?>
        <option value=""><?= e($primera) ?></option>
<?php endif; ?>
<?php foreach ($opciones as $valor => $texto): ?>
        <option value="<?= e($valor) ?>"<?php if ((string) $valor === $elegida): ?> selected<?php endif; ?>><?= e($texto) ?></option>
<?php endforeach; ?>
    </select>
