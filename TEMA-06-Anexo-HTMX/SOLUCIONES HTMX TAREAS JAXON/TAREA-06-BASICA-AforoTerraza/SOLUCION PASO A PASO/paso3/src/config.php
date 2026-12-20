<?php
/*
 * src/config.php: la configuración de la terraza. Solo constantes: no escribe nada.
 * Si el Bar Baio pone más mesas, basta con cambiar AFORO.
 */
declare(strict_types=1);

// la zona horaria (las horas del historial)
date_default_timezone_set('Europe/Madrid');

// constantes: aforo, tamaño máximo de un grupo, movimientos que se guardan, umbrales del semáforo y camareros
const AFORO = 40;                    // personas que caben en la terraza
const MAX_GRUPO = 12;                // un grupo tiene de 1 a 12 personas
const MAX_MOVIMIENTOS = 10;          // movimientos que se guardan y se enseñan (los más recientes)
const UMBRAL_AMBAR = 70;             // % de ocupación desde el que el semáforo se pone ámbar...
const UMBRAL_ROJO = 90;              // ... y desde el que se pone rojo
const CAMAREROS = ['Uxía', 'Brais', 'Antía', 'Xoán'];

// el fichero del estado, compartido por todos los camareros (FUERA de public/: no se puede descargar)
// Normalmente datos/terraza.json. La variable de entorno AFORO_DATOS (otra carpeta) solo la usan las pruebas
// automáticas, para no dejar su fichero dentro de la carpeta de la tarea.
define('FICHERO_ESTADO', (getenv('AFORO_DATOS') ?: __DIR__ . '/../datos') . '/terraza.json');
