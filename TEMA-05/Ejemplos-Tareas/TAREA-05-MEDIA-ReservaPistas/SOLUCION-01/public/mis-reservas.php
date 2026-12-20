<?php
/*
 * public/mis-reservas.php: las reservas del usuario conectado, de hoy en adelante.
 */
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Polideportivo\Modelo\Reserva;
use Polideportivo\Repositorio\ReservaRepositorio;
use Polideportivo\Sesion;

// control de acceso: solo con la sesión iniciada
$usuario = Sesion::exigirLogin();

// sus reservas y lo que le van a costar en total
$reservas = ReservaRepositorio::deUsuario($usuario->id);
$total = array_sum(array_map(fn(Reserva $reserva): float => $reserva->precio, $reservas));

// mostrar la vista
vista('mis-reservas', [
    'titulo'   => 'Mis reservas',
    'reservas' => $reservas,
    'total'    => $total,
]);
