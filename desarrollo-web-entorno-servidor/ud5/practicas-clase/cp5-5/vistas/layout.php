<?php declare(strict_types=1); // vistas/layout.php — recibe: $titulo, $contenido (HTML ya pintado) ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= e($titulo) ?> · Huertos del Soto</title>
</head>
<body>
<nav><a href="<?= e(url('/parcelas')) ?>">Parcelas</a></nav>
<main>
<?= $contenido ?>
</main>
</body>
</html>
