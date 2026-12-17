-- 07-crud-carta/datos/carta-inicial.sql
-- Carta inicial del Bar Baio (SQLite). bd.php la carga sola la primera vez, cuando todavía no existe el
-- fichero carta.sqlite. Para volver a empezar, borra datos/carta.sqlite.

CREATE TABLE platos (
    id        INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre    TEXT    NOT NULL UNIQUE COLLATE NOCASE,   -- NOCASE: "pulpo" y "Pulpo" se consideran iguales (solo en letras sin tilde)
    categoria TEXT    NOT NULL CHECK (categoria IN ('Tapas', 'Raciones', 'Postres', 'Bebidas')),
    precio    INTEGER NOT NULL CHECK (precio > 0)          -- en céntimos: 350 son 3,50 € (sin errores de redondeo)
);

INSERT INTO platos (nombre, categoria, precio) VALUES
    ('Tortilla de Betanzos', 'Tapas', 250),
    ('Empanada de zamburiñas', 'Tapas', 300),
    ('Pementos de Padrón', 'Raciones', 600),
    ('Pulpo á feira', 'Raciones', 1250),
    ('Zorza con patacas', 'Raciones', 850),
    ('Filloas', 'Postres', 350),
    ('Tarta de Santiago', 'Postres', 400),
    ('Viño do Ribeiro (cunca)', 'Bebidas', 180);
