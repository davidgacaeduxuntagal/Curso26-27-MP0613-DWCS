-- secretaria.sql — Base de datos de la secretaría del IES de Rodeira (notas para las familias)
-- Se puede ejecutar todas las veces que quieras: borra la base de datos y la vuelve a crear.
--   mysql -u root -p < secretaria.sql        (o, en phpMyAdmin, Importar)
--
-- Familias de prueba (usuario / contraseña):
--   rosa.vilas      / Rosa.2026     madre de Antía y de Xoán
--   manuel.barreiro / Manuel.2026   padre de Antía y de Xoán
--   carme.lago      / Carme.2026    madre de Iria
--   pilar.outeiro   / Pilar.2026    madre de Brais
-- Sabela (NIA 10230005) no tiene ninguna familia dada de alta: nadie puede ver sus notas.
-- La 3ª evaluación existe, pero todavía no tiene notas.

DROP DATABASE IF EXISTS t07_secretaria;
CREATE DATABASE t07_secretaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE t07_secretaria;

CREATE TABLE alumnos (
    nia       CHAR(8)     NOT NULL PRIMARY KEY,          -- número de identificación del alumnado: 8 cifras
    nombre    VARCHAR(40) NOT NULL,
    apellidos VARCHAR(80) NOT NULL,
    grupo     VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE modulos (
    codigo VARCHAR(6)   NOT NULL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    curso  TINYINT      NOT NULL
) ENGINE=InnoDB;

CREATE TABLE evaluaciones (
    numero TINYINT     NOT NULL PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE notas (
    nia        CHAR(8)    NOT NULL,
    modulo     VARCHAR(6) NOT NULL,
    evaluacion TINYINT    NOT NULL,
    nota       TINYINT    NOT NULL CHECK (nota BETWEEN 1 AND 10),
    PRIMARY KEY (nia, modulo, evaluacion),
    FOREIGN KEY (nia) REFERENCES alumnos (nia),
    FOREIGN KEY (modulo) REFERENCES modulos (codigo),
    FOREIGN KEY (evaluacion) REFERENCES evaluaciones (numero)
) ENGINE=InnoDB;

CREATE TABLE familias (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(30)  NOT NULL UNIQUE,
    nombre  VARCHAR(80)  NOT NULL,
    hash    VARCHAR(255) NOT NULL                        -- resultado de password_hash()
) ENGINE=InnoDB;

-- Relación N:M: un alumno puede tener dos familias (madre y padre) y una familia, varios hijos
CREATE TABLE familia_alumno (
    familia_id INT     NOT NULL,
    nia        CHAR(8) NOT NULL,
    PRIMARY KEY (familia_id, nia),
    FOREIGN KEY (familia_id) REFERENCES familias (id),
    FOREIGN KEY (nia) REFERENCES alumnos (nia)
) ENGINE=InnoDB;

-- Tokens de acceso del servicio web: se guarda el SHA-256 del token, nunca el token
CREATE TABLE tokens (
    hash       CHAR(64) NOT NULL PRIMARY KEY,
    familia_id INT      NOT NULL,
    caduca     DATETIME NOT NULL,
    FOREIGN KEY (familia_id) REFERENCES familias (id)
) ENGINE=InnoDB;

INSERT INTO alumnos (nia, nombre, apellidos, grupo) VALUES
('10230001', 'Antía', 'Barreiro Vilas', '1º DAW'),
('10230002', 'Xoán', 'Barreiro Vilas', '2º DAW'),
('10230003', 'Iria', 'Novoa Lago', '1º DAW'),
('10230004', 'Brais', 'Castro Outeiro', '2º DAW'),
('10230005', 'Sabela', 'Fontán Méndez', '1º DAW');

INSERT INTO modulos (codigo, nombre, curso) VALUES
('MP0373', 'Lenguajes de marcas y sistemas de gestión de información', 1),
('MP0483', 'Sistemas informáticos', 1),
('MP0484', 'Bases de datos', 1),
('MP0485', 'Programación', 1),
('MP0487', 'Entornos de desarrollo', 1),
('MP0612', 'Desarrollo web en entorno cliente', 2),
('MP0613', 'Desarrollo web en entorno servidor', 2),
('MP0614', 'Despliegue de aplicaciones web', 2),
('MP0615', 'Diseño de interfaces web', 2);

INSERT INTO evaluaciones (numero, nombre) VALUES
(1, '1ª evaluación'),
(2, '2ª evaluación'),
(3, '3ª evaluación');

INSERT INTO notas (nia, modulo, evaluacion, nota) VALUES
-- Antía (1º DAW): media 5,80 en la 1ª y 6,80 en la 2ª
('10230001', 'MP0373', 1, 8), ('10230001', 'MP0483', 1, 5), ('10230001', 'MP0484', 1, 6),
('10230001', 'MP0485', 1, 7), ('10230001', 'MP0487', 1, 3),
('10230001', 'MP0373', 2, 9), ('10230001', 'MP0483', 2, 6), ('10230001', 'MP0484', 2, 7),
('10230001', 'MP0485', 2, 8), ('10230001', 'MP0487', 2, 4),
-- Xoán (2º DAW): 5,75 y 6,75
('10230002', 'MP0612', 1, 5), ('10230002', 'MP0613', 1, 8), ('10230002', 'MP0614', 1, 4), ('10230002', 'MP0615', 1, 6),
('10230002', 'MP0612', 2, 6), ('10230002', 'MP0613', 2, 9), ('10230002', 'MP0614', 2, 5), ('10230002', 'MP0615', 2, 7),
-- Iria (1º DAW): 7,80 y 8,60
('10230003', 'MP0373', 1, 9), ('10230003', 'MP0483', 1, 7), ('10230003', 'MP0484', 1, 8),
('10230003', 'MP0485', 1, 9), ('10230003', 'MP0487', 1, 6),
('10230003', 'MP0373', 2, 9), ('10230003', 'MP0483', 2, 8), ('10230003', 'MP0484', 2, 9),
('10230003', 'MP0485', 2, 10), ('10230003', 'MP0487', 2, 7),
-- Brais (2º DAW): 4,25 y 4,50
('10230004', 'MP0612', 1, 4), ('10230004', 'MP0613', 1, 5), ('10230004', 'MP0614', 1, 5), ('10230004', 'MP0615', 1, 3),
('10230004', 'MP0612', 2, 3), ('10230004', 'MP0613', 2, 5), ('10230004', 'MP0614', 2, 6), ('10230004', 'MP0615', 2, 4),
-- Sabela (1º DAW): sin familia en la aplicación
('10230005', 'MP0373', 1, 5), ('10230005', 'MP0483', 1, 6), ('10230005', 'MP0484', 1, 7),
('10230005', 'MP0485', 1, 5), ('10230005', 'MP0487', 1, 6),
('10230005', 'MP0373', 2, 6), ('10230005', 'MP0483', 2, 6), ('10230005', 'MP0484', 2, 6),
('10230005', 'MP0485', 2, 6), ('10230005', 'MP0487', 2, 6);

-- Contraseñas: Rosa.2026, Manuel.2026, Carme.2026 y Pilar.2026 (hashes de password_hash)
INSERT INTO familias (id, usuario, nombre, hash) VALUES
(1, 'rosa.vilas', 'Rosa Vilas Pazos', '$2y$10$TJLHb745hH/M1JkvPPmrEO3vDj/t.J4HhE3CSGRwAo55iW66z72e2'),
(2, 'manuel.barreiro', 'Manuel Barreiro Souto', '$2y$10$rDqL26WAfGdDHyvi3R8d..BmF9mjNft41kKfSjcBvdl6j4drMKQZi'),
(3, 'carme.lago', 'Carme Lago Dacosta', '$2y$10$TIapuZTY44/hYm.Tx9KgaelEa0rTtXNhUH7czCehCunpz2z9zzcC6'),
(4, 'pilar.outeiro', 'Pilar Outeiro Rial', '$2y$10$LoyGCXYgxiau63eGLY4qXuV9nx48Lb4qcI.D.KgtTjVhA/fcVKEUC');

INSERT INTO familia_alumno (familia_id, nia) VALUES
(1, '10230001'), (1, '10230002'),
(2, '10230001'), (2, '10230002'),
(3, '10230003'),
(4, '10230004');

-- Un token ya caducado, para probar el 401 (el token es "token-caducado-de-prueba")
INSERT INTO tokens (hash, familia_id, caduca) VALUES
(SHA2('token-caducado-de-prueba', 256), 1, NOW() - INTERVAL 1 DAY);

CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t07_secretaria.* TO 'gestor'@'localhost';
CREATE USER IF NOT EXISTS 'gestor'@'127.0.0.1' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t07_secretaria.* TO 'gestor'@'127.0.0.1';
