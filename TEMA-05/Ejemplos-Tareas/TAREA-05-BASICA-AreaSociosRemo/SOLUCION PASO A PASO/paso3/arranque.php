<?php
/*
 * >>> PASO 3 de 4: comprobar la contraseña con password_verify(), guardar al socio en la sesión (regenerando el id), zona de socios protegida y cierre de sesión completo <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - arranque.php: lo primero que incluye CADA página. Carga la configuración, los usuarios y las funciones
 *    e inicia la sesión antes de que se escriba nada (session_start() envía la cookie en una cabecera).
 */
declare(strict_types=1);

// cargar la configuración, los usuarios y las funciones
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/usuarios.php';
require_once __DIR__ . '/funciones.php';

// iniciar (o reanudar) la sesión con opciones seguras, antes de cualquier salida
session_start([
    'cookie_httponly' => true,    // JavaScript no puede leer la cookie de sesión (document.cookie)
    'cookie_samesite' => 'Lax',   // el navegador no la envía en peticiones POST que vienen de otras webs
    'use_strict_mode' => true,    // PHP no acepta un identificador de sesión inventado por el cliente
]);
