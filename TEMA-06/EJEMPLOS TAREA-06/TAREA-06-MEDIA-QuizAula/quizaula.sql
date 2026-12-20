-- quizaula.sql: base de datos t06_quiz para la tarea QuizAula (cuestionarios en directo en clase).
-- Se puede ejecutar muchas veces seguidas: borra la base de datos y la vuelve a crear con los datos de prueba.
--   mysql -u root -p < quizaula.sql        (o, en phpMyAdmin, Importar)
-- Profesorado de prueba (contraseñas guardadas con password_hash):
--   xian  / Xian.2026   (Xián Bouzas)
--   marta / Marta.2026  (Marta Iglesias)

DROP DATABASE IF EXISTS t06_quiz;
CREATE DATABASE t06_quiz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE t06_quiz;

CREATE TABLE profesores (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(30)  NOT NULL UNIQUE,
    nombre  VARCHAR(80)  NOT NULL,
    hash    VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE cuestionarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    profesor_id INT          NOT NULL,
    titulo      VARCHAR(100) NOT NULL,
    FOREIGN KEY (profesor_id) REFERENCES profesores (id)
) ENGINE=InnoDB;

-- Cada pregunta tiene cuatro opciones (a, b, c, d) y una correcta. "numero" es su orden en el cuestionario.
CREATE TABLE preguntas (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    cuestionario_id INT          NOT NULL,
    numero          TINYINT      NOT NULL,
    enunciado       VARCHAR(255) NOT NULL,
    opcion_a        VARCHAR(120) NOT NULL,
    opcion_b        VARCHAR(120) NOT NULL,
    opcion_c        VARCHAR(120) NOT NULL,
    opcion_d        VARCHAR(120) NOT NULL,
    correcta        CHAR(1)      NOT NULL CHECK (correcta IN ('a', 'b', 'c', 'd')),
    UNIQUE (cuestionario_id, numero),
    FOREIGN KEY (cuestionario_id) REFERENCES cuestionarios (id)
) ENGINE=InnoDB;

-- Una partida es una vez que se juega un cuestionario en clase. "numero" es la pregunta actual y "estado":
--   espera    la pregunta está preparada, pero todavía no se puede responder
--   abierta   se admiten respuestas
--   cerrada   ya no se admiten; se ve la respuesta correcta y la clasificación
--   terminada la partida ha acabado
CREATE TABLE partidas (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    cuestionario_id INT      NOT NULL,
    profesor_id     INT      NOT NULL,
    codigo          CHAR(6)  NOT NULL UNIQUE,
    numero          TINYINT  NOT NULL DEFAULT 1,
    estado          ENUM('espera', 'abierta', 'cerrada', 'terminada') NOT NULL DEFAULT 'espera',
    creada          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cuestionario_id) REFERENCES cuestionarios (id),
    FOREIGN KEY (profesor_id) REFERENCES profesores (id)
) ENGINE=InnoDB;

-- El alias es único en cada partida. Con la colación utf8mb4_unicode_ci, "Uxía", "uxia" y "UXIA" son el mismo.
CREATE TABLE jugadores (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    partida_id INT         NOT NULL,
    alias      VARCHAR(15) NOT NULL,
    UNIQUE (partida_id, alias),
    FOREIGN KEY (partida_id) REFERENCES partidas (id)
) ENGINE=InnoDB;

-- Una sola respuesta por jugador y pregunta: lo garantiza el UNIQUE (error 1062 si se intenta otra).
CREATE TABLE respuestas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    jugador_id  INT      NOT NULL,
    pregunta_id INT      NOT NULL,
    opcion      CHAR(1)  NOT NULL CHECK (opcion IN ('a', 'b', 'c', 'd')),
    puntos      SMALLINT NOT NULL DEFAULT 0,
    respondida  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (jugador_id, pregunta_id),
    FOREIGN KEY (jugador_id) REFERENCES jugadores (id),
    FOREIGN KEY (pregunta_id) REFERENCES preguntas (id)
) ENGINE=InnoDB;

INSERT INTO profesores (id, usuario, nombre, hash) VALUES
    (1, 'xian',  'Xián Bouzas',    '$2y$10$egniGPrHrX4/zRDmDR86IOFHZn.AxQ976Dn.iryqZuJ5NWRkuZvAS'),
    (2, 'marta', 'Marta Iglesias', '$2y$10$zDqcilINtMQ8Easr4vlPw.rYloow45o4lMNR3.ILo4F.ShqxBreNm');

INSERT INTO cuestionarios (id, profesor_id, titulo) VALUES
    (1, 1, 'PHP: lo básico'),
    (2, 1, 'Sesiones y seguridad'),
    (3, 2, 'SQL: consultas');

INSERT INTO preguntas (cuestionario_id, numero, enunciado, opcion_a, opcion_b, opcion_c, opcion_d, correcta) VALUES
    (1, 1, '¿Qué función devuelve el número de elementos de un array?',
        'strlen()', 'count()', 'length()', 'array_size()', 'b'),
    (1, 2, '¿Qué se ve en el navegador con echo htmlspecialchars(''<b>Hola</b>'');?',
        'El texto <b>Hola</b>, con las etiquetas', 'Hola, en negrita', 'Nada: la etiqueta se borra', 'Un error de PHP', 'a'),
    (1, 3, '¿Qué operador compara el valor y también el tipo?',
        '==', '=', '===', '<=>', 'c'),
    (2, 1, '¿Qué hay que llamar antes de usar $_SESSION?',
        'session_start()', 'session_id()', 'setcookie()', 'Nada: siempre está disponible', 'a'),
    (2, 2, '¿Para qué se llama a session_regenerate_id(true) al iniciar sesión?',
        'Para cerrar la sesión', 'Para evitar la fijación de sesión', 'Para borrar la cookie', 'Para alargar la sesión', 'b'),
    (2, 3, '¿Qué función comprueba una contraseña contra su hash?',
        'password_hash()', 'md5()', 'password_verify()', 'hash_equals()', 'c'),
    (2, 4, '¿Qué atributo impide que JavaScript lea una cookie?',
        'Secure', 'SameSite', 'Path', 'HttpOnly', 'd'),
    (3, 1, '¿Qué cláusula filtra los grupos de un GROUP BY?',
        'WHERE', 'HAVING', 'ORDER BY', 'LIMIT', 'b'),
    (3, 2, '¿Qué JOIN mantiene las filas de la izquierda sin pareja?',
        'INNER JOIN', 'CROSS JOIN', 'LEFT JOIN', 'NATURAL JOIN', 'c'),
    (3, 3, '¿Qué función cuenta las filas de un grupo?',
        'SUM()', 'COUNT()', 'MAX()', 'AVG()', 'b');

CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t06_quiz.* TO 'gestor'@'localhost';
CREATE USER IF NOT EXISTS 'gestor'@'127.0.0.1' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t06_quiz.* TO 'gestor'@'127.0.0.1';
