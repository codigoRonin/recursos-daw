# clasificador_red.py — el clasificador de asuntos que un socio ha preparado para la junta
import csv

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.pipeline import Pipeline
from sklearn.tree import DecisionTreeClassifier, export_text

notas = list(csv.DictReader(open("notas_exportadas.csv", encoding="utf-8")))
textos = [n["texto"] for n in notas]
etiquetas = [n["asunto"] for n in notas]

X_entreno, X_examen, y_entreno, y_examen = train_test_split(textos, etiquetas, test_size=0.25, stratify=etiquetas, random_state=7)
arbol_red = Pipeline([("bolsa", TfidfVectorizer()), ("arbol", DecisionTreeClassifier(max_depth=6, random_state=7))])
arbol_red.fit(X_entreno, y_entreno)

mas_frecuente = max(sorted(set(y_entreno)), key=y_entreno.count)
print("Notas para entrenar:", len(X_entreno), "· para examinar:", len(X_examen))
print(f"Línea base (decir siempre «{mas_frecuente}»): {y_examen.count(mas_frecuente) / len(y_examen):.3f}")
print(f"Exactitud en las notas de examen: {accuracy_score(y_examen, arbol_red.predict(X_examen)):.3f}")
asuntos = sorted(set(etiquetas))
print("Matriz de confusión (filas: lo real; columnas: lo predicho)", asuntos)
print(confusion_matrix(y_examen, arbol_red.predict(X_examen), labels=asuntos))
print(export_text(arbol_red["arbol"], feature_names=list(arbol_red["bolsa"].get_feature_names_out())))
