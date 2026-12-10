"""Comprueba que el equipo y el entorno están listos para la UD4.

    python comprobar_entorno.py            comprobación completa (lee .env)
    python comprobar_entorno.py --sonda    solo el equipo: no necesita .env ni librerías

Nunca imprime la clave: solo dice si existe y cuántos caracteres tiene.
No imprime el nombre del equipo ni el del usuario. Solo usa la biblioteca
estándar, para poder ejecutarse antes de instalar nada.
"""
import argparse
import ctypes
import importlib.util
import json
import os
import platform
import shutil
import socket
import sys
import urllib.error
import urllib.request
from urllib.parse import urlparse

PYTHON_MINIMO = (3, 10)
AGENTE = "ud4-comprobar-entorno"
LIBRERIAS = {"requests": "requests", "flask": "flask", "python-dotenv": "dotenv"}
VARIABLES = ["URL_BASE", "CLAVE_API", "MODELO"]
# Regla aproximada: un modelo abierto «reducido» ocupa medio byte (4 bits) por parámetro.
# Clave: miles de millones de parámetros. Valor: GB del fichero.
TAMANOS_MODELO_GB = {1: 0.5, 3: 1.5, 8: 4.0, 21: 10.5, 117: 58.5}
MARGEN_SISTEMA_GB = 3.0     # lo que se reserva para Windows, el navegador y el editor
resultados = []


def anotar(nombre, bien, detalle):
    resultados.append(bien)
    print(f"[{'BIEN' if bien else 'FALLA'}] {nombre}: {detalle}")


def informar(nombre, detalle):
    print(f"[DATO ] {nombre}: {detalle}")


def memoria_gb():
    """Memoria física total, en GB, o None si no se puede saber."""
    try:
        if sys.platform == "win32":
            class Estado(ctypes.Structure):
                _fields_ = [("largo", ctypes.c_ulong), ("carga", ctypes.c_ulong)] + \
                           [(n, ctypes.c_ulonglong) for n in ("total", "libre", "pag_total", "pag_libre",
                                                               "virt_total", "virt_libre", "ext")]
            e = Estado()
            e.largo = ctypes.sizeof(Estado)
            ctypes.windll.kernel32.GlobalMemoryStatusEx(ctypes.byref(e))
            return e.total / 2**30
        return os.sysconf("SC_PAGE_SIZE") * os.sysconf("SC_PHYS_PAGES") / 2**30
    except (AttributeError, OSError, ValueError):
        return None


def leer_env(ruta=".env"):
    """Lee un .env sencillo (CLAVE=valor por línea) sin librerías."""
    valores = {}
    if not os.path.exists(ruta):
        return None
    with open(ruta, encoding="utf-8") as f:
        for linea in f:
            linea = linea.strip()
            if linea and not linea.startswith("#") and "=" in linea:
                nombre, valor = linea.split("=", 1)
                valores[nombre.strip()] = valor.strip().strip('"').strip("'")
    return valores


def comprobar_equipo(versiones=False):
    v = sys.version_info
    detalle = f"{v.major}.{v.minor}.{v.micro} ({platform.system()} {platform.machine()})" if versiones else \
        ("suficiente para la unidad" if v[:2] >= PYTHON_MINIMO else "demasiado antiguo: instala la versión soportada actual")
    anotar("Python", v[:2] >= PYTHON_MINIMO, detalle)
    informar("Entorno virtual", "activo" if sys.prefix != sys.base_prefix else "NO activo (estás en el Python del sistema)")
    informar("Procesadores lógicos", os.cpu_count())
    mem = memoria_gb()
    informar("Memoria", f"{mem:.1f} GB" if mem else "no se ha podido leer")
    libre = shutil.disk_usage(os.getcwd()).free / 2**30
    informar("Disco libre en esta unidad", f"{libre:.1f} GB")
    for miles, gb in TAMANOS_MODELO_GB.items():
        if mem is None:
            break
        cabe = mem - MARGEN_SISTEMA_GB >= gb * 1.2 and libre >= gb + 1
        informar(f"¿Cabe un modelo de {miles}.000 millones de parámetros (~{gb} GB)?",
                 ("sí" if cabe else "no") + f" · memoria {mem:.1f} − {MARGEN_SISTEMA_GB} de margen frente a {gb * 1.2:.1f}; disco {libre:.1f} frente a {gb + 1:.1f}")
    return mem, libre


def comprobar_librerias():
    for paquete, modulo in LIBRERIAS.items():
        anotar(f"Librería {paquete}", importlib.util.find_spec(modulo) is not None,
               "instalada" if importlib.util.find_spec(modulo) else f"falta: pip install {paquete}")


def responde(url, clave=None, plazo=8):
    """Devuelve el código HTTP de un GET, o un texto con el motivo si no hay respuesta."""
    # Nos identificamos: algunas plataformas rechazan con 403 al cliente por defecto de Python.
    pet = urllib.request.Request(url, headers={"User-Agent": AGENTE})
    if clave:
        pet.add_header("Authorization", f"Bearer {clave}")
    try:
        with urllib.request.urlopen(pet, timeout=plazo) as r:
            return r.status
    except urllib.error.HTTPError as e:
        return e.code
    except (urllib.error.URLError, socket.timeout, OSError) as e:
        return f"sin respuesta ({getattr(e, 'reason', e)})"


def comprobar_configuracion():
    valores = leer_env()
    if valores is None:
        anotar("Fichero .env", False, "no existe en esta carpeta: copia .env.example como .env")
        return
    anotar("Fichero .env", True, "existe")
    for nombre in VARIABLES:
        valor = valores.get(nombre, "")
        if nombre == "CLAVE_API":
            anotar(nombre, bool(valor), f"definida, {len(valor)} caracteres" if valor else "vacía")
        else:
            anotar(nombre, bool(valor), valor or "vacía")
    # .gitignore puede estar en esta carpeta o en cualquiera de las de arriba (la raíz del repositorio)
    carpeta, ignorado, hallado = os.path.abspath(os.getcwd()), False, False
    while True:
        ruta = os.path.join(carpeta, ".gitignore")
        if os.path.exists(ruta):
            hallado = True
            with open(ruta, encoding="utf-8") as f:
                ignorado = ignorado or any(l.strip() in (".env", "/.env", "*.env", "**/.env") for l in f)
        if os.path.dirname(carpeta) == carpeta:
            break
        carpeta = os.path.dirname(carpeta)
    if hallado:
        anotar(".gitignore", ignorado, "ignora .env" if ignorado else "NO ignora .env: añade una línea .env")
    else:
        anotar(".gitignore", False, "no existe: créalo con una línea .env")
    base = valores.get("URL_BASE", "")
    if not base:
        return
    destino = urlparse(base).hostname
    informar("Destino", f"{destino} ({'este equipo' if destino in ('127.0.0.1', 'localhost') else 'otro equipo o internet'})")
    sin = responde(base.rstrip("/") + "/models")
    nota = {401: " (401 es lo esperado)", 403: " (403: el destino rechaza a este programa o a esta red, no a la clave)",
            200: " (este destino no pide clave)"}.get(sin, "")
    anotar("El destino responde", isinstance(sin, int) and sin != 403, f"sin clave contesta {sin}{nota}")
    if isinstance(sin, int) and valores.get("CLAVE_API"):
        con = responde(base.rstrip("/") + "/models", valores["CLAVE_API"])
        anotar("La clave es aceptada", con == 200, f"con clave contesta {con}")


def comprobar_red(direcciones):
    for url in direcciones:
        r = responde(url)
        anotar(f"Red hacia {urlparse(url).hostname}", isinstance(r, int), f"contesta {r}")


def main():
    p = argparse.ArgumentParser(description="Comprobación del entorno de la UD4.")
    p.add_argument("--sonda", action="store_true", help="solo el equipo y las librerías; no lee .env")
    p.add_argument("--versiones", action="store_true", help="muestra la versión exacta de Python y el sistema")
    p.add_argument("--red", nargs="*", default=[], metavar="URL", help="direcciones que comprobar además")
    p.add_argument("--json", metavar="FICHERO", help="guarda además el resumen del equipo en un fichero")
    a = p.parse_args()
    mem, libre = comprobar_equipo(a.versiones)
    comprobar_librerias()
    if not a.sonda:
        comprobar_configuracion()
    comprobar_red(a.red)
    if a.json:
        with open(a.json, "w", encoding="utf-8") as f:
            json.dump({"python": list(sys.version_info[:3]), "sistema": platform.system(),
                       "maquina": platform.machine(), "procesadores": os.cpu_count(),
                       "memoria_gb": round(mem, 1) if mem else None, "disco_libre_gb": round(libre, 1)}, f, indent=2)
    fallos = resultados.count(False)
    print(f"\nResultado: {len(resultados) - fallos} comprobaciones bien y {fallos} con fallo.")
    sys.exit(1 if fallos else 0)


if __name__ == "__main__":
    main()
