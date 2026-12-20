<?php
/*
 * 02-intercambios/elemento.php?estilo=...
 * Responde a los botones de hx-swap. Casi siempre devuelve un párrafo nuevo; según el estilo:
 *  - outerHTML: la zona COMPLETA, con su id="zona" (si no, la zona desaparecería y los botones se quedarían sin destino).
 *  - delete: htmx borra el destino y no usa la respuesta (da igual lo que se devuelva).
 *  - none: htmx no coloca la respuesta en el destino... pero SÍ procesa sus elementos hx-swap-oob.
 *  - reiniciar: el contenido inicial de #demo-swap.
 */
declare(strict_types=1);

require __DIR__ . '/datos.php';

$estilos = ['innerHTML', 'outerHTML', 'beforebegin', 'afterbegin', 'beforeend', 'afterend', 'delete', 'none', 'reiniciar'];
$estilo = $_GET['estilo'] ?? '';
if (!is_string($estilo) || !in_array($estilo, $estilos, true)) {
    http_response_code(400);
    exit('Estilo no válido.');
}

switch ($estilo) {
    case 'outerHTML':
        echo '<div id="zona" class="zona"><p class="nuevo aparece">Soy una zona NUEVA (outerHTML, ', hora(), ').</p></div>';
        break;
    case 'none':
        echo '<p>Este párrafo no se coloca en ningún sitio.</p>';
        echo '<strong id="hora-none" hx-swap-oob="true">petición con hx-swap="none" a las ', hora(), '</strong>';
        break;
    case 'reiniciar':
        echo '<div id="zona" class="zona"><p>Contenido inicial de la zona.</p></div>';
        break;
    default:
        echo '<p class="nuevo aparece">Nuevo párrafo con ', e($estilo), ' (', hora(), ').</p>';
}
