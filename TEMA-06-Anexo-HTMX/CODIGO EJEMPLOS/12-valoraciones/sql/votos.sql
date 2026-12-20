-- votos.sql — Tabla "votos" para el ejemplo de valoraciones de productos con htmx (12-valoraciones).
--
-- Ejecútalo DESPUÉS de los scripts de ../../datos (proyecto.sql, datosProyecto.sql y usuarios.sql):
--     Linux:    sudo mysql -u root < votos.sql
--     Windows:  C:\xampp\mysql\bin\mysql -u root -p < votos.sql      (o phpMyAdmin > Importar)
-- Usuarios para votar: los de usuarios.sql (admin / secreto y gestor / pass).
-- Si vuelves a ejecutar usuarios.sql, antes borra esta tabla (su clave ajena impide borrar "usuarios").

USE proyecto;

DROP TABLE IF EXISTS votos;
CREATE TABLE votos (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    cantidad TINYINT NOT NULL CHECK (cantidad BETWEEN 1 AND 5),
    idPr     INT NOT NULL,
    idUs     VARCHAR(20) NOT NULL,
    -- Un voto por usuario y producto: si el usuario vuelve a votar, INSERT ... ON DUPLICATE KEY UPDATE
    -- cambia su voto en lugar de añadir otro.
    CONSTRAINT uq_votos_usu_pro UNIQUE (idPr, idUs),
    CONSTRAINT fk_votos_usu FOREIGN KEY (idUs) REFERENCES usuarios (usuario)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_votos_pro FOREIGN KEY (idPr) REFERENCES productos (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

-- Unos votos de ejemplo
INSERT INTO votos (cantidad, idPr, idUs) VALUES
    (5, 1, 'admin'), (4, 1, 'gestor'),
    (3, 2, 'admin'),
    (2, 19, 'gestor');
