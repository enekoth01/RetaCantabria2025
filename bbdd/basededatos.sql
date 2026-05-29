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
    ('visitante1', 'visitante1@email.com', 'visitante', 'visitante1'),
    ('admin1', 'admin1@email.com', 'administrador', 'admin1'),
    ('alumno2', 'alumno2@email.com', 'alumno', 'alumno2');

INSERT INTO clases (nombre, usuario_profesor, horario) VALUES
    ('Pintura al óleo', 1, 'Lunes 10:00-12:00'),
    ('Anatomia 1', 2, 'Martes 16:00-18:00'),
    ('Nivel Basico', 3, 'Martes 16:00-18:00'),
    ('Nivel Medio', 3, 'Lunes 16:00-18:00'),
    ('Nivel Avanzado', 3, 'Miercoles 16:00-18:00'),
    ('Teoria de Color', 2, 'Miercoles 16:00-18:00'),
    ('Anatomia 2', 2, 'Martes 19:00-21:00');


INSERT INTO materiales (nombre, descripcion) VALUES
    ('Pintura óleo roja', 'Tubo 200ml'),
    ('Pinceles cerda', 'Juego de 3 pinceles'),
    ('Lienzo 40x50', 'Lienzo de algodón');


INSERT INTO grupos (nombre, clase_id) VALUES
    ('Grupo A', 1),
    ('Grupo B', 1),
    ('Grupo C', 2),
    ('Grupo C', 3),
    ('Grupo C', 4);

INSERT INTO tarea (usuario_id, clase_id, tarea, nota) VALUES
    (4, 1, 'Primer ejercicio de sombras', 8.5),
    (7, 2, 'Primer ejercicio de sombras', 7.0);
