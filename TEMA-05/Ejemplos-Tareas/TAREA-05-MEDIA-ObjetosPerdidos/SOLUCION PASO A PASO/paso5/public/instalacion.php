<?php
/*
 * public/instalacion.php: página para crear los datos de prueba. Solo muestra el formulario: el trabajo lo hace
 * crear-datos.php, que recibe el formulario por POST (borra datos: no puede bastar con abrir un enlace).
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Conexion;
use Perdidos\ObjetoRepositorio;
use Perdidos\Plantillas;
use Perdidos\Sesion;

// cuántos objetos hay ahora (para avisar de que se borrarán)
$total = (new ObjetoRepositorio(Conexion::pdo()))->contar();

// mostrar la vista de la instalación
(new Plantillas())->mostrar('instalacion', [
    'total'      => $total,
    // con objetos en la tabla, solo un conserje puede volver a crearlos
    'puedeCrear' => $total === 0 || Sesion::conserje() !== null,
]);
