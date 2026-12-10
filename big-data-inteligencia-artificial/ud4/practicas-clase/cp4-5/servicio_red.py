# servicio_red.py — CP4.5 · el servicio que escribió un socio de la red. Tiene seis defectos.
import requests
from flask import Flask, jsonify, request

app = Flask(__name__)
DESTINO = "http://127.0.0.1:8765/v1/chat/completions"
LLAVE = "clave-de-pruebas-ud4"


@app.post("/api/asunto")
def asunto():
    nota = request.get_json()["nota"]
    print("Nota recibida:", nota)
    respuesta = requests.post(DESTINO, headers={"Authorization": "Bearer " + LLAVE}, json={
        "model": "pruebas-grande",
        "messages": [{"role": "user", "content": "Clasifica la nota. " + nota}],
    })
    cuerpo = respuesta.json()
    if "error" in cuerpo:
        return jsonify(asunto=None, aviso=cuerpo["error"]["message"])
    return jsonify(asunto=cuerpo["choices"][0]["message"]["content"])


if __name__ == "__main__":
    app.run(port=5050)
