<?php
/*
 * claves.ejemplo.php — Plantilla de los secretos de la API de la tienda.
 *  Cópiala como claves.php y cambia los valores. claves.php NO se sube al repositorio (está en .gitignore):
 *  así los secretos no acaban en GitHub. En producción también se pueden leer de variables de entorno.
 *
 *  - bd_usuario / bd_clave: usuario de MariaDB con permisos sobre la base de datos "proyecto".
 *  - jwt: clave para firmar los tokens. Larga y aleatoria; para crear una:
 *        php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
 *  - claves_api: las aplicaciones que pueden ver el stock. Se guarda la HUELLA sha256 de cada clave (como el
 *    hash de una contraseña), nunca la clave. Para calcularla:
 *        php -r "echo hash('sha256', 'la-clave-que-das-al-cliente'), PHP_EOL;"
 */
return [
    'bd_usuario' => 'gestor',
    'bd_clave' => 'secreto',
    'jwt' => 'CAMBIA-ESTO-por-64-caracteres-hexadecimales-aleatorios',
    'claves_api' => [
        // hash('sha256', clave) => datos del cliente
        // '9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08' => ['cliente' => 'Nombre de la aplicación'],
    ],
];
