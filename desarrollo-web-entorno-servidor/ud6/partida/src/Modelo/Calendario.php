<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Las preguntas que se le hacen al calendario: buscar, filtrar y ordenar. No sabe nada de HTML ni de la petición. */
class Calendario
{
    public const ORDENES = ['fecha' => 'Por fecha', 'libres' => 'Más plazas libres primero'];

    public function __construct(private RepositorioSalidas $salidas)
    {
    }

    /**
     * Las salidas cuyo nombre contiene $texto y que son de esa dificultad, ordenadas.
     * Un valor vacío no filtra. Un orden que no está en ORDENES vale 'fecha'.
     *
     * @return Salida[]
     */
    public function buscar(string $texto = '', string $dificultad = '', string $orden = 'fecha'): array
    {
        $patron    = '/' . preg_quote($texto, '/') . '/iu';   // sin distinguir mayúsculas, también en ñ y vocales con tilde
        $resultado = [];
        foreach ($this->salidas->todas() as $salida) {
            $pasaTexto      = $texto === '' || preg_match($patron, $salida->nombre) === 1;
            $pasaDificultad = $dificultad === '' || $salida->dificultad === $dificultad;
            if ($pasaTexto && $pasaDificultad) {
                $resultado[] = $salida;
            }
        }
        if ($orden === 'libres') {
            usort($resultado, fn(Salida $a, Salida $b): int => $b->libres() <=> $a->libres());
        } else {
            usort($resultado, fn(Salida $a, Salida $b): int => $a->fecha <=> $b->fecha);
        }
        return $resultado;
    }
}
