# Big Data e Inteligencia Artificial (AOP1089) — recursos de la UD5

Datos **ficticios de aula** y programas de apoyo para la unidad de procesamiento de lenguaje natural y visión artificial: los lugares son reales; todo lo demás (la agrupación, las notas, las personas, los teléfonos y las etiquetas) es inventado. Ninguna persona, institución ni empresa real. Las imágenes están **dibujadas por un programa**: no hay ninguna foto.

## Cómo se usan

Estos ficheros se copian a la carpeta `ud5/` de tu repositorio de la unidad. Qué copiar, cómo crear y activar el entorno virtual, qué bibliotecas instalar y cómo arrancar el servidor de pruebas está explicado paso a paso en la **puesta en marcha**, en la portada de los apuntes de la UD5. Para bajar este repositorio sin clonarlo: en su página, el botón **Code** y la opción **Download ZIP**.

Los programas de los apuntes **no están aquí**: cada uno viene entero en los apuntes y lo escribes tú en tu carpeta. Tampoco está `modelo.py`: es el tuyo, el del apartado 6.2 de la UD4.

## Programas de la unidad

- `servidor_pruebas.py` — el **servidor de pruebas** de esta unidad: imita la API de una plataforma de modelos y contesta con las **respuestas grabadas** de `respuestas_grabadas.json`. **No es un modelo.** Se arranca con `python servidor_pruebas.py` y se para con Ctrl+C. Su clave, `clave-de-pruebas-ud5`, es pública a propósito.
- `respuestas_grabadas.json` — las respuestas que reproduce el servidor de pruebas, para 24 notas y 3 etiquetas. Las escribió una persona, con aciertos y con fallos puestos a propósito: no son respuestas de ningún modelo.
- `comprobar_entorno.py` — comprueba el equipo, las bibliotecas, los ficheros, la configuración y si el destino responde. Con `--sonda`, solo el equipo y las bibliotecas.
- `.env.example` — la configuración de ejemplo. Se copia como `.env`, que **no se sube nunca** a un repositorio. Empieza por punto: en un listado normal no se ve.

## Hilo de la unidad — agrupación apícola de las Cinco Villas

- `notas.csv` — 120 notas en texto libre del cuaderno común de los colmenares. Algunas llevan dentro del texto un nombre y un teléfono inventados: a efectos de la unidad son datos personales, y no se envían a una plataforma.
- `notas_etiquetadas.csv` — lo que una persona leyó en cada nota: el tipo de aviso, la colmena, la fecha y los kilos de miel. La casilla va vacía cuando el dato no está en la nota.
- `etiquetas/` — doce imágenes de etiquetas de lote, de `ETI-01.png` a `ETI-12.png`.
- `etiquetas_etiquetadas.csv` — lo que pone en cada etiqueta: lote, fecha de envasado, peso, tipo de miel y color del punto.

Los ficheros de datos son los de referencia de los apuntes: no se modifican; toda transformación se hace en código. Los datos de la actividad evaluativa no están aquí: van en tu repositorio de la actividad, en el aula de código.

## Cuaderno de prácticas

- `practicas-clase/` — ficheros de partida de las prácticas de clase de la unidad (no evaluables), sobre la red de observadores de aves del cuaderno. Tiene su propio `README.md`.
