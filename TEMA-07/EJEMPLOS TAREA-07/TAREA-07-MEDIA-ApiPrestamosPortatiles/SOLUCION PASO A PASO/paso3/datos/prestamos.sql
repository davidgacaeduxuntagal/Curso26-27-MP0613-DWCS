-- Base de datos SQLite de la API de préstamos de portátiles del IES de Rodeira.
-- La API la crea sola (datos/prestamos.sqlite) con este script la primera vez que recibe una petición.
-- Para volver a empezar con estos datos, borra datos/prestamos.sqlite.
--
-- Usuarios de prueba (contraseñas en claro SOLO aquí y en el README):
--   rosa  / Rosa.2026   Rosa Abal, coordinadora TIC (rol tic: ve, cambia y anula todos los préstamos)
--   uxia  / Uxia.2026   Uxía Rodal, docente
--   brais / Brais.2026  Brais Lorenzo, docente
--   antia / Antia.2026  Antía Souto, docente (sin préstamos)

CREATE TABLE usuarios (
    id      INTEGER PRIMARY KEY,
    usuario TEXT NOT NULL UNIQUE,
    nombre  TEXT NOT NULL,
    hash    TEXT NOT NULL,                        -- password_hash(): nunca la contraseña en claro
    rol     TEXT NOT NULL CHECK (rol IN ('docente', 'tic'))
);

CREATE TABLE tokens (
    hash       TEXT PRIMARY KEY,                  -- SHA-256 del token: el token en claro no se guarda
    usuario_id INTEGER NOT NULL REFERENCES usuarios (id) ON DELETE CASCADE,
    caduca     INTEGER NOT NULL                   -- marca de tiempo Unix (segundos desde 1970)
);

CREATE TABLE portatiles (
    id     INTEGER PRIMARY KEY,
    codigo TEXT NOT NULL UNIQUE,                  -- letra del carro y número: A-01
    carro  TEXT NOT NULL,
    modelo TEXT NOT NULL,
    estado TEXT NOT NULL DEFAULT 'disponible' CHECK (estado IN ('disponible', 'averiado', 'retirado'))
);

CREATE TABLE prestamos (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,   -- AUTOINCREMENT: el id de un préstamo anulado no se repite
    portatil_id   INTEGER NOT NULL REFERENCES portatiles (id),
    usuario_id    INTEGER NOT NULL REFERENCES usuarios (id),
    fecha         TEXT NOT NULL,                       -- aaaa-mm-dd
    franja        INTEGER NOT NULL CHECK (franja BETWEEN 1 AND 6),
    grupo         TEXT NOT NULL,
    observaciones TEXT NOT NULL DEFAULT '',
    UNIQUE (portatil_id, fecha, franja)                -- un portátil no se presta dos veces en la misma sesión
);

INSERT INTO usuarios (id, usuario, nombre, hash, rol) VALUES
    (1, 'rosa',  'Rosa Abal',     '$2y$10$zxTqCq6BZrL7B7HqEngI9.TdnoDg5g9/ItSZSM6e2Z5gt0t4FQQ/C', 'tic'),
    (2, 'uxia',  'Uxía Rodal',    '$2y$10$3gWS5tm13Y4br1YdJhXck.61PVFRqJSsYvhnEIjSg8PQuDIW/eb.u', 'docente'),
    (3, 'brais', 'Brais Lorenzo', '$2y$10$aDZwk0hf9pFEDhsdGBuwp.70bzcKEXP/UN.jrTul65tw7gAX7wfju', 'docente'),
    (4, 'antia', 'Antía Souto',   '$2y$10$m4jjZc1rac8mosjFui3n0OZlX1MOPsU/D8v8MoUMxfSfv56CMGEbK', 'docente');

-- Un token CADUCADO de Uxía para probar el 401 "El token ha caducado": "cad0" repetido 16 veces.
INSERT INTO tokens (hash, usuario_id, caduca) VALUES
    ('18eda5acd27c10e29068b3a22173eead5c5156b877736a3ed1a60078363e0b38', 2, 1577836800);

INSERT INTO portatiles (id, codigo, carro, modelo, estado) VALUES
    (1,  'A-01', 'A', 'Lenovo ThinkPad E14', 'disponible'),
    (2,  'A-02', 'A', 'Lenovo ThinkPad E14', 'disponible'),
    (3,  'A-03', 'A', 'Lenovo ThinkPad E14', 'disponible'),
    (4,  'A-04', 'A', 'Lenovo ThinkPad E14', 'averiado'),
    (5,  'A-05', 'A', 'Lenovo ThinkPad E14', 'disponible'),
    (6,  'B-01', 'B', 'HP ProBook 440',      'disponible'),
    (7,  'B-02', 'B', 'HP ProBook 440',      'disponible'),
    (8,  'B-03', 'B', 'HP ProBook 440',      'disponible'),
    (9,  'B-04', 'B', 'HP ProBook 440',      'disponible'),
    (10, 'B-05', 'B', 'HP ProBook 440',      'averiado'),
    (11, 'C-01', 'C', 'Acer TravelMate P2',  'disponible'),
    (12, 'C-02', 'C', 'Acer TravelMate P2',  'disponible'),
    (13, 'C-03', 'C', 'Acer TravelMate P2',  'disponible'),
    (14, 'C-04', 'C', 'Acer TravelMate P2',  'disponible'),
    (15, 'C-05', 'C', 'Acer TravelMate P2',  'retirado');

INSERT INTO prestamos (id, portatil_id, usuario_id, fecha, franja, grupo, observaciones) VALUES
    (1, 1,  2, '2027-01-12', 2, '1º DAW',   'Prácticas de HTML'),
    (2, 2,  2, '2027-01-12', 2, '1º DAW',   ''),
    (3, 6,  3, '2027-01-13', 4, '2º ESO B', 'Kahoot de Historia'),
    (4, 8,  3, '2027-01-14', 1, '1º BAC A', ''),
    (5, 11, 1, '2027-01-15', 6, '2º DAW',   'Prueba del proyector'),
    (6, 3,  2, '2026-12-14', 3, '1º DAW',   'Examen práctico');
