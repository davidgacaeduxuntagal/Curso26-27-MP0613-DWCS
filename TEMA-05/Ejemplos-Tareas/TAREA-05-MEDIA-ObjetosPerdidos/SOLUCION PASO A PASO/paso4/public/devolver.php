<?php
/*
 * public/devolver.php: entrega un objeto a su dueño (solo conserjes, solo por POST y con token CSRF).
 * Guarda quién lo recoge y la fecha. Un objeto ya devuelto no se puede devolver otra vez.
 */
// TODO: tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan

// TODO: solo por POST

// TODO: control de acceso: solo un conserje identificado

// TODO: comprobar el token CSRF

// TODO: validar el código (campo oculto: se puede manipular) y el nombre de quien lo recoge (obligatorio)

// TODO: marcar como devuelto (solo si seguía en custodia) y volver a la ficha con el resultado
