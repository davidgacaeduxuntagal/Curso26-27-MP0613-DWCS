<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/borrar.php: lo que con Jaxon era Tablon::borrar(). El botón Borrar de una fila pide, después del
 *  confirm() de hx-confirm, DELETE borrar.php?id=5 (hx-delete: en htmx 2 los parámetros de un DELETE van en la
 *  URL, así que el id está en $_GET). Con hx-swap="delete" htmx quita la fila de la página; la respuesta solo
 *  trae, fuera de banda, el mensaje y los contadores.
 *  Puede borrar quien la creó mientras está abierta, y la coordinación TIC cualquiera.
 */
// arranque: configuración, autoload, funciones y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Incidencias;
use Tic\Peticion;

// 1) quién es (sin sesión, al login); 2) solo por DELETE; 3) el token CSRF
$usuario = Peticion::usuario();
Peticion::exigirMetodo('DELETE');
Peticion::exigirToken();

// 4) la incidencia debe existir y este usuario poder borrarla (si no: el aviso, y la fila se queda)
$id = Peticion::id($_GET['id'] ?? null);
$incidencia = $id === null ? null : Incidencias::buscar($id);
if ($incidencia === null) {
    Peticion::aviso(404, 'Esa incidencia no existe.');
}
if (!$usuario->puedeBorrar($incidencia)) {
    Peticion::aviso(403, 'Solo puedes borrar las incidencias que has creado tú y mientras están abiertas.');
}

// 5) borrar: el DELETE del profesorado repite la regla en el WHERE (segunda barrera)
if (!Incidencias::borrar($id, $usuario->esCoordinacion() ? null : $usuario->id)) {
    Peticion::aviso(409, 'Alguien acaba de cambiar esa incidencia. Recarga la página.');
}

// 6) responder: la fila la quita htmx (hx-swap="delete"); aquí solo el mensaje y los contadores fuera de banda
echo htmlMensaje("Incidencia n.º $id borrada.", false, true);
echo htmlContadores(Incidencias::contadores(), true);
