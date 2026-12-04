# Ficheros de partida — DWES UD5 (recursos-daw/desarrollo-web-entorno-servidor/ud5/)

La UD5 reorganiza la web del **Club de Montaña Os Ibones** que terminaste en la UD4. Casi todo lo escribes tú en la unidad, y está impreso entero en los apuntes. La carpeta `partida/` trae solo los seis ficheros que no se imprimen o que ya conoces. El club y sus datos son **ficticios**.

**Cuaderno de prácticas.** La carpeta `practicas-clase/` contiene los ficheros de partida de las prácticas de clase de la UD5 (no evaluables), una carpeta por práctica (`cp5-1`, `cp5-2`…) con su `README.md`. Trabajan sobre otro caso, la Asociación de Huertos del Soto, y no se copian a tu carpeta `ud5/`.

## Qué copiar a tu carpeta `ud5/`

Copia el contenido de `partida/` a `ud5/`, respetando las carpetas:

| Fichero | Qué es |
|---|---|
| `datos/salidas.php` | Las doce salidas del calendario de otoño (el mismo fichero de la UD2 y la UD4) |
| `datos/usuarios.php` | Los ocho usuarios del club (el mismo fichero de la UD3, sin cambios): cinco socios, dos monitores y la junta. Guarda el hash de cada contraseña, no la contraseña. Se usa desde el apartado 10 |
| `funciones/plantillas.php` | Las funciones de la UD4 para pintar: `e()`, `render()` y `capturar()`, más `texto()` y `url()`. Las vistas se buscan ahora en `vistas/` |
| `vistas/parciales/desplegable.php` | El desplegable de la UD4, sin cambios |
| `vistas/error.php` | La página que enseña la aplicación cuando algo no existe |
| `publico/club.css` | Una hoja de estilos mínima |

Los ficheros de `datos/`, `funciones/` y `vistas/` quedan fuera de la carpeta que se sirve, que es `ud5/publico/`.

## Contraseñas de aula

Son las mismas de la UD3 (carpeta `ud3/` de este repositorio). Las contraseñas **no** están en los ficheros: solo su hash.

| Colectivo | Usuarios | Contraseña |
|---|---|---|
| Socios del club | `lucia.ramos`, `jorge.aisa`, `marta.gil`, `pablo.lobera`, `nuria.sanz` | `ibones2026` |
| Monitores del club | `carlos.mur`, `elena.pueyo` | `monitor2026` |
| Administración del club | `junta` | `junta2026` |

La aplicación de la UD5 no tiene nada reservado al perfil `administracion`: `junta` puede entrar, pero no publicar ni inscribirse.
