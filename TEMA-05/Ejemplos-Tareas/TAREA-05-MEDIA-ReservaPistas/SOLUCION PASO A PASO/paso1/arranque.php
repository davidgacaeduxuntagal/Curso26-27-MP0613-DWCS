<?php
/*
 * arranque.php: lo primero que incluye cada página de public/. Carga la configuración y el autoload de
 * Composer, inicia la sesión y define las pocas funciones globales de la aplicación: e(), euros(), vista(),
 * irA() y campo(). Todo lo demás son clases de src/.
 */

// TODO: cargar la configuración y el autoload de Composer (carga las clases de src/ cuando se usan)

// TODO: zona horaria: las reglas de las reservas dependen de la fecha y la hora actuales

// TODO: iniciar (o reanudar) la sesión en TODAS las páginas, antes de escribir nada

// TODO: función e(): escapar un texto para escribirlo en el HTML

// TODO: función euros(): 8.5 -> "8,50 €"

// TODO: función vista(): muestra views/$nombre.php con las variables de $datos (separa el controlador de la vista)
    // TODO: datos que necesitan todas las vistas: el usuario conectado, el token CSRF y el mensaje flash

// TODO: función irA(): redirigir a otra página y terminar (header() y exit, siempre juntos)

// TODO: función campo(): un campo de $_POST como texto ('' si no llega o si llega un array)

// TODO: manejador de excepciones: el detalle técnico va al registro de errores; el usuario ve un mensaje claro
