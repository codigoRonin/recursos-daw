<?php
declare(strict_types=1);

namespace Huerto\Vista;

class Desplegable implements Control
{
    /** @param array<string, string> $opciones valor => texto */
    public function __construct(
        private string $nombre,
        private string $etiqueta,
        private array $opciones,
        private string $elegida = '',
        private ?string $primera = null,
        private ?string $error = null,
    ) {
    }

    public function pintar(): string
    {
        $html = '    <label for="' . e($this->nombre) . '">' . e($this->etiqueta) . "</label>\n";
        $html .= '    <select id="' . e($this->nombre) . '" name="' . e($this->nombre) . "\">\n";
        if ($this->primera !== null) {
            $html .= '        <option value="">' . e($this->primera) . "</option>\n";
        }
        foreach ($this->opciones as $valor => $texto) {
            $marca = (string) $valor === $this->elegida ? ' selected' : '';
            $html .= '        <option value="' . e($valor) . '"' . $marca . '>' . e($texto) . "</option>\n";
        }
        $html .= "    </select>\n";
        if ($this->error !== null) {
            $html .= '    <p class="error">' . e($this->error) . "</p>\n";
        }
        return $html;
    }
}
