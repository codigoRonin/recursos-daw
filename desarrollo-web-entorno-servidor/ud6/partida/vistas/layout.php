<?php declare(strict_types=1); // vistas/layout.php — recibe: $titulo, $contenido (HTML ya pintado), $club, $temporada, $yo (o null), $rol, $aviso (o null), $token ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= e($titulo) ?> · <?= e($club) ?></title>
    <link rel="stylesheet" href="<?= e(url('/club.css')) ?>">
</head>
<body>
<header>
    <nav>
        <a href="<?= e(url('/salidas')) ?>">Calendario</a>
<?php if ($rol === 'monitor'): ?>
        <a href="<?= e(url('/salidas/nueva')) ?>">Publicar salida</a>
<?php endif; ?>
    </nav>
<?php if ($yo !== null): ?>
    <form action="<?= e(url('/salir')) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <span>Has entrado como <?= e($yo['nombre']) ?>.</span>
        <button type="submit">Salir</button>
    </form>
<?php else: ?>
    <p><a href="<?= e(url('/entrar')) ?>">Entrar</a></p>
<?php endif; ?>
</header>
<main>
<?php if ($aviso !== null): ?>
<p class="aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<?= $contenido ?>
</main>
<footer>
    <p><?= e($club) ?> · <?= e($temporada) ?></p>
</footer>
</body>
</html>
