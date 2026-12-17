-- comics.sql — Base de datos de la colección de cómics de Carlos (BK Programación)
--
-- Se puede ejecutar todas las veces que se quiera: borra la base de datos y la vuelve a crear con los datos de
-- ejemplo. En phpMyAdmin: pestaña Importar (o SQL y pegar el contenido). En la terminal:
--     mysql -u root -p < comics.sql
-- (en algunos XAMPP el puerto es el 3307: mysql -u root -p -P 3307 < comics.sql)

DROP DATABASE IF EXISTS comics;
CREATE DATABASE comics CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comics;

-- Editoriales: el nombre no se puede repetir
CREATE TABLE editoriales (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    CONSTRAINT uq_editoriales_nombre UNIQUE (nombre)
) ENGINE=InnoDB;

-- Cómics: cada uno es UN número de una serie (Sandman nº 3) de una editorial.
--  - UNIQUE (titulo, numero, editorial): no puede estar dos veces el mismo cómic (error 1062 al insertarlo).
--    Con la intercalación utf8mb4_unicode_ci, "Blacksad" y "BLACKSAD" se consideran iguales.
--  - ON DELETE RESTRICT: no se puede borrar una editorial que tenga cómics (error 1451).
--  - Los CHECK los comprueba MariaDB desde la versión 10.2 (error 4025 si no se cumplen).
CREATE TABLE comics (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    numero INT UNSIGNED NOT NULL DEFAULT 1,
    editorial INT UNSIGNED NOT NULL,
    anio SMALLINT UNSIGNED NOT NULL,
    precio DECIMAL(6,2) NOT NULL,
    leido TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT uq_comics_titulo_numero_editorial UNIQUE (titulo, numero, editorial),
    CONSTRAINT fk_comics_editorial FOREIGN KEY (editorial) REFERENCES editoriales (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT ck_comics_numero CHECK (numero >= 1),
    CONSTRAINT ck_comics_precio CHECK (precio >= 0)
) ENGINE=InnoDB;

INSERT INTO editoriales (id, nombre) VALUES
    (1, 'Astiberri'),
    (2, 'Demo Editorial'),
    (3, 'ECC Ediciones'),
    (4, 'Norma Editorial'),
    (5, 'Panini Cómics');

INSERT INTO comics (id, titulo, numero, editorial, anio, precio, leido) VALUES
    (1, 'Sandman', 1, 3, 2016, 35.00, 1),
    (2, 'Sandman', 2, 3, 2016, 35.00, 1),
    (3, 'Sandman', 3, 3, 2017, 35.00, 0),
    (4, 'Sandman', 4, 3, 2017, 35.00, 0),
    (5, 'Sandman', 5, 3, 2018, 35.00, 0),
    (6, 'Batman: Año uno', 1, 3, 2018, 15.95, 1),
    (7, 'Batman: La broma asesina', 1, 3, 2019, 14.50, 1),
    (8, 'Watchmen', 1, 3, 2019, 45.00, 1),
    (9, 'V de Vendetta', 1, 3, 2020, 32.00, 0),
    (10, 'Superman: Hijo rojo', 1, 3, 2021, 22.00, 0),
    (11, 'Liga de la Justicia', 1, 3, 2022, 3.50, 0),
    (12, 'Liga de la Justicia', 2, 3, 2022, 3.50, 0),
    (13, 'Blacksad', 1, 4, 2000, 16.00, 1),
    (14, 'Blacksad', 2, 4, 2003, 16.00, 1),
    (15, 'Blacksad', 3, 4, 2005, 16.00, 0),
    (16, 'Akira', 1, 4, 2019, 30.00, 1),
    (17, 'Persépolis', 1, 4, 2007, 29.00, 1),
    (18, 'La casa', 1, 1, 2015, 20.00, 1),
    (19, 'El arte de volar', 1, 1, 2009, 22.00, 0),
    (20, 'Los surcos del azar', 1, 1, 2013, 30.00, 0),
    (21, 'As aventuras de Brétema', 1, 2, 2021, 12.50, 1),
    (22, 'As aventuras de Brétema', 2, 2, 2022, 12.50, 0),
    (23, 'Lendas do Morrazo', 1, 2, 2023, 18.00, 0),
    (24, 'Spiderman', 1, 5, 2023, 4.50, 1),
    (25, 'Los Vengadores', 1, 5, 2024, 4.95, 0);

-- Usuario de la aplicación: solo tiene permisos sobre esta base de datos
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON comics.* TO 'gestor'@'localhost';
