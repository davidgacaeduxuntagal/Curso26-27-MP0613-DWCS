-- notas.sql
--  Base de datos de la TAREA-04 BÁSICA: Notas de los módulos del ciclo DAW (IES de Rodeira).
--  Ejecútalo en phpMyAdmin (Importar, o pestaña SQL) o desde la terminal:
--      mysql -u root -p < notas.sql
--  ¡CUIDADO! Borra la base de datos "notas" si ya existe y la vuelve a crear con los datos de ejemplo:
--  sirve para empezar de cero cuando quieras.
--  Los alumnos y sus correos son inventados.

-- 1.- La base de datos
DROP DATABASE IF EXISTS notas;
CREATE DATABASE notas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE notas;

-- 2.- Las tablas
CREATE TABLE modulos (
    codigo CHAR(6)            PRIMARY KEY,               -- código oficial del módulo: 'MP0613'
    nombre VARCHAR(80)        NOT NULL,
    curso  TINYINT UNSIGNED   NOT NULL,                  -- 1.º o 2.º del ciclo
    horas  SMALLINT UNSIGNED  NOT NULL,
    CONSTRAINT ck_modulo_curso CHECK (curso IN (1, 2))
) ENGINE = InnoDB;

CREATE TABLE alumnos (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nombre    VARCHAR(40)   NOT NULL,
    apellidos VARCHAR(80)   NOT NULL,
    email     VARCHAR(100)  NOT NULL UNIQUE
) ENGINE = InnoDB;

CREATE TABLE notas (
    alumno     INT               NOT NULL,
    modulo     CHAR(6)           NOT NULL,
    evaluacion TINYINT UNSIGNED  NOT NULL,               -- 1, 2 o 3
    nota       DECIMAL(4,2)      NULL,                   -- de 0,00 a 10,00; NULL = no presentado (NP)
    PRIMARY KEY (alumno, modulo, evaluacion),            -- una sola nota por alumno, módulo y evaluación
    CONSTRAINT fk_nota_alumno FOREIGN KEY (alumno) REFERENCES alumnos (id) ON DELETE CASCADE,
    CONSTRAINT fk_nota_modulo FOREIGN KEY (modulo) REFERENCES modulos (codigo) ON UPDATE CASCADE,
    CONSTRAINT ck_nota_evaluacion CHECK (evaluacion BETWEEN 1 AND 3),
    CONSTRAINT ck_nota_rango CHECK (nota BETWEEN 0 AND 10)  -- con NULL el CHECK no falla: NP está permitido
) ENGINE = InnoDB;

-- 3.- Datos de ejemplo
INSERT INTO modulos (codigo, nombre, curso, horas) VALUES
    ('MP0373', 'Lenguajes de marcas y sistemas de gestión de información', 1, 133),
    ('MP0484', 'Bases de datos', 1, 187),
    ('MP0485', 'Programación', 1, 240),
    ('MP0612', 'Desarrollo web en entorno cliente', 2, 157),
    ('MP0613', 'Desarrollo web en entorno servidor', 2, 175),
    ('MP0614', 'Despliegue de aplicaciones web', 2, 88);

-- alumnos 1 a 6: primer curso; 7 a 12: segundo curso
INSERT INTO alumnos (id, nombre, apellidos, email) VALUES
    (1, 'Uxía', 'Pereira Souto', 'uxia.pereira@iesrodeira.example'),
    (2, 'Brais', 'Otero Lema', 'brais.otero@iesrodeira.example'),
    (3, 'Antía', 'Castro Varela', 'antia.castro@iesrodeira.example'),
    (4, 'Iago', 'Fernández Rial', 'iago.fernandez@iesrodeira.example'),
    (5, 'Xián', 'Rodríguez Barreiro', 'xian.rodriguez@iesrodeira.example'),
    (6, 'Iria', 'López Fraga', 'iria.lopez@iesrodeira.example'),
    (7, 'Noa', 'Álvarez Couto', 'noa.alvarez@iesrodeira.example'),
    (8, 'Sabela', 'Martínez Cid', 'sabela.martinez@iesrodeira.example'),
    (9, 'Breixo', 'Varela Novo', 'breixo.varela@iesrodeira.example'),
    (10, 'Martiño', 'Vázquez Dopico', 'martino.vazquez@iesrodeira.example'),
    (11, 'Aldara', 'Gómez Piñeiro', 'aldara.gomez@iesrodeira.example'),
    (12, 'Anxo', 'Seoane Mouriño', 'anxo.seoane@iesrodeira.example');

-- (alumno, módulo, evaluación, nota); NULL = no presentado
INSERT INTO notas (alumno, modulo, evaluacion, nota) VALUES
    -- MP0373 Lenguajes de marcas (1.º)
    (1, 'MP0373', 1, 9.00), (1, 'MP0373', 2, 8.50), (1, 'MP0373', 3, 9.25),
    (2, 'MP0373', 1, 5.00), (2, 'MP0373', 2, 6.10), (2, 'MP0373', 3, 5.75),
    (3, 'MP0373', 1, 8.80), (3, 'MP0373', 2, 9.00), (3, 'MP0373', 3, 9.40),
    (4, 'MP0373', 1, 4.10), (4, 'MP0373', 2, NULL), (4, 'MP0373', 3, 3.00),
    (5, 'MP0373', 1, 6.25), (5, 'MP0373', 2, 5.40), (5, 'MP0373', 3, 6.00),
    (6, 'MP0373', 1, 7.00), (6, 'MP0373', 2, 7.80), (6, 'MP0373', 3, 8.10),
    -- MP0484 Bases de datos (1.º)
    (1, 'MP0484', 1, 7.50), (1, 'MP0484', 2, 8.00), (1, 'MP0484', 3, 8.75),
    (2, 'MP0484', 1, 4.00), (2, 'MP0484', 2, 5.25), (2, 'MP0484', 3, 6.00),
    (3, 'MP0484', 1, 9.00), (3, 'MP0484', 2, 9.50), (3, 'MP0484', 3, 10.00),
    (4, 'MP0484', 1, 3.25), (4, 'MP0484', 2, NULL), (4, 'MP0484', 3, NULL),
    (5, 'MP0484', 1, 5.00), (5, 'MP0484', 2, 4.50), (5, 'MP0484', 3, 5.75),
    (6, 'MP0484', 1, 6.40), (6, 'MP0484', 2, 7.10), (6, 'MP0484', 3, 6.90),
    -- MP0485 Programación (1.º)
    (1, 'MP0485', 1, 8.20), (1, 'MP0485', 2, 7.60), (1, 'MP0485', 3, 9.10),
    (2, 'MP0485', 1, 3.50), (2, 'MP0485', 2, 4.75), (2, 'MP0485', 3, 5.20),
    (3, 'MP0485', 1, 9.75), (3, 'MP0485', 2, 9.80), (3, 'MP0485', 3, 9.90),
    (4, 'MP0485', 1, 2.10), (4, 'MP0485', 2, 1.50), (4, 'MP0485', 3, NULL),
    (5, 'MP0485', 1, 5.50), (5, 'MP0485', 2, 6.00), (5, 'MP0485', 3, 4.80),
    (6, 'MP0485', 1, 6.00), (6, 'MP0485', 2, 5.90), (6, 'MP0485', 3, 7.25),
    -- MP0612 Desarrollo web en entorno cliente (2.º): Anxo no se ha presentado a ninguna evaluación
    (7, 'MP0612', 1, 7.75), (7, 'MP0612', 2, 8.25), (7, 'MP0612', 3, 8.00),
    (8, 'MP0612', 1, 5.25), (8, 'MP0612', 2, 4.50), (8, 'MP0612', 3, 5.50),
    (9, 'MP0612', 1, 6.00), (9, 'MP0612', 2, 6.50), (9, 'MP0612', 3, 7.00),
    (10, 'MP0612', 1, 9.00), (10, 'MP0612', 2, 9.25), (10, 'MP0612', 3, 9.75),
    (11, 'MP0612', 1, 4.75), (11, 'MP0612', 2, 5.00), (11, 'MP0612', 3, 6.25),
    (12, 'MP0612', 1, NULL), (12, 'MP0612', 2, NULL), (12, 'MP0612', 3, NULL),
    -- MP0613 Desarrollo web en entorno servidor (2.º)
    (7, 'MP0613', 1, 8.50), (7, 'MP0613', 2, 7.00), (7, 'MP0613', 3, 9.00),
    (8, 'MP0613', 1, 4.25), (8, 'MP0613', 2, 3.80), (8, 'MP0613', 3, 5.10),
    (9, 'MP0613', 1, 5.00), (9, 'MP0613', 2, 4.90), (9, 'MP0613', 3, NULL),
    (10, 'MP0613', 1, 9.25), (10, 'MP0613', 2, 10.00), (10, 'MP0613', 3, 9.50),
    (11, 'MP0613', 1, 6.75), (11, 'MP0613', 2, 5.50), (11, 'MP0613', 3, 6.00),
    (12, 'MP0613', 1, NULL), (12, 'MP0613', 2, NULL), (12, 'MP0613', 3, 2.00),
    -- MP0614 Despliegue de aplicaciones web (2.º): todavía no hay notas de la 3.ª evaluación
    (7, 'MP0614', 1, 6.50), (7, 'MP0614', 2, 7.00),
    (8, 'MP0614', 1, 5.00), (8, 'MP0614', 2, 5.75),
    (9, 'MP0614', 1, 4.00), (9, 'MP0614', 2, 5.50),
    (10, 'MP0614', 1, 8.75), (10, 'MP0614', 2, 9.00),
    (11, 'MP0614', 1, 7.25), (11, 'MP0614', 2, NULL),
    (12, 'MP0614', 1, NULL), (12, 'MP0614', 2, NULL);

-- 4.- El usuario de la aplicación (solo puede trabajar con esta base de datos)
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON notas.* TO 'gestor'@'localhost';
