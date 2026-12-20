-- duelo.sql
--  Base de datos de la TAREA-04 AVANZADA: Duelo en red (piedra, papel o tijera entre dos navegadores).
--  Ejecútalo en phpMyAdmin (pestaña SQL) o desde la terminal:
--      mysql -u root -p < duelo.sql
--  ¡CUIDADO! Borra la base de datos "duelo" si ya existe y la vuelve a crear con los datos de ejemplo:
--  sirve para empezar de cero cuando quieras.

-- 1.- La base de datos
DROP DATABASE IF EXISTS duelo;
CREATE DATABASE duelo DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE duelo;

-- 2.- Las tablas
-- Una fila por partida: en ella están el ESTADO del autómata (1 a 5: ver automata.php) y sus variables de estado.
-- jugada_a y jugada_b son las jugadas de la ronda EN CURSO (NULL = ese jugador todavía no ha elegido): no deben
-- llegar nunca a la página del rival.
CREATE TABLE partidas (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    jugador_a VARCHAR(20)      NOT NULL,
    jugador_b VARCHAR(20)      NULL,                    -- NULL mientras espera rival
    estado    TINYINT UNSIGNED NOT NULL DEFAULT 1,
    ronda     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    jugada_a  ENUM('piedra', 'papel', 'tijera') NULL,
    jugada_b  ENUM('piedra', 'papel', 'tijera') NULL,
    puntos_a  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    puntos_b  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ganador   ENUM('A', 'B')   NULL,
    creada    DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ck_estado CHECK (estado BETWEEN 1 AND 5)
) ENGINE = InnoDB;

-- Las rondas ya resueltas de cada partida (ganador NULL = empate)
CREATE TABLE rondas (
    partida  INT              NOT NULL,
    numero   TINYINT UNSIGNED NOT NULL,
    jugada_a ENUM('piedra', 'papel', 'tijera') NOT NULL,
    jugada_b ENUM('piedra', 'papel', 'tijera') NOT NULL,
    ganador  ENUM('A', 'B')   NULL,
    PRIMARY KEY (partida, numero),
    CONSTRAINT fk_ronda_partida FOREIGN KEY (partida) REFERENCES partidas (id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.- El usuario de la aplicación (solo puede trabajar con esta base de datos)
CREATE USER IF NOT EXISTS arbitro@'localhost' IDENTIFIED BY 'secreto';
GRANT SELECT, INSERT, UPDATE, DELETE ON duelo.* TO arbitro@'localhost';

-- 4.- Los datos de ejemplo
-- estados: 1 Esperando rival, 2 Ronda abierta, 3 Ronda completa (transitorio: nunca se guarda), 4 Terminada, 5 Abandonada
INSERT INTO partidas (id, jugador_a, jugador_b, estado, ronda, jugada_a, jugada_b, puntos_a, puntos_b, ganador, creada) VALUES
    (1, 'Uxía', 'Breixo', 4, 4, NULL, NULL, 3, 1, 'A', NOW() - INTERVAL 3 DAY),
    (2, 'Breixo', 'Antía', 4, 6, NULL, NULL, 3, 2, 'A', NOW() - INTERVAL 2 DAY),
    (3, 'Sabela', NULL, 1, 0, NULL, NULL, 0, 0, NULL, NOW() - INTERVAL 1 HOUR),
    (4, 'Iria', 'Xoel', 2, 2, 'tijera', NULL, 1, 0, NULL, NOW() - INTERVAL 10 MINUTE),     -- Iria ya ha elegido; Xoel no
    (5, 'Roi', NULL, 5, 0, NULL, NULL, 0, 0, NULL, NOW() - INTERVAL 1 DAY);                -- cancelada sin rival

INSERT INTO rondas (partida, numero, jugada_a, jugada_b, ganador) VALUES
    (1, 1, 'piedra', 'tijera', 'A'),
    (1, 2, 'papel', 'tijera', 'B'),
    (1, 3, 'tijera', 'papel', 'A'),
    (1, 4, 'piedra', 'tijera', 'A'),
    (2, 1, 'papel', 'papel', NULL),
    (2, 2, 'piedra', 'papel', 'B'),
    (2, 3, 'tijera', 'papel', 'A'),
    (2, 4, 'piedra', 'tijera', 'A'),
    (2, 5, 'papel', 'tijera', 'B'),
    (2, 6, 'papel', 'piedra', 'A'),
    (4, 1, 'papel', 'piedra', 'A');
