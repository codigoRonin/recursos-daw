# Big Data e Inteligencia Artificial (AOP1089) — recursos de la UD4

Datos **ficticios de aula** y programas de apoyo para la unidad de plataformas de modelos: los lugares son reales; todo lo demás (anuncios, consultas, notas, personas, teléfonos y correos) es inventado. Ninguna persona, institución ni empresa real. Los correos usan el dominio reservado `example.org`.

## Cómo se usan

Estos ficheros se copian a la carpeta `ud4/` de tu repositorio de la unidad. Qué copiar, cómo crear y activar el entorno virtual, qué librerías instalar y cómo arrancar el servidor de pruebas está explicado paso a paso en la **puesta en marcha**, en la portada de los apuntes de la UD4. Para bajar este repositorio sin clonarlo: en su página, el botón **Code** y la opción **Download ZIP**.

## Programas de la unidad

- `servidor_pruebas.py` — el **servidor de pruebas**: imita la API de una plataforma de modelos con respuestas fijas. **No es un modelo.** Se arranca con el fichero de reglas del caso: `python servidor_pruebas.py --reglas reglas_anuncios.json`. Su clave, `clave-de-pruebas-ud4`, es pública a propósito.
- `comprobar_entorno.py` — comprueba el equipo, las librerías, la configuración y si el destino responde. Con `--sonda`, solo el equipo.
- `.env.example` — la configuración de ejemplo. Se copia como `.env`, que **no se sube nunca** a un repositorio.
- `pagina.html` — el formulario que consume el servicio del apartado 7. Viene hecho y no se evalúa.

## Hilo de la unidad — banco de tiempo comarcal

- `anuncios.csv` — 60 anuncios en texto libre de vecinos que ofrecen o piden ayuda por horas. Algunos llevan dentro del texto un nombre, un teléfono o un correo inventados: a efectos de la unidad son datos personales, y la unidad explica qué se hace con ellos antes de enviar el texto a una plataforma.
- `anuncios_etiquetados.csv` — 24 de esos anuncios con su categoría puesta a mano.
- `reglas_anuncios.json` — las reglas del servidor de pruebas para este caso.

## Actividad evaluativa — red comarcal de telecentros

- `consultas.csv` — 60 consultas de usuarios en texto libre. Algunas llevan datos inventados de quien escribe.
- `consultas_etiquetadas.csv` — 24 de ellas con su tipo y su prioridad.
- `reglas_consultas.json` — las reglas del servidor de pruebas para este caso.

Estos mismos ficheros están en el repositorio de la actividad del aula de código. Los ficheros de datos son los de referencia del enunciado: no se modifican; toda transformación se hace en código y se documenta en `DECISIONES.md`.

## Cuaderno de prácticas

- `practicas-clase/` — ficheros de partida de las prácticas de clase de la unidad (no evaluables), sobre la red de observadores de aves del cuaderno. Tiene su propio `README.md`.
