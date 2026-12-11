<?php
declare(strict_types=1);

namespace Club\Vista;

class Paginador implements Control
{
    /** @param array<string, string> $filtros lo que cada enlace tiene que conservar */
    public function __construct(private string $ruta, private array $filtros, private int $pagina, private int $paginas)
    {
    }

    public function pintar(): string
    {
        if ($this->paginas <= 1) {
            return '';
        }
        $filtros = array_filter($this->filtros, fn(string $valor): bool => $valor !== '');   // un filtro vacío no viaja en el enlace
        $html    = "<nav class=\"paginas\">\n";
        if ($this->pagina > 1) {
            $html .= '    <a href="' . e(url($this->ruta, $filtros + ['pagina' => $this->pagina - 1])) . "\">Anterior</a>\n";
        }
        $html .= '    <span>Página ' . e($this->pagina) . ' de ' . e($this->paginas) . "</span>\n";
        if ($this->pagina < $this->paginas) {
            $html .= '    <a href="' . e(url($this->ruta, $filtros + ['pagina' => $this->pagina + 1])) . "\">Siguiente</a>\n";
        }
        return $html . "</nav>\n";
    }
}
