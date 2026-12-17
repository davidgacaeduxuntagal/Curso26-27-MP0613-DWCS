<?php
/*
 * 08-paginacion-scroll/funciones.php
 * Funciones que comparten las páginas del ejemplo: escapar HTML, saber si la petición la ha hecho htmx y leer
 * un número entero de la URL con límites.
 */
declare(strict_types=1);

/** Escapa un texto para escribirlo en HTML (contenido o atributo). También en los fragmentos para htmx. */
function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * ¿La petición la ha hecho htmx (y no es una restauración del historial)? Sirve SOLO para decidir qué HTML se
 * devuelve (fragmento o página entera); NUNCA como medida de seguridad: cualquiera puede enviar esa cabecera.
 *
 * Si el usuario vuelve atrás y htmx no tiene la página en su caché del historial, la pide entera con
 * HX-Request: true Y HX-History-Restore-Request: true: en ese caso hay que devolver la página completa.
 */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

/**
 * Lee un entero de $_GET entre $min y $max. Si falta, no es un entero (?pagina=abc, ?pagina[]=1, ?pagina=2.5)
 * o se sale de los límites, devuelve $porDefecto. Así nunca llega a la consulta un valor que no esperamos.
 */
function enteroGet(string $nombre, int $porDefecto, int $min, int $max): int
{
    $valor = filter_input(INPUT_GET, $nombre, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max],
    ]);
    // filter_input devuelve null si no existe el parámetro y false si no es válido (o si es un array)
    return is_int($valor) ? $valor : $porDefecto;
}
