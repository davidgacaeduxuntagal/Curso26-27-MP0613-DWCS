-- inventario.sql
--  Base de datos de la TAREA-05 AVANZADA: inventario del material informático del IES de Rodeira.
--  Ejecútalo en phpMyAdmin (pestaña SQL) o desde la terminal:
--      mysql -u root -p < inventario.sql
--  ¡CUIDADO! Borra la base de datos "inventario" si ya existe: sirve para empezar de cero cuando quieras.
--  La tabla se crea vacía: los datos de prueba los genera la aplicación con Faker (public/crearDatos.php).

-- 1.- La base de datos y el usuario (se reutiliza "gestor" de otros ejercicios; si no existe, se crea)
DROP DATABASE IF EXISTS inventario;
CREATE DATABASE inventario DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL ON inventario.* TO 'gestor'@'localhost';
USE inventario;

-- 2.- La tabla de equipos
--  codigo:       código del inventario (RD + año de alta con 2 cifras + 6 cifras); se imprime como código de barras
--  numero_serie: el del fabricante; puede faltar (NULL), pero si está no se puede repetir
CREATE TABLE equipos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    codigo       CHAR(10)     NOT NULL UNIQUE,
    tipo         ENUM('Portátil', 'Sobremesa', 'Monitor', 'Impresora', 'Proyector') NOT NULL,
    marca        VARCHAR(30)  NOT NULL,
    modelo       VARCHAR(40)  NOT NULL,
    aula         VARCHAR(12)  NOT NULL,
    fecha_alta   DATE         NOT NULL,
    numero_serie VARCHAR(20)  UNIQUE
) ENGINE = InnoDB;
