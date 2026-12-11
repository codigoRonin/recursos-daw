# Ficheros de la UD6 — DWES (recursos-daw/desarrollo-web-entorno-servidor/ud6/)

La UD6 lleva a una base de datos la web del **Club de Montaña Os Ibones** que terminaste en la UD5. El club y sus datos son **ficticios**.

## `entorno/`: lo que necesitas para el «Entorno de trabajo»

Cópialo a una carpeta `ud6/` en la raíz de tu repositorio, respetando las carpetas. Es el paso 4 del «Entorno de trabajo» de la unidad.

| Fichero | Qué es |
|---|---|
| `comprobar-entorno.php` | Dice si tu equipo está preparado, y qué paso falta |
| `config/config.local.ejemplo.php` | Se copia como `config.local.php` y se rellena con tu contraseña. La copia no se sube |
| `datos/crear-bd.sql` | La base de datos `club`: tres tablas, las doce salidas y las ocho cuentas de siempre. Se puede cargar las veces que haga falta |
| `datos/crear-usuario.ejemplo.sql` | Se copia como `crear-usuario.sql` y se rellena con tu contraseña. La copia no se sube |

## `partida/`: la aplicación de la UD5, terminada

Aparece aquí cuando se cierra la entrega de la actividad de la UD5. Solo la necesitas si tu `ud5/` no está completa: el apartado 3 de la unidad dice cómo usarla.

## Contraseñas de aula

Son las de la UD5. Las contraseñas **no** están en la base de datos: solo su hash.

| Colectivo | Usuarios | Contraseña |
|---|---|---|
| Socios del club | `lucia.ramos`, `jorge.aisa`, `marta.gil`, `pablo.lobera`, `nuria.sanz` | `ibones2026` |
| Monitores del club | `carlos.mur`, `elena.pueyo` | `monitor2026` |
| Administración del club | `junta` | `junta2026` |

La contraseña del usuario `club` de MySQL la eliges tú, y no se sube a ningún repositorio.
