<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * public/crearDatos.php: borra la tabla y la rellena con equipos inventados con Faker (fzaninotto/faker).
 * Solo por POST: borra datos, así que no puede bastar con abrir un enlace.
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;
use Clases\Mensaje;
use Faker\Factory;

// constantes: cuántos equipos se crean y qué marcas se usan
const CANTIDAD = 20;
const MARCAS = ['HP', 'Lenovo', 'Dell', 'Acer', 'Asus', 'Epson', 'BenQ'];

// solo por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA('index.php');
}

// vaciar la tabla
$equipo = new Equipo();
$equipo->borrarTodo();

// crear los equipos con Faker (unique() para que el código y el número de serie no se repitan)
$faker = Factory::create('es_ES');
for ($i = 0; $i < CANTIDAD; $i++) {
    $fecha = $faker->dateTimeBetween('-6 years', 'now');
    $equipo->insertar([
        'codigo'       => $faker->unique()->numerify('RD' . $fecha->format('y') . '######'),
        'tipo'         => $faker->randomElement(Equipo::TIPOS),
        'marca'        => $faker->randomElement(MARCAS),
        'modelo'       => strtoupper($faker->bothify('??-###')),
        'aula'         => $faker->randomElement(Equipo::AULAS),
        'fecha_alta'   => $fecha->format('Y-m-d'),
        // 8 de cada 10 equipos tienen número de serie
        'numero_serie' => $faker->boolean(80) ? strtoupper($faker->unique()->bothify('SN-####??##')) : '',
    ]);
}

// avisar y volver al listado
Mensaje::guardar('success', 'Se han creado ' . CANTIDAD . ' equipos de prueba.');
irA('equipos.php');
