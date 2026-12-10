# aguante.py — CP4.6 · resumen de las mediciones del día de prueba
import csv
import statistics

LIMITE_PETICIONES, LIMITE_TOKENS = 20, 5_000        # por minuto, límites INVENTADOS para la práctica
TOKENS_ENTRADA = 70

with open("datos/mediciones.csv", encoding="utf-8") as fichero:
    mediciones = list(csv.DictReader(fichero))

for destino in ("local", "nube"):
    segundos = [float(m["segundos"]) for m in mediciones if m["destino"] == destino]
    tokens = [int(m["tokens_salida"]) for m in mediciones if m["destino"] == destino]
    print(f"{destino}: {len(segundos)} medidas · tiempo habitual {statistics.mean(segundos):.2f} s · "
          f"peor caso {max(segundos):.2f} s · tokens de salida, peor caso {max(tokens)}")

# (d) completa desde aquí
