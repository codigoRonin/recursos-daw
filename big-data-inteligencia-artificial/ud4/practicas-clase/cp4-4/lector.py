# lector.py — CP4.4 · qué hace un programa con cada respuesta guardada
import json
import sys


def titular_de(estado, cuerpo):
    """Devuelve el titular de la respuesta, o un texto que explica por qué no lo hay."""
    eleccion = cuerpo["choices"][0]
    if estado != 200:
        return f"sin titular: el destino contestó {estado} ({cuerpo['error']['type']})"
    if eleccion["finish_reason"] != "stop":
        return "sin titular: respuesta cortada"
    try:
        return json.loads(eleccion["message"]["content"])["titular"]
    except (json.JSONDecodeError, KeyError):
        return "sin titular: el modelo no devolvió el JSON pedido"


for nombre in sys.argv[1:] or ["r1", "r2", "r3", "r4", "r5", "r6"]:
    with open(f"respuestas/{nombre}.json", encoding="utf-8") as fichero:
        guardada = json.load(fichero)
    print(nombre, "→", titular_de(guardada["estado"], guardada["cuerpo"]))
