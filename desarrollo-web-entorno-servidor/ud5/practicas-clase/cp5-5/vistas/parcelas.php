<?php declare(strict_types=1); // vistas/parcelas.php — recibe: $filas (HTML de cada fila, ya montado), $total ?>
<h1>Parcelas</h1>
<table>
    <tr><th>Parcela</th><th>Zona</th><th>Cuota</th></tr>
<?php foreach ($filas as $fila): ?>
    <?= $fila ?>

<?php endforeach; ?>
</table>
<p class="total">Recaudación: <?= e($total) ?></p>
