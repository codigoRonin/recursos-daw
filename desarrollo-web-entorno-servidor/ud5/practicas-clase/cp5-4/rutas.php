<?php
declare(strict_types=1);
// rutas.php — la tabla de rutas de la web de la asociación
use Huerto\Nucleo\Enrutador;

$parcelas  = require __DIR__ . '/datos/parcelas.php';
$enrutador = new Enrutador();

$enrutador->get('/', function (): string {
    return "Asociación de Huertos del Soto\n";
});

$enrutador->get('/parcelas', function () use ($parcelas): string {
    $zona   = is_string($_GET['zona'] ?? null) ? $_GET['zona'] : '';
    $lineas = '';
    foreach ($parcelas as $p) {
        if ($zona === '' || $p['zona'] === $zona) {
            $lineas .= "{$p['ref']} · {$p['zona']} · {$p['superficie']} m² · {$p['estado']}\n";
        }
    }
    return $lineas;
});

return $enrutador;
