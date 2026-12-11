<?php
declare(strict_types=1);

namespace Club\Modelo;

/** Las reglas de apuntarse a una salida, en un solo sitio. */
class Inscripciones
{
    public function __construct(private RepositorioSalidas $salidas, private RegistroInscripciones $registro)
    {
    }

    public function estaApuntado(int $id, string $socio): bool
    {
        return in_array($socio, $this->registro->apuntados($id), true);
    }

    /**
     * Apunta a $socio a la salida $id y devuelve la salida, ya con una plaza menos.
     *
     * @throws SalidaNoEncontrada si la salida no existe
     * @throws YaInscrito         si esa persona ya estaba apuntada
     * @throws SalidaCompleta     si no quedan plazas
     */
    public function inscribir(int $id, string $socio): Salida
    {
        $salida = $this->salidas->porId($id);
        if ($salida === null) {
            throw new SalidaNoEncontrada("No hay ninguna salida con el número $id.");
        }
        if ($this->estaApuntado($id, $socio)) {
            throw new YaInscrito("$socio ya está en «{$salida->nombre}».");
        }
        $salida->inscribir();                                 // si está completa, la excepción sale de aquí
        $this->registro->apuntar($id, $socio);
        return $salida;
    }

    /**
     * Lo que esa persona puede hacer ahora con esa salida. De aquí sale el formulario de la ficha.
     *
     * @return array{accion: string, texto: string}|array{aviso: string}
     */
    public function opcionPara(Salida $salida, string $rol, ?string $socio): array
    {
        if ($rol === 'visitante') {
            return ['aviso' => 'Entra para inscribirte.'];
        }
        if ($rol !== 'socio') {
            return ['aviso' => "{$salida->inscritos()} de {$salida->plazas()} inscritos."];
        }
        if ($this->estaApuntado($salida->id, (string) $socio)) {
            return ['aviso' => 'Ya estás en esta salida.'];
        }
        if ($salida->estaCompleta()) {
            return ['aviso' => 'No admite más inscripciones.'];
        }
        return ['accion' => 'inscripcion', 'texto' => 'Inscribirme'];
    }
}
