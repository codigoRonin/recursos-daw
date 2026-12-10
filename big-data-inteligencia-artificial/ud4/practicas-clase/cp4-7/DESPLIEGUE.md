# DESPLIEGUE — servicio de avisos de la red de observadores

## 1. Qué hace
Recibe una nota de campo y devuelve su asunto.

## 2. Requisitos
Python.

## 3. Configuración
Crear un fichero .env con URL_BASE, CLAVE_API y MODELO.

## 4. Arrancar
python avisos.py

## 5. Direcciones
POST http://127.0.0.1:5000/api/asunto con {"texto": "…"}

## 6. Seguridad
La llave está en .env.
