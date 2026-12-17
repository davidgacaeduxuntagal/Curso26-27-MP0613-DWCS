-- biblioteca.sql
--  Base de datos de la TAREA-04 MEDIA: Biblioteca del instituto.
--  Ejecútalo en phpMyAdmin (pestaña SQL) o desde la terminal:
--      mysql -u root -p < biblioteca.sql
--  ¡CUIDADO! Borra la base de datos "biblioteca" si ya existe y la vuelve a crear con los datos de ejemplo:
--  sirve para empezar de cero cuando quieras.
--  Los ISBN son inventados, pero tienen el dígito de control correcto.

-- 1.- La base de datos
DROP DATABASE IF EXISTS biblioteca;
CREATE DATABASE biblioteca DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE biblioteca;

-- 2.- Las tablas
CREATE TABLE generos (
    cod    VARCHAR(3)   PRIMARY KEY,
    nombre VARCHAR(50)  NOT NULL
) ENGINE = InnoDB;

CREATE TABLE libros (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    isbn        CHAR(13)          NOT NULL UNIQUE,          -- solo los 13 dígitos, sin guiones
    titulo      VARCHAR(150)      NOT NULL,
    autor       VARCHAR(100)      NOT NULL,
    genero      VARCHAR(3)        NOT NULL,
    anio        SMALLINT          NULL,                     -- año de publicación (puede no saberse)
    ejemplares  TINYINT UNSIGNED  NOT NULL,                 -- cuántos tiene la biblioteca
    disponibles TINYINT UNSIGNED  NOT NULL,                 -- cuántos están en la estantería (no prestados)
    CONSTRAINT fk_libro_genero FOREIGN KEY (genero) REFERENCES generos (cod) ON UPDATE CASCADE,
    CONSTRAINT ck_disponibles CHECK (disponibles <= ejemplares)
) ENGINE = InnoDB;

CREATE TABLE prestamos (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    libro            INT          NOT NULL,
    lector           VARCHAR(80)  NOT NULL,
    fecha_prestamo   DATE         NOT NULL,
    fecha_devolucion DATE         NULL,                     -- NULL = todavía no se ha devuelto
    CONSTRAINT fk_prestamo_libro FOREIGN KEY (libro) REFERENCES libros (id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.- El usuario de la aplicación (solo puede trabajar con esta base de datos)
CREATE USER IF NOT EXISTS bibliotecario@'localhost' IDENTIFIED BY 'secreto';
GRANT SELECT, INSERT, UPDATE, DELETE ON biblioteca.* TO bibliotecario@'localhost';

-- 4.- Datos de ejemplo
INSERT INTO generos (cod, nombre) VALUES
    ('NOV', 'Novela'),
    ('POE', 'Poesía'),
    ('TEA', 'Teatro'),
    ('INF', 'Informática'),
    ('CIE', 'Divulgación científica'),
    ('COM', 'Cómic');

INSERT INTO libros (isbn, titulo, autor, genero, anio, ejemplares, disponibles) VALUES
    ('9788497593120', 'Cantares gallegos', 'Rosalía de Castro', 'POE', 1863, 3, 3),
    ('9788420674711', 'La casa de Bernarda Alba', 'Federico García Lorca', 'TEA', 1945, 4, 3),
    ('9788412345605', 'Aprende PHP en un fin de semana', 'Uxía Pereira', 'INF', 2023, 2, 2),
    ('9788441557239', 'Bases de datos con MySQL', 'Brais Otero', 'INF', 2021, 5, 4),
    ('9788491814337', 'Memorias de un niño de aldea', 'Xosé Neira Vilas', 'NOV', 1961, 2, 2),
    ('9788466379021', 'Breve historia del tiempo', 'Stephen Hawking', 'CIE', 1988, 1, 1),
    ('9788417075422', 'Arrugas', 'Paco Roca', 'COM', 2007, 2, 2),
    ('9788498380453', 'El Lazarillo de Tormes', 'Anónimo', 'NOV', NULL, 6, 6);

INSERT INTO prestamos (libro, lector, fecha_prestamo, fecha_devolucion) VALUES
    (2, 'Ana López Rial', '2025-10-01', NULL),
    (4, 'Iago Castro Sanmartín', '2025-10-03', NULL),
    (1, 'Ana López Rial', '2025-09-15', '2025-09-29');
