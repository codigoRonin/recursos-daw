# recuento.py — CP4.1 · cuántos tokens son las notas de campo y cuánto costaría enviarlas
import csv

from servidor_pruebas import tokens      # el troceador de pruebas: cada palabra y cada signo, un token

PRECIO_ENTRADA, PRECIO_SALIDA = 0.20, 0.80     # tarifa INVENTADA para la práctica, por millón de tokens
TOKENS_INSTRUCCIONES = 30                      # lo que ocupan las instrucciones en cada petición
TOKENS_SALIDA = 50                             # lo que escribe el modelo en cada respuesta

with open("datos/notas_campo.csv", encoding="utf-8") as fichero:
    notas = list(csv.DictReader(fichero))

for nota in notas[:3]:
    print(nota["nota_id"], len(tokens(nota["nota"])), "tokens")

# (c) completa desde aquí
