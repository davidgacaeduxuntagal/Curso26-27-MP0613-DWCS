<?php
/*
 * config.php
 *  Datos de conexión de TODOS los ejemplos y problemas: la base de datos "proyecto" del tema 4 (la del
 *  material, con el usuario "gestor" y la contraseña "secreto").
 *
 *  Si tu MariaDB usa otro puerto o tu usuario es otro, cámbialo solo aquí. getenv() permite además
 *  probar contra otro servidor sin tocar el fichero (por ejemplo: set DB_PUERTO=3307 en la terminal).
 *
 *  En una aplicación real este fichero NO se sube al repositorio y, si se puede, se guarda fuera de la
 *  carpeta pública del servidor web (htdocs).
 */
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'proyecto');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');
