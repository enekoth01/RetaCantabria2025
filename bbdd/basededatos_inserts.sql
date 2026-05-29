CREATE DATABASE IF NOT EXISTS academia;
USE academia;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    rol ENUM('visitante', 'maestro', 'alumno', 'administrador') NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS clases (
    id_clase INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    usuario_profesor INT NOT NULL,
    horario VARCHAR(100) NOT NULL,
    FOREIGN KEY (usuario_profesor) REFERENCES usuarios(id_usuario)
);

CREATE TABLE IF NOT EXISTS materiales (
    id_material INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

CREATE TABLE IF NOT EXISTS grupos (
    id_grupo INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    clase_id INT NOT NULL,
    FOREIGN KEY (clase_id) REFERENCES clases(id_clase)
);

CREATE TABLE IF NOT EXISTS tarea (
    id_tarea INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    clase_id INT NOT NULL,
    tarea TEXT NOT NULL,
    nota DECIMAL(4,2),
    fecha_entrega DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (clase_id) REFERENCES clases(id_clase)
);


CREATE TABLE IF NOT EXISTS grupo_usuarios (
    grupo_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha_inscripcion DATE DEFAULT (CURRENT_DATE),
    PRIMARY KEY (grupo_id, usuario_id),
    FOREIGN KEY (grupo_id) REFERENCES grupos(id_grupo),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario)
);

CREATE TABLE IF NOT EXISTS clase_materiales (
    clase_id INT NOT NULL,
    material_id INT NOT NULL,
    cantidad INT DEFAULT 1,
    PRIMARY KEY (clase_id, material_id),
    FOREIGN KEY (clase_id) REFERENCES clases(id_clase),
    FOREIGN KEY (material_id) REFERENCES materiales(id_material)
);

INSERT INTO usuarios (nombre, email, rol, contrasena) VALUES
    ('profesor1', 'profesor1@academia.com', 'maestro', 'profesor1'),
    ('profesor2', 'profesor2@academia.com', 'maestro', 'profesor2'),
    ('profesor3', 'profesor3@academia.com', 'maestro', 'profesor3'),
    ('alumno1', 'alumno1@email.com', 'alumno', 'alumno1'),
    ('alumno2', 'alumno2@email.com', 'alumno', 'alumno2'),
    ('alumno3', 'alumno3@email.com', 'alumno', 'alumno3'),
    ('visitante1', 'visitante1@email.com', 'visitante', 'visitante1'),
    ('admin1', 'admin1@email.com', 'administrador', 'admin1');

INSERT INTO clases (nombre, usuario_profesor, horario) VALUES
    ('Pintura al óleo', 1, 'Lunes 10:00-12:00'),
    ('Anatomía 1', 2, 'Martes 16:00-18:00'),
    ('Nivel Básico', 3, 'Martes 16:00-18:00'),
    ('Nivel Medio', 3, 'Miércoles 16:00-18:00'),
    ('Nivel Avanzado', 3, 'Jueves 16:00-18:00'),
    ('Teoría de Color', 2, 'Miércoles 16:00-18:00'),
    ('Anatomía 2', 2, 'Jueves 19:00-21:00');

INSERT INTO materiales (nombre, descripcion) VALUES
    ('Pintura óleo roja', 'Tubo 200ml'),
    ('Pinceles cerda', 'Juego de 3 pinceles'),
    ('Lienzo 40x50', 'Lienzo de algodón');

INSERT INTO grupos (nombre, clase_id) VALUES
    ('Grupo A', 1),  -- Pintura al óleo
    ('Grupo B', 1),  -- Pintura al óleo
    ('Grupo C', 2),  -- Anatomía 1
    ('Grupo D', 3),  -- Nivel Básico
    ('Grupo E', 4);  -- Nivel Medio

INSERT INTO grupo_usuarios (grupo_id, usuario_id) VALUES
    (1, 4),  -- alumno1 -> Grupo A
    (2, 5),  -- alumno2 -> Grupo B
    (3, 6),  -- alumno3 -> Grupo C
    (4, 4),  -- alumno1 -> Grupo D
    (5, 5);  -- alumno2 -> Grupo E

INSERT INTO clase_materiales (clase_id, material_id, cantidad) VALUES
    (1, 1, 1),  -- Pintura al óleo -> Pintura óleo roja
    (1, 2, 3),  -- Pintura al óleo -> Pinceles cerda
    (1, 3, 2),  -- Pintura al óleo -> Lienzo 40x50
    (3, 2, 2);  -- Nivel Básico -> Pinceles cerda

INSERT INTO tarea (usuario_id, clase_id, tarea, nota) VALUES
    (4, 1, 'Primer ejercicio de sombras', 8.5),  -- alumno1 -> Pintura al óleo
    (5, 1, 'Primer ejercicio de sombras', 7.0),  -- alumno2 -> Pintura al óleo
    (6, 2, 'Ejercicio anatomía', 9.0),          -- alumno3 -> Anatomía 1
    (4, 3, 'Nivel básico: práctica', 8.0);      -- alumno1 -> Nivel Básico
