<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: Empezar con hx-vals y la fila sustituida (outerHTML), Resolver con la ventana <dialog> (hx-on), HX-Retarget para el error del comentario y HX-Trigger para cerrarla <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/filtrar.php: lo que con Jaxon era Tablon::filtrar(). El formulario fFiltro lo pide con
 *  GET filtrar.php?aula=3&estado=&texto=pc (hx-get) y htmx mete la respuesta en <tbody id="cuerpo"> (hx-target).
 *  Responde un FRAGMENTO de HTML: las filas, más el aviso de debajo de la tabla y el #mensaje vacío fuera de banda.
 *  Solo lee: GET y sin token CSRF (no cambia nada). Ábrelo en el navegador: filtrar.php?aula=3
 */
// arranque: configuración, autoload, funciones y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Estado;
use Tic\Modelo\Incidencias;
use Tic\Peticion;

// 1) quién es: sin sesión, al login (HX-Redirect); 2) solo por GET
$usuario = Peticion::usuario();
Peticion::exigirMetodo('GET');

// 3) validar el filtro: todo textos; el aula, una de la tabla; el estado, de la lista blanca del enum; el texto, como mucho 50 caracteres
$filtro = $_GET;
$todoTexto = array_filter($filtro, 'is_string') === $filtro;          // nada de aula[]=1 ni estado[]=...
$aula = Peticion::texto($filtro, 'aula');
$estado = Peticion::texto($filtro, 'estado');
$texto = Peticion::texto($filtro, 'texto');
// '' = todas; si no, el aula debe existir y el estado estar en la lista blanca del enum
$aulaId = $aula === '' ? null : filter_var($aula, FILTER_VALIDATE_INT);
$estadoElegido = $estado === '' ? null : Estado::desde($estado);
if (!$todoTexto || $aulaId === false || ($aulaId !== null && !isset(Incidencias::aulas()[$aulaId]))
    || ($estado !== '' && $estadoElegido === null) || mb_strlen($texto) > 50) {
    // 422 + HX-Retarget: el error va a #mensaje y la tabla no cambia
    Peticion::aviso(422, 'El filtro no es válido.');
}

// 4) responder: las filas (van a #cuerpo) y, fuera de banda, el aviso de debajo de la tabla y el #mensaje vacío
$incidencias = Incidencias::listar($aulaId, $estadoElegido, $texto);
foreach ($incidencias as $incidencia) {
    echo filaIncidencia($incidencia, $usuario);
}
echo htmlSinResultados($incidencias === [] ? 'No hay incidencias con ese filtro.' : '', true);
echo htmlMensaje('', false, true);
