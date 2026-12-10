# probar_avisos.py — CP4.7 · envía una nota a la dirección que tú le digas. Viene dado.
import sys

import requests

if len(sys.argv) != 4:
    sys.exit('Uso: python probar_avisos.py DIRECCION CAMPO "texto de la nota"')
try:
    respuesta = requests.post(sys.argv[1], json={sys.argv[2]: sys.argv[3]}, timeout=30)
    print(respuesta.status_code, respuesta.text.strip().replace("\n", " ")[:80])
except requests.ConnectionError:
    print("Nadie contesta en", sys.argv[1])
