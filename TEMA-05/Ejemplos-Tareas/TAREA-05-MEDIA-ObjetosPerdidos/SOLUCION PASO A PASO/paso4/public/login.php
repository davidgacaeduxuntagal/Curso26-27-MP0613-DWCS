<?php
/*
 * public/login.php: identificación de los conserjes (usuario y contraseña contra la tabla conserjes).
 * Si es correcta: nuevo id de sesión, el conserje en la sesión y al listado con un saludo.
 */
// TODO: tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan

// TODO: si ya hay un conserje identificado, no hace falta entrar otra vez

// TODO: valores iniciales del formulario

// TODO: al enviar el formulario: comprobar el token CSRF y la contraseña con password_verify (en Conserje::login)

// TODO: mostrar el formulario (pegajoso: el usuario, nunca la contraseña) y, si se viene de cerrar la sesión, la despedida
