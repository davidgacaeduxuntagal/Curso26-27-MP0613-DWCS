-- tabla.sql — Base de datos "practicaUnidad5" con la tabla "jugadores". Se puede ejecutar varias veces.
DROP DATABASE IF EXISTS practicaUnidad5;
CREATE DATABASE practicaUnidad5 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE practicaUnidad5;

-- Reutilizamos el usuario gestor de otros ejemplos (IF NOT EXISTS: si ya existe no da error)
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON practicaUnidad5.* TO 'gestor'@'localhost';

CREATE TABLE jugadores (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nombre    VARCHAR(40) NOT NULL,
    apellidos VARCHAR(60) NOT NULL,
    dorsal    TINYINT UNSIGNED UNIQUE NULL,                 -- NULL = sin asignar (UNIQUE admite varios NULL)
    posicion  ENUM('Portero', 'Defensa', 'Lateral Izquierdo', 'Lateral Derecho', 'Central', 'Delantero') NOT NULL,
    barcode   CHAR(13) UNIQUE NOT NULL
) ENGINE = InnoDB;
