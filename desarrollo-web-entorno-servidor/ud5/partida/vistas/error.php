<?php declare(strict_types=1); // vistas/error.php — recibe: $mensaje ?>
<h1>No ha podido ser</h1>
<p class="aviso"><?= e($mensaje) ?></p>
<p><a href="<?= e(url('/salidas')) ?>">Ir al calendario</a></p>
