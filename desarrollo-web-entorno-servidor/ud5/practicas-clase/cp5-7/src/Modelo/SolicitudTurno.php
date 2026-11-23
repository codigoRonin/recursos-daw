<?php
declare(strict_types=1);

namespace Huerto\Modelo;

/** Qué se pide al solicitar un turno de riego y qué se le exige a cada dato. */
class SolicitudTurno
{
    public const CAMPOS = [
        'ref'     => ['etiqueta' => 'Parcela', 'tipo' => 'lista',  'opciones' => ['H01' => 'H01 · Ribera', 'H03' => 'H03 · Eras', 'H04' => 'H04 · Eras', 'H06' => 'H06 · Soto', 'H08' => 'H08 · Ribera']],
        'minutos' => ['etiqueta' => 'Minutos', 'tipo' => 'number', 'min' => 10, 'max' => 90],
    ];

    /**
     * @param  array<string, string> $valores
     * @return array<string, string> errores por campo; [] si todo es correcto
     */
    public static function validar(array $valores): array
    {
        $errores = [];
        foreach (self::CAMPOS as $clave => $c) {
            $valor = $valores[$clave] ?? '';
            if ($c['tipo'] === 'number') {
                $numero = filter_var($valor, FILTER_VALIDATE_INT);
                if ($numero === false || $numero < $c['min'] || $numero > $c['max']) {
                    $errores[$clave] = "Un número entero entre {$c['min']} y {$c['max']}.";
                }
            }
        }
        return $errores;
    }
}
