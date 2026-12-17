<?php
/*
 * src/ajax.php: las funciones que el navegador llama por AJAX con Jaxon. Se registran en public/index.php con
 * Jaxon::CALLABLE_FUNCTION y, en JavaScript, se llaman jaxon_actualizar(), jaxon_entrarGrupo('Uxía', '4')...
 *
 * No devuelven nada (: void): escriben en la RESPUESTA de Jaxon de esta petición (jaxon()->getResponse()), una
 * lista de órdenes (assign, prepend, alert...) que Jaxon envía al navegador al terminar y que su JavaScript
 * ejecuta en la página. Todo lo que reciben viene del cliente (cualquiera puede llamarlas con otros valores desde
 * la consola del navegador): se valida aquí, aunque la página ya ponga límites.
 */
declare(strict_types=1);

use Jaxon\Response\Response;
use function Jaxon\jaxon;

// función pintarEstado(Response $respuesta, array $estado): void -> añade las órdenes que ponen al día el panel
function pintarEstado(Response $respuesta, array $estado): void
{
    $ocupacion = $estado['ocupacion'];
    // assign(id, propiedad, valor): el valor es un string (con strict_types, pasarle un int sería un TypeError)
    $respuesta->assign('ocupacion', 'innerHTML', (string) $ocupacion);
    $respuesta->assign('libres', 'innerHTML', (string) (AFORO - $ocupacion));
    $respuesta->assign('porcentaje', 'innerHTML', (string) porcentaje($ocupacion));
    $respuesta->assign('panel', 'className', 'panel ' . semaforo($ocupacion));     // el color del semáforo
    $respuesta->assign('hora', 'innerHTML', date('H:i:s'));
}

// función actualizar(): void -> lee el fichero y repinta el panel y el historial entero (lo que han hecho los demás camareros)
function actualizar(): void
{
    $estado = leerEstado();
    $respuesta = jaxon()->getResponse();            // la respuesta de esta petición: Jaxon la envía al terminar
    pintarEstado($respuesta, $estado);
    $respuesta->html('historial', htmlHistorial($estado['movimientos']));
}

// función reiniciar(): void -> guarda el estado inicial (terraza vacía) y vacía el historial de la página
function reiniciar(): void
{
    $estado = estadoInicial();
    guardarEstado($estado);                         // no depende de lo que hubiera: basta con escribir
    $respuesta = jaxon()->getResponse();
    pintarEstado($respuesta, $estado);
    $respuesta->clear('historial');
}

// función validarCamarero(mixed $camarero): ?string -> el nombre si es uno de CAMAREROS; si no, null
function validarCamarero(mixed $camarero): ?string
{
    return is_string($camarero) && in_array($camarero, CAMAREROS, true) ? $camarero : null;
}

// función validarPersonas(mixed $personas): ?int -> un entero de 1 a MAX_GRUPO; si no, null
function validarPersonas(mixed $personas): ?int
{
    // Los argumentos viajan en JSON y llegan con su tipo de JavaScript: el .value de un <input> llega como
    // string ("4"), un número como int (o float: 2.5), y desde la consola alguien puede mandar un array (o un
    // objeto, que llega como array asociativo), true o null. Solo valen textos y enteros.
    if (!is_string($personas) && !is_int($personas)) {
        return null;
    }
    $n = filter_var($personas, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => MAX_GRUPO]]);
    return $n === false ? null : $n;
}

// función moverGrupo(string $tipo, mixed $camarero, mixed $personas): void -> entra ('entra') o sale ('sale') un grupo
function moverGrupo(string $tipo, mixed $camarero, mixed $personas): void
{
    $respuesta = jaxon()->getResponse();

    // 1) validar lo que llega del navegador
    $nombre = validarCamarero($camarero);
    if ($nombre === null) {
        $respuesta->alert('Elige quién eres en la lista de camareros.');
        return;                                     // la respuesta solo lleva el alert
    }
    $n = validarPersonas($personas);
    if ($n === null) {
        $respuesta->alert('El grupo tiene que ser de 1 a ' . MAX_GRUPO . ' personas.');
        return;
    }

    // 2) con el fichero bloqueado: leer, comprobar que se puede, cambiar y guardar
    $fichero = abrirParaCambiar();
    $estado = leerAbierto($fichero);
    $ocupacion = $estado['ocupacion'];
    $error = '';
    if ($tipo === 'entra' && $ocupacion + $n > AFORO) {
        $error = "No hay sitio para un grupo de $n: quedan " . (AFORO - $ocupacion) . ' plazas libres.';
    } elseif ($tipo === 'sale' && $n > $ocupacion) {
        $error = "No pueden salir $n personas: en la terraza hay $ocupacion.";
    }
    if ($error !== '') {
        cerrar($fichero);                           // sin guardar nada
        pintarEstado($respuesta, $estado);          // quizá otro camarero lo había cambiado: el panel queda al día
        $respuesta->alert($error);
        return;
    }
    $estado['ocupacion'] = $tipo === 'entra' ? $ocupacion + $n : $ocupacion - $n;
    $movimiento = [
        'hora' => date('H:i'),
        'camarero' => $nombre,
        'tipo' => $tipo,
        'personas' => $n,
        'ocupacion' => $estado['ocupacion'],
    ];
    array_unshift($estado['movimientos'], $movimiento);                 // el más reciente, el primero
    $estado['movimientos'] = array_slice($estado['movimientos'], 0, MAX_MOVIMIENTOS);
    guardarAbierto($fichero, $estado);
    cerrar($fichero);

    // 3) la respuesta: el panel al día y el movimiento nuevo al principio del historial
    pintarEstado($respuesta, $estado);
    $respuesta->prepend('historial', 'innerHTML', htmlMovimiento($movimiento));
    $respuesta->call('recortarHistorial', MAX_MOVIMIENTOS);             // función de aforo.js: deja solo los últimos
}

// funciones entrarGrupo($camarero, $personas): void y salirGrupo($camarero, $personas): void: las que se registran (con valores por defecto: si falta un argumento, no hay error de PHP)
function entrarGrupo(mixed $camarero = null, mixed $personas = null): void
{
    moverGrupo('entra', $camarero, $personas);
}

function salirGrupo(mixed $camarero = null, mixed $personas = null): void
{
    moverGrupo('sale', $camarero, $personas);
}
