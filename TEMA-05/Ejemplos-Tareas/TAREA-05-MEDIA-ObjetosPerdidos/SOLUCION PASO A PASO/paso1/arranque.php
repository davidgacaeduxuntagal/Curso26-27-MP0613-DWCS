<?php
/*
 * arranque.php: lo primero que incluye cada página de public/. Carga el autoload de Composer y la configuración,
 * decide qué ve el usuario si algo falla, inicia la sesión y define dos funciones auxiliares.
 * Las clases están en src/ (namespace Perdidos\, autoload PSR-4 de composer.json) y las plantillas en views/.
 */

// TODO: cargar el autoload de Composer (nuestras clases Perdidos\... y las de las librerías) y la configuración

// TODO: si algo falla (p. ej. la base de datos), el detalle técnico va al registro de errores y el usuario ve un aviso sencillo

// TODO: iniciar la sesión (antes de cualquier salida): cookie solo para HTTP, SameSite=Lax y modo estricto

// TODO: función auxiliar irA(): redirigir a otra página y terminar (header() siempre seguido de exit)

// TODO: función auxiliar campo(): un campo de $_GET o $_POST como texto sin espacios a los lados ('' si falta o si llega como array)
