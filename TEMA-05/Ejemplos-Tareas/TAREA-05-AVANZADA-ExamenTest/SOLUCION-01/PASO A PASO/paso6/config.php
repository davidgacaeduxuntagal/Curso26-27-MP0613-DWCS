<?php
/*
 * config.php — Las reglas fijas del examen, en un único sitio
 */
// SEGUNDOS_EXAMEN: cuánto dura el examen (600 s; se puede cambiar con la variable de entorno EXAMEN_SEGUNDOS para probar)
define('SEGUNDOS_EXAMEN', (int) (getenv('EXAMEN_SEGUNDOS') ?: 600));

// TODO: la cookie que recuerda el nombre del alumno: COOKIE_ALUMNO y DIAS_COOKIE
