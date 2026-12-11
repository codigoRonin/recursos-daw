<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Qué campos tiene una salida que se publica y qué se le exige a cada uno. Una regla, escrita una vez. */
class ReglasSalida
{
    public const CAMPOS = [
        'nombre'     => ['etiqueta' => 'Nombre',     'tipo' => 'text',   'min' => 3, 'max' => 60],
        'fecha'      => ['etiqueta' => 'Fecha',      'tipo' => 'date',   'min' => '2027-01-10', 'max' => '2027-03-28'],
        'dificultad' => ['etiqueta' => 'Dificultad', 'tipo' => 'lista',  'opciones' => Salida::DIFICULTADES],
        'plazas'     => ['etiqueta' => 'Plazas',     'tipo' => 'number', 'min' => 5, 'max' => 40],
    ];

    /**
     * Comprueba los valores, que llegan todos como texto.
     *
     * @param  array<string, string> $valores
     * @return array<string, string> los errores, con la clave de su campo; [] si todo es correcto
     */
    public static function validar(array $valores): array
    {
        $errores = [];
        foreach (self::CAMPOS as $clave => $c) {
            $valor = $valores[$clave] ?? '';
            if ($c['tipo'] === 'text') {
                $largo = preg_match_all('/./us', $valor);     // caracteres, no bytes: la ñ cuenta uno
                if ($largo < $c['min'] || $largo > $c['max']) {
                    $errores[$clave] = "{$c['etiqueta']}: entre {$c['min']} y {$c['max']} caracteres.";
                }
            } elseif ($c['tipo'] === 'date') {
                $partes = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valor, $p) === 1 ? $p : null;
                if ($partes === null || !checkdate((int) $p[2], (int) $p[3], (int) $p[1])) {
                    $errores[$clave] = "{$c['etiqueta']}: escribe una fecha que exista, como AAAA-MM-DD.";
                } elseif ($valor < $c['min'] || $valor > $c['max']) {
                    $errores[$clave] = "{$c['etiqueta']}: entre el {$c['min']} y el {$c['max']}.";
                }
            } elseif ($c['tipo'] === 'lista') {
                if (!array_key_exists($valor, $c['opciones'])) {
                    $errores[$clave] = "{$c['etiqueta']}: elige un valor de la lista.";
                }
            } elseif ($c['tipo'] === 'number') {
                $numero = filter_var($valor, FILTER_VALIDATE_INT);
                if ($numero === false || $numero < $c['min'] || $numero > $c['max']) {
                    $errores[$clave] = "{$c['etiqueta']}: un número entero entre {$c['min']} y {$c['max']}.";
                }
            }
        }
        return $errores;
    }
}
