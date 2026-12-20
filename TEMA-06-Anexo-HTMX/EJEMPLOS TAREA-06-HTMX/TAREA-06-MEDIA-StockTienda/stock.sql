-- stock.sql — Base de datos t06h_stock: la tienda de siempre (tiendas, familias, productos y stocks, con los
-- mismos datos que la base de datos "proyecto") y una tabla de usuarios con su rol.
--
-- Cárgalo como administrador desde la carpeta en la que esté este fichero:
--     Windows (XAMPP):  C:\xampp\mysql\bin\mysql -u root -p < stock.sql      (o phpMyAdmin > Importar)
--     Linux:            sudo mysql -u root < stock.sql
--
-- ¡ATENCIÓN! La primera orden BORRA la base de datos t06h_stock si ya existe: así se puede ejecutar tantas veces
-- como haga falta y empezar siempre con los mismos datos.
--
-- Usuarios de la aplicación (la contraseña NO se guarda: se guarda el resultado de password_hash()):
--     antia / encargado123   Antía Lorenzo Pazos   rol encargado: consulta y cambia las unidades
--     brais / consulta123    Brais Otero Castro    rol consulta:  solo consulta

DROP DATABASE IF EXISTS t06h_stock;
CREATE DATABASE t06h_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE t06h_stock;

CREATE TABLE tiendas (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tlf    VARCHAR(13) NULL
) ENGINE = InnoDB;

CREATE TABLE familias (
    cod    VARCHAR(6) PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE productos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(200) NOT NULL,
    nombre_corto VARCHAR(50) UNIQUE NOT NULL,
    descripcion  TEXT NULL,
    pvp          DECIMAL(10, 2) NOT NULL,
    familia      VARCHAR(6) NOT NULL,
    CONSTRAINT fk_prod_fam FOREIGN KEY (familia) REFERENCES familias (cod)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB;

-- Una fila por producto y tienda. Si un producto no tiene fila en una tienda, en esa tienda tiene 0 unidades:
-- la aplicación la crea la primera vez que se guardan sus unidades (INSERT ... ON DUPLICATE KEY UPDATE).
CREATE TABLE stocks (
    producto INT,
    tienda   INT,
    unidades INT UNSIGNED NOT NULL,
    CONSTRAINT pk_stock PRIMARY KEY (producto, tienda),
    CONSTRAINT fk_stock_prod FOREIGN KEY (producto) REFERENCES productos (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_stock_tienda FOREIGN KEY (tienda) REFERENCES tiendas (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE usuarios (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(20) NOT NULL UNIQUE,
    nombre  VARCHAR(100) NOT NULL,
    hash    VARCHAR(255) NOT NULL,
    rol     ENUM('encargado', 'consulta') NOT NULL
) ENGINE = InnoDB;

INSERT INTO tiendas VALUES (1, 'CENTRAL', '600100100'), (2, 'SUCURSAL1', '600100200'), (3, 'SUCURSAL2', NULL);

INSERT INTO familias VALUES ('CAMARA', 'Cámaras digitales'), ('CONSOL', 'Consolas'), ('EBOOK', 'Libros electrónicos'),
    ('IMPRES', 'Impresoras'), ('MEMFLA', 'Memorias flash'), ('MP3', 'Reproductores MP3'),
    ('MULTIF', 'Equipos multifunción'), ('NETBOK', 'Netbooks'), ('ORDENA', 'Ordenadores'),
    ('PORTAT', 'Ordenadores portátiles'), ('ROUTER', 'Routers'), ('SAI', 'Sistemas de alimentación ininterrumpida'),
    ('SOFTWA', 'Software'), ('TV', 'Televisores'), ('VIDEOC', 'Videocámaras');

-- Los productos de la tienda (sin las descripciones largas, que esta aplicación no usa)
INSERT INTO productos (id, nombre, nombre_corto, pvp, familia) VALUES
    (1, 'Nintendo 3DS negro', '3DSNG', 270.00, 'CONSOL'),
    (2, 'Acer AX3950 I5-650 4GB 1TB W7HP', 'ACERAX3950', 410.00, 'ORDENA'),
    (3, 'Archos Clipper MP3 2GB negro', 'ARCLPMP32GBN', 26.70, 'MP3'),
    (4, 'Sony Bravia 32IN FULLHD KDL-32BX400', 'BRAVIA2BX400', 356.90, 'TV'),
    (5, 'Asus EEEPC 1005PXD N455 1 250 BL', 'EEEPC1005PXD', 245.40, 'NETBOK'),
    (6, 'HP Mini 110-3120 10.1LED N455 1GB 250GB W7S negro', 'HPMIN1103120', 270.00, 'NETBOK'),
    (7, 'Canon Ixus 115HS azul', 'IXUS115HSAZ', 196.70, 'CAMARA'),
    (8, 'Kingston DataTraveler 16GB DT101G2 USB2.0 negro', 'KSTDT101G2', 19.20, 'MEMFLA'),
    (9, 'Kingston DataTraveler G3 32GB rojo', 'KSTDTG332GBR', 40.00, 'MEMFLA'),
    (10, 'Kingston MicroSDHC 8GB', 'KSTMSDHC8GB', 10.20, 'MEMFLA'),
    (11, 'Canon Legria FS306 plata', 'LEGRIAFS306', 175.00, 'VIDEOC'),
    (12, 'LG TDT HD 23 M237WDP-PC FULL HD', 'LGM237WDP', 186.00, 'TV'),
    (13, 'HP Laserjet Pro Wifi P1102W', 'LJPROP1102W', 99.90, 'IMPRES'),
    (14, 'Pentax Optio LS1100', 'OPTIOLS1100', 104.80, 'CAMARA'),
    (15, 'Lector ebooks Papyre6 con SD2GB + 500 ebooks', 'PAPYRE62GB', 205.50, 'EBOOK'),
    (16, 'Packard Bell I8103 23 I3-550 4G 640GB NVIDIAG210', 'PBELLI810323', 761.80, 'ORDENA'),
    (17, 'Canon Pixma IP4850', 'PIXMAIP4850', 97.30, 'IMPRES'),
    (18, 'Canon Pixma MP252', 'PIXMAMP252', 41.60, 'MULTIF'),
    (19, 'PS3 con disco duro de 320GB', 'PS3320GB', 380.00, 'CONSOL'),
    (20, 'Canon Powershot A3100 plata', 'PWSHTA3100PT', 101.40, 'CAMARA'),
    (21, 'Samsung CLX3175', 'SMSGCLX3175', 190.00, 'MULTIF'),
    (22, 'Samsung N150 10.1LED N450 1GB 250GB BAT6 BT W7 R', 'SMSN150101LD', 260.60, 'NETBOK'),
    (23, 'Samsung SMX-C200PB EDC ZOOM 10X', 'SMSSMXC200PB', 127.20, 'VIDEOC'),
    (24, 'Epson Stylus SX515W', 'STYLUSSX515W', 77.50, 'MULTIF'),
    (25, 'Toshiba SD16GB Class10 Jewel Case', 'TSSD16GBC10J', 32.60, 'MEMFLA'),
    (26, 'Creative Zen MP4 8GB Style 300', 'ZENMP48GB300', 58.90, 'MP3');

INSERT INTO stocks VALUES (1, 1, 2), (1, 2, 1), (2, 1, 1), (3, 2, 1), (3, 3, 2), (4, 3, 1), (5, 1, 2), (5, 2, 1),
    (6, 2, 1), (6, 3, 2), (7, 2, 2), (8, 3, 1), (9, 1, 1), (9, 2, 2), (10, 2, 2), (10, 3, 2), (11, 2, 1), (12, 1, 1),
    (13, 2, 2), (14, 1, 3), (14, 2, 1), (15, 1, 2), (15, 3, 1), (16, 2, 1), (17, 2, 1), (17, 3, 2), (18, 2, 1),
    (19, 1, 1), (20, 2, 2), (20, 3, 2), (21, 2, 1), (22, 3, 1), (23, 2, 1), (24, 1, 1), (25, 3, 2), (26, 1, 3),
    (26, 2, 2), (26, 3, 2);

-- Hashes calculados con  php -r "echo password_hash('encargado123', PASSWORD_DEFAULT), PHP_EOL;"
INSERT INTO usuarios (usuario, nombre, hash, rol) VALUES
    ('antia', 'Antía Lorenzo Pazos', '$2y$10$aOHw9xoxWYTUMJOurH1iOOWgX5.97L1Rk0J8YgvynNoQcu7EqogVW', 'encargado'),  -- encargado123
    ('brais', 'Brais Otero Castro', '$2y$10$Tn3/0xNXYPjK7aQRU2PZ3uBO4s2ahtCTTAE7V2qJTV6IAuUoI2KYy', 'consulta');   -- consulta123

-- El usuario de MySQL de la aplicación, con permisos solo sobre esta base de datos
CREATE USER IF NOT EXISTS 'gestor'@'localhost' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t06h_stock.* TO 'gestor'@'localhost';
CREATE USER IF NOT EXISTS 'gestor'@'127.0.0.1' IDENTIFIED BY 'secreto';
GRANT ALL PRIVILEGES ON t06h_stock.* TO 'gestor'@'127.0.0.1';
