<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: Empezar con hx-vals y la fila sustituida (outerHTML), Resolver con la ventana <dialog> (hx-on), HX-Retarget para el error del comentario y HX-Trigger para cerrarla <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/crear.php: lo que con Jaxon era Tablon::crear(). El formulario fNueva se envía con POST (hx-post) y la
 *  respuesta sustituye al formulario entero (hx-target="this", hx-swap="outerHTML"):
 *   - con errores: 422 y el mismo formulario con lo escrito y el error junto a cada campo;
 *   - si todo está bien: 200, el formulario vacío y, fuera de banda, la fila nueva (la primera de la tabla), el
 *     mensaje y los contadores.
 *  Cambia datos: solo por POST y con el token CSRF (cabecera X-CSRF-Token, que htmx añade por hx-headers).
 */
// arranque: configuración, autoload, funciones y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Incidencias;
use Tic\Peticion;

// 1) quién es (sin sesión, al login); 2) solo por POST; 3) el token CSRF
$usuario = Peticion::usuario();
Peticion::exigirMetodo('POST');
Peticion::exigirToken();

// 4) leer y validar los campos en el servidor (aunque el navegador ya valide con required y maxlength)
$aulas = Incidencias::aulas();
$valores = [
    'aula' => Peticion::texto($_POST, 'aula'),
    'equipo' => Peticion::texto($_POST, 'equipo'),
    'descripcion' => Peticion::texto($_POST, 'descripcion'),
];
$aulaId = filter_var($valores['aula'], FILTER_VALIDATE_INT);
$errores = [];
if ($aulaId === false || !isset($aulas[$aulaId])) {
    $errores['aula'] = 'Elige un aula de la lista.';
}
if (mb_strlen($valores['equipo']) < 2 || mb_strlen($valores['equipo']) > 40) {
    $errores['equipo'] = 'Escribe el equipo (de 2 a 40 caracteres): PC-07, proyector...';
}
if (mb_strlen($valores['descripcion']) < 10 || mb_strlen($valores['descripcion']) > 500) {
    $errores['descripcion'] = 'Describe el problema (de 10 a 500 caracteres).';
}

// 5) con errores: 422 y el formulario con lo escrito y cada error en el <span> de su campo (y el #mensaje vacío)
if ($errores !== []) {
    // 422 Unprocessable Content: "te he entendido, pero los datos no valen". htmx lo intercambia porque así está
    // configurado responseHandling en index.php; en F12 -> Red se ve en rojo, distinto de un alta correcta (200).
    http_response_code(422);
    echo formularioNueva($aulas, $valores, $errores);
    echo htmlMensaje('', false, true);
    exit;
}

// 6) guardar y responder: el formulario vacío y, fuera de banda, la fila nueva arriba, el aviso de la tabla, el mensaje y los contadores
$id = Incidencias::crear($aulaId, $valores['equipo'], $valores['descripcion'], $usuario->id);
echo formularioNueva($aulas);
echo filaNuevaFueraDeBanda(Incidencias::buscar($id), $usuario);
echo htmlSinResultados('', true);
echo htmlMensaje("Incidencia n.º $id registrada.", false, true);
echo htmlContadores(Incidencias::contadores(), true);
