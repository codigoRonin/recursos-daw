# reglas_campo.py — seis reglas ya escritas, sobre diez partes de anillamiento
import re

import spacy
from spacy.matcher import Matcher

# Tres reglas sobre letras: expresiones regulares
SOBRE_LETRAS = {
    "R1 código de anilla": re.compile(r"\b[A-Z]\d-\d{4}\b"),
    "R2 ala en milímetros": re.compile(r"\bala\s+(\d{2,3})\s*mm\b"),
    "R3 peso en gramos": re.compile(r"\b(\d+(?:,\d)?)\s*g\b"),
}

# Tres reglas sobre palabras: Matcher de spaCy
nlp = spacy.load("es_core_news_sm")
sobre_palabras = Matcher(nlp.vocab)
sobre_palabras.add("R4 edad del ave", [[{"LOWER": {"IN": ["Joven", "Adulto"]}}]])
sobre_palabras.add("R5 número y unidad de peso", [[{"LIKE_NUM": True}, {"LOWER": {"IN": ["g", "gramos"]}}]])
sobre_palabras.add("R6 aves contadas", [[{"LIKE_NUM": True}, {"LOWER": {"IN": ["carriceros", "petirrojos"]}}]])

partes = [linea.strip() for linea in open("diez_partes.txt", encoding="utf-8") if linea.strip()]

hallado = {nombre: {} for nombre in list(SOBRE_LETRAS) + ["R4 edad del ave", "R5 número y unidad de peso", "R6 aves contadas"]}
for numero, parte in enumerate(partes, 1):
    for nombre, patron in SOBRE_LETRAS.items():
        trozos = [m.group(0) for m in patron.finditer(parte)]
        if trozos:
            hallado[nombre][numero] = trozos
    doc = nlp(parte)
    for identificador, inicio, fin in sobre_palabras(doc):
        hallado[nlp.vocab.strings[identificador]].setdefault(numero, []).append(doc[inicio:fin].text)

for nombre, por_parte in hallado.items():
    print(f"{nombre}: encuentra algo en {len(por_parte)} de {len(partes)} partes")
    for numero, trozos in por_parte.items():
        print(f"    parte {numero}: {trozos}")
