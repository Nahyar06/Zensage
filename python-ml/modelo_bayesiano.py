"""
Implementación manual del Algoritmo de Clasificación Bayesiana (Naive Bayes)
para clasificar texto en Positivo/Negativo.

Usa Python puro — sin numpy, pandas ni scikit-learn — para evitar que
Windows bloquee archivos binarios compilados (.dll/.pyd) de esas librerías.

Es el mismo algoritmo que verías con scikit-learn (Multinomial Naive Bayes
con suavizado de Laplace), aquí escrito a mano con las fórmulas explícitas:

    P(clase | texto) ∝ P(clase) * Π P(palabra | clase)

    P(palabra | clase) = (conteo(palabra, clase) + 1) / (total_palabras(clase) + tamaño_vocabulario)

El "+1" en el numerador y el "+ tamaño_vocabulario" en el denominador son
el suavizado de Laplace: evita que una palabra nunca vista en una clase
haga que la probabilidad completa se vuelva cero.
"""

import json
import math
import re
from collections import Counter, defaultdict


def tokenizar(texto):
    """Convierte un texto en una lista de palabras en minúscula, sin puntuación."""
    texto = texto.lower()
    texto = re.sub(r"[^a-záéíóúñü\s]", " ", texto)
    return [palabra for palabra in texto.split() if len(palabra) > 1]


def entrenar(ejemplos):
    """
    ejemplos: lista de tuplas (texto, etiqueta)
    Devuelve un diccionario ("modelo") con todo lo necesario para clasificar
    texto nuevo más adelante.
    """
    conteo_clases = Counter()
    conteo_palabras_por_clase = defaultdict(Counter)
    total_palabras_por_clase = Counter()
    vocabulario = set()

    for texto, etiqueta in ejemplos:
        conteo_clases[etiqueta] += 1
        for palabra in tokenizar(texto):
            conteo_palabras_por_clase[etiqueta][palabra] += 1
            total_palabras_por_clase[etiqueta] += 1
            vocabulario.add(palabra)

    total_ejemplos = sum(conteo_clases.values())

    return {
        "clases": list(conteo_clases.keys()),
        "prob_clase": {c: conteo_clases[c] / total_ejemplos for c in conteo_clases},
        "conteo_palabras_por_clase": {c: dict(conteo_palabras_por_clase[c]) for c in conteo_clases},
        "total_palabras_por_clase": dict(total_palabras_por_clase),
        "vocabulario": list(vocabulario),
    }


def predecir(modelo, texto):
    """Devuelve la clase (Positivo/Negativo) con mayor probabilidad para el texto dado."""
    palabras = tokenizar(texto)
    tam_vocabulario = len(modelo["vocabulario"])

    mejor_clase = modelo["clases"][0]
    mejor_puntaje = float("-inf")

    for clase in modelo["clases"]:
        puntaje = math.log(modelo["prob_clase"][clase])
        conteo_clase = modelo["conteo_palabras_por_clase"][clase]
        total_clase = modelo["total_palabras_por_clase"][clase]

        for palabra in palabras:
            conteo_palabra = conteo_clase.get(palabra, 0)
            prob_palabra = (conteo_palabra + 1) / (total_clase + tam_vocabulario)
            puntaje += math.log(prob_palabra)

        if puntaje > mejor_puntaje:
            mejor_puntaje = puntaje
            mejor_clase = clase

    return mejor_clase


def guardar_modelo(modelo, ruta):
    with open(ruta, "w", encoding="utf-8") as archivo:
        json.dump(modelo, archivo, ensure_ascii=False)


def cargar_modelo(ruta):
    with open(ruta, "r", encoding="utf-8") as archivo:
        return json.load(archivo)
