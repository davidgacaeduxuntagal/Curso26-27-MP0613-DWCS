<?php
/*
 * public/panel.php: atiende las peticiones de htmx del panel del profesorado. Es lo que con Jaxon eran la clase
 * registrada PanelProfesor y ajax.php: cada botón del panel hace un POST aquí con accion=abrir, accion=cerrar...
 * (el name/value del botón) y la respuesta es HTML: los bloques del panel, cada uno con su id y hx-swap-oob, y la
 * caja #aviso.
 * Cualquiera puede enviar un POST a esta dirección (con curl, o copiando una petición de la pestaña Red y
 * cambiándola), y no solo nuestra página. Por eso, en CADA petición: solo acciones de la lista blanca, la sesión y
 * el rol de profesor, el token CSRF y los datos validados. El profesor nunca envía el id de la partida: se usa SU
 * partida en curso.
 */
// arranque (sesión, clases y funciones)
require __DIR__ . '/../arranque.php';

use QuizAula\Sesion;
use QuizAula\Modelo\Cuestionario;
use QuizAula\Modelo\Partida;
use QuizAula\Pantalla;
use QuizAula\QuizException;

// 1) solo POST de htmx y una acción de la lista blanca, con todos los campos de texto (si no, 400)
$accion = accionPedida([
    'salir',
    'estado', 'crearPartida', 'abrir', 'cerrar', 'siguiente', 'terminar',
]);

// 2) la sesión de un profesor (sin ella, o con la de un alumno: 403 y HX-Redirect a profesor.php con el aviso)
$profesorId = Sesion::id(Sesion::PROFESOR);
if ($profesorId === null) {
    echarFuera('profesor.php', 'permiso');
}

// 3) el token CSRF de la cabecera X-CSRF-Token (403 si no es el de la sesión)
exigirToken();

// 4) Salir: cerrar la sesión y volver al formulario de acceso (HX-Redirect)
if ($accion === 'salir') {
    Sesion::salir();
    irA('profesor.php');
}

// 5) la acción, con sus datos validados. Una regla del juego que no se cumple (QuizException) es un aviso para el profesor; cualquier otro error, un aviso sin detalles técnicos
try {
    switch ($accion) {
        case 'crearPartida':
            // empezar una partida con un cuestionario SUYO, si no tiene otra en marcha
            $id = filter_var($_POST['cuestionario'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $elegido = $id === false ? null : Cuestionario::buscarDelProfesor($id, $profesorId);
            if ($elegido === null || $elegido->preguntas === 0) {
                throw new QuizException('Ese cuestionario no existe.');
            }
            $ultima = Partida::ultimaDe($profesorId);
            if ($ultima !== null && $ultima->enCurso()) {
                throw new QuizException('Ya tienes una partida en marcha: termínala antes de empezar otra.');
            }
            Partida::crear($profesorId, $elegido);
            break;
        case 'abrir':
            // abrir la pregunta actual de SU partida en curso (solo si está preparada)
            if (!Partida::enCursoDe($profesorId)->abrir()) {
                throw new QuizException('Solo se puede abrir una pregunta que está preparada.');
            }
            break;
        case 'cerrar':
            if (!Partida::enCursoDe($profesorId)->cerrar()) {
                throw new QuizException('Solo se puede cerrar una pregunta abierta.');
            }
            break;
        case 'siguiente':
            // la pregunta siguiente (o terminar tras la última); solo con la pregunta cerrada
            if (!Partida::enCursoDe($profesorId)->siguiente()) {
                throw new QuizException('Cierra la pregunta antes de pasar a la siguiente.');
            }
            break;
        case 'terminar':
            Partida::enCursoDe($profesorId)->terminar();
            break;
        // 'estado': no cambia nada, solo se dibuja el panel
    }

    // la respuesta: los bloques del panel, leídos otra vez de la base de datos, cada uno a su id (fuera de banda)
    // el sondeo envía las firmas de lo que ya tiene: solo van los bloques que han cambiado; si no ha cambiado ninguno, 204 (htmx no hace nada)
    $html = Pantalla::oob(Pantalla::panel($profesorId), firmasRecibidas());
    if ($accion === 'estado') {
        if ($html === '') {
            http_response_code(204);        // No Content
        }
        echo $html;                         // el sondeo no toca el aviso
        exit;
    }
    echo $html, Pantalla::aviso('', true);                  // después de un botón, el aviso anterior se borra
} catch (QuizException $e) {
    echo Pantalla::aviso($e->getMessage(), true);
} catch (Throwable $e) {
    // un fallo inesperado (MariaDB parada...): el detalle, solo en el registro
    error_log('panel.php: ' . $e->getMessage());
    echo Pantalla::aviso('No se ha podido completar la operación.', true);
}
