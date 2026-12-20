-- ---------------------------------------------------------------------------------------------------------------
-- perdidos.sql: base de datos del servicio de objetos perdidos de la conserjería del IES de Rodeira
--
-- Se puede ejecutar tantas veces como se quiera (empieza borrando la base de datos):
--     mysql -u root -p < perdidos.sql          o, en phpMyAdmin, Importar
--
-- Crea las tablas y los conserjes, pero NO los objetos: los objetos de ejemplo los crea la propia aplicación con
-- Faker (página de instalación).
-- Conserjes de prueba (usuario / contraseña):   xose / rodeira2026      uxia / chaves2026
-- ---------------------------------------------------------------------------------------------------------------
DROP DATABASE IF EXISTS perdidos;
CREATE DATABASE perdidos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perdidos;

-- Conserjes: las contraseñas se guardan con password_hash() (nunca en claro ni con md5 / sha1)
CREATE TABLE conserjes (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(30)  NOT NULL UNIQUE,
    nombre  VARCHAR(80)  NOT NULL,
    hash    VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Objetos encontrados en el instituto. El código es un EAN-13 (13 cifras, la última es el dígito de control)
-- que se imprime como código de barras en la etiqueta de la bolsa donde se guarda el objeto.
CREATE TABLE objetos (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo           CHAR(13)     NOT NULL UNIQUE,
    descripcion      VARCHAR(100) NOT NULL,
    categoria        ENUM('ropa', 'electrónica', 'material escolar', 'llaves', 'otros') NOT NULL,
    lugar            VARCHAR(60)  NOT NULL,
    fecha_hallazgo   DATE         NOT NULL,
    estado           ENUM('custodia', 'devuelto') NOT NULL DEFAULT 'custodia',
    devuelto_a       VARCHAR(80)  NULL,
    fecha_devolucion DATE         NULL,
    INDEX (categoria),
    INDEX (estado),
    CONSTRAINT codigo_13_cifras CHECK (codigo REGEXP '^[0-9]{13}$'),
    -- un objeto en custodia no tiene datos de devolución; uno devuelto tiene los dos
    CONSTRAINT datos_devolucion CHECK (
        (estado = 'custodia' AND devuelto_a IS NULL AND fecha_devolucion IS NULL)
        OR (estado = 'devuelto' AND devuelto_a IS NOT NULL AND fecha_devolucion IS NOT NULL)
    )
) ENGINE=InnoDB;

INSERT INTO conserjes (usuario, nombre, hash) VALUES
    ('xose', 'Xosé Lorenzo Pazos', '$2y$10$7QKJKowtbYXWHy4a1pbOz.kKedL84sDrIdwrddOpylc9wSg7kL.WC'),
    ('uxia', 'Uxía Rivas Otero',   '$2y$10$GXYeM3MCht3WQkud2vZDx.cTL/bIB7jZvcYZsoP/aiV5KL9xXPD9O');

-- Usuario de la aplicación (el de config.php). '127.0.0.1' para cuando se conecta por TCP con esa dirección.
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON perdidos.* TO 'gestor'@'localhost';
CREATE USER IF NOT EXISTS 'gestor'@'127.0.0.1' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON perdidos.* TO 'gestor'@'127.0.0.1';
