<?php
/*
 * public/logout.php: cierra la sesión del conserje. Solo por POST y con el token CSRF: un enlace (GET) a esta
 * página en otra web no podría cerrar la sesión de nadie.
 */
// TODO: tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan

// TODO: solo por POST y con el token de la sesión; si no, se vuelve al listado sin hacer nada

// TODO: cerrar la sesión y despedirse (la sesión ya no existe: la despedida va en la URL)
