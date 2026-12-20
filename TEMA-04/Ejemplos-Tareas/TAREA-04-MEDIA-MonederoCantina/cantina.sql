-- cantina.sql — Base de datos del monedero electrónico de la cantina del IES de Rodeira
--
-- Se puede ejecutar todas las veces que haga falta: borra la base de datos y la crea de nuevo con los datos de
-- ejemplo. En phpMyAdmin: Importar (o pestaña SQL y pegar). En la terminal: mysql -u root -p < cantina.sql
--
-- Los saldos de ejemplo cuadran con los movimientos: saldo = recargas - compras de cada alumno.

DROP DATABASE IF EXISTS cantina;
CREATE DATABASE cantina CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cantina;

-- Alumnado con monedero. El CHECK impide que un saldo quede negativo aunque la aplicación se equivoque
CREATE TABLE alumnos (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80)  NOT NULL,
    curso  VARCHAR(20)  NOT NULL,
    saldo  DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT saldo_no_negativo CHECK (saldo >= 0)
) ENGINE=InnoDB;

-- Productos de la cantina. stock es UNSIGNED: tampoco puede quedar negativo
CREATE TABLE productos (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60)  NOT NULL UNIQUE,
    precio DECIMAL(5,2) NOT NULL,
    stock  INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT precio_positivo CHECK (precio > 0)
) ENGINE=InnoDB;

-- Historial del monedero: recargas (sin producto) y compras (con producto y cantidad).
-- El importe siempre es positivo: el tipo dice si suma o resta
CREATE TABLE movimientos (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    alumno   INT UNSIGNED NOT NULL,
    tipo     ENUM('recarga', 'compra') NOT NULL,
    importe  DECIMAL(6,2) NOT NULL,
    producto INT UNSIGNED NULL,
    cantidad TINYINT UNSIGNED NULL,
    fecha    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT importe_positivo CHECK (importe > 0),
    CONSTRAINT fk_movimiento_alumno FOREIGN KEY (alumno) REFERENCES alumnos (id),
    CONSTRAINT fk_movimiento_producto FOREIGN KEY (producto) REFERENCES productos (id)
) ENGINE=InnoDB;

INSERT INTO alumnos (id, nombre, curso, saldo) VALUES
    (1, 'Antía Fernández Rial',    '1º DAW',  12.50),
    (2, 'Brais Lorenzo Castro',    '1º DAW',   0.00),
    (3, 'Uxía Pereira Sanmartín',  '2º DAW',   4.00),
    (4, 'Iago Varela Souto',       '2º ASIR', 25.00),
    (5, 'Noa Rodríguez Piñeiro',   '1º SMR',   1.10),
    (6, 'Xián Domínguez Otero',    '2º SMR',   8.00),
    (7, 'Sabela Míguez Lago',      '1º ASIR',  0.00);

INSERT INTO productos (id, nombre, precio, stock) VALUES
    (1,  'Bocadillo de tortilla',    2.50, 12),
    (2,  'Bocadillo de jamón',       2.80,  8),
    (3,  'Napolitana de chocolate',  1.30,  6),
    (4,  'Zumo de naranja',          1.20,  2),
    (5,  'Agua (50 cl)',             0.80, 20),
    (6,  'Empanada de atún',         1.90,  1),
    (7,  'Croissant',                1.10,  0),
    (8,  'Pieza de fruta',           0.50, 15),
    (9,  'Café con leche',           1.00, 30),
    (10, 'Batido de cacao',          1.40,  5);

INSERT INTO movimientos (alumno, tipo, importe, producto, cantidad, fecha) VALUES
    -- Antía: 20,00 - (2,50 + 2,60 + 1,00 + 1,40) = 12,50
    (1, 'recarga', 20.00, NULL, NULL, '2026-10-05 08:40:00'),
    (1, 'compra',   2.50,    1,    1, '2026-10-05 11:05:00'),
    (1, 'compra',   2.60,    3,    2, '2026-10-19 11:02:00'),
    (1, 'compra',   1.00,    9,    1, '2026-11-09 08:55:00'),
    (1, 'compra',   1.40,   10,    1, '2026-11-23 11:10:00'),
    -- Brais: 5,00 - 5,00 = 0,00
    (2, 'recarga',  5.00, NULL, NULL, '2026-11-02 08:30:00'),
    (2, 'compra',   5.00,    1,    2, '2026-11-02 11:00:00'),
    -- Uxía: 10,00 - (1,90 + 2,00 + 0,80 + 1,30) = 4,00
    (3, 'recarga', 10.00, NULL, NULL, '2026-10-13 08:35:00'),
    (3, 'compra',   1.90,    6,    1, '2026-10-13 11:04:00'),
    (3, 'compra',   2.00,    9,    2, '2026-10-27 08:50:00'),
    (3, 'compra',   0.80,    5,    1, '2026-11-10 11:15:00'),
    (3, 'compra',   1.30,    3,    1, '2026-11-24 11:03:00'),
    -- Iago: (20,00 + 10,00 + 10,00) - 15,00 = 25,00 (14 movimientos: la ficha solo enseña los 10 últimos)
    (4, 'recarga', 20.00, NULL, NULL, '2026-09-15 08:30:00'),
    (4, 'compra',   1.00,    9,    1, '2026-09-15 08:45:00'),
    (4, 'compra',   2.50,    1,    1, '2026-09-22 11:00:00'),
    (4, 'compra',   0.80,    5,    1, '2026-09-29 11:01:00'),
    (4, 'recarga', 10.00, NULL, NULL, '2026-10-06 08:32:00'),
    (4, 'compra',   1.40,   10,    1, '2026-10-06 11:05:00'),
    (4, 'compra',   1.00,    9,    1, '2026-10-14 08:47:00'),
    (4, 'compra',   1.30,    3,    1, '2026-10-21 11:02:00'),
    (4, 'compra',   2.80,    2,    1, '2026-10-28 11:06:00'),
    (4, 'recarga', 10.00, NULL, NULL, '2026-11-04 08:31:00'),
    (4, 'compra',   0.50,    8,    1, '2026-11-04 11:00:00'),
    (4, 'compra',   1.00,    9,    1, '2026-11-12 08:44:00'),
    (4, 'compra',   0.80,    5,    1, '2026-11-19 11:03:00'),
    (4, 'compra',   1.90,    6,    1, '2026-11-26 11:08:00'),
    -- Noa: 5,00 - (1,90 + 2,00) = 1,10
    (5, 'recarga',  5.00, NULL, NULL, '2026-11-16 08:40:00'),
    (5, 'compra',   1.90,    6,    1, '2026-11-16 11:02:00'),
    (5, 'compra',   2.00,    9,    2, '2026-11-25 08:52:00'),
    -- Xián: 10,00 - 2,00 = 8,00
    (6, 'recarga', 10.00, NULL, NULL, '2026-11-18 08:36:00'),
    (6, 'compra',   2.00,    9,    2, '2026-11-18 08:50:00');
    -- Sabela todavía no ha usado el monedero

-- Usuario de la aplicación: solo tiene permisos sobre esta base de datos
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON cantina.* TO 'gestor'@'localhost';
