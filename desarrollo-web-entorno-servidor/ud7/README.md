# Ficheros de la UD7 — DWES (recursos-daw/desarrollo-web-entorno-servidor/ud7/)

La UD7 pone delante de la base de datos del **Club de Montaña Os Ibones** un servicio web: una API que contesta en JSON. El club y sus datos son **ficticios**. La base de datos es la misma `club` de la UD6: no se crea otra.

## `entorno/`: lo que necesitas para el «Entorno de trabajo»

Cópialo a una carpeta `ud7/` en la raíz de tu repositorio. Es el paso 2 del «Entorno de trabajo» de la unidad.

| Fichero | Qué es |
|---|---|
| `package.json` | El carné del proyecto: su nombre, las tres dependencias y las órdenes `npm start` y `npm test` |
| `package-lock.json` | La lista exacta de lo que se instala. Se sube al repositorio y no se toca a mano |
| `.env.ejemplo` | Se copia como `.env` y se rellena con tu contraseña y un token inventado. La copia no se sube |
| `comprobar-entorno.mjs` | Dice si tu equipo está preparado, y qué paso falta |
| `.gitignore` | Le dice a Git lo que no se sube de esta carpeta: `node_modules/` y `.env` |

Dos de esos nombres empiezan por punto. Si el Explorador de archivos no te los enseña, cópialos desde el terminal o desde VS Code.

## Desde dónde se escriben las órdenes

Desde la carpeta `ud7/`, no desde la raíz del repositorio: `npm` busca el `package.json` en la carpeta donde estás.

## La contraseña

En `BD_CLAVE` va la contraseña del usuario `club` de MySQL: la que elegiste en la UD6 y tienes en `ud6/config/config.local.php`. La de `root` no va en ningún fichero.
