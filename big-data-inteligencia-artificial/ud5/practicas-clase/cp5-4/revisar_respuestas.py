# revisar_respuestas.py — revisa las ocho respuestas de ejemplo antes de guardarlas en el fichero de la red
import csv
import json

CUATRO_DATOS = {"anilla", "ala_mm", "gramos", "edad"}

partes = {fila["parte_id"]: fila["texto"] for fila in csv.DictReader(open("ocho_partes.csv", encoding="utf-8"))}
respuestas = json.load(open("respuestas_ejemplo.json", encoding="utf-8"))

guardadas = 0
for parte_id, respuesta in respuestas.items():
    ficha = json.loads(respuesta)
    if set(ficha) != CUATRO_DATOS:
        print(parte_id, "RECHAZADA: no trae exactamente los cuatro campos")
        continue
    print(parte_id, "se guarda:", ficha)
    guardadas += 1
print("Respuestas que se guardan:", guardadas, "de", len(respuestas))
