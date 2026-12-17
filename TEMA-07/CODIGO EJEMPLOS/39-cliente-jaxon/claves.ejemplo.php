<?php
/*
 * claves.ejemplo.php — Plantilla de la configuración del cliente con Jaxon. Cópiala como claves.php.
 *  claves.php NO se sube al repositorio (.gitignore): lleva la clave de API, que es un secreto.
 *  - api_url: dónde está la API REST de la tienda (32-api-tienda).
 *  - api_clave: la clave de API que la tienda ha dado a esta web (con ella se puede ver el stock).
 */
return [
    'api_url' => 'http://127.0.0.1:8032/api/v1',
    'api_clave' => 'pide-la-clave-al-administrador-de-la-api',
];
