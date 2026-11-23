<?php
declare(strict_types=1);

namespace Huerto\Vista;

class Campo implements Control
{
    /** @param array<string, string|int> $atributos atributos HTML de más: min, max, minlength… */
    public function __construct(
        private string $nombre,
        private string $etiqueta,
        private string $tipo = 'text',
        private string $valor = '',
        private array $atributos = [],
        private ?string $error = null,
    ) {
    }

    public function pintar(): string
    {
        $extra = '';
        foreach ($this->atributos as $atributo => $valor) {
            $extra .= ' ' . e($atributo) . '="' . e($valor) . '"';
        }
        $html  = '    <label for="' . e($this->nombre) . '">' . e($this->etiqueta) . "</label>\n";
        $html .= '    <input type="' . e($this->tipo) . '" id="' . e($this->nombre) . '" name="' . e($this->nombre) . '" value="' . e($this->valor) . '"' . $extra . ">\n";
        if ($this->error !== null) {
            $html .= '    <p class="error">' . e($this->error) . "</p>\n";
        }
        return $html;
    }
}
