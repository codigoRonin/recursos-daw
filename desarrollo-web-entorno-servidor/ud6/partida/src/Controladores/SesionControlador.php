<?php
declare(strict_types=1);

namespace Club\Controladores;

use Club\Modelo\Usuarios;
use Club\Nucleo\Config;
use Club\Nucleo\Controlador;
use Club\Nucleo\Sesion;
use Club\Vista\Campo;
use Club\Vista\Formulario;

class SesionControlador extends Controlador
{
    public function __construct(Sesion $sesion, Config $config, private Usuarios $usuarios)
    {
        parent::__construct($sesion, $config);
    }

    /** GET /entrar */
    public function formulario(string $usuario = '', ?string $error = null): string
    {
        $formulario = new Formulario('/entrar', 'post', [
            new Campo('usuario', 'Usuario', 'text', $usuario, ['required' => 'required'], $error),
            new Campo('clave', 'Contraseña', 'password', '', ['required' => 'required']),
        ], 'Entrar', $this->sesion->token());
        return $this->vista('entrar', ['formulario' => $formulario], 'Entrar');
    }

    /** POST /entrar */
    public function entrar(): string
    {
        $this->exigirToken();
        $nombre  = texto($_POST, 'usuario');
        $usuario = $this->usuarios->autenticar($nombre, texto($_POST, 'clave'));
        if ($usuario === null) {
            return $this->formulario($nombre, 'Usuario o contraseña incorrectos.');
        }
        $this->sesion->entrar($usuario);
        $this->sesion->avisar("Hola, {$usuario['nombre']}.");
        return $this->redirigir('/salidas');
    }

    /** POST /salir */
    public function salir(): string
    {
        $this->exigirToken();
        $this->sesion->salir();
        return $this->redirigir('/salidas');
    }
}
