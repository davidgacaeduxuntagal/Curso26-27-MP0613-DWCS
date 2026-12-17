<?php
/*
 * >>> PASO 3 de 4: comprobar la contraseña con password_verify(), guardar al socio en la sesión (regenerando el id), zona de socios protegida y cierre de sesión completo <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - logout.php: cierra la sesión (solo por POST) y vuelve a login.php. No tiene HTML.
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// solo por POST: si alguien abre logout.php con un enlace o escribiendo la URL (GET), no se hace nada
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}

// cerrar la sesión bien (datos, cookie y fichero) y volver al formulario con el mensaje en la URL
cerrarSesion();
redirigir('login.php?salida=1');
