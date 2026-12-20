<?php
/*
 * config.php — Las reglas fijas del acceso, en un único sitio
 *  Las duraciones se pueden cambiar con variables de entorno para probar sin esperar (ACCESO_CODIGO=2, etc.).
 */
// HASH_RELLENO: un hash de password_hash() que no es de nadie (para comprobar siempre una contraseña, exista o no el usuario)
const HASH_RELLENO = '$2y$10$csseMVegevUYKF51YgwkguS0/i/fLTC0v/LCiGe1eGeqiouN74tQC';

// SEGUNDOS_CODIGO: cuánto vale un código de verificación
define('SEGUNDOS_CODIGO', (int) (getenv('ACCESO_CODIGO') ?: 120));

// TODO: MAX_FALLOS, SEGUNDOS_BLOQUEO y SEGUNDOS_INACTIVIDAD

// TODO: la cookie del navegador de confianza: COOKIE_CONFIANZA, DIAS_CONFIANZA y CLAVE_SERVIDOR (con la que se firma)
