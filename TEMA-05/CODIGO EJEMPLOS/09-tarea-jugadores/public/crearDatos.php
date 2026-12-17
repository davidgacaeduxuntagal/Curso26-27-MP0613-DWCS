<?php
/*
 * crearDatos.php — Borra los jugadores y crea 12 de ejemplo con Faker. Solo por POST: una acción que borra
 * datos nunca debe dispararse con un enlace (GET).
 */
declare(strict_types=1);
require __DIR__ . '/../arranque.php';

use Clases\Jugadores;
use Faker\Factory;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('instalacion.php');
}
(new Jugadores())->borrarTodo();

$faker = Factory::create('es_ES');
for ($i = 0; $i < 12; $i++) {
    $jugador = new Jugadores();
    $jugador->setNombre($faker->firstName());                              // sin argumento: hombre o mujer al azar
    $jugador->setApellidos($faker->lastName() . ' ' . $faker->lastName());
    $jugador->setDorsal($faker->unique()->numberBetween(1, 40));           // unique(): no se repite
    $jugador->setPosicion($faker->randomElement(Jugadores::POSICIONES));
    $jugador->setBarcode($faker->unique()->ean13());                       // EAN-13 válido y sin repetir
    $jugador->create();
}
flash('Datos de ejemplo creados correctamente');
redirigir('jugadores.php');
