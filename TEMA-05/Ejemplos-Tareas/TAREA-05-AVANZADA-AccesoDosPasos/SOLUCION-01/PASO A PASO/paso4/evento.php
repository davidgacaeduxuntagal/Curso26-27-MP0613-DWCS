<?php
/*
 * >>> PASO 4 de 6: el segundo paso: T2 (verificar: caducidad y código), entrar con identificador de sesión nuevo, la zona privada según el rol, T3 (reenviar) y T5 (salir) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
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
    isset($_POST['entrar']) => EE1,
    isset($_POST['verificar']) => EE2,
    isset($_POST['reenviar']) => EE3,
    isset($_POST['cancelar']) => EE4,
    isset($_POST['salir']) => EE5,
    default => 0,                      // EE6 y EE7 no están: los eventos internos no pueden llegar de un formulario
};

// primero los eventos internos (el tiempo puede haber cambiado el estado); después, el del navegador en el estado que haya quedado, y redirigir
eventoInterno();
transitar($evento, $_POST);
irA(PAGINAS[estado()]);
