# crear_repositorio.py — CP4.3 · crea la carpeta «censo-red» con un historial de cinco commits. Viene dado.
import os
import subprocess
import sys

CARPETA = "censo-red"
if os.path.exists(CARPETA):
    sys.exit(f"La carpeta {CARPETA} ya existe: bórrala y vuelve a ejecutar.")
os.mkdir(CARPETA)
ENTORNO = {**os.environ, "GIT_AUTHOR_NAME": "socio", "GIT_AUTHOR_EMAIL": "socio@example.org",
           "GIT_COMMITTER_NAME": "socio", "GIT_COMMITTER_EMAIL": "socio@example.org",
           "GIT_AUTHOR_DATE": "2025-10-04T10:00:00", "GIT_COMMITTER_DATE": "2025-10-04T10:00:00"}


def git(*argumentos):
    subprocess.run(["git", *argumentos], cwd=CARPETA, env=ENTORNO, check=True, stdout=subprocess.DEVNULL)


def escribir(nombre, contenido):
    with open(os.path.join(CARPETA, nombre), "w", encoding="utf-8", newline="\n") as fichero:
        fichero.write(contenido)


git("init", "-q", "-b", "main", ".")
escribir("resumen_censo.py", 'print("Resumen del censo de otoño")\n')
git("add", "-A"); git("commit", "-q", "-m", "Primer resumen del censo")
escribir("resumen_censo.py", 'LLAVE = "clave-de-aula-red-de-observadores-2025"\nprint("Resumen del censo de otoño")\n')
git("commit", "-q", "-am", "Pruebo a pedir el titular de cada nota")
escribir(".env", "URL_BASE=http://127.0.0.1:8765/v1\nCLAVE_API=clave-de-aula-red-de-observadores-2025\n")
escribir("resumen_censo.py", 'import os\nLLAVE = os.getenv("CLAVE_API")\nprint("Resumen del censo de otoño")\n')
git("add", "-A"); git("commit", "-q", "-m", "La llave pasa a un fichero de configuración")
escribir(".gitignore", ".env\n")
git("add", "-A"); git("commit", "-q", "-m", "Ignoro el fichero de configuración")
escribir("LEEME.md", "# Censo de la red\n\nLa llave ya no está en el código.\n")
git("add", "-A"); git("commit", "-q", "-m", "Explico cómo se configura")
print(f"Creada la carpeta {CARPETA} con cinco commits.")
