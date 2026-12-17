<?php
/*
 * public/pantalla.php: atiende las peticiones de htmx de la pantalla del alumno. Es lo que con Jaxon era la clase
 * registrada PantallaAlumno: responder (accion=responder con numero y opcion), estado (el sondeo) y salir. Como en
 * panel.php, en CADA petición: lista blanca de acciones, la sesión de un alumno cuyo jugador existe, el token CSRF
 * y los datos validados. Qué partida, qué pregunta y si todavía se puede responder lo decide el servidor.
 */
// arranque (sesión, clases y funciones)
require __DIR__ . '/../arranque.php';

use QuizAula\Modelo\Jugador;
use QuizAula\Modelo\Pregunta;
use QuizAula\Pantalla;
use QuizAula\QuizException;
use QuizAula\Sesion;

// 1) solo POST de htmx y una acción de la lista blanca, con todos los campos de texto (si no, 400)
$accion = accionPedida(['estado', 'responder', 'salir']);

// 2) la sesión de un alumno y su jugador (sin ella: 403 y HX-Redirect a la portada con el aviso)
$jugadorId = Sesion::id(Sesion::ALUMNO);
$jugador = $jugadorId === null ? null : Jugador::buscar($jugadorId);
if ($jugador === null) {
    echarFuera('index.php', 'fuera');
}

// 3) el token CSRF de la cabecera X-CSRF-Token (403 si no es el de la sesión)
exigirToken();

// 4) Salir: dejar la partida (cerrar la sesión) y volver a la portada (HX-Redirect)
if ($accion === 'salir') {
    Sesion::salir();
    irA('index.php');
}

// 5) responder: validar el número y la opción; Jugador::responder() decide si se puede (abierta, esa pregunta, una sola vez)
try {
    if ($accion === 'responder') {
        $numero = filter_var($_POST['numero'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $opcion = $_POST['opcion'] ?? null;
        if ($numero === false || !in_array($opcion, Pregunta::OPCIONES, true)) {
            throw new QuizException('Respuesta no válida.');
        }
        $jugador->responder($numero, $opcion);
    }

    // la respuesta: los bloques de su pantalla, cada uno a su id (fuera de banda)
    // TODO: el sondeo solo recibe lo que ha cambiado (204 si nada); si la partida ha terminado, 286: htmx deja de preguntar
    $html = Pantalla::oob(Pantalla::alumno($jugador));
    if ($accion === 'estado') {
        echo $html;                         // el sondeo (el botón Actualizar) no toca el aviso
        exit;
    }
    echo $html, Pantalla::aviso('', true);
} catch (QuizException $e) {
    echo Pantalla::aviso($e->getMessage(), true);
} catch (Throwable $e) {
    error_log('pantalla.php: ' . $e->getMessage());
    echo Pantalla::aviso('No se ha podido completar la operación.', true);
}
