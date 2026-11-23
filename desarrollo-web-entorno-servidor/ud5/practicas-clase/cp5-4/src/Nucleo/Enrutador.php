<?php
declare(strict_types=1);

namespace Huerto\Nucleo;

/** La tabla de rutas de la web de la asociación: qué método y qué dirección llevan a qué código. */
class Enrutador
{
    /** @var array<int, array{metodo: string, patron: string, destino: mixed}> */
    private array $rutas = [];

    public function get(string $patron, mixed $destino): void
    {
        $this->rutas[] = ['metodo' => 'GET', 'patron' => $patron, 'destino' => $destino];
    }

    public function post(string $patron, mixed $destino): void
    {
        $this->rutas[] = ['metodo' => 'POST', 'patron' => $patron, 'destino' => $destino];
    }

    /**
     * Busca la ruta que corresponde a una petición.
     *
     * @return array{estado: int, destino?: mixed, parametros?: string[], permitidos?: string[]}
     *         200 con su destino y sus parámetros; 405 con los métodos que sí valen; 404 si nada coincide.
     */
    public function resolver(string $metodo, string $ruta): array
    {
        $permitidos = [];
        foreach ($this->rutas as $r) {
            // /salidas/{id} se convierte en la expresión #^/salidas/([^/]+)$#
            $expresion = '#^' . preg_replace('#\{[a-z]+\}#', '([^/]+)', $r['patron']) . '$#';
            if (preg_match($expresion, $ruta, $trozos) !== 1) {
                continue;
            }
            if ($r['metodo'] === $metodo) {
                return ['estado' => 200, 'destino' => $r['destino'], 'parametros' => array_slice($trozos, 1)];
            }
            $permitidos[] = $r['metodo'];                     // la dirección existe, pero con otro método
        }
        return $permitidos === [] ? ['estado' => 404] : ['estado' => 405, 'permitidos' => $permitidos];
    }

    /** @return string[] la tabla, una línea por ruta: sirve para documentar y para depurar */
    public function tabla(): array
    {
        $lineas = [];
        foreach ($this->rutas as $r) {
            $destino  = is_array($r['destino']) ? $r['destino'][0] . '::' . $r['destino'][1] : 'función';
            $lineas[] = sprintf('%-5s %-22s %s', $r['metodo'], $r['patron'], $destino);
        }
        return $lineas;
    }
}
