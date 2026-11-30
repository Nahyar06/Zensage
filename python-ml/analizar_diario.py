"""
Analizador de sentimiento para el Diario Emocional de ZenSage.

Usa el modelo Naive Bayes ya entrenado (ejecutar entrenar_modelo.py primero)
para clasificar las notas nuevas del diario como Positivo o Negativo, y lo
combina con una revisión de palabras clave de riesgo para asignar un
nivel_alerta: Normal, Seguimiento o Prioritario.

IMPORTANTE — límites de esta herramienta:
Este análisis es un apoyo para priorizar el seguimiento, NO un diagnóstico
clínico. Un "nivel_alerta = Prioritario" significa "un profesional debería
revisar esta nota pronto", no que el sistema haya diagnosticado nada.
El modelo puede fallar (falsos positivos y falsos negativos) y nunca debe
sustituir la revisión de una persona capacitada (psicólogo/tutor).
"""

import os
import sys
from datetime import datetime

import mysql.connector

from modelo_bayesiano import predecir, cargar_modelo

DB_CONFIG = {
    "host": os.getenv("MYSQLHOST", os.getenv("DB_HOST", "localhost")),
    "port": int(os.getenv("MYSQLPORT", os.getenv("DB_PORT", "3306"))),
    "user": os.getenv("MYSQLUSER", os.getenv("DB_USER", "root")),
    "password": os.getenv("MYSQLPASSWORD", os.getenv("DB_PASS", "")),
    "database": os.getenv("MYSQLDATABASE", os.getenv("DB_NAME", "DBzensage")),
    "charset": "utf8mb4",
}

CARPETA_SCRIPT = os.path.dirname(os.path.abspath(__file__))
RUTA_MODELO = os.path.join(CARPETA_SCRIPT, "model.json")

FRASES_RIESGO = [
    "no puedo más",
    "no aguanto más",
    "no vale la pena seguir",
    "quiero desaparecer",
    "quiero rendirme",
    "no le importo a nadie",
]


def detectar_riesgo(texto: str) -> bool:
    texto_normalizado = texto.lower()
    return any(frase in texto_normalizado for frase in FRASES_RIESGO)


def mapear_nivel_alerta(sentimiento: str, hay_riesgo: bool) -> str:
    if hay_riesgo:
        return "Prioritario"
    if sentimiento == "Negativo":
        return "Seguimiento"
    return "Normal"


def main() -> int:
    if not os.path.exists(RUTA_MODELO):
        print("No se encontró el modelo entrenado. Ejecuta primero: py entrenar_modelo.py")
        return 1

    modelo = cargar_modelo(RUTA_MODELO)

    try:
        conexion = mysql.connector.connect(**DB_CONFIG)
    except mysql.connector.Error as err:
        print(f"Error de conexión a la base de datos: {err}")
        return 1

    cursor_lectura = conexion.cursor(dictionary=True)
    cursor_lectura.execute(
        """
        SELECT id_diario, nota_estudiante
        FROM diario_emociones
        WHERE fecha_analisis IS NULL
          AND nota_estudiante IS NOT NULL
          AND TRIM(nota_estudiante) != ''
        """
    )
    notas = cursor_lectura.fetchall()
    cursor_lectura.close()

    if not notas:
        print("No hay notas nuevas para analizar.")
        conexion.close()
        return 0

    cursor_escritura = conexion.cursor()
    procesadas = 0
    prioritarias = 0

    for nota in notas:
        texto = nota["nota_estudiante"]

        sentimiento = predecir(modelo, texto)
        hay_riesgo = detectar_riesgo(texto)
        nivel_alerta = mapear_nivel_alerta(sentimiento, hay_riesgo)

        if nivel_alerta == "Prioritario":
            prioritarias += 1

        cursor_escritura.execute(
            """
            UPDATE diario_emociones
            SET sentimiento = %s, nivel_alerta = %s, fecha_analisis = %s
            WHERE id_diario = %s
            """,
            (sentimiento, nivel_alerta, datetime.now(), nota["id_diario"]),
        )
        procesadas += 1

    conexion.commit()
    cursor_escritura.close()
    conexion.close()

    print(f"Analizadas {procesadas} nota(s). {prioritarias} marcada(s) como Prioritario.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
