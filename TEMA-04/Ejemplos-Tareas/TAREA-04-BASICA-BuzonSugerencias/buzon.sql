-- buzon.sql
--  Base de datos de la TAREA-04 BÁSICA: Buzón de sugerencias del IES de Rodeira.
--  Ejecútalo en phpMyAdmin (Importar, o pegándolo en la pestaña SQL) o desde la terminal:
--      mysql -u root -p < buzon.sql
--  ¡CUIDADO! Borra la base de datos "buzon" si ya existe y la vuelve a crear con los datos de ejemplo:
--  sirve para empezar de cero cuando quieras.

-- 1.- La base de datos
DROP DATABASE IF EXISTS buzon;
CREATE DATABASE buzon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE buzon;

-- 2.- Las tablas
CREATE TABLE departamentos (
    codigo VARCHAR(3)  PRIMARY KEY,                          -- BIB, CAF, INF...
    nombre VARCHAR(60) NOT NULL UNIQUE
) ENGINE = InnoDB;

CREATE TABLE sugerencias (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    departamento VARCHAR(3)        NOT NULL,
    autor        VARCHAR(60)       NULL,                     -- NULL = sugerencia anónima
    texto        TEXT              NOT NULL,                 -- de 10 a 500 caracteres (lo comprueba PHP)
    valoracion   TINYINT UNSIGNED  NOT NULL,                 -- de 1 a 5 estrellas: urgencia o importancia
    fecha        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,   -- si no se indica, la de ahora
    votos        INT UNSIGNED      NOT NULL DEFAULT 0,       -- cuántas veces se ha pulsado "+1"
    CONSTRAINT fk_sugerencia_departamento FOREIGN KEY (departamento) REFERENCES departamentos (codigo)
        ON UPDATE CASCADE,
    CONSTRAINT ck_valoracion CHECK (valoracion BETWEEN 1 AND 5)
) ENGINE = InnoDB;

-- 3.- Datos de ejemplo
INSERT INTO departamentos (codigo, nombre) VALUES
    ('BIB', 'Biblioteca'),
    ('CAF', 'Cafetería'),
    ('CON', 'Conserjería'),
    ('INF', 'Aulas de informática'),
    ('MAN', 'Mantenimiento y limpieza'),
    ('SEC', 'Secretaría');

INSERT INTO sugerencias (departamento, autor, texto, valoracion, fecha, votos) VALUES
    ('CAF', 'Uxía Pereira', 'Estaría bien tener bocadillos vegetales y alguna opción sin gluten en la cafetería.', 4, '2026-09-22 10:35:00', 7),
    ('BIB', NULL, 'Ampliar el horario de la biblioteca por la tarde en las semanas de exámenes.', 5, '2026-09-30 17:10:00', 12),
    ('INF', 'Brais Otero', 'Los ordenadores del aula 12 tardan más de cinco minutos en arrancar: habría que cambiarles el disco por un SSD.', 3, '2026-10-06 09:05:00', 4),
    ('MAN', 'Antía Vázquez', 'Hay dos fluorescentes fundidos en el pasillo de la 2ª planta & otro en el baño de chicas.', 2, '2026-10-14 12:40:00', 1),
    ('CON', NULL, 'Poner en la entrada un tablón con las clases que se suspenden cada día.', 4, '2026-10-21 08:20:00', 3),
    ('SEC', 'Iago Castro', 'Que se pueda pedir el certificado de notas por correo electrónico, sin tener que venir a secretaría.', 5, '2026-11-03 11:15:00', 9),
    ('CAF', NULL, 'Los microondas de la cafetería no dan abasto a la hora de comer: harían falta dos más.', 3, '2026-11-12 14:05:00', 0),
    ('BIB', 'Lucía Fernández', 'Me encantaría un club de lectura de novela gráfica los jueves en el recreo.', 4, '2026-11-25 10:50:00', 1);

-- 4.- El usuario de la aplicación (solo puede trabajar con esta base de datos)
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON buzon.* TO 'gestor'@'localhost';
