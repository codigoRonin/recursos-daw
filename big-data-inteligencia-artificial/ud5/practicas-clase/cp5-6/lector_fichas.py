# lector_fichas.py — de la ficha de anillamiento escaneada a sus datos: enderezar, leer y buscar
import csv
import os
import re

import cv2
from rapidocr_onnxruntime import RapidOCR

lector = RapidOCR()

# Un ajuste por escaneo: grados que hay que girarlo, cuánto hay que ampliarlo y el corte entre tinta y papel
AJUSTES = {
    "ESC-01.png": {"giro": 0, "ampliar": 1.0, "corte": 128},
    "ESC-02.png": {"giro": 0, "ampliar": 1.0, "corte": 128},
    "ESC-03.png": {"giro": 0, "ampliar": 1.0, "corte": 128},
    "ESC-04.png": {"giro": 0, "ampliar": 1.0, "corte": 128},
}
EDADES = ["joven", "adulto", "sin determinar"]
EN_ANILLA = re.compile(r"Anilla:\s+([A-Z]\d-\d{4})")
EN_ALA = re.compile(r"Ala:\s+(\d{2,3})\s+mm")
EN_PESO = re.compile(r"Peso:\s+(\d+(?:,\d)?)\s+g")


def enderezar(imagen, giro, ampliar):
    """Gira la imagen los grados que se le digan (positivo: en contra de las agujas del reloj) y la amplía."""
    alto, ancho = imagen.shape[:2]
    if giro:
        matriz = cv2.getRotationMatrix2D((ancho / 2, alto / 2), giro, 1.0)
        imagen = cv2.warpAffine(imagen, matriz, (ancho, alto), borderValue=(255, 255, 255))
    if ampliar != 1.0:
        imagen = cv2.resize(imagen, (round(ancho * ampliar), round(alto * ampliar)))
    return imagen


def cajas_de_edad(imagen, corte):
    """Devuelve [(x, tinta_de_dentro)] de las cajas de 36 a 48 píxeles de lado, de izquierda a derecha."""
    gris = cv2.cvtColor(imagen, cv2.COLOR_BGR2GRAY)
    _, tinta = cv2.threshold(gris, corte, 255, cv2.THRESH_BINARY_INV)
    contornos, _ = cv2.findContours(tinta, cv2.RETR_LIST, cv2.CHAIN_APPROX_SIMPLE)
    halladas = []
    for contorno in contornos:
        x, y, ancho, alto = cv2.boundingRect(contorno)
        if 36 <= ancho <= 48 and 36 <= alto <= 48 and not any(abs(x - h[0]) < 10 for h in halladas):
            dentro = tinta[y + 6:y + alto - 6, x + 6:x + ancho - 6]
            halladas.append((x, round(float((dentro > 0).mean()), 2)))
    return sorted(halladas)


def datos_de_ficha(ruta, giro=0, ampliar=1.0, corte=128):
    imagen = enderezar(cv2.imread(ruta), giro, ampliar)
    os.makedirs("vistas", exist_ok=True)
    cv2.imwrite("vistas/" + os.path.basename(ruta), imagen)          # la imagen tal como la ve el resto del programa
    leido, _ = lector(imagen)
    renglones = [texto for _, texto, _ in (leido or [])]
    datos = {"anilla": None, "ala_mm": None, "gramos": None, "edad": None}
    for renglon in renglones:
        if EN_ANILLA.search(renglon):
            datos["anilla"] = EN_ANILLA.search(renglon).group(1)
        if EN_ALA.search(renglon):
            datos["ala_mm"] = int(EN_ALA.search(renglon).group(1))
        if EN_PESO.search(renglon):
            datos["gramos"] = float(EN_PESO.search(renglon).group(1).replace(",", "."))
    cajas = cajas_de_edad(imagen, corte)
    marcadas = [i for i, (_, tinta) in enumerate(cajas) if tinta > 0.15]
    if len(cajas) == 3 and len(marcadas) == 1:
        datos["edad"] = EDADES[marcadas[0]]
    return datos, renglones, cajas


if __name__ == "__main__":
    for fila in csv.DictReader(open("escaneos_etiquetados.csv", encoding="utf-8")):
        datos, renglones, cajas = datos_de_ficha("escaneos/" + fila["escaneo"], **AJUSTES[fila["escaneo"]])
        print(fila["escaneo"], "·", len(renglones), "renglones leídos · cajas halladas:", len(cajas))
        print("    obtenido:", datos)
        print("    correcto:", {"anilla": fila["anilla"], "ala_mm": int(fila["ala_mm"]), "gramos": float(fila["gramos"]), "edad": fila["edad"]})
