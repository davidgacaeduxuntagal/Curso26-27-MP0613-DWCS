<?php
/*
 * src/http.php — Funciones de HTTP de la API: leer la petición y escribir la respuesta
 */
declare(strict_types=1);

// TODO: class ErrorApi extends Exception: código HTTP, título, detalle, errores de cada parámetro y cabeceras extra

// TODO: función responder(int $estado, ?array $datos, array $cabeceras): código, cabeceras y cuerpo JSON
    // TODO: CORS: los datos son abiertos, así que cualquier web puede leerlos con fetch (no hay cookies ni claves)
    // TODO: HEAD: las mismas cabeceras que GET, pero sin cuerpo

// TODO: función responderError(ErrorApi $e): el error en formato application/problem+json
    // TODO: los errores no se guardan en caché

// TODO: función rutaPedida(): string -> la ruta sin la consulta ni la carpeta del proyecto (/api/v1/lineas/2)

// TODO: función parametro(string $nombre): ?string -> un parámetro de la consulta (400 si llega como array)
