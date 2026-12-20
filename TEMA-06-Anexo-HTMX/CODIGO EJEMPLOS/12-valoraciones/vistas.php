<?php
/*
 * 12-valoraciones/vistas.php
 * Funciones de vista: las estrellas para votar, la media y el contador de votos del usuario. Las usan el
 * listado (página completa) y votar.php (respuesta a htmx).
 */
declare(strict_types=1);

/**
 * Las 5 estrellas para votar un producto, con el voto del usuario marcado.
 * hx-target="this" y hx-swap="outerHTML" están en el <div>: los HEREDAN los cinco botones (htmx 2 hereda los
 * atributos de los antepasados) y "this" significa "el elemento que tiene el atributo", es decir, el <div>.
 * Así la respuesta de votar.php sustituye al <div> entero.
 */
function vistaEstrellas(array $v, string $mensaje = ''): string
{
    $html = '<div class="estrellas" hx-target="this" hx-swap="outerHTML">';
    for ($i = 1; $i <= 5; $i++) {
        $marcada = $v['mi_voto'] !== null && $i <= $v['mi_voto'] ? ' marcada' : '';
        // hx-vals: JSON con los datos que se añaden a la petición POST (producto=3&puntos=4)
        $vals = e(json_encode(['producto' => $v['id'], 'puntos' => $i], JSON_THROW_ON_ERROR));
        $html .= "<button type=\"button\" class=\"estrella$marcada\" hx-post=\"votar.php\" hx-vals=\"$vals\""
            . " title=\"Votar $i\" aria-label=\"Votar $i de 5\">★</button>";
    }
    if ($mensaje !== '') {
        $html .= ' <small class="ok">' . e($mensaje) . '</small>';
    }
    return $html . '</div>';
}

/**
 * La media de un producto. Con $oob = true lleva hx-swap-oob="true": en la respuesta de votar.php va FUERA de
 * banda y htmx la coloca en el elemento con el mismo id (otra celda de la fila), no en el destino.
 */
function vistaMedia(array $v, bool $oob = false): string
{
    $atributos = 'id="media-' . $v['id'] . '" class="media"' . ($oob ? ' hx-swap-oob="true"' : '');
    if ($v['total'] === 0) {
        return "<span $atributos><small>Sin valorar</small></span>";
    }
    $llenas = (int) round($v['media']);
    return "<span $atributos>" . str_repeat('★', $llenas) . str_repeat('☆', 5 - $llenas)
        . ' <small>' . e(number_format($v['media'], 1, ',', '')) . ' (' . $v['total']
        . ($v['total'] === 1 ? ' valoración' : ' valoraciones') . ')</small></span>';
}

/** "Has valorado N productos" (cabecera de la página; también se actualiza fuera de banda). */
function vistaMisVotos(int $n, bool $oob = false): string
{
    return '<span id="mis-votos"' . ($oob ? ' hx-swap-oob="true"' : '') . '>Has valorado ' . $n
        . ($n === 1 ? ' producto' : ' productos') . '</span>';
}

/** Principio de página. $atributosBody: atributos del <body> (p. ej. hx-headers), empezando por un espacio. */
function vistaInicioPagina(string $titulo, string $atributosBody = ''): string
{
    $titulo = e($titulo);
    return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>$titulo</title>
            <link rel="stylesheet" href="estilos.css">
            <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
            <script src="js/htmx.min.js"></script>
        </head>
        <body$atributosBody>
        HTML;
}
