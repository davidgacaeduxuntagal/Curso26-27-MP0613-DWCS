<?php
/*
 * >>> PASO 3 de 4: fichero JSON (leer, comprobar plazas y correo repetido, guardar con LOCK_EX), PRG con mensaje flash, lista de inscritos y comprobar.php (responde JSON) <<<
 *
 * config.php: las reglas de la inscripción, escritas UNA sola vez. Las usan el servidor (la validación buena), el
 * formulario (atributos HTML5) y JavaScript (las recibe con json_encode en index.php). Cambiar aquí las plazas de
 * un turno o los cursos que lo pueden elegir cambia las dos validaciones a la vez.
 */
// cursos que se pueden inscribir (clave que envía el formulario => texto que se ve)
const CURSOS = [
    '3ESO' => '3.º ESO',
    '4ESO' => '4.º ESO',
    '1BAC' => '1.º Bachillerato',
    '2BAC' => '2.º Bachillerato',
];

// turnos del obradoiro: texto, número de plazas y cursos que pueden elegirlo
const TURNOS = [
    'lunes' => [
        'nombre' => 'Lunes, 16:30-18:00 (iniciación)',
        'plazas' => 4,
        'cursos' => ['3ESO', '4ESO'],
    ],
    'miercoles' => [
        'nombre' => 'Miércoles, 16:30-18:00 (iniciación)',
        'plazas' => 4,
        'cursos' => ['3ESO', '4ESO', '1BAC', '2BAC'],
    ],
    'jueves' => [
        'nombre' => 'Jueves, 16:30-18:30 (avanzado: Arduino & sensores)',
        'plazas' => 3,
        'cursos' => ['1BAC', '2BAC'],
    ],
];

// límites de los campos de texto y patrón HTML5 del correo (type="email" admite "ana@rodeira", sin punto; filter_var no)
const NOMBRE_MIN = 3;
const NOMBRE_MAX = 60;
const CORREO_MAX = 100;
const CORREO_PATRON = '[^@\s]+@[^@\s]+\.[^@\s]+';

// ficheros de datos: las inscripciones (se crea solo, copiando las de ejemplo, la primera vez)
// Las pruebas automáticas ponen la variable de entorno OBRADOIRO_DATOS (una carpeta temporal) para no tocar tu
// fichero y empezar siempre igual; cada copia de la aplicación (la solución y cada paso) usa allí el suyo.
date_default_timezone_set('Europe/Madrid');
define('FICHERO_EJEMPLO', __DIR__ . '/datos/inscripciones-iniciales.json');
define('FICHERO_INSCRIPCIONES', getenv('OBRADOIRO_DATOS')
    ? getenv('OBRADOIRO_DATOS') . '/inscripciones-' . basename(__DIR__) . '.json'
    : __DIR__ . '/datos/inscripciones.json');
