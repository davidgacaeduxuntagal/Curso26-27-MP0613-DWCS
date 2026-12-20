<?php
/*
 * public/crear-datos.php: borra todos los objetos y crea N objetos inventados con Faker (fakerphp/faker).
 * No tiene HTML: hace su trabajo y redirige (patrón PRG). La semilla fija hace que los datos sean siempre los
 * mismos (con la misma cantidad y la misma versión de PHP), así las pruebas se pueden repetir.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Faker\Factory;
use Perdidos\Conexion;
use Perdidos\Objeto;
use Perdidos\ObjetoRepositorio;
use Perdidos\Sesion;

// constantes: la semilla de Faker y, para cada categoría, objetos y lugares verosímiles
const SEMILLA = 2025;
const EJEMPLOS = [
    'ropa'             => ['Sudadera azul con capucha', 'Chaqueta vaquera', 'Bufanda de rayas', 'Gorro de lana gris',
                           'Chándal del instituto', 'Abrigo negro'],
    'electrónica'      => ['Auriculares inalámbricos', 'Cargador de móvil', 'Memoria USB de 32 GB',
                           'Móvil con funda roja', 'Reloj inteligente', 'Ratón inalámbrico'],
    'material escolar' => ['Estuche con rotuladores', 'Calculadora científica', 'Carpeta de anillas verde',
                           'Libro de Programación', 'Agenda escolar', 'Diccionario de inglés'],
    'llaves'           => ['Llavero con tres llaves', 'Llave de taquilla', 'Llaves de coche', 'Llave con llavero del Celta'],
    'otros'            => ['Botella de agua metálica', 'Paraguas negro', 'Gafas graduadas', 'Tarjeta del autobús',
                           'Balón de fútbol', 'Cartera marrón'],
];
const LUGARES = ['Cafetería', 'Biblioteca', 'Gimnasio', 'Patio', 'Aula A-01', 'Aula B-12', 'Pasillo de la planta 1',
                 'Vestuarios', 'Salón de actos', 'Aparcamiento'];

// solo por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA('instalacion.php');
}

// comprobar el token CSRF del formulario
if (!Sesion::tokenValido($_POST['token'] ?? null)) {
    Sesion::mensaje('error', 'El formulario ha caducado. Vuelve a intentarlo.');
    irA('instalacion.php');
}

// el repositorio y la conexión (para la transacción)
$pdo = Conexion::pdo();
$repo = new ObjetoRepositorio($pdo);

// con objetos en la tabla, solo un conserje identificado puede borrarlos y crear otros
if ($repo->contar() > 0 && Sesion::conserje() === null) {
    Sesion::mensaje('error', 'Solo un conserje puede volver a crear los datos de prueba.');
    irA('index.php');
}

// validar la cantidad (entero de 5 a 100)
$cantidad = filter_var(campo($_POST, 'cantidad'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 5, 'max_range' => 100]]);
if ($cantidad === false) {
    Sesion::mensaje('error', 'La cantidad debe ser un número entero entre 5 y 100.');
    irA('instalacion.php');
}

// crear los objetos con Faker en una transacción (o se crean todos o ninguno)
$faker = Factory::create('es_ES');
$faker->seed(SEMILLA);
$pdo->beginTransaction();
try {
    $repo->borrarTodo();
    for ($i = 0; $i < $cantidad; $i++) {
        $categoria = $faker->randomElement(Objeto::CATEGORIAS);
        // fechas fijas (no relativas a hoy): con la misma semilla salen siempre las mismas
        $hallazgo = DateTimeImmutable::createFromMutable($faker->dateTimeBetween('2026-09-15', '2026-11-30'));
        $devuelto = $faker->boolean(30);                        // 3 de cada 10, ya devueltos
        $repo->insertar(new Objeto(
            codigo: $faker->unique()->ean13(),                  // EAN-13 válido y sin repetir
            descripcion: $faker->randomElement(EJEMPLOS[$categoria]),
            categoria: $categoria,
            lugar: $faker->randomElement(LUGARES),
            fechaHallazgo: $hallazgo,
            estado: $devuelto ? 'devuelto' : 'custodia',
            devueltoA: $devuelto ? $faker->firstName() . ' ' . $faker->lastName() : null,
            fechaDevolucion: $devuelto ? $hallazgo->modify('+' . $faker->numberBetween(1, 10) . ' days') : null,
        ));
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;                                                   // lo recoge el manejador de arranque.php
}

// mensaje flash y al listado (PRG)
Sesion::mensaje('ok', "Se han creado $cantidad objetos de prueba.");
irA('index.php');
