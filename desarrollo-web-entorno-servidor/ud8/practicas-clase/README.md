# Cuaderno de prácticas · UD8 — ficheros de partida

Ficheros de partida de las prácticas de la primera parte de la UD8 del módulo 0613 (no evaluables). Los enunciados están en la página «Cuaderno de prácticas» de los apuntes del módulo; aquí solo viven los ficheros con los que se trabaja. Una carpeta por práctica, cada una con su `README.md`, y una carpeta `base/` que usan todas.

Siguen con la Asociación de Huertos del Soto. Todos los datos son inventados, también los ficheros CSV y las cifras del tiempo. No se copian a tu repositorio de la unidad: llévalos a una carpeta local propia (por ejemplo `cuaderno/ud8/`).

## Antes de la primera práctica

1. Copia a `cuaderno/ud8/` las carpetas de las prácticas y **lo que hay dentro de** `base/`: `package.json`, `package-lock.json`, `servicio-de-pruebas.mjs`, `huerto.json` y `fuentes/`. Desde `cuaderno/ud8/`, instala las dependencias: `npm ci`.
2. Copia `base/.env.ejemplo` como `.env`, también en `cuaderno/ud8/`, e invéntate la clave.
3. Arranca el servicio de pruebas, desde `cuaderno/ud8/`, y déjalo en marcha: `node --env-file=.env servicio-de-pruebas.mjs`. Es el mismo de la unidad. Si ya lo tienes en marcha desde `ud8/`, vale ese.

Te queda así:

```
cuaderno/ud8/
├── .env
├── fuentes/pedir.mjs
├── huerto.json
├── node_modules/
├── package.json
├── package-lock.json
├── servicio-de-pruebas.mjs
├── cp8-1/
├── cp8-2/
└── …
```

Las órdenes se escriben **desde la carpeta de cada práctica** y nombran el `.env` de la carpeta de arriba:

    node --env-file=../.env viento.mjs 2026-11-02 2026-11-15

## Qué necesita cada práctica

| Práctica | Servicio de pruebas (3004) | API de los huertos (3002) y MySQL |
|---|---|---|
| CP8.1 | Sí | No |
| CP8.2 | No | No |
| CP8.3 | Sí | Sí |
| CP8.4 | Sí | Sí |

**La API de los huertos** es la de la UD7. Si no tienes la tuya, sirve la de los ficheros de partida de la CP7.5, que ya está completa: móntala como dice el `README.md` del cuaderno de la UD7, con `huerto.sql` recién cargado, y arráncala desde `cuaderno/ud7/cp7-5/` con `node --env-file=../.env servidor.mjs`.

Las soluciones no están aquí: se publican en el Classroom del módulo.
