# Cuaderno de prácticas de la UD4 — ficheros de partida

Ficheros de partida de las prácticas de clase de la UD4 de Big Data e Inteligencia Artificial (no evaluables), sobre la red de observadores de aves del cuaderno. Datos **ficticios de aula**: los lugares son reales; las notas, inventadas. Ninguna nota lleva datos de persona.

- `datos/` — `notas_campo.csv` (40 notas de campo), `notas_etiquetadas.csv` (20 de ellas con su asunto) y `reglas_notas.json` (las reglas del servidor de pruebas para este caso).
- `cp4-1/` a `cp4-8/` — una carpeta por práctica, con lo que su enunciado indica. Cada práctica se ejecuta **desde su carpeta**.

## Cómo se usan

1. **Ten hecha la puesta en marcha de la UD4** (portada de los apuntes): de ella sale el entorno virtual de la unidad, en la carpeta `ud4/.venv` de tu repositorio, con `requests`, `flask` y `python-dotenv`.
2. **Copia esta carpeta entera** a una carpeta tuya fuera de tu repositorio de la actividad, por ejemplo `cuaderno/ud4/`. Si has descargado el repositorio de recursos como ZIP (botón **Code**, opción **Download ZIP**), descomprímelo y cópiala desde ahí.
3. **En cada terminal:** activa primero el entorno desde la carpeta `ud4/` de tu repositorio y después entra con `cd` en la carpeta de la práctica. Comprobación: el terminal muestra `(.venv)` y `python -c "import requests, flask, dotenv"` no da error.
4. **El servidor de pruebas**, en las prácticas que lo piden, se arranca en un terminal aparte y se deja abierto: `python servidor_pruebas.py --reglas reglas_notas.json`, desde una carpeta que lo traiga con sus reglas (`cp4-5/`, `cp4-7/` y `cp4-8/`). Contesta con una línea que empieza por «Servidor de pruebas en…» y se queda ocupado. Se para con Ctrl+C. Solo puede haber uno arrancado a la vez.
5. **El enunciado** de cada práctica está en la página del cuaderno de prácticas del módulo, en la sección de la UD4.

Todas usan el servidor de pruebas de la unidad como único destino. **Ninguna necesita tu clave de la plataforma: no la escribas en estas carpetas.** Las llaves que aparecen en los ficheros son de práctica y no abren nada.
