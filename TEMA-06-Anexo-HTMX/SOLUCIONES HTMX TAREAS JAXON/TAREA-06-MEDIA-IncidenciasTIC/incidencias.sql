-- ---------------------------------------------------------------------------------------------------------
-- incidencias.sql: base de datos t06_incidencias del tablón de incidencias TIC del IES de Rodeira (Cangas).
-- Se puede ejecutar todas las veces que haga falta: borra la base de datos y la vuelve a crear con los datos
-- de ejemplo.
--     mysql -u root -p < incidencias.sql        (o phpMyAdmin > Importar)
--
-- Usuarios de la aplicación (contraseñas guardadas con password_hash):
--     xoan  / Xoan.2026    Xoán Vidal Rial        coordinación TIC
--     antia / Antia.2026   Antía Lorenzo Pazos    profesorado
--     brais / Brais.2026   Brais Otero Castro     profesorado
-- ---------------------------------------------------------------------------------------------------------
DROP DATABASE IF EXISTS t06_incidencias;
CREATE DATABASE t06_incidencias CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE t06_incidencias;

CREATE TABLE usuarios (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(30)  NOT NULL UNIQUE,
    nombre  VARCHAR(80)  NOT NULL,
    hash    VARCHAR(255) NOT NULL,
    rol     ENUM('profesorado', 'coordinacion') NOT NULL DEFAULT 'profesorado'
) ENGINE=InnoDB;

CREATE TABLE aulas (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE incidencias (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    aula_id     INT UNSIGNED NOT NULL,
    equipo      VARCHAR(40)  NOT NULL,
    descripcion VARCHAR(500) NOT NULL,
    estado      ENUM('abierta', 'en_curso', 'resuelta') NOT NULL DEFAULT 'abierta',
    comentario  VARCHAR(300) NULL,                  -- cómo se resolvió (solo en las resueltas)
    usuario_id  INT UNSIGNED NOT NULL,              -- quién la creó
    creada      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizada DATETIME NULL,
    INDEX (estado),
    FOREIGN KEY (aula_id) REFERENCES aulas (id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE=InnoDB;

INSERT INTO usuarios (id, usuario, nombre, hash, rol) VALUES
    (1, 'xoan',  'Xoán Vidal Rial',     '$2y$10$Cp1H1vp0hgKJI8WiJ04G7OJgrDnsDyeKkfYe2Z/lZyRzKEI9.11lq', 'coordinacion'),
    (2, 'antia', 'Antía Lorenzo Pazos', '$2y$10$.fhYObWvtnWKaqFYDYcK6e6x38uu5VAldnRNNaYDjQuxNGTDdDlIi', 'profesorado'),
    (3, 'brais', 'Brais Otero Castro',  '$2y$10$2NR.20BNZCBc4PKN2GzfsuqvxHR6AydTjuHeQbVU4rz77LtBhjxha', 'profesorado');

INSERT INTO aulas (id, nombre) VALUES
    (1, 'Aula 101'),
    (2, 'Aula 102'),
    (3, 'Aula 203 (informática)'),
    (4, 'Biblioteca'),
    (5, 'Laboratorio de Física'),
    (6, 'Sala del profesorado');

-- Fechas relativas a hoy: el script se puede cargar cualquier día
INSERT INTO incidencias (id, aula_id, equipo, descripcion, estado, comentario, usuario_id, creada, actualizada) VALUES
    (1, 1, 'PC-07', 'No arranca: se queda con la pantalla en negro y el ventilador a tope.', 'abierta', NULL, 2,
        NOW() - INTERVAL 1 DAY, NULL),
    (2, 1, 'Proyector', 'La imagen sale amarillenta y parpadea a los pocos minutos de encenderlo.', 'en_curso', NULL, 3,
        NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 2 DAY),
    (3, 4, 'Impresora', 'Se atasca el papel en la bandeja 2 en cada copia.', 'resuelta',
        'Rodillo limpio y bandeja ajustada. Funciona bien.', 2, NOW() - INTERVAL 6 DAY, NOW() - INTERVAL 5 DAY),
    (4, 3, 'PC-15', 'La tecla Intro del teclado está rota.', 'abierta', NULL, 3,
        NOW() - INTERVAL 2 HOUR, NULL),
    (5, 5, 'Pizarra digital', 'No responde al lápiz: parece que hay que calibrarla.', 'abierta', NULL, 2,
        NOW() - INTERVAL 4 HOUR, NULL),
    (6, 6, 'Wifi', 'La red Rodeira-Profes se corta cada pocos minutos.', 'en_curso', NULL, 2,
        NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY),
    (7, 3, 'PC-03', 'Falta el ratón del puesto del fondo.', 'resuelta', 'Ratón nuevo del almacén.', 3,
        NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 7 DAY);

CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t06_incidencias.* TO 'gestor'@'localhost';
CREATE USER IF NOT EXISTS 'gestor'@'127.0.0.1' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t06_incidencias.* TO 'gestor'@'127.0.0.1';
