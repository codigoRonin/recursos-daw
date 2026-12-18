"""Comprobador de entorno de la UD5.

Uso:
    python comprobar_entorno.py            todo: equipo, bibliotecas, ficheros y destino
    python comprobar_entorno.py --sonda    solo equipo y bibliotecas (no hace falta el servidor de pruebas)

Cada línea dice BIEN o FALLA. Si falla, la línea siguiente dice qué hacer.
Solo usa la biblioteca estándar para comprobar: lo demás lo importa dentro de cada prueba.
"""
import importlib
import os
import sys
import urllib.error
import urllib.request
from pathlib import Path

bien = fallos = 0


def linea(nombre, correcto, detalle="", remedio=""):
    global bien, fallos
    bien += correcto
    fallos += not correcto
    print(f"{'BIEN ' if correcto else 'FALLA'} · {nombre}" + (f": {detalle}" if detalle else ""))
    if not correcto and remedio:
        print(f"        Qué hacer: {remedio}")


def biblioteca(nombre_visible, modulo, remedio):
    try:
        importlib.import_module(modulo)
        linea(nombre_visible, True, "se importa")
        return True
    except Exception as error:                      # cualquier fallo al importar cuenta
        linea(nombre_visible, False, type(error).__name__, remedio)
        return False


linea("Python", sys.version_info >= (3, 10), "versión 3.10 o posterior" if sys.version_info >= (3, 10) else "demasiado antiguo",
      "instala la versión actual de Python, como en la UD1")
linea("Entorno virtual", sys.prefix != sys.base_prefix, "activo" if sys.prefix != sys.base_prefix else "NO activo",
      "actívalo (paso 3 de la puesta en marcha) y vuelve a ejecutar")
biblioteca("spaCy", "spacy", "pip install spacy")
try:
    import spacy
    spacy.load("es_core_news_sm")
    linea("Modelo en español de spaCy", True, "se carga")
except Exception as error:
    linea("Modelo en español de spaCy", False, type(error).__name__, "python -m spacy download es_core_news_sm")
biblioteca("scikit-learn", "sklearn", "pip install scikit-learn")
if biblioteca("OpenCV", "cv2", "pip install rapidocr-onnxruntime (trae OpenCV); si ya estaba, mira el plan B de la puesta en marcha"):
    import importlib.metadata as metadatos
    paquetes = [d.metadata["Name"] for d in metadatos.distributions() if d.metadata["Name"] and d.metadata["Name"].lower().startswith("opencv")]
    linea("Un solo paquete de OpenCV", len(paquetes) == 1, ", ".join(sorted(paquetes)),
          "pip uninstall -y " + " ".join(sorted(paquetes)) + "  y después  pip install opencv-python")
biblioteca("Lector de texto", "rapidocr_onnxruntime", "pip install rapidocr-onnxruntime")
biblioteca("requests", "requests", "pip install requests")
biblioteca("python-dotenv", "dotenv", "pip install python-dotenv")

if "--sonda" not in sys.argv:
    for fichero in ["notas.csv", "notas_etiquetadas.csv", "etiquetas_etiquetadas.csv", "respuestas_grabadas.json"]:
        linea(fichero, Path(fichero).exists(), "está" if Path(fichero).exists() else "no está",
              "cópialo del repositorio de recursos (paso 2) y ejecuta desde la carpeta ud5")
    imagenes = len(list(Path("etiquetas").glob("ETI-*.png")))
    linea("Carpeta etiquetas", imagenes == 12, f"{imagenes} imágenes", "copia la carpeta etiquetas entera (paso 2)")
    linea("modelo.py", Path("modelo.py").exists(), "está" if Path("modelo.py").exists() else "no está",
          "copia tu modelo.py de la carpeta ud4 (paso 5)")
    linea("salidas/", Path("salidas").is_dir(), "está" if Path("salidas").is_dir() else "no está", "créala: mkdir salidas")
    if Path(".env").exists():
        from dotenv import load_dotenv
        load_dotenv()
    faltan = [v for v in ("URL_BASE", "CLAVE_API", "MODELO") if not os.getenv(v)]
    linea(".env", not faltan, "con sus tres variables" if not faltan else "faltan " + ", ".join(faltan),
          "copia .env.example como .env (paso 6)")
    if not faltan:
        try:
            peticion = urllib.request.Request(os.getenv("URL_BASE") + "/models",
                                              headers={"Authorization": "Bearer " + os.getenv("CLAVE_API"),
                                                       "User-Agent": "comprobador-ud5"})
            with urllib.request.urlopen(peticion, timeout=10) as respuesta:
                linea("Destino", respuesta.status == 200, "responde y acepta la clave")
        except urllib.error.HTTPError as error:
            linea("Destino", False, f"responde {error.code}", "401 es la clave; 404, la dirección. Revisa .env")
        except Exception as error:
            linea("Destino", False, "no responde", "si es el servidor de pruebas, arráncalo en el otro terminal: python servidor_pruebas.py")

print(f"Resultado: {bien} comprobaciones bien y {fallos} con fallo.")
sys.exit(1 if fallos else 0)
