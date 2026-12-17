-- taller.sql
--  Base de datos de la TAREA-04 AVANZADA: Servicio técnico (taller de reparaciones).
--  Ejecútalo en phpMyAdmin (pestaña SQL) o desde la terminal:
--      mysql -u root -p < taller.sql
--  ¡CUIDADO! Borra la base de datos "taller" si ya existe y la vuelve a crear con los datos de ejemplo:
--  sirve para empezar de cero cuando quieras.

-- 1.- La base de datos
DROP DATABASE IF EXISTS taller;
CREATE DATABASE taller DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE taller;

-- 2.- Las tablas
CREATE TABLE piezas (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80)   NOT NULL UNIQUE,
    precio DECIMAL(7, 2) NOT NULL,
    stock  INT UNSIGNED  NOT NULL                       -- UNSIGNED: el stock no puede quedar por debajo de 0
) ENGINE = InnoDB;

-- El ESTADO del autómata de cada reparación está en la columna "estado" (1 a 7: ver automata.php).
-- "version" cuenta las transiciones: sirve para saber si una página está anticuada.
CREATE TABLE reparaciones (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    cliente     VARCHAR(80)      NOT NULL,
    telefono    CHAR(9)          NOT NULL,
    equipo      VARCHAR(80)      NOT NULL,
    averia      VARCHAR(255)     NOT NULL,
    estado      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    version     INT UNSIGNED     NOT NULL DEFAULT 1,
    diagnostico VARCHAR(255)     NULL,                  -- NULL mientras no hay presupuesto
    mano_obra   DECIMAL(7, 2)    NULL,
    entrada     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ck_estado CHECK (estado BETWEEN 1 AND 7)
) ENGINE = InnoDB;

-- Las piezas del presupuesto de cada reparación
CREATE TABLE reparacion_piezas (
    reparacion INT              NOT NULL,
    pieza      INT              NOT NULL,
    cantidad   TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (reparacion, pieza),
    CONSTRAINT fk_rp_reparacion FOREIGN KEY (reparacion) REFERENCES reparaciones (id) ON DELETE CASCADE,
    CONSTRAINT fk_rp_pieza FOREIGN KEY (pieza) REFERENCES piezas (id)
) ENGINE = InnoDB;

-- Una fila por transición: de qué estado a cuál, con qué evento y una nota
CREATE TABLE historial (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    reparacion INT              NOT NULL,
    de         TINYINT UNSIGNED NOT NULL,               -- 0 = todavía no existía
    a          TINYINT UNSIGNED NOT NULL,
    evento     VARCHAR(20)      NOT NULL,
    nota       VARCHAR(255)     NOT NULL DEFAULT '',
    fecha      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historial_reparacion FOREIGN KEY (reparacion) REFERENCES reparaciones (id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.- El usuario de la aplicación (solo puede trabajar con esta base de datos)
CREATE USER IF NOT EXISTS tecnico@'localhost' IDENTIFIED BY 'secreto';
GRANT SELECT, INSERT, UPDATE, DELETE ON taller.* TO tecnico@'localhost';

-- 4.- Los datos de ejemplo
INSERT INTO piezas (id, nombre, precio, stock) VALUES
    (1, 'Disco SSD 500 GB', 49.90, 3),
    (2, 'Memoria RAM 8 GB', 27.50, 0),
    (3, 'Batería de portátil', 39.00, 1),
    (4, 'Pantalla 15,6 pulgadas', 89.00, 1),
    (5, 'Fuente de alimentación 500 W', 42.00, 2),
    (6, 'Pasta térmica', 6.50, 10);

-- estados: 1 Recibida, 2 Presupuestada, 3 En reparación, 4 Esperando piezas, 5 Reparada, 6 Entregada, 7 Anulada
INSERT INTO reparaciones (id, cliente, telefono, equipo, averia, estado, version, diagnostico, mano_obra, entrada) VALUES
    (1, 'Sabela Outeiro Paz', '611222333', 'Portátil Lenovo IdeaPad 3', 'No enciende', 1, 1, NULL, NULL, NOW() - INTERVAL 1 DAY),
    (2, 'Martiño Lago Rial', '622333444', 'Sobremesa HP Pavilion', 'Arranca muy despacio y hace ruido', 2, 2,
        'Disco duro dañado: se cambia por un SSD y se clona el sistema', 30.00, NOW() - INTERVAL 3 DAY),
    (3, 'Iria Castro Dopico', '633444555', 'Portátil Acer Aspire 5', 'Se queda colgado con varios programas abiertos', 4, 3,
        'Poca memoria: se añade un módulo de 8 GB', 20.00, NOW() - INTERVAL 6 DAY),
    (4, 'Xoel Pazos Nogueira', '644555666', 'Mini PC Intel NUC', 'Va lento al editar vídeo', 2, 2,
        'Se amplía la memoria con dos módulos de 8 GB', 15.00, NOW() - INTERVAL 2 DAY),
    (5, 'Noa Fernández Vila', '655666777', 'Portátil Asus VivoBook', 'Pantalla rota tras una caída', 3, 3,
        'Se sustituye el panel', 40.00, NOW() - INTERVAL 5 DAY),
    (6, 'Brais Otero Seoane', '666777888', 'Portátil Dell Latitude', 'La batería dura diez minutos', 5, 4,
        'Batería agotada: se cambia', 25.00, NOW() - INTERVAL 8 DAY),
    (7, 'Antía Souto Lago', '677888999', 'Sobremesa clónico', 'Se apaga solo', 6, 5,
        'Fuente de alimentación averiada: se cambia', 20.00, NOW() - INTERVAL 15 DAY),
    (8, 'Roi Méndez Barros', '688999000', 'Tableta Samsung Tab A', 'No carga', 7, 2, NULL, NULL, NOW() - INTERVAL 12 DAY);

INSERT INTO reparacion_piezas (reparacion, pieza, cantidad) VALUES
    (2, 1, 1),      -- hay stock: al aceptar pasa a «En reparación»
    (3, 2, 1),      -- espera 1 módulo de RAM
    (4, 2, 2),      -- no hay RAM: al aceptar pasa a «Esperando piezas»
    (5, 4, 1),      -- la pantalla ya se retiró del almacén (por eso queda 1)
    (6, 3, 1),
    (7, 5, 1);

INSERT INTO historial (reparacion, de, a, evento, nota, fecha) VALUES
    (1, 0, 1, 'Alta', '', NOW() - INTERVAL 1 DAY),
    (2, 0, 1, 'Alta', '', NOW() - INTERVAL 3 DAY),
    (2, 1, 2, 'Presupuestar', 'Presupuesto: 79,90 €', NOW() - INTERVAL 2 DAY),
    (3, 0, 1, 'Alta', '', NOW() - INTERVAL 6 DAY),
    (3, 1, 2, 'Presupuestar', 'Presupuesto: 47,50 €', NOW() - INTERVAL 5 DAY),
    (3, 2, 4, 'Aceptar', 'Faltan: Memoria RAM 8 GB', NOW() - INTERVAL 4 DAY),
    (4, 0, 1, 'Alta', '', NOW() - INTERVAL 2 DAY),
    (4, 1, 2, 'Presupuestar', 'Presupuesto: 70,00 €', NOW() - INTERVAL 1 DAY),
    (5, 0, 1, 'Alta', '', NOW() - INTERVAL 5 DAY),
    (5, 1, 2, 'Presupuestar', 'Presupuesto: 129,00 €', NOW() - INTERVAL 4 DAY),
    (5, 2, 3, 'Aceptar', 'Piezas retiradas del almacén', NOW() - INTERVAL 3 DAY),
    (6, 0, 1, 'Alta', '', NOW() - INTERVAL 8 DAY),
    (6, 1, 2, 'Presupuestar', 'Presupuesto: 64,00 €', NOW() - INTERVAL 7 DAY),
    (6, 2, 3, 'Aceptar', 'Piezas retiradas del almacén', NOW() - INTERVAL 6 DAY),
    (6, 3, 5, 'Terminar', '', NOW() - INTERVAL 2 DAY),
    (7, 0, 1, 'Alta', '', NOW() - INTERVAL 15 DAY),
    (7, 1, 2, 'Presupuestar', 'Presupuesto: 62,00 €', NOW() - INTERVAL 14 DAY),
    (7, 2, 3, 'Aceptar', 'Piezas retiradas del almacén', NOW() - INTERVAL 13 DAY),
    (7, 3, 5, 'Terminar', '', NOW() - INTERVAL 11 DAY),
    (7, 5, 6, 'Entregar', 'Cobrado: 62,00 €', NOW() - INTERVAL 10 DAY),
    (8, 0, 1, 'Alta', '', NOW() - INTERVAL 12 DAY),
    (8, 1, 7, 'Anular', 'Motivo: el cliente prefiere comprar otra', NOW() - INTERVAL 11 DAY);
