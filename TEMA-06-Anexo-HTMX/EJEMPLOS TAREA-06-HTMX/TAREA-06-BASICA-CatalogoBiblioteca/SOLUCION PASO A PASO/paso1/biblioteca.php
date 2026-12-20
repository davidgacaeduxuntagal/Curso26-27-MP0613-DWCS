<?php
/*
 * biblioteca.php — Funciones del catálogo: escapar, saber si pide htmx, validar los filtros y consultar SQLite.
 * Las usan index.php (la página entera) y buscar.php (los fragmentos para htmx).
 */
// TODO: cargar la configuración

// TODO: función auxiliar e(): escapar el texto para meterlo en el HTML (también en los fragmentos de htmx)

// TODO: función esPeticionHtmx(): ¿la petición la ha hecho htmx? Solo sirve para decidir QUÉ HTML se devuelve (fragmento o página entera), NUNCA como seguridad: cualquiera puede enviar esa cabecera
    // TODO: ...y no es una restauración del historial: entonces htmx manda también HX-Request, pero necesita la página entera

// TODO: función leerFiltros(array $datos): array -> los filtros validados: ['q' => texto, 'genero' => género o '', ...]
    // TODO: pagina: un entero de 1 a MAX_PAGINA; si no (?pagina=abc, 0, -1, ?pagina[]=2), la 1

// TODO: función conectar(): PDO -> abre la base de datos SQLite y, si todavía no tiene la tabla libros, ejecuta datos/biblioteca.sql

// TODO: función patronLike(string $texto): string -> '%texto%' para encontrar el texto en cualquier parte
    // TODO: los comodines de LIKE que escribe el usuario (% y _) se escapan con \ (primero la propia \): «%» busca un % de verdad

// TODO: función condicionesSql(array $filtros): array -> [el WHERE, sus parámetros] (el SQL solo lleva textos fijos; lo que escribe el usuario va en los parámetros)
        // TODO: ESCAPE '\' dice a LIKE cuál es el carácter de escape (en SQLite no hay ninguno por defecto)

// TODO: función contarLibros(PDO $pdo, array $filtros): int -> cuántos libros cumplen los filtros

// TODO: función buscarLibros(PDO $pdo, array $filtros, int $desde, int $cuantos): array -> los libros ordenados por título (LIMIT / OFFSET)

// TODO: función consultarCatalogo(array $filtros, int $desde, int $cuantos): array -> ['total' => n, 'libros' => [...]]; si la base de datos falla, error_log y 500 sin detalles técnicos
