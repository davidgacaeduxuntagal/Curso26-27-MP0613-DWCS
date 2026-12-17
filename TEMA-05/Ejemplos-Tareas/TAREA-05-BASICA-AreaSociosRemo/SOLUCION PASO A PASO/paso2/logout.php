<?php
/*
 * >>> PASO 2 de 4: usuarios con sus hashes, configuración, funciones auxiliares, sesión con opciones seguras y formulario de acceso con validación de vacíos <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - logout.php: cierra la sesión (solo por POST) y vuelve a login.php. No tiene HTML.
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// TODO: solo por POST: si alguien abre logout.php con un enlace o escribiendo la URL (GET), no se hace nada

// TODO: cerrar la sesión bien (datos, cookie y fichero) y volver al formulario con el mensaje en la URL
