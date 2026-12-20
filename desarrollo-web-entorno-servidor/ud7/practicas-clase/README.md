# Cuaderno de prácticas · UD7 — ficheros de partida

Ficheros de partida de las prácticas de clase de la UD7 del módulo 0613 (no evaluables). Los enunciados están en la página «Cuaderno de prácticas» de los apuntes del módulo; aquí solo viven los ficheros con los que se trabaja. Una carpeta por práctica, cada una con su `README.md`, y una carpeta `base/` que usan todas.

Trabajan sobre la Asociación de Huertos del Soto, con la base de datos `huerto` de las prácticas de la UD6. No se copian a tu repositorio de la unidad: llévalas a una carpeta local propia (por ejemplo `cuaderno/ud7/`).

## Antes de la primera práctica

1. Carga `base/huerto.sql` como `root`. Es el mismo fichero de la UD6: deja la base de datos `huerto` como al principio.
2. Copia a `cuaderno/ud7/`, junto a las carpetas de las prácticas, estos tres ficheros de `base/`: `package.json`, `package-lock.json` y `bd.mjs`. Desde `cuaderno/ud7/`, instala las dependencias: `npm ci`.
3. Copia `base/.env.ejemplo` como `.env`, también en `cuaderno/ud7/`, y rellénalo: la contraseña del usuario `huerto`, que es la de tu `cuaderno/ud6/conexion.php`, y un token inventado.

Te queda así:

```
cuaderno/ud7/
├── .env
├── bd.mjs
├── node_modules/
├── package.json
├── package-lock.json
├── cp7-1/
├── cp7-2/
└── …
```

Hay una sola instalación y un solo `.env` para todas las prácticas. Por eso las órdenes se escriben **desde la carpeta de cada práctica** y nombran el `.env` de la carpeta de arriba:

    node --env-file=../.env --watch servidor.mjs

El puerto es el 3002, para que no choque con la API del club de los apuntes, que usa el 3001.

Si el usuario `huerto` no existe en este equipo, créalo como en la UD6: es el paso 2 del `README.md` de sus ficheros de partida.

Las soluciones no están aquí: se corrigen en clase y después se publican en el Classroom del módulo.
