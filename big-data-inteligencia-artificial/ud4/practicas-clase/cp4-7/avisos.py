# avisos.py — CP4.7 · servicio de avisos de la red. Funciona; lo que falla es su ficha.
import os
import sys

import requests
from dotenv import load_dotenv
from flask import Flask, jsonify, request

load_dotenv()
DESTINO, LLAVE, MODELO = os.getenv("DESTINO_URL"), os.getenv("LLAVE"), os.getenv("MODELO_AVISOS")
if not (DESTINO and LLAVE and MODELO):
    sys.exit("Faltan DESTINO_URL, LLAVE o MODELO_AVISOS en .env")
app = Flask(__name__)
app.json.ensure_ascii = False


@app.post("/avisos/asunto")
def asunto():
    datos = request.get_json(silent=True)
    if not isinstance(datos, dict) or not isinstance(datos.get("nota"), str) or not datos["nota"].strip():
        return jsonify(error="Envía un JSON con nota"), 400
    respuesta = requests.post(DESTINO + "/chat/completions", headers={"Authorization": "Bearer " + LLAVE}, timeout=20, json={
        "model": MODELO, "messages": [{"role": "system", "content": "Clasifica la nota. Responde solo con el asunto."},
                                      {"role": "user", "content": datos["nota"]}]})
    if respuesta.status_code != 200:
        return jsonify(error="El clasificador no está disponible"), 502
    return jsonify(asunto=respuesta.json()["choices"][0]["message"]["content"])


if __name__ == "__main__":
    app.run(port=5060)
