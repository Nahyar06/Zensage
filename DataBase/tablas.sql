CREATE DATABASE IF NOT EXISTS DBzensage;

USE DBzensage;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    ciclo VARCHAR(20) NOT NULL,     
    genero VARCHAR(20) NOT NULL,    
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE test_beck_historial (
    id_test INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    puntaje_total INT NOT NULL,
    nivel_ansiedad VARCHAR(50) NOT NULL, 
    fecha_aplicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE test_beck_respuestas (
    id_respuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    numero_pregunta INT NOT NULL,     
    valor_respuesta INT NOT NULL,     
    dimension VARCHAR(50) NOT NULL,   
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE diario_emociones (
    id_diario INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    emocion_actual VARCHAR(50) NOT NULL, 
    nota_estudiante TEXT NULL,           
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sentimiento VARCHAR(20) NULL COMMENT 'POS, NEG o NEU, calculado por el modelo de NLP',
    nivel_alerta VARCHAR(20) NULL COMMENT 'Normal, Seguimiento o Prioritario',
    fecha_analisis TIMESTAMP NULL COMMENT 'Cuándo se procesó la nota; NULL = pendiente de analizar',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE modulos_bienestar (
    id_modulo INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    categoria VARCHAR(50) NOT NULL,      
    contenido_url VARCHAR(255) NULL       
) ENGINE=InnoDB;