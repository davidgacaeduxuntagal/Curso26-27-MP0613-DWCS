<?php
/*
 * >>> PASO 2 de 6: estructura del proyecto: arranque con Composer, clase abstracta Conexion, Equipo, Mensaje, Vista con Blade, plantilla común e inicio -> instalación <<<
 *
 * TAREA-05 AVANZADA: Inventario del material informático del IES de Rodeira
 *  - arranque.php: lo primero que incluye cada página de public/ (avisos, autoload de Composer, sesión) y
 *    dos funciones auxiliares que no son de ninguna clase.
 *  - src/: las clases (namespace Clases, cargadas por el autoload PSR-4 de composer.json).
 *  - views/: las vistas Blade, que heredan de views/plantillas/plantilla.blade.php.
 */
// ocultar los avisos "Deprecated": las librerías que pide la tarea (illuminate 5.5, faker) son antiguas para PHP 8.2
error_reporting(E_ALL & ~E_DEPRECATED);

// cargar las clases con el autoload de Composer (las nuestras y las de las librerías)
require __DIR__ . '/vendor/autoload.php';

// iniciar la sesión (para los mensajes y los errores del formulario)
session_start();

// función auxiliar irA(): redirigir a otra página y terminar
function irA(string $pagina): never
{
    header("Location: $pagina");
    exit;
}

// función auxiliar campo(): un campo de $_POST o $_GET como texto ('' si falta o no es texto)
function campo(array $origen, string $nombre): string
{
    $valor = $origen[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';
}
