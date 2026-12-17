<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: Empezar con hx-vals y la fila sustituida (outerHTML), Resolver con la ventana <dialog> (hx-on), HX-Retarget para el error del comentario y HX-Trigger para cerrarla <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/resolver.php: el botón Resolver de una fila lo pide con GET resolver.php?id=2 (hx-get) y htmx mete la
 *  respuesta, el formulario del comentario (fResolver), dentro de la ventana (<div id="resolver"> del <dialog>).
 *  Con Jaxon, tablon.js abría la ventana y rellenaba el id sin preguntar al servidor; con htmx el formulario
 *  lo escribe el servidor (con el id dentro), así que comprueba lo mismo que estado.php antes de darlo.
 *  Solo lee: GET y sin token CSRF.
 */
// arranque: configuración, autoload, funciones y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Estado;
use Tic\Modelo\Incidencias;
use Tic\Peticion;

// 1) quién es (sin sesión, al login); 2) solo por GET; 3) solo la coordinación TIC
$usuario = Peticion::usuario();
Peticion::exigirMetodo('GET');
if (!$usuario->esCoordinacion()) {
    Peticion::aviso(403, 'Solo la coordinación TIC puede cambiar el estado de una incidencia.');
}

// 4) la incidencia debe existir y estar en curso (solo esas se resuelven)
$id = Peticion::id($_GET['id'] ?? null);
$incidencia = $id === null ? null : Incidencias::buscar($id);
if ($incidencia === null) {
    Peticion::aviso(404, 'Esa incidencia no existe.');
}
$actual = Estado::from($incidencia['estado']);
if ($actual !== Estado::EnCurso) {
    Peticion::aviso(409, $actual === Estado::Resuelta
        ? 'Esa incidencia ya está resuelta.'
        : 'Una incidencia «' . $actual->etiqueta() . '» solo puede pasar a «' . $actual->siguiente()->etiqueta() . '».');
}

// 5) responder: el formulario vacío para esta incidencia (al llegar a la ventana, su hx-on la abre)
echo formularioResolver($id);
