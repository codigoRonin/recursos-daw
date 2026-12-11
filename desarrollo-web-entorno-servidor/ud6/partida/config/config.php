<?php
// config/config.php — los parámetros de la aplicación: lo que puede cambiar sin tocar el código
return [
    'nombre_club'      => 'Club de Montaña Os Ibones',
    'temporada'        => 'Temporada de otoño',
    'por_pagina'       => 5,                                  // salidas por página en el calendario
    'inactividad_max'  => 15 * 60,                            // segundos sin peticiones que cierran la sesión
    'zona_horaria'     => 'Europe/Madrid',
    'depuracion'       => false,                              // true: los errores se enseñan con su traza. Nunca en producción
    'fichero_salidas'  => __DIR__ . '/../datos/salidas.php',
    'fichero_usuarios' => __DIR__ . '/../datos/usuarios.php',
];
