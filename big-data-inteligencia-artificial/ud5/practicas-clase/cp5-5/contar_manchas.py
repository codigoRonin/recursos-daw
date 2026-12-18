# contar_manchas.py — cuenta las manchas de tinta de una tabla de números y de un esquema de bandada
import csv

import cv2
import numpy as np

CORTE = 128            # más oscuro que esto es tinta
AREA_MINIMA = 0        # una mancha con menos píxeles que esto no se cuenta


def manchas(gris):
    """Recibe una tabla en gris y devuelve el área, en píxeles, de cada mancha de tinta."""
    _, tinta = cv2.threshold(gris, CORTE, 255, cv2.THRESH_BINARY_INV)
    contornos, _ = cv2.findContours(tinta, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_NONE)
    areas = []
    for contorno in contornos:
        relleno = np.zeros(tinta.shape, dtype="uint8")
        cv2.drawContours(relleno, [contorno], -1, 255, -1)
        areas.append(int((relleno > 0).sum()))
    return sorted(a for a in areas if a >= AREA_MINIMA)


tabla = np.array(list(csv.reader(open("tabla.csv", encoding="utf-8"))), dtype="uint8")
print("Tabla de", tabla.shape, "· manchas:", len(manchas(tabla)), "· áreas:", manchas(tabla))

for nombre in ["BAN-1.png", "BAN-02.png", "BAN-03.png"]:
    esquema = cv2.imread("bandadas/" + nombre)
    gris = cv2.cvtColor(esquema, cv2.COLOR_BGR2GRAY)
    areas = manchas(gris)
    print(f"{nombre}: {len(areas)} manchas · la menor, de {areas[0]} píxeles; la mayor, de {areas[-1]}")
