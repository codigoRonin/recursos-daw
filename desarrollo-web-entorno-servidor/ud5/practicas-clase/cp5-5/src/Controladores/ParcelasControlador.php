<?php
declare(strict_types=1);

namespace Huerto\Controladores;

use Huerto\Nucleo\Controlador;

class ParcelasControlador extends Controlador
{
    public function __construct(private string $fichero)
    {
    }

    /** GET /parcelas — las parcelas, con su cuota; ?zona=… filtra. */
    public function indice(): string
    {
        $zona  = texto($_GET, 'zona');
        $filas = [];
        $total = 0;
        foreach (require $this->fichero as $p) {
            if ($zona !== '' && $p['zona'] !== $zona) {
                continue;
            }
            $cuota = 0;
            if ($p['estado'] === 'adjudicada') {
                $cuota = $p['superficie'] * 0.5 + ($p['riego'] === 'manta' ? 15 : 0);
            }
            $total  += $cuota;
            $filas[] = '<tr><td>' . e($p['ref']) . '</td><td>' . e($p['zona']) . '</td><td>' . ($cuota > 0 ? number_format($cuota, 2, ',', '.') . ' €' : 'libre') . '</td></tr>';
        }
        return $this->vista('parcelas', ['filas' => $filas, 'total' => number_format($total, 2, ',', '.') . ' €'], 'Parcelas');
    }
}
