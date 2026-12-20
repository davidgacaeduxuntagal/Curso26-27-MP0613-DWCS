-- ---------------------------------------------------------------------------------------------------------------
-- TAREA-05 MEDIA: Reserva de pistas del polideportivo municipal de Cangas
-- Base de datos "polideportivo": usuarios, pistas y reservas, con datos de prueba.
--
-- Se puede ejecutar todas las veces que haga falta (empieza borrando la base de datos):
--     mysql -u root -p < polideportivo.sql        o, en phpMyAdmin, Importar
--
-- Usuarios de prueba (las contraseñas se guardan con password_hash(); aquí van en claro solo para probar):
--     admin / Admin.2026   Rosa Abal (conserjería, administradora)
--     lucia / Lucia.2026   Lucía Fernández (vecina)
--     brais / Brais.2026   Brais Lorenzo (vecino)
--     uxia  / Uxia.2026    Uxía Rodal (vecina)
--     iago  / Iago.2026    Iago Castro (vecino)
--
-- Las reservas usan fechas relativas (CURDATE() + INTERVAL n DAY) para que los datos no caduquen.
-- ---------------------------------------------------------------------------------------------------------------

DROP DATABASE IF EXISTS polideportivo;
CREATE DATABASE polideportivo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE polideportivo;

CREATE TABLE usuarios (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(30)  NOT NULL UNIQUE,
    nombre  VARCHAR(80)  NOT NULL,
    hash    VARCHAR(255) NOT NULL,                       -- resultado de password_hash(): nunca la contraseña
    rol     ENUM('vecino', 'admin') NOT NULL DEFAULT 'vecino'
) ENGINE=InnoDB;

CREATE TABLE pistas (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(40)  NOT NULL,
    deporte     VARCHAR(20)  NOT NULL,
    precio_hora DECIMAL(5,2) NOT NULL CHECK (precio_hora >= 0)
) ENGINE=InnoDB;

CREATE TABLE reservas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pista_id   INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    fecha      DATE         NOT NULL,
    hora       TINYINT UNSIGNED NOT NULL CHECK (hora BETWEEN 9 AND 20),   -- franja de hora a hora + 1
    creada     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- una pista no se puede reservar dos veces a la misma hora: lo garantiza la base de datos (error 1062)
    UNIQUE KEY pista_fecha_hora (pista_id, fecha, hora),
    CONSTRAINT fk_reservas_pista   FOREIGN KEY (pista_id)   REFERENCES pistas (id),
    CONSTRAINT fk_reservas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO usuarios (usuario, nombre, hash, rol) VALUES
('admin', 'Rosa Abal',       '$2y$10$6KT0366Urm7RZo3ec63Gfe0.F3GYGsGQMo/46/UuCAh8Y2sO.FId6', 'admin'),   -- id 1
('lucia', 'Lucía Fernández', '$2y$10$DEdoIffN5yQ9Ma3h1eCeT.DmKBNJ0HmoeKBUACXXBt8EI/r4zbigG', 'vecino'),  -- id 2
('brais', 'Brais Lorenzo',   '$2y$10$cjaUn8Miw3BpLoWlZjoJYesvk359h1Lpw7f9u3IUTjJjFdQq0uL5u', 'vecino'),  -- id 3
('uxia',  'Uxía Rodal',      '$2y$10$XBA8hNW.uXg99C.gMJLbuO.gDVQGx4VAOdt30K4MzEQLRQUOrZxwm', 'vecino'),  -- id 4
('iago',  'Iago Castro',     '$2y$10$Sg6UgOSnIrE2wXx/Ni0uh.GTHY0R6wXHyHM31pizKNeQm4rzyfhn6', 'vecino');  -- id 5

INSERT INTO pistas (nombre, deporte, precio_hora) VALUES
('Pádel 1', 'pádel',   8.00),     -- id 1
('Pádel 2', 'pádel',   8.00),     -- id 2
('Tenis',   'tenis',   6.00),     -- id 3
('Frontón', 'frontón', 4.00);     -- id 4

INSERT INTO reservas (pista_id, usuario_id, fecha, hora) VALUES
(1, 3, CURDATE() + INTERVAL 1 DAY, 18),     -- id 1:  Brais, mañana, Pádel 1, 18:00
(3, 3, CURDATE() + INTERVAL 1 DAY, 19),     -- id 2:  Brais, mañana, Tenis, 19:00
(2, 2, CURDATE() + INTERVAL 1 DAY, 11),     -- id 3:  Lucía, mañana, Pádel 2, 11:00
(4, 2, CURDATE() + INTERVAL 2 DAY, 17),     -- id 4:  Lucía, pasado mañana, Frontón, 17:00
(1, 2, CURDATE() - INTERVAL 1 DAY, 10),     -- id 5:  Lucía, AYER (ya pasada: no se puede cancelar)
(3, 4, CURDATE() + INTERVAL 2 DAY, 10),     -- id 6:  Uxía, pasado mañana, Tenis, 10:00
(2, 5, CURDATE(), 20),                      -- id 7:  Iago, hoy, Pádel 2, 20:00
(1, 4, CURDATE() + INTERVAL 5 DAY, 9),      -- id 8:  Uxía, dentro de 5 días, Pádel 1, 9:00
(4, 5, CURDATE() + INTERVAL 1 DAY, 9),      -- id 9:  Iago, mañana, Frontón, 9:00
(1, 5, CURDATE() - INTERVAL 3 DAY, 12);     -- id 10: Iago, hace 3 días (ya pasada)

-- Usuario de la aplicación: solo tiene permisos sobre esta base de datos
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON polideportivo.* TO 'gestor'@'localhost';
CREATE USER IF NOT EXISTS 'gestor'@'127.0.0.1' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON polideportivo.* TO 'gestor'@'127.0.0.1';
