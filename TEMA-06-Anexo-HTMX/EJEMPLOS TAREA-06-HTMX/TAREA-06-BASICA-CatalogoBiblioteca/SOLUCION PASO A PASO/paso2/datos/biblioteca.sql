-- Catálogo de la biblioteca del IES de Rodeira (SQLite).
-- No hace falta ejecutarlo a mano: conectar() (biblioteca.php) lo ejecuta si la base de datos todavía no tiene la
-- tabla libros. Para empezar de cero, borra datos/biblioteca.sqlite.
-- Si quieres verlo con la consola de SQLite:  sqlite3 datos/biblioteca.sqlite < datos/biblioteca.sql

BEGIN TRANSACTION;

CREATE TABLE libros (
    id          INTEGER PRIMARY KEY,
    titulo      TEXT    NOT NULL,
    autor       TEXT    NOT NULL,
    genero      TEXT    NOT NULL,
    anio        INTEGER NOT NULL,
    disponibles INTEGER NOT NULL DEFAULT 0 CHECK (disponibles >= 0)   -- ejemplares que se pueden prestar ahora
);

INSERT INTO libros (titulo, autor, genero, anio, disponibles) VALUES
    ('Cantares gallegos', 'Rosalía de Castro', 'Literatura gallega', 1863, 3),
    ('Follas novas', 'Rosalía de Castro', 'Literatura gallega', 1880, 2),
    ('Memorias dun neno labrego', 'Xosé Neira Vilas', 'Literatura gallega', 1961, 5),
    ('O lapis do carpinteiro', 'Manuel Rivas', 'Literatura gallega', 1998, 4),
    ('Que me queres, amor?', 'Manuel Rivas', 'Literatura gallega', 1995, 2),
    ('Longa noite de pedra', 'Celso Emilio Ferreiro', 'Literatura gallega', 1962, 1),
    ('A esmorga', 'Eduardo Blanco Amor', 'Literatura gallega', 1959, 2),
    ('Sempre en Galiza', 'Alfonso Daniel Rodríguez Castelao', 'Literatura gallega', 1944, 1),
    ('Made in Galiza', 'Séchu Sende', 'Literatura gallega', 2007, 3),
    ('Os eidos', 'Uxío Novoneyra', 'Literatura gallega', 1955, 0),
    ('Os vellos non deben de namorarse', 'Alfonso Daniel Rodríguez Castelao', 'Literatura gallega', 1941, 2),
    ('Ollos de auga', 'Domingo Villar', 'Literatura gallega', 2006, 4),

    ('Don Quijote de la Mancha', 'Miguel de Cervantes', 'Literatura castellana', 1605, 4),
    ('La Regenta', 'Leopoldo Alas, Clarín', 'Literatura castellana', 1884, 1),
    ('Los pazos de Ulloa', 'Emilia Pardo Bazán', 'Literatura castellana', 1886, 2),
    ('Luces de bohemia', 'Ramón María del Valle-Inclán', 'Literatura castellana', 1924, 6),
    ('La casa de Bernarda Alba', 'Federico García Lorca', 'Literatura castellana', 1945, 5),
    ('Niebla', 'Miguel de Unamuno', 'Literatura castellana', 1914, 2),
    ('La colmena', 'Camilo José Cela', 'Literatura castellana', 1951, 1),
    ('Nada', 'Carmen Laforet', 'Literatura castellana', 1945, 3),
    ('Cien años de soledad', 'Gabriel García Márquez', 'Literatura castellana', 1967, 0),
    ('El camino', 'Miguel Delibes', 'Literatura castellana', 1950, 2),

    ('Harry Potter y la piedra filosofal', 'J. K. Rowling', 'Juvenil', 1997, 0),
    ('El principito', 'Antoine de Saint-Exupéry', 'Juvenil', 1943, 4),
    ('Marina', 'Carlos Ruiz Zafón', 'Juvenil', 1999, 2),
    ('Manolito Gafotas', 'Elvira Lindo', 'Juvenil', 1994, 3),
    ('Matilda', 'Roald Dahl', 'Juvenil', 1988, 2),
    ('La historia interminable', 'Michael Ende', 'Juvenil', 1979, 1),
    ('Momo', 'Michael Ende', 'Juvenil', 1973, 2),
    ('El hobbit', 'J. R. R. Tolkien', 'Juvenil', 1937, 3),
    ('Cando petan na porta pola noite', 'Xabier P. DoCampo', 'Juvenil', 1994, 2),
    ('Los juegos del hambre', 'Suzanne Collins', 'Juvenil', 2008, 0),

    ('El lenguaje de programación C', 'Brian W. Kernighan y Dennis M. Ritchie', 'Informática', 1978, 1),
    ('Código limpio', 'Robert C. Martin', 'Informática', 2008, 2),
    ('El programador pragmático', 'Andrew Hunt y David Thomas', 'Informática', 1999, 1),
    ('Patrones de diseño', 'Erich Gamma, Richard Helm, Ralph Johnson y John Vlissides', 'Informática', 1994, 1),
    ('Pro Git', 'Scott Chacon y Ben Straub', 'Informática', 2009, 2),
    ('Eloquent JavaScript', 'Marijn Haverbeke', 'Informática', 2011, 1),
    ('Modern PHP', 'Josh Lockhart', 'Informática', 2015, 1),
    ('Hypermedia Systems', 'Carson Gross, Adam Stepinski y Deniz Akşimşek', 'Informática', 2023, 1),
    ('Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Informática', 2009, 0),
    ('Refactoring', 'Martin Fowler', 'Informática', 1999, 1);

COMMIT;
