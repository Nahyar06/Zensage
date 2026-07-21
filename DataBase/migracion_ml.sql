-- Migración para agregar análisis de sentimiento (Machine Learning) al diario emocional.
-- Ejecutar UNA VEZ sobre la base de datos DBzensage ya existente.

USE DBzensage;

ALTER TABLE diario_emociones
    ADD COLUMN sentimiento   VARCHAR(20) NULL COMMENT 'POS, NEG o NEU, calculado por el modelo de NLP',
    ADD COLUMN nivel_alerta  VARCHAR(20) NULL COMMENT 'Normal, Seguimiento o Prioritario',
    ADD COLUMN fecha_analisis TIMESTAMP NULL COMMENT 'Cuándo se procesó la nota; NULL = pendiente de analizar';
