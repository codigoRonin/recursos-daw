"""Servidor de pruebas de la UD4.

NO es un modelo: es un doble de pruebas. Imita la forma de la API de chat de
una plataforma de modelos (mismas rutas, mismas cabeceras, mismos códigos de
estado y misma forma de respuesta) con respuestas FIJAS, calculadas con reglas
de palabras clave. Como los modelos del curso, sus dos modelos «razonan» antes
de responder y ese razonamiento gasta tokens de salida. Sirve para practicar sin gastar cuota, para obtener salidas
que se repiten y para trabajar sin red.

Uso:
    python servidor_pruebas.py --reglas reglas_anuncios.json
    python servidor_pruebas.py --reglas reglas_anuncios.json --puerto 8765 --limite 5 --ventana 10

Solo usa la biblioteca estándar.
"""
import argparse
import json
import re
import time
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from threading import Lock

CLAVE_VALIDA = "clave-de-pruebas-ud4"
CLAVE_REVOCADA = "clave-revocada-ud4"
MODELOS = {
    # nombre: (segundos fijos, segundos por token de salida)
    "pruebas-mini": (0.05, 0.002),
    "pruebas-grande": (0.30, 0.010),
}
VARIANTES_TITULAR = ["{t}", "Anuncio: {t}", "{t} (resumen)"]


def tokens(texto):
    """Tokens de pruebas: palabras y signos. Un modelo real trocea de otra forma."""
    return re.findall(r"\w+|[^\w\s]", texto, flags=re.UNICODE)


def clasificar(texto, reglas, modelo, etiquetas):
    """Devuelve la etiqueta según las palabras clave del modelo de pruebas."""
    bajo = texto.lower()
    tabla = reglas.get(modelo, {})
    if modelo == "pruebas-mini":          # la primera etiqueta con alguna palabra clave
        for etiqueta in etiquetas:
            if any(clave in bajo for clave in tabla.get(etiqueta, [])):
                return etiqueta
        return etiquetas[0]
    puntos = {e: sum(bajo.count(c) for c in tabla.get(e, [])) for e in etiquetas}
    mejor = max(etiquetas, key=lambda e: puntos[e])   # empate: la primera de la lista
    return mejor


def prioridad(texto, reglas):
    bajo = texto.lower()
    if any(c in bajo for c in reglas.get("prioridad_alta", [])):
        return "alta"
    if any(c in bajo for c in reglas.get("prioridad_baja", [])):
        return "baja"
    return "normal"


def titular(texto, modelo, variante):
    palabras = texto.split()
    corto = " ".join(palabras[:8]).rstrip(".,;:")
    return VARIANTES_TITULAR[variante].format(t=corto)


def responder(mensajes, modelo, reglas, temperatura, contador):
    """Devuelve (razonamiento, respuesta) a partir de las instrucciones y del texto del usuario.

    Los dos modelos de pruebas imitan a un modelo «de razonamiento»: antes de la
    respuesta escriben un razonamiento, que también cuenta como tokens de salida."""
    sistema = " ".join(m["content"] for m in mensajes if m["role"] == "system").lower()
    usuario = " ".join(m["content"] for m in mensajes if m["role"] == "user")
    if not sistema:
        # sin mensaje de sistema, las instrucciones se buscan en el propio texto del usuario:
        # es lo que pasa cuando un programa lo manda todo junto
        sistema = usuario.lower()
    etiquetas = reglas.get("etiquetas", [])
    quiere_json = "json" in sistema
    variante = (contador % len(VARIANTES_TITULAR)) if temperatura > 0 else 0
    partes = {}
    if "clasifica" in sistema:
        # el nombre de la clave lo fija el fichero de reglas del caso («categoria» si no dice nada)
        partes[reglas.get("clave_etiqueta", "categoria")] = clasificar(usuario, reglas, modelo, etiquetas)
    if "prioridad" in sistema:
        partes["prioridad"] = prioridad(usuario, reglas)
    if "titular" in sistema:
        partes["titular"] = titular(usuario, modelo, variante)
    if not partes:
        return ("No reconozco la tarea en las instrucciones de sistema.",
                "Servidor de pruebas: no sé hacer esa tarea. Sé clasificar, dar una prioridad "
                "y escribir un titular si las instrucciones de sistema lo piden.")
    razon = (f"Me piden: {', '.join(partes)}. El texto tiene {len(tokens(usuario))} tokens. "
             f"Busco palabras clave y decido: {', '.join(str(v) for k, v in partes.items() if k != 'titular') or 'un titular'}.")
    if modelo == "pruebas-mini":
        # el modelo pequeño «le da más vueltas»: su razonamiento es más largo
        razon += f" Repaso las etiquetas una a una: {', '.join(etiquetas)}. Lo compruebo otra vez antes de responder."
    if quiere_json:
        if modelo == "pruebas-mini":
            # defecto deliberado del modelo pequeño: monta el JSON a mano y no escapa
            # las comillas; si el titular lleva comillas, el JSON sale roto
            return razon, "{" + ", ".join(f'"{k}": "{v}"' for k, v in partes.items()) + "}"
        return razon, json.dumps(partes, ensure_ascii=False)
    return razon, " | ".join(str(v) for v in partes.values())


class Estado:
    def __init__(self, reglas, limite, ventana, retardo):
        self.reglas, self.limite, self.ventana, self.retardo = reglas, limite, ventana, retardo
        self.cerrojo = Lock()
        self.momentos = {}      # clave -> lista de instantes de petición
        self.contador = 0

    def cuota(self, clave):
        """Devuelve (permitida, restantes, segundos_hasta_liberar)."""
        ahora = time.monotonic()
        with self.cerrojo:
            lista = [t for t in self.momentos.get(clave, []) if ahora - t < self.ventana]
            if len(lista) >= self.limite:
                self.momentos[clave] = lista
                return False, 0, max(1, round(self.ventana - (ahora - lista[0])))
            lista.append(ahora)
            self.momentos[clave] = lista
            self.contador += 1
            return True, self.limite - len(lista), 0


class Manejador(BaseHTTPRequestHandler):
    server_version = "ServidorDePruebas"
    sys_version = ""
    estado = None

    def log_message(self, formato, *args):        # registro corto y sin cabeceras: nunca la clave
        print(f"{self.command} {self.path} -> {args[1] if len(args) > 1 else ''}")

    def _enviar(self, codigo, cuerpo, cabeceras=None):
        datos = json.dumps(cuerpo, ensure_ascii=False).encode("utf-8")
        self.send_response(codigo)
        self.send_header("Content-Type", "application/json; charset=utf-8")
        self.send_header("Content-Length", str(len(datos)))
        for nombre, valor in (cabeceras or {}).items():
            self.send_header(nombre, str(valor))
        self.end_headers()
        self.wfile.write(datos)

    def _error(self, codigo, mensaje, tipo, cabeceras=None):
        self._enviar(codigo, {"error": {"message": mensaje, "type": tipo, "code": codigo}}, cabeceras)

    def _autenticar(self):
        agente = self.headers.get("User-Agent", "")
        if not agente or agente.startswith("Python-urllib"):
            # como algunas plataformas reales: se rechaza al programa, no a la clave
            self._error(403, "No se admiten peticiones sin identificar el programa (cabecera User-Agent).",
                        "agente_no_admitido")
            return None
        cabecera = self.headers.get("Authorization", "")
        if not cabecera.startswith("Bearer "):
            self._error(401, "Falta la cabecera Authorization: Bearer <clave>.", "sin_credencial")
            return None
        clave = cabecera[len("Bearer "):].strip()
        if clave == CLAVE_REVOCADA:
            self._error(401, "La clave está revocada.", "clave_revocada")
            return None
        if clave != CLAVE_VALIDA:
            self._error(401, "La clave no es válida.", "clave_no_valida")
            return None
        return clave

    def do_GET(self):
        if self.path.rstrip("/") != "/v1/models":
            return self._error(404, f"No existe la ruta {self.path}.", "ruta_desconocida")
        if self._autenticar() is None:
            return
        self._enviar(200, {"object": "list",
                           "data": [{"id": m, "object": "model"} for m in MODELOS]})

    def do_POST(self):
        if self.path.rstrip("/") != "/v1/chat/completions":
            return self._error(404, f"No existe la ruta {self.path}.", "ruta_desconocida")
        clave = self._autenticar()
        if clave is None:
            return
        try:
            largo = int(self.headers.get("Content-Length", "0"))
            peticion = json.loads(self.rfile.read(largo).decode("utf-8"))
        except (ValueError, UnicodeDecodeError):
            return self._error(400, "El cuerpo no es JSON válido.", "peticion_no_valida")
        modelo = peticion.get("model") if isinstance(peticion, dict) else None
        mensajes = peticion.get("messages") if isinstance(peticion, dict) else None
        if not modelo or not isinstance(mensajes, list) or not mensajes or not all(
                isinstance(m, dict) and m.get("role") in ("system", "user", "assistant")
                and isinstance(m.get("content"), str) for m in mensajes):
            return self._error(400, "Faltan «model» o «messages», o un mensaje no tiene «role» y «content».",
                               "peticion_no_valida")
        if modelo not in MODELOS:
            return self._error(404, f"El modelo «{modelo}» no existe. Disponibles: {', '.join(MODELOS)}.",
                               "modelo_desconocido")
        est = self.estado
        permitida, restantes, espera = est.cuota(clave)
        cuota = {"x-ratelimit-limit-requests": est.limite, "x-ratelimit-remaining-requests": restantes}
        if not permitida:
            cuota["retry-after"] = espera
            return self._error(429, f"Límite de {est.limite} peticiones cada {est.ventana} s superado. "
                                    f"Espera {espera} s.", "limite_superado", cuota)
        temperatura = float(peticion.get("temperature", 0) or 0)
        razon, texto = responder(mensajes, modelo, est.reglas, temperatura, est.contador)
        t_razon, t_texto = tokens(razon), tokens(texto)
        maximo = peticion.get("max_tokens")
        motivo = "stop"
        if isinstance(maximo, int) and 0 < maximo < len(t_razon) + len(t_texto):
            # corte por longitud: el razonamiento se escribe primero y gasta el cupo;
            # si no queda cupo, la respuesta sale vacía
            motivo = "length"
            if maximo <= len(t_razon):
                t_razon, t_texto = t_razon[:maximo], []
            else:
                t_texto = t_texto[:maximo - len(t_razon)]
            razon, texto = " ".join(t_razon), " ".join(t_texto)
        salida = len(t_razon) + len(t_texto)
        entrada = sum(len(tokens(m["content"])) for m in mensajes)
        fijo, por_token = MODELOS[modelo]
        time.sleep((fijo + por_token * salida) * est.retardo)
        self._enviar(200, {
            "id": f"pruebas-{est.contador:06d}",
            "object": "chat.completion",
            "model": modelo,
            "choices": [{"index": 0,
                         "message": {"role": "assistant", "content": texto, "reasoning": razon},
                         "finish_reason": motivo}],
            "usage": {"prompt_tokens": entrada, "completion_tokens": salida,
                      "total_tokens": entrada + salida,
                      "completion_tokens_details": {"reasoning_tokens": len(t_razon)}},
        }, cuota)


def crear_servidor(reglas, host="127.0.0.1", puerto=8765, limite=30, ventana=60, retardo=1.0):
    manejador = type("ManejadorConEstado", (Manejador,), {"estado": Estado(reglas, limite, ventana, retardo)})
    return ThreadingHTTPServer((host, puerto), manejador)


def main():
    p = argparse.ArgumentParser(description="Servidor de pruebas de la UD4 (no es un modelo).")
    p.add_argument("--reglas", required=True, help="fichero JSON con las palabras clave del caso")
    p.add_argument("--host", default="127.0.0.1")
    p.add_argument("--puerto", type=int, default=8765)
    p.add_argument("--limite", type=int, default=30, help="peticiones permitidas por ventana y clave")
    p.add_argument("--ventana", type=int, default=60, help="segundos de la ventana del límite")
    p.add_argument("--retardo", type=float, default=1.0, help="multiplicador de la espera simulada (0 = sin espera)")
    a = p.parse_args()
    with open(a.reglas, encoding="utf-8") as f:
        reglas = json.load(f)
    servidor = crear_servidor(reglas, a.host, a.puerto, a.limite, a.ventana, a.retardo)
    print(f"Servidor de pruebas en http://{a.host}:{a.puerto}/v1 · límite {a.limite} cada {a.ventana} s · Ctrl+C para parar")
    try:
        servidor.serve_forever()
    except KeyboardInterrupt:
        print("Parado.")


if __name__ == "__main__":
    main()
