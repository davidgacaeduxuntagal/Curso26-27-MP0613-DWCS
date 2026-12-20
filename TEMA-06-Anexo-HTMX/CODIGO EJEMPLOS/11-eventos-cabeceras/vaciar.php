<?php
/*
 * 11-eventos-cabeceras/vaciar.php
 * POST: vacía la cesta y responde HX-Refresh: true, que le pide a htmx que recargue la página ENTERA
 * (location.reload()). Útil cuando cambian tantas cosas que no compensa actualizar trozo a trozo.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirCambio('POST');

$_SESSION['cesta'] = [];
unset($_SESSION['cupon']);
header('HX-Refresh: true');
