-- barbaio.sql — Base de datos de la carta del Bar Baio (Rúa do Porto)
--
-- Se puede ejecutar todas las veces que haga falta: borra la base de datos y la vuelve a crear con los datos de
-- ejemplo. Desde phpMyAdmin (Importar) o desde la terminal: mysql -u root -p < barbaio.sql

DROP DATABASE IF EXISTS barbaio;
CREATE DATABASE barbaio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barbaio;

-- Secciones de la carta. "orden" decide en qué posición sale cada una (no el id, que es el orden de alta).
CREATE TABLE categorias (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(40)      NOT NULL UNIQUE,
    orden  TINYINT UNSIGNED NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Platos. vegetariano y disponible son "booleanos" de MySQL: TINYINT con 0 (no) o 1 (sí).
CREATE TABLE platos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(80)  NOT NULL UNIQUE,
    descripcion VARCHAR(255) NOT NULL DEFAULT '',
    precio      DECIMAL(6,2) NOT NULL,
    categoria   INT UNSIGNED NOT NULL,
    vegetariano TINYINT(1)   NOT NULL DEFAULT 0,
    disponible  TINYINT(1)   NOT NULL DEFAULT 1,
    CONSTRAINT ck_platos_precio CHECK (precio >= 0),
    CONSTRAINT ck_platos_vegetariano CHECK (vegetariano IN (0, 1)),
    CONSTRAINT ck_platos_disponible CHECK (disponible IN (0, 1)),
    CONSTRAINT fk_platos_categoria FOREIGN KEY (categoria) REFERENCES categorias (id)
) ENGINE=InnoDB;

-- Las categorías se dieron de alta en cualquier orden: la carta se ordena por la columna "orden".
INSERT INTO categorias (id, nombre, orden) VALUES
    (1, 'Postres', 5),
    (2, 'Entrantes', 1),
    (3, 'Carnes', 4),
    (4, 'Raciones', 2),
    (5, 'Pescados y mariscos', 3),
    (6, 'Sugerencias de temporada', 6);

INSERT INTO platos (nombre, descripcion, precio, categoria, vegetariano, disponible) VALUES
    -- Entrantes
    ('Caldo gallego', 'Grelos, patatas, alubias y un poco de unto, como el de la abuela', 5.50, 2, 0, 1),
    ('Pimientos de Padrón', 'Unos pican y otros no. Fritos con sal gorda', 6.50, 2, 1, 1),
    ('Ensalada de tomate del país', 'Tomate de la huerta con cebolla, aceite de oliva y orégano', 7.00, 2, 1, 1),
    ('Croquetas caseras de lacón', 'Ocho croquetas cremosas hechas en casa', 8.50, 2, 0, 1),
    ('Empanada de zamburiñas', 'Masa de maíz rellena de zamburiñas y sofrito de cebolla', 9.00, 2, 0, 1),
    -- Raciones
    ('Tortilla de Betanzos', 'Jugosa, con patata y huevos camperos', 9.00, 4, 1, 1),
    ('Zorza con cachelos', 'Carne de cerdo adobada con pimentón y patatas cocidas', 9.50, 4, 0, 1),
    ('Raxo con patatas', 'Lomo de cerdo con ajo y perejil y patatas fritas', 10.50, 4, 0, 1),
    ('Pulpo á feira', 'Con cachelos, aceite de oliva, sal gorda y pimentón', 14.50, 4, 0, 1),
    ('Lacón con grelos', 'Con chorizo y cachelos. Solo en temporada', 12.00, 4, 0, 0),
    -- Pescados y mariscos
    ('Mejillones al vapor', 'Mejillones de la ría con un toque de limón', 8.00, 5, 0, 1),
    ('Navajas a la plancha', 'Con aceite de oliva, ajo y perejil', 13.50, 5, 0, 1),
    ('Merluza a la gallega', 'Con patatas, cebolla y ajada de pimentón', 16.00, 5, 0, 1),
    -- Carnes
    ('Churrasco de cerdo', 'Costilla a la brasa con patatas y pimientos', 11.00, 3, 0, 1),
    ('Entrecot de ternera gallega', 'Ternera gallega a la brasa (300 g) con patatas', 19.50, 3, 0, 1),
    -- Postres
    ('Requesón con miel', 'Requesón fresco con miel de brezo', 4.50, 1, 1, 1),
    ('Filloas con crema', 'Dos filloas rellenas de crema pastelera', 5.00, 1, 1, 1),
    ('Tarta de Santiago', 'Tarta de almendra con la cruz de Santiago', 5.00, 1, 1, 1),
    ('Queso de tetilla con membrillo', 'Queso de tetilla con dulce de membrillo casero', 6.00, 1, 1, 1),
    -- Sugerencias de temporada (ahora mismo no hay ninguna disponible)
    ('Lamprea a la bordelesa', 'Del río Miño, con arroz blanco. De enero a abril', 24.00, 6, 0, 0);

-- Usuario de la aplicación. La carta solo se lee: basta con el permiso SELECT (mínimo privilegio).
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT SELECT ON barbaio.* TO 'gestor'@'localhost';
