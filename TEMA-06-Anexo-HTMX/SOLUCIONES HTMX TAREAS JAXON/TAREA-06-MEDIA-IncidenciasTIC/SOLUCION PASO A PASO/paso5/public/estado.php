<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: Empezar con hx-vals y la fila sustituida (outerHTML), Resolver con la ventana <dialog> (hx-on), HX-Retarget para el error del comentario y HX-Trigger para cerrarla <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/estado.php: lo que con Jaxon era Tablon::cambiarEstado(). Lo piden por POST el botón Empezar de una fila
 *  (hx-vals='{"id":1,"estado":"en_curso"}') y el formulario de la ventana (id, "resuelta" y el comentario).
 *  La respuesta correcta es la FILA NUEVA, que sustituye a la de la página (hx-swap="outerHTML"): cambian a la vez
 *  su contenido, su clase (el color) y sus botones. Fuera de banda van el mensaje y los contadores.
 *  Solo la coordinación TIC, solo al estado siguiente y, para resolver, con el comentario.
 */
// arranque: configuración, autoload, funciones y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Estado;
use Tic\Modelo\Incidencias;
use Tic\Peticion;

// 1) quién es (sin sesión, al login); 2) solo por POST; 3) el token CSRF; 4) solo la coordinación TIC
$usuario = Peticion::usuario();
Peticion::exigirMetodo('POST');
Peticion::exigirToken();
if (!$usuario->esCoordinacion()) {
    Peticion::aviso(403, 'Solo la coordinación TIC puede cambiar el estado de una incidencia.');
}

// 5) validar los datos: la incidencia existe y el estado pedido es el siguiente al que tiene (lista blanca del enum)
$id = Peticion::id($_POST['id'] ?? null);
$incidencia = $id === null ? null : Incidencias::buscar($id);
if ($incidencia === null) {
    Peticion::aviso(404, 'Esa incidencia no existe.');
}
$actual = Estado::from($incidencia['estado']);
$nuevo = Estado::desde($_POST['estado'] ?? null);
if ($nuevo === null || $nuevo !== $actual->siguiente()) {
    Peticion::aviso(409, $actual === Estado::Resuelta
        ? 'Esa incidencia ya está resuelta.'
        : 'Una incidencia «' . $actual->etiqueta() . '» solo puede pasar a «' . $actual->siguiente()->etiqueta() . '».');
}

// 6) para resolver hace falta el comentario: si falta, 422 y el formulario de la ventana con el error (HX-Retarget: la ventana sigue abierta)
$comentario = Peticion::texto($_POST, 'comentario');
if ($nuevo === Estado::Resuelta && (mb_strlen($comentario) < 5 || mb_strlen($comentario) > 300)) {
    // el destino del formulario era la fila (#inc-2): el error va, en cambio, al propio formulario de la ventana
    http_response_code(422);
    header('HX-Retarget: #fResolver');
    header('HX-Reswap: outerHTML');
    echo formularioResolver($id, $comentario, 'Explica cómo se ha resuelto (de 5 a 300 caracteres).');
    exit;
}

// 7) guardar: el UPDATE lleva el estado anterior en el WHERE (si otra persona la ha cambiado entretanto, no se toca)
if (!Incidencias::cambiarEstado($id, $actual, $nuevo, $nuevo === Estado::Resuelta ? $comentario : null)) {
    Peticion::aviso(409, 'Alguien acaba de cambiar esa incidencia. Recarga la página.');
}

// 8) responder: la fila nueva (sustituye a la de la página), el mensaje y los contadores fuera de banda y, si se ha resuelto, el evento que cierra la ventana
if ($nuevo === Estado::Resuelta) {
    // HX-Trigger: htmx lanza el evento "cerrar-resolver" en el formulario que hizo la petición; sube hasta el
    // <dialog>, que lo escucha con hx-on:cerrar-resolver="this.close()" (con Jaxon: $respuesta->call('cerrarResolver'))
    header('HX-Trigger: cerrar-resolver');
}
echo filaIncidencia(Incidencias::buscar($id), $usuario);
echo htmlMensaje("Incidencia n.º $id: " . $nuevo->etiqueta() . '.', false, true);
echo htmlContadores(Incidencias::contadores(), true);
