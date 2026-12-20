<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - config.php: constantes de la aplicación (roles, regatas, inactividad y aviso de intentos fallidos).
 */
// nombres que se muestran de cada rol (la clave es la que se guarda en usuarios.php y en la sesión)
const ROLES = [
    'socio'     => 'Socio/a',
    'directiva' => 'Directiva',
];

// próximas regatas del club (fecha AAAA-MM-DD, nombre, lugar y embarcación)
const REGATAS = [
    ['fecha' => '2027-03-14', 'nombre' => 'Regata de bateles Vila de Cangas', 'lugar' => 'Cangas', 'embarcacion' => 'Batel'],
    ['fecha' => '2027-04-11', 'nombre' => 'Liga Galega de Traíñas (1.ª jornada)', 'lugar' => 'Bueu', 'embarcacion' => 'Traíña'],
    ['fecha' => '2027-05-09', 'nombre' => 'Trofeo Concello de Moaña', 'lugar' => 'Moaña', 'embarcacion' => 'Trainerilla'],
    ['fecha' => '2027-06-20', 'nombre' => 'Campionato Galego de Bateles', 'lugar' => 'Ribeira', 'embarcacion' => 'Batel'],
];

// segundos sin actividad tras los que caduca la sesión (variable de entorno REMO_INACTIVIDAD o 600 = 10 min)
// define() y no const: el valor se calcula al ejecutar. Las pruebas automáticas ponen REMO_INACTIVIDAD=2
// para no tener que esperar 10 minutos. Si la variable no existe o no es un entero positivo, se usa 600.
define('INACTIVIDAD', filter_var(getenv('REMO_INACTIVIDAD'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 600);

// a partir de cuántos intentos fallidos se muestra el aviso en el formulario de acceso
const AVISO_INTENTOS = 3;
