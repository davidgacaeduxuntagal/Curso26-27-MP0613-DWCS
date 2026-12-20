<?php
/*
 * >>> PASO 2 de 6: capas: autoload de Composer, config, Conexion, modelos y repositorios de pistas y reservas, vista() y el cuadrante de solo lectura <<<
 *
 * TAREA-05 MEDIA: Reserva de pistas del polideportivo municipal de Cangas
 *  - Aplicación por capas: public/ (controladores: lo único accesible desde el navegador), views/ (vistas PHP
 *    que solo muestran datos), src/ (clases del namespace Polideportivo\ cargadas con el autoload PSR-4 de
 *    Composer): Modelo\ (objetos de datos readonly), Repositorio\ (todo el SQL, con PDO), Servicio\ (las
 *    reglas de las reservas), Conexion, Sesion, Calendario y ReservaException.
 *  - En la sesión solo se guardan el id del usuario, el token CSRF y el mensaje flash.
 *  - public/index.php: el cuadrante de un día (filas = horas, columnas = pistas).
 */
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Polideportivo\Calendario;
use Polideportivo\Repositorio\PistaRepositorio;
use Polideportivo\Repositorio\ReservaRepositorio;

// leer el día de la URL (?fecha=aaaa-mm-dd) y validarlo; si falta o no vale, el de hoy (con un aviso si no valía)
$pedida = $_GET['fecha'] ?? null;
$fecha = Calendario::fechaValida($pedida);
$aviso = '';
if ($fecha === null) {
    if ($pedida !== null) {
        $aviso = 'Ese día no se puede consultar: el cuadrante solo muestra hoy y los 6 días siguientes.';
    }
    $fecha = Calendario::hoy()->format('Y-m-d');
}

// pedir los datos a los repositorios: las pistas y las reservas de ese día ([pistaId][hora] => Reserva)
$pistas = PistaRepositorio::todas();
$ocupadas = ReservaRepositorio::ocupadas($fecha);

// horas que ya han empezado (hoy): no se pueden reservar
$horas = Calendario::horas();
$empezadas = array_values(array_filter($horas, fn(int $hora): bool => Calendario::yaEmpezada($fecha, $hora)));

// mostrar la vista con esos datos (el controlador no escribe HTML)
vista('cuadrante', [
    'titulo'    => 'Cuadrante del ' . Calendario::nombreDia($fecha),
    'fecha'     => $fecha,
    'dias'      => Calendario::dias(),
    'horas'     => $horas,
    'empezadas' => $empezadas,
    'pistas'    => $pistas,
    'ocupadas'  => $ocupadas,
    'aviso'     => $aviso,
]);
