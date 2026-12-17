<?php
/*
 * >>> PASO 2 de 6: la sesión, los estados con su página y el control de acceso por estado (cada página exige el suyo) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  evento.php — Todos los formularios envían aquí (POST). Esta página no escribe nada: decide qué evento ha
 *  llegado, llama al autómata y REDIRIGE a la página del estado en el que queda la sesión (POST - redirección - GET).
 */
// TODO: incluir comun.php (sesión, autómata y funciones)

// TODO: los eventos solo llegan por POST: con GET, a la página del estado actual

// TODO: qué evento ha llegado (qué botón se ha pulsado); 0 si ninguno

// TODO: primero los eventos internos (el tiempo puede haber cambiado el estado); después, el del navegador en el estado que haya quedado, y redirigir
