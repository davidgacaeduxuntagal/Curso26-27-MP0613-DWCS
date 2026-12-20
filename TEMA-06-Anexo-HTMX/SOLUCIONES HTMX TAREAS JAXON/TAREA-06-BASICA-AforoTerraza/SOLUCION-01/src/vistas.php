<?php
/*
 * src/vistas.php: el HTML que se repite en la página y en las respuestas a htmx. Solo funciones: no escribe nada.
 *
 * Con Jaxon, el servidor mandaba ÓRDENES (assign del número, assign de la clase, prepend del <li>...). Con htmx
 * manda directamente el HTML: el panel entero, la lista entera o un <li>. Por eso cada trozo lo pinta UNA función,
 * la misma al dibujar la página y al responder a htmx: así no puede salir distinto en un sitio y en otro.
 */
declare(strict_types=1);

// función e(string $texto): string -> el texto escapado para escribirlo en HTML (también en los fragmentos de htmx)
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función esPeticionHtmx(): bool -> ¿la ha hecho htmx (cabecera HX-Request) y no es una restauración del historial?
// Solo sirve para decidir QUÉ HTML se devuelve (un fragmento o la página entera), NUNCA como seguridad:
// cualquiera puede mandar esa cabecera.
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

// función htmlPanel(array $estado): string -> el panel: ocupación, libres, porcentaje y hora; su clase (verde, ambar o rojo) es el semáforo
function htmlPanel(array $estado): string
{
    $ocupacion = $estado['ocupacion'];
    return '<section id="panel" class="panel ' . semaforo($ocupacion) . '">' . "\n"
        . '    <p class="contador"><span id="ocupacion">' . $ocupacion . '</span> / ' . AFORO . '</p>' . "\n"
        . '    <p><span id="libres">' . (AFORO - $ocupacion) . '</span> plazas libres · <span id="porcentaje">'
        . porcentaje($ocupacion) . '</span> % ocupado</p>' . "\n"
        . '    <p class="hora">Datos de las <span id="hora">' . date('H:i:s') . '</span></p>' . "\n"
        . '</section>';
}

// función htmlAviso(string $texto, bool $oob = false): string -> la caja #aviso (lo que en Jaxon era un alert); vacía, no se ve
function htmlAviso(string $texto = '', bool $oob = false): string
{
    // role="alert": los lectores de pantalla lo leen en cuanto aparece. Con $oob = true lleva hx-swap-oob="true":
    // htmx lo pone en el sitio del elemento con el mismo id, aunque el destino de la petición sea otro.
    return '<div id="aviso" role="alert"' . ($oob ? ' hx-swap-oob="true"' : '') . '>' . e($texto) . '</div>';
}

// función htmlMovimiento(array $movimiento): string -> el <li> de un movimiento, con los textos escapados
function htmlMovimiento(array $movimiento): string
{
    $tipo = $movimiento['tipo'] === 'entra' ? 'entra' : 'sale';
    return '<li class="' . $tipo . '"><time>' . e($movimiento['hora']) . '</time> '
        . e($movimiento['camarero']) . ': ' . $tipo . ' un grupo de ' . $movimiento['personas']
        . ' <span class="tras">→ ' . $movimiento['ocupacion'] . '/' . AFORO . '</span></li>';
}

// función htmlHistorial(array $movimientos): string -> la lista <ol id="historial"> con un <li> por movimiento (sin espacios: vacía, es :empty)
function htmlHistorial(array $movimientos, bool $oob = false): string
{
    $html = '';
    foreach ($movimientos as $movimiento) {
        $html .= htmlMovimiento($movimiento);
    }
    // para htmx ($oob = true), con hx-swap-oob="true": sustituye a la lista de la página aunque el destino sea el panel
    return '<ol id="historial"' . ($oob ? ' hx-swap-oob="true"' : '') . '>' . $html . '</ol>';
}
