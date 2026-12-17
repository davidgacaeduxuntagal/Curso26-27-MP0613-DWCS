<?php
/*
 * >>> PASO 3 de 4: comprobar la contraseña con password_verify(), guardar al socio en la sesión (regenerando el id), zona de socios protegida y cierre de sesión completo <<<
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

// TODO: segundos sin actividad tras los que caduca la sesión (variable de entorno REMO_INACTIVIDAD o 600 = 10 min)

// TODO: a partir de cuántos intentos fallidos se muestra el aviso en el formulario de acceso
