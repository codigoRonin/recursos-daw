# Ficheros de la UD8 (primera parte) — DWES (recursos-daw/desarrollo-web-entorno-servidor/ud8/)

La UD8 junta en una sola respuesta los datos del **Club de Montaña Os Ibones** y los que publican otros: el tiempo que hizo y los municipios de los que parten las salidas. El club es **ficticio**.

## `entorno/`: lo que necesitas para el «Entorno de trabajo»

Cópialo a una carpeta `ud8/` en la raíz de tu repositorio.

| Fichero | Qué es |
|---|---|
| `package.json` | El carné del proyecto: su nombre, las tres dependencias y las órdenes cortas |
| `package-lock.json` | La lista exacta de lo que se instala. Se sube al repositorio y no se toca a mano |
| `.env.ejemplo` | Se copia como `.env` y se rellena con una clave inventada. La copia no se sube |
| `.gitignore` | Le dice a Git lo que no se sube: `node_modules/` y `.env` |
| `.gitattributes` | Le dice a Git que no cambie los finales de línea del fichero de municipios |
| `comprobar-entorno.mjs` | Dice si tu equipo está preparado, y qué falta |
| `servicio-de-pruebas.mjs` | Un doble del servicio del tiempo, en tu equipo. **Sus cifras son inventadas** |
| `fuentes/` | Tres módulos escritos, para leer y usar: `pedir.mjs`, `club.mjs` y `lugares.mjs` |
| `ejemplos/` | Los guiones que se ejecutan en los apuntes |
| `publico/` | La página que enseña la memoria |
| `datos/municipios.csv` | Un extracto de un fichero de datos abiertos, con los valores tal como vienen |
| `datos/ficha-municipios.json` | De dónde sale ese fichero, su licencia y qué se ha quitado |
| `datos/salidas-municipios.json` | De qué municipio parte cada salida del club, por su código |

Tres de esos nombres empiezan por punto. Si el Explorador de archivos no te los enseña, cópialos desde el terminal o desde VS Code.

Los ficheros `fuentes/tiempo.mjs`, `construir-lugares.mjs` y `servidor.mjs` no están: los escribes tú.

El fichero de municipios es una obra derivada de NGMEP 2026 CC-BY 4.0 ign.es. Solo trae los de Aragón y ocho de sus columnas.

## `partida/api-club/`: la API del club, terminada

Es la API de la UD7. Si la tuya está en marcha y contesta bien, usa la tuya. Si no, copia esta carpeta fuera de `ud8/`, instálala con `npm install`, crea su `.env` como en la UD7 y arráncala con `npm start`. Escucha en el mismo puerto, el 3001: no pueden estar las dos a la vez.

Necesita MySQL en marcha y la base de datos `club` de la UD6.

## `practicas-clase/`: los ficheros de partida del cuaderno

Son los de las prácticas CP8.1 a CP8.4. Lleva su propio `README.md`. No se copian a tu repositorio de la unidad.

## Tres terminales

| Terminal | Carpeta | Orden | Puerto |
|---|---|---|---|
| 1 | `ud7/`, o donde tengas la API de partida | `npm start` | 3001 |
| 2 | `ud8/` | `npm run tiempo` | 3004 |
| 3 | `ud8/` | `npm start` | 3003 |
