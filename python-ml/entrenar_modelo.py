"""
Entrenamiento del clasificador de sentimiento — Algoritmo de Clasificación
Bayesiana (Naive Bayes), implementado en Python puro para evitar bloqueos
de Windows con archivos binarios compilados.

Ejecutar UNA VEZ (o cada vez que amplíes dataset_entrenamiento.csv):
    py entrenar_modelo.py
"""

import csv
import random

from modelo_bayesiano import entrenar, predecir, guardar_modelo


def cargar_dataset(ruta):
    ejemplos = []
    with open(ruta, encoding="utf-8") as archivo:
        lector = csv.DictReader(archivo)
        for fila in lector:
            ejemplos.append((fila["texto"], fila["sentimiento"]))
    return ejemplos


def dividir_train_test(ejemplos, proporcion_test=0.2, semilla=42):
    """
    División estratificada: separa los ejemplos por clase antes de repartir,
    para garantizar que el conjunto de prueba tenga una proporción similar
    de cada clase (evita que, por azar, la prueba quede sin ejemplos de
    alguna clase, algo fácil de que ocurra con datasets pequeños).
    """
    aleatorio = random.Random(semilla)
    ejemplos_por_clase = {}
    for texto, etiqueta in ejemplos:
        ejemplos_por_clase.setdefault(etiqueta, []).append((texto, etiqueta))

    entrenamiento, prueba = [], []
    for etiqueta, grupo in ejemplos_por_clase.items():
        grupo = grupo[:]
        aleatorio.shuffle(grupo)
        corte = max(1, int(len(grupo) * (1 - proporcion_test)))
        entrenamiento.extend(grupo[:corte])
        prueba.extend(grupo[corte:])

    aleatorio.shuffle(entrenamiento)
    aleatorio.shuffle(prueba)
    return entrenamiento, prueba


def main():
    ejemplos = cargar_dataset("dataset_entrenamiento.csv")
    entrenamiento, prueba = dividir_train_test(ejemplos)

    modelo = entrenar(entrenamiento)

    clases = modelo["clases"]
    matriz = {real: {pred: 0 for pred in clases} for real in clases}
    aciertos = 0

    for texto, etiqueta_real in prueba:
        etiqueta_predicha = predecir(modelo, texto)
        matriz[etiqueta_real][etiqueta_predicha] += 1
        if etiqueta_predicha == etiqueta_real:
            aciertos += 1

    exactitud = aciertos / len(prueba) if prueba else 0

    print("=== Resultados de evaluación (Algoritmo de Clasificación Bayesiana) ===")
    print(f"Ejemplos de entrenamiento: {len(entrenamiento)} | Ejemplos de prueba: {len(prueba)}")
    print(f"Exactitud (accuracy): {exactitud:.2f}")
    print()
    print("Matriz de confusión (filas = real, columnas = predicho):")
    print("          " + "  ".join(f"{c:>12}" for c in clases))
    for real in clases:
        fila = "  ".join(f"{matriz[real][pred]:>12}" for pred in clases)
        print(f"{real:>10}  {fila}")

    # Reentrenamos con TODOS los datos para el modelo final que se usará
    # en producción; la evaluación de arriba ya cumplió su propósito.
    modelo_final = entrenar(ejemplos)
    guardar_modelo(modelo_final, "model.json")

    print()
    print("Modelo guardado en model.json")


if __name__ == "__main__":
    main()
