<?php
/*
 * public/alta.php: registrar un objeto que alguien ha traído a la conserjería (solo conserjes).
 * GET: muestra el formulario. POST: valida; si hay errores, los guarda en la sesión con lo escrito y redirige
 * aquí mismo (PRG); si todo está bien, genera el código EAN-13, guarda el objeto y va a su ficha.
 */
// TODO: tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan

// TODO: control de acceso: solo un conserje identificado (si no, al login con un aviso)

// TODO: al enviar el formulario: token CSRF, leer y validar los campos (Objeto::validar)

// TODO: mostrar el formulario con los errores y los valores que dejó el POST anterior (o los iniciales)
