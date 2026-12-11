<?php declare(strict_types=1); // vistas/calendario.php — recibe: $salidas (objetos Salida de esta página), $total, $buscador y $paginador (controles) ?>
<h1>Calendario de otoño</h1>
<?= $buscador->pintar() ?>
<p class="resumen"><?= e($total === 1 ? '1 salida' : $total . ' salidas') ?></p>
<ul>
<?php foreach ($salidas as $salida): ?>
<?php render('parciales/tarjeta', ['salida' => $salida]); ?>
<?php endforeach; ?>
</ul>
<?= $paginador->pintar() ?>
