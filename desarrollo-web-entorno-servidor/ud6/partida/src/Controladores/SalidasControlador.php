<?php
declare(strict_types=1);

namespace Club\Controladores;

use Club\Modelo\Calendario;
use Club\Modelo\Inscripciones;
use Club\Modelo\ReglasSalida;
use Club\Modelo\RepositorioSalidas;
use Club\Modelo\Salida;
use Club\Modelo\SalidaCompleta;
use Club\Modelo\YaInscrito;
use Club\Nucleo\Config;
use Club\Nucleo\Controlador;
use Club\Nucleo\NoEncontrado;
use Club\Nucleo\Sesion;
use Club\Vista\Campo;
use Club\Vista\Desplegable;
use Club\Vista\Formulario;
use Club\Vista\Paginador;

class SalidasControlador extends Controlador
{
    public function __construct(
        Sesion $sesion,
        Config $config,
        private Calendario $calendario,
        private RepositorioSalidas $salidas,
        private Inscripciones $inscripciones,
    ) {
        parent::__construct($sesion, $config);
    }

    /** GET /salidas — el calendario, con su búsqueda, su filtro, su orden y sus páginas. */
    public function indice(): string
    {
        $filtros = ['q' => texto($_GET, 'q'), 'dificultad' => texto($_GET, 'dificultad'), 'orden' => texto($_GET, 'orden')];
        if (!array_key_exists($filtros['dificultad'], Salida::DIFICULTADES)) {
            $filtros['dificultad'] = '';
        }
        if (!array_key_exists($filtros['orden'], Calendario::ORDENES)) {
            $filtros['orden'] = 'fecha';
        }
        $todas     = $this->calendario->buscar($filtros['q'], $filtros['dificultad'], $filtros['orden']);
        $porPagina = $this->config->get('por_pagina');
        $paginas   = max(1, (int) ceil(count($todas) / $porPagina));
        $pagina    = min($paginas, max(1, (int) filter_var(texto($_GET, 'pagina'), FILTER_VALIDATE_INT)));

        return $this->vista('calendario', [
            'salidas'  => array_slice($todas, ($pagina - 1) * $porPagina, $porPagina),
            'total'    => count($todas),
            'buscador' => new Formulario('/salidas', 'get', [
                new Campo('q', 'Buscar', 'search', $filtros['q']),
                new Desplegable('dificultad', 'Dificultad', Salida::DIFICULTADES, $filtros['dificultad'], 'Todas'),
                new Desplegable('orden', 'Orden', Calendario::ORDENES, $filtros['orden']),
            ], 'Filtrar'),
            'paginador' => new Paginador('/salidas', $filtros, $pagina, $paginas),
        ], 'Calendario');
    }

    /** GET /salidas/{id} — la ficha de una salida, con lo que quien mira puede hacer con ella. */
    public function ver(string $id): string
    {
        $salida = $this->buscar($id);
        $yo     = $this->sesion->usuario();
        $opcion = $this->inscripciones->opcionPara($salida, $this->sesion->rol(), $yo['usuario'] ?? null);
        $formulario = isset($opcion['accion'])
            ? new Formulario("/salidas/{$salida->id}/{$opcion['accion']}", 'post', [], $opcion['texto'], $this->sesion->token())
            : null;
        return $this->vista('ficha', ['salida' => $salida, 'formulario' => $formulario, 'nota' => $opcion['aviso'] ?? null], $salida->nombre);
    }

    /** GET /salidas/nueva — solo monitores. */
    public function nueva(array $valores = [], array $errores = []): string
    {
        $formulario = Formulario::desdeDefinicion('/salidas', ReglasSalida::CAMPOS, $valores, $errores, 'Publicar', $this->sesion->token());
        return $this->vista('publicar', ['formulario' => $formulario], 'Publicar salida');
    }

    /** POST /salidas — solo monitores. */
    public function publicar(): string
    {
        $this->exigirToken();
        $valores = [];
        foreach (array_keys(ReglasSalida::CAMPOS) as $clave) {
            $valores[$clave] = texto($_POST, $clave);
        }
        $errores = ReglasSalida::validar($valores);
        if ($errores !== []) {
            return $this->nueva($valores, $errores);
        }
        // Guardar la salida llega con la base de datos (UD6); por ahora, como en la UD4, solo el mensaje
        $this->sesion->avisar("Salida «{$valores['nombre']}» publicada.");
        return $this->redirigir('/salidas');
    }

    /** POST /salidas/{id}/inscripcion — solo socios (lo dice la tabla de rutas). */
    public function inscribir(string $id): string
    {
        $this->exigirToken();
        $salida = $this->buscar($id);
        try {
            $this->inscripciones->inscribir($salida->id, $this->sesion->usuario()['usuario']);
            $this->sesion->avisar("Inscripción registrada en {$salida->nombre}.");
        } catch (SalidaCompleta | YaInscrito $e) {
            $this->sesion->avisar($e->getMessage());
        }
        return $this->redirigir('/salidas/' . $salida->id);
    }

    /** La salida que corresponde al {id} de la ruta. Si no existe, o no es un número, es un 404. */
    private function buscar(string $id): Salida
    {
        $numero = filter_var($id, FILTER_VALIDATE_INT);
        $salida = $numero === false ? null : $this->salidas->porId($numero);
        if ($salida === null) {
            throw new NoEncontrado('Esa salida no está en el calendario.');
        }
        return $salida;
    }
}
