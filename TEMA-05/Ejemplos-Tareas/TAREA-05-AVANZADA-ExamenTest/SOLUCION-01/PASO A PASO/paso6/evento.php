<?php
/*
 * >>> PASO 6 de 7: el tiempo límite: T6, el evento interno, que se genera en cualquier petición, y la recarga automática <<<
 *
 * TAREA-05 AVANZADA: Examen tipo test
 *  evento.php — Todos los formularios envían aquí (POST). Esta página no escribe nada: decide qué evento ha
 *  llegado, llama al autómata y REDIRIGE a la página del estado en el que queda la sesión (POST - redirección - GET).
 */
// incluir comun.php (sesión, autómata y funciones)
require __DIR__ . '/comun.php';

// los eventos solo llegan por POST: con GET, a la página del estado actual
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA(PAGINAS[estado()]);
}

// qué evento ha llegado (qué botón se ha pulsado); 0 si ninguno
$evento = match (true) {
    isset($_POST['empezar']) => EE1,
    isset($_POST['responder']) => EE2,
    isset($_POST['ir']) => EE3,
    isset($_POST['revisar']) => EE4,
    isset($_POST['entregar']) => EE5,
    isset($_POST['salir']) => EE7,
    default => 0,                      // EE6 no está: el evento interno no puede llegar de un formulario
};

// el evento interno va primero (si el tiempo se ha acabado, el evento del navegador se descarta); después, transitar() y redirigir
if (!eventoInterno()) {
    transitar($evento, $_POST);
}
irA(PAGINAS[estado()]);
