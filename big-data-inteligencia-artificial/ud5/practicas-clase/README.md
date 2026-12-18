# Cuaderno de prácticas de la UD5 — ficheros de partida

Ficheros de partida de las prácticas de clase de la UD5 de Big Data e Inteligencia Artificial (no evaluables), sobre la red de observadores de aves del cuaderno. Datos **ficticios de aula**: los lugares son reales; las notas, los partes y las fichas de anillamiento, inventados. Ningún texto ni ninguna imagen lleva datos de persona. Las imágenes están **dibujadas por un programa**: no hay ninguna foto.

- `cp5-2/` a `cp5-8/` — una carpeta por práctica, con lo que su enunciado indica. Cada práctica se ejecuta **desde su carpeta** y trae dentro sus datos. La CP5.1 se hace con lápiz y no tiene carpeta.

| Carpeta | Qué trae |
|---|---|
| `cp5-2/` | `reglas_campo.py` y `diez_partes.txt` |
| `cp5-3/` | `clasificador_red.py` y `notas_exportadas.csv` (120 notas de campo con su asunto) |
| `cp5-4/` | `revisar_respuestas.py`, `ocho_partes.csv` y `respuestas_ejemplo.json` |
| `cp5-5/` | `contar_manchas.py`, `tabla.csv`, `bandadas_contadas.csv` y la carpeta `bandadas/`, con tres esquemas |
| `cp5-6/` | `lector_fichas.py`, `escaneos_etiquetados.csv` y la carpeta `escaneos/`, con cuatro fichas escaneadas |
| `cp5-7/` | `cotejo_fichas.py`, `resultados_fichas.csv` e `informe-proveedor.md` |
| `cp5-8/` | `partes.csv` (los sesenta partes de anillamiento) y `partes_etiquetados.csv`. Sin código: el programa lo escribes tú |

## Cómo se usan

1. **Ten hecha la puesta en marcha de la UD5** (portada de los apuntes): de ella sale el entorno virtual de la unidad, en la carpeta `ud5/.venv` de tu repositorio, con spaCy y su modelo en español, scikit-learn, OpenCV y el lector de texto.
2. **Copia esta carpeta entera** a una carpeta tuya fuera de tu repositorio de la actividad, por ejemplo `cuaderno/ud5/`. Si has descargado el repositorio de recursos como ZIP (botón **Code**, opción **Download ZIP**), descomprímelo y cópiala desde ahí.
3. **En cada terminal:** activa primero el entorno desde la carpeta `ud5/` de tu repositorio y después entra con `cd` en la carpeta de la práctica. Comprobación: el terminal muestra `(.venv)` y `python -c "import spacy, sklearn, cv2, rapidocr_onnxruntime"` no da error.
4. **El enunciado** de cada práctica está en la página del cuaderno de prácticas del módulo, en la sección de la UD5.

Ninguna práctica usa un modelo de lenguaje, ni el servidor de pruebas, ni la plataforma: **no hace falta ninguna clave y no se gasta cuota**. Las respuestas de `cp5-4/` y las filas «ejemplo» de `cp5-7/` están escritas por una persona, con fallos puestos a propósito: no son respuestas de ningún modelo. Casi todos los programas traen un error que cazar: encontrarlo es parte de la práctica.
