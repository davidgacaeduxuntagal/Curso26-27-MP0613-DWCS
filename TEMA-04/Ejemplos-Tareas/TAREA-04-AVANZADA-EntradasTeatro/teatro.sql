-- teatro.sql
--  Base de datos de la TAREA-04 AVANZADA: Entradas del salón de actos.
--  Ejecútalo en phpMyAdmin (pestaña SQL) o desde la terminal:
--      mysql -u root -p < teatro.sql
--  ¡CUIDADO! Borra la base de datos "teatro" si ya existe y la vuelve a crear con los datos de ejemplo:
--  sirve para empezar de cero cuando quieras.
--  Las fechas de las funciones se calculan a partir de hoy, para que siempre haya funciones a la venta.

-- 1.- La base de datos
DROP DATABASE IF EXISTS teatro;
CREATE DATABASE teatro DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE teatro;

-- 2.- Las tablas
CREATE TABLE funciones (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    obra   VARCHAR(100)  NOT NULL,
    grupo  VARCHAR(80)   NOT NULL,
    fecha  DATETIME      NOT NULL,
    precio DECIMAL(5, 2) NOT NULL                       -- precio de una entrada
) ENGINE = InnoDB;

CREATE TABLE compras (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    funcion INT           NOT NULL,
    nombre  VARCHAR(80)   NOT NULL,
    email   VARCHAR(120)  NOT NULL,
    total   DECIMAL(7, 2) NOT NULL,
    fecha   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_compra_funcion FOREIGN KEY (funcion) REFERENCES funciones (id)
) ENGINE = InnoDB;

-- Una fila por butaca vendida. La CLAVE PRIMARIA (funcion, fila, butaca) es quien impide vender dos veces la
-- misma butaca: el segundo INSERT falla con el error 1062, aunque lleguen los dos a la vez.
CREATE TABLE entradas (
    funcion INT              NOT NULL,
    fila    TINYINT UNSIGNED NOT NULL,
    butaca  TINYINT UNSIGNED NOT NULL,
    compra  INT              NOT NULL,
    PRIMARY KEY (funcion, fila, butaca),
    CONSTRAINT fk_entrada_funcion FOREIGN KEY (funcion) REFERENCES funciones (id),
    CONSTRAINT fk_entrada_compra FOREIGN KEY (compra) REFERENCES compras (id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.- El usuario de la aplicación (solo puede trabajar con esta base de datos)
CREATE USER IF NOT EXISTS taquilla@'localhost' IDENTIFIED BY 'secreto';
GRANT SELECT, INSERT, UPDATE, DELETE ON teatro.* TO taquilla@'localhost';

-- 4.- Los datos de ejemplo. La sala tiene 6 filas de 8 butacas (48).
INSERT INTO funciones (id, obra, grupo, fecha, precio) VALUES
    (1, 'Luces de bohemia', 'Grupo de teatro de 2.º de Bachillerato', TIMESTAMP(CURDATE() + INTERVAL 10 DAY, '19:00:00'), 5.00),
    (2, 'La casa de Bernarda Alba', 'Aula de teatro del IES de Rodeira', TIMESTAMP(CURDATE() + INTERVAL 17 DAY, '20:00:00'), 6.50),
    (3, 'Monólogos de ciencia', 'Departamento de Física y Química', TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '12:30:00'), 3.00),
    (4, 'Cuento de Navidad', 'Alumnado de 1.º de ESO', TIMESTAMP(CURDATE() - INTERVAL 5 DAY, '18:00:00'), 4.00);

INSERT INTO compras (id, funcion, nombre, email, total) VALUES
    (1, 1, 'Uxía Rey Costas', 'uxia.rey@example.com', 15.00),
    (2, 2, 'ANPA do IES de Rodeira', 'anpa@example.com', 299.00),
    (3, 3, 'Reserva de 1.º de ESO', 'secretaria@example.com', 144.00),
    (4, 4, 'Antía Souto Lago', 'antia.souto@example.com', 8.00);

-- compra 1: tres butacas de la primera fila de «Luces de bohemia»
INSERT INTO entradas (funcion, fila, butaca, compra) VALUES (1, 1, 4, 1), (1, 1, 5, 1), (1, 1, 6, 1);

-- compra 2: toda la sala de «La casa de Bernarda Alba» menos las butacas 7 y 8 de la fila 6 (quedan 2 libres)
INSERT INTO entradas (funcion, fila, butaca, compra)
SELECT 2, f.n, b.n, 2
FROM (SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6) f
CROSS JOIN (SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
            UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8) b
WHERE NOT (f.n = 6 AND b.n >= 7);

-- compra 3: la sala entera de «Monólogos de ciencia» (agotada)
INSERT INTO entradas (funcion, fila, butaca, compra)
SELECT 3, f.n, b.n, 3
FROM (SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6) f
CROSS JOIN (SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
            UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8) b;

-- compra 4: dos butacas de una función que ya se ha celebrado (no se puede anular)
INSERT INTO entradas (funcion, fila, butaca, compra) VALUES (4, 2, 1, 4), (4, 2, 2, 4);
