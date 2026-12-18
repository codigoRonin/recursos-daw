"""Servidor de pruebas de la UD5.

NO es un modelo: es un doble de pruebas. Imita la forma de la API de chat de una
plataforma (mismas rutas, cabeceras y forma de respuesta que el de la UD4), pero sus
respuestas están GRABADAS en respuestas_grabadas.json: las escribió una persona, con
aciertos y con fallos puestos a propósito, para que practiques cómo se comprueban.
Ninguna es la respuesta de un modelo real. Sirve para trabajar sin red, sin gastar
cuota y con salidas que se repiten.

Uso:
    python servidor_pruebas.py
    python servidor_pruebas.py --puerto 8765

Solo usa la biblioteca estándar.
"""
import argparse
import base64
import hashlib
import json
import re
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

CLAVE_VALIDA = "clave-de-pruebas-ud5"
MODELOS = ["pruebas-mini", "pruebas-grande"]
AQUI = Path(__file__).parent
GRABADAS = json.loads((AQUI / "respuestas_grabadas.json").read_text(encoding="utf-8"))
HUELLAS = {hashlib.md5((AQUI / "etiquetas" / nombre).read_bytes()).hexdigest(): respuesta
           for nombre, respuesta in GRABADAS["imagenes"].items() if (AQUI / "etiquetas" / nombre).exists()}
NO_GRABADA = '{"aviso": "el servidor de pruebas no tiene respuesta grabada para esta entrada"}'


def tokens(texto):
    """Tokens de pruebas: palabras y signos. Un modelo real trocea de otra forma."""
    return len(re.findall(r"\w+|[^\w\s]", texto))


def responder(modelo, mensajes):
    """Devuelve (texto de respuesta, tokens de entrada) buscando en las respuestas grabadas."""
    sistema = " ".join(m["content"] for m in mensajes if m["role"] == "system" and isinstance(m["content"], str))
    ultimo = mensajes[-1]["content"]
    entrada = tokens(sistema)
    if isinstance(ultimo, list):                                   # mensaje con partes: texto e imagen
        for parte in ultimo:
            if parte.get("type") == "text":
                entrada += tokens(parte.get("text", ""))
            if parte.get("type") == "image_url":
                datos = parte["image_url"]["url"].split("base64,", 1)[-1]
                huella = hashlib.md5(base64.b64decode(datos)).hexdigest()
                entrada += 1000                                    # cifra inventada: cada plataforma cuenta a su manera
                return HUELLAS.get(huella, NO_GRABADA), entrada
        return NO_GRABADA, entrada
    entrada += tokens(ultimo)
    if "json" not in sistema.lower():
        return "Dime en las instrucciones qué formato quieres y te contesto.", entrada
    return GRABADAS[modelo].get(ultimo.strip(), NO_GRABADA), entrada


class Manejador(BaseHTTPRequestHandler):
    def log_message(self, formato, *args):                         # registro corto: nunca cabeceras ni textos
        print(f"  {self.command} {self.path} -> {args[1] if len(args) > 1 else ''}")

    def _enviar(self, codigo, cuerpo):
        datos = json.dumps(cuerpo, ensure_ascii=False).encode("utf-8")
        self.send_response(codigo)
        self.send_header("Content-Type", "application/json; charset=utf-8")
        self.send_header("Content-Length", str(len(datos)))
        self.end_headers()
        self.wfile.write(datos)

    def _autorizado(self):
        if self.headers.get("Authorization", "") == "Bearer " + CLAVE_VALIDA:
            return True
        self._enviar(401, {"error": {"message": "Clave no válida", "type": "invalid_api_key"}})
        return False

    def do_GET(self):
        if self.path.rstrip("/") != "/v1/models":
            return self._enviar(404, {"error": {"message": "Ruta desconocida", "type": "not_found"}})
        if self._autorizado():
            self._enviar(200, {"object": "list", "data": [{"id": m, "object": "model"} for m in MODELOS]})

    def do_POST(self):
        if self.path.rstrip("/") != "/v1/chat/completions":
            return self._enviar(404, {"error": {"message": "Ruta desconocida", "type": "not_found"}})
        if not self._autorizado():
            return
        try:
            peticion = json.loads(self.rfile.read(int(self.headers.get("Content-Length", "0"))))
            modelo, mensajes = peticion["model"], peticion["messages"]
            assert isinstance(mensajes, list) and mensajes and all("role" in m and "content" in m for m in mensajes)
        except (ValueError, KeyError, AssertionError, TypeError):
            return self._enviar(400, {"error": {"message": "Petición mal formada", "type": "invalid_request_error"}})
        if modelo not in MODELOS:
            return self._enviar(404, {"error": {"message": f"El modelo {modelo} no existe", "type": "model_not_found"}})
        texto, entrada = responder(modelo, mensajes)
        salida = tokens(texto)
        self._enviar(200, {"object": "chat.completion", "model": modelo,
                           "choices": [{"index": 0, "finish_reason": "stop",
                                        "message": {"role": "assistant", "content": texto}}],
                           "usage": {"prompt_tokens": entrada, "completion_tokens": salida,
                                     "total_tokens": entrada + salida}})


def main():
    p = argparse.ArgumentParser(description="Servidor de pruebas de la UD5 (respuestas grabadas)")
    p.add_argument("--host", default="127.0.0.1")
    p.add_argument("--puerto", type=int, default=8765)
    a = p.parse_args()
    servidor = ThreadingHTTPServer((a.host, a.puerto), Manejador)
    print(f"Servidor de pruebas de la UD5 en http://{a.host}:{a.puerto}/v1 · respuestas grabadas · Ctrl+C para parar")
    try:
        servidor.serve_forever()
    except KeyboardInterrupt:
        print("\nServidor parado.")


if __name__ == "__main__":
    main()
