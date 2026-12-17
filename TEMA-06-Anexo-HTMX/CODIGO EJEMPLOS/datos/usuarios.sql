-- usuarios.sql — Añade la tabla "usuarios" a la base de datos "proyecto".
--
-- Ejecútalo DESPUÉS de proyecto.sql y datosProyecto.sql:
--     Linux:    sudo mysql -u root < usuarios.sql
--     Windows:  C:\xampp\mysql\bin\mysql -u root -p < usuarios.sql      (o phpMyAdmin > Importar)
--
-- Usuarios de prueba:   admin / secreto      gestor / pass
--
-- Las contraseñas NO se guardan: se guarda su hash calculado en PHP con password_hash() (bcrypt con sal
-- aleatoria). Por eso la columna es VARCHAR(255): el hash de bcrypt ocupa 60 caracteres, pero PHP puede cambiar
-- de algoritmo en el futuro (PASSWORD_DEFAULT) y el hash crecer. Para crear otros usuarios, calcula el hash con
--     php -r "echo password_hash('tu_contraseña', PASSWORD_DEFAULT), PHP_EOL;"
-- o con el script crear-hash.php de la carpeta 01-autenticacion.

USE proyecto;

DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
    usuario VARCHAR(20) PRIMARY KEY,
    pass    VARCHAR(255) NOT NULL
) ENGINE = InnoDB;

INSERT INTO usuarios (usuario, pass) VALUES
    ('admin',  '$2y$10$bRPFU.8fk07nTf5c5rPX2u.2XPi5GBIOsiSCk6ZM7Qi6qZLy6vN9i'),   -- secreto
    ('gestor', '$2y$10$lA0ubS880wNuBu0hy6AznuG7izVmsSmleWAUC66weY9GH0yBHAgpq');   -- pass
