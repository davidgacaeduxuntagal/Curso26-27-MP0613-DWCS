<?php
/*
 * 08-paginacion-scroll/vistas.php
 * Funciones de vista: devuelven trozos de HTML. Las usan las páginas completas y las respuestas a htmx, de modo
 * que una fila o la barra de paginación se pintan igual al cargar la página que al pedirlas con htmx.
 */
declare(strict_types=1);

require_once __DIR__ . '/funciones.php';

/**
 * Las filas <tr> de unos productos (plantilla parciales/filas.php).
 * @param array<string, string> $atributosUltima atributos fijos (de nuestro código) para la última fila
 */
function vistaFilas(array $productos, array $atributosUltima = []): string
{
    ob_start();                       // lo que escriba la plantilla se guarda en vez de enviarse
    require __DIR__ . '/parciales/filas.php';
    return (string) ob_get_clean();
}

/** Cabecera de la tabla de productos. */
function vistaCabeceraTabla(): string
{
    return '<thead><tr><th class="numero">Id</th><th>Producto</th><th>Familia</th><th class="numero">PVP</th></tr></thead>';
}

/** Principio de una página completa (con htmx en el <head>). */
function vistaInicioPagina(string $titulo): string
{
    $titulo = e($titulo);
    return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>{$titulo}</title>
            <link rel="stylesheet" href="estilos.css">
            <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
            <script src="js/htmx.min.js"></script>
        </head>
        <body>
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="paginas.php">Anterior / siguiente</a>
            <a href="cargar-mas.php">Cargar más</a>
            <a href="scroll-infinito.php">Scroll infinito</a>
        </nav>
        HTML;
}

function vistaFinPagina(): string
{
    return "\n</body>\n</html>\n";
}
