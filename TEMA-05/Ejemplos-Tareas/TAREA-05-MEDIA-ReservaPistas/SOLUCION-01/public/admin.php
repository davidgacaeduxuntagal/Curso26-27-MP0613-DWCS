<?php
/*
 * public/admin.php: solo para el administrador. Las reservas de un día, cuántas hay en cada pista y lo que se
 * va a recaudar.
 */
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Polideportivo\Calendario;
use Polideportivo\Repositorio\ReservaRepositorio;
use Polideportivo\Sesion;

// control de acceso: sin sesión, a login.php; con sesión de vecino, error 403
Sesion::exigirAdmin();

// leer y validar el día, igual que en el cuadrante
$pedida = $_GET['fecha'] ?? null;
$fecha = Calendario::fechaValida($pedida);
$aviso = '';
if ($fecha === null) {
    if ($pedida !== null) {
        $aviso = 'Ese día no se puede consultar: se muestra el de hoy.';
    }
    $fecha = Calendario::hoy()->format('Y-m-d');
}

// datos del día: las reservas, el resumen por pista y el total (consultas con JOIN, GROUP BY y SUM)
vista('admin', [
    'titulo'   => 'Administración: ' . Calendario::nombreDia($fecha),
    'fecha'    => $fecha,
    'dias'     => Calendario::dias(),
    'aviso'    => $aviso,
    'reservas' => ReservaRepositorio::delDia($fecha),
    'resumen'  => ReservaRepositorio::resumenDelDia($fecha),
    'total'    => ReservaRepositorio::totalDelDia($fecha),
]);
