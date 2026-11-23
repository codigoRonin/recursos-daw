<?php
declare(strict_types=1);

namespace Huerto\Vista;

class Formulario implements Control
{
    /** @param Control[] $controles */
    public function __construct(
        private string $ruta,
        private string $metodo,
        private array $controles,
        private string $boton,
        private ?string $token = null,
    ) {
    }

    /**
     * Construye el formulario a partir de una definición de campos: un control por campo, con su valor y su error.
     *
     * @param array<string, array<string, mixed>> $campos  la definición (clave => etiqueta, tipo y límites)
     * @param array<string, string>               $valores lo que ya se envió, para repoblar
     * @param array<string, string>               $errores los mensajes, por campo
     */
    public static function desdeDefinicion(string $ruta, array $campos, array $valores, array $errores, string $boton, string $token): self
    {
        $controles = [];
        foreach ($campos as $clave => $c) {
            $valor = $valores[$clave] ?? '';
            $error = $errores[$clave] ?? null;
            if ($c['tipo'] === 'lista') {
                $controles[] = new Desplegable($clave, $c['etiqueta'], $c['opciones'], $valor, 'Elige…', $error);
            } else {
                $limites = $c['tipo'] === 'text' ? ['minlength' => $c['min'], 'maxlength' => $c['max']] : ['min' => $c['min'], 'max' => $c['max']];
                $controles[] = new Campo($clave, $c['etiqueta'], $c['tipo'], $valor, ['required' => 'required'] + $limites, $error);
            }
        }
        return new self($ruta, 'post', $controles, $boton, $token);
    }

    public function pintar(): string
    {
        $html = '<form action="' . e(url($this->ruta)) . '" method="' . e($this->metodo) . "\">\n";
        if ($this->token !== null && $this->token !== '') {
            $html .= '    <input type="hidden" name="csrf" value="' . e($this->token) . "\">\n";
        }
        foreach ($this->controles as $control) {
            $html .= $control->pintar();
        }
        return $html . '    <button type="submit">' . e($this->boton) . "</button>\n</form>\n";
    }
}
