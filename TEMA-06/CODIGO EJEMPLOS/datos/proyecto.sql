-- proyecto.sql — Crea la base de datos "proyecto", sus tablas y el usuario "gestor".
--
-- Cárgalo como administrador desde la carpeta en la que esté este fichero:
--     Linux:    sudo mysql -u root < proyecto.sql
--     Windows:  C:\xampp\mysql\bin\mysql -u root -p < proyecto.sql      (o phpMyAdmin > Importar)
-- y después los datos de prueba: datosProyecto.sql
--
-- ¡ATENCIÓN! La primera orden BORRA la base de datos "proyecto" si ya existe, para poder ejecutar el
-- script tantas veces como haga falta y empezar siempre con los mismos datos.

-- 1.- Creamos la base de datos (utf8mb4: admite cualquier carácter Unicode, emojis incluidos)
DROP DATABASE IF EXISTS proyecto;
CREATE DATABASE proyecto
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Seleccionamos la base de datos "proyecto"
USE proyecto;

-- 2.- Creamos las tablas (motor InnoDB: transacciones y claves ajenas)

-- 2.1.- Tabla tiendas
CREATE TABLE IF NOT EXISTS tiendas (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tlf    VARCHAR(13) NULL
) ENGINE = InnoDB;

-- 2.2.- Tabla familias
CREATE TABLE IF NOT EXISTS familias (
    cod    VARCHAR(6) PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL
) ENGINE = InnoDB;

-- 2.3.- Tabla productos
CREATE TABLE IF NOT EXISTS productos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(200) NOT NULL,
    nombre_corto VARCHAR(50) UNIQUE NOT NULL,
    descripcion  TEXT NULL,
    pvp          DECIMAL(10, 2) NOT NULL,
    familia      VARCHAR(6) NOT NULL,
    CONSTRAINT fk_prod_fam FOREIGN KEY (familia) REFERENCES familias (cod)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE = InnoDB;

-- 2.4.- Tabla stocks
CREATE TABLE IF NOT EXISTS stocks (
    producto INT,
    tienda   INT,
    unidades INT UNSIGNED NOT NULL,
    CONSTRAINT pk_stock PRIMARY KEY (producto, tienda),
    CONSTRAINT fk_stock_prod FOREIGN KEY (producto) REFERENCES productos (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_stock_tienda FOREIGN KEY (tienda) REFERENCES tiendas (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.- Creamos el usuario de la aplicación (IF NOT EXISTS: si ya existe no da error)
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';

-- 4.- Le damos todos los permisos, pero solo sobre la base de datos "proyecto"
GRANT ALL PRIVILEGES ON proyecto.* TO 'gestor'@'localhost';
