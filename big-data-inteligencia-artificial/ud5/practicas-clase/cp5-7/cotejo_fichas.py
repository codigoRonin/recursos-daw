# cotejo_fichas.py — cuenta, dato a dato, cuánto acierta cada sistema frente a lo que apuntó una persona
import csv

DATOS = ["anilla", "ala_mm", "gramos", "edad"]


def tabla_de(origen, filas):
    """Devuelve {ficha: {dato: valor}} con las filas de un origen. Una casilla vacía es None."""
    tabla = {}
    for fila in filas:
        if fila["origen"] == origen:
            tabla[fila["ficha"]] = {dato: (fila[dato] or None) for dato in DATOS}
    return tabla


filas = list(csv.DictReader(open("resultados_fichas.csv", encoding="utf-8")))
persona = tabla_de("persona", filas)
for nombre in persona:                              # los números de la persona, como números
    if persona[nombre]["ala_mm"] is not None:
        persona[nombre]["ala_mm"] = int(persona[nombre]["ala_mm"])
    if persona[nombre]["gramos"] is not None:
        persona[nombre]["gramos"] = float(persona[nombre]["gramos"])

for origen in ["lector", "ejemplo"]:
    sistema = tabla_de(origen, filas)
    print(f"Sistema «{origen}», {len(sistema)} fichas:")
    enteras = 0
    for dato in DATOS:
        bien = sum(1 for nombre in persona if sistema[nombre][dato] == persona[nombre][dato])
        print(f"   {dato:8} {bien:2} de {len(persona)}")
    for nombre in persona:
        if sistema[nombre] == persona[nombre]:
            enteras += 1
    print(f"   ficha entera {enteras} de {len(persona)}")
