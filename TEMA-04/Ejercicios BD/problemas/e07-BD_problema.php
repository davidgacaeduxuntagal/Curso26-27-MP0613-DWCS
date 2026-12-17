<?php
/*
 * e07-BD_problema.php
 *  Problemas de: errores y excepciones en PHP 8 (Error/Exception, avisos como excepciones, finally,
 *  excepciones encadenadas, mysqli)
 *  (repasa los ejemplos de ../e07-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado (problema 4).
 */
require_once __DIR__ . '/../utilidades.php';

// =============================================================================================
// PROBLEMA 1. ¿Qué tipo de fallo es?
//  Escribe tipoDeFallo(callable $codigo): string que ejecute el código y devuelva "correcto", "Error: Clase"
//  (para los Error: DivisionByZeroError, TypeError...), "Exception: Clase" (para las Exception) o
//  "aviso: E_WARNING" (o E_NOTICE, E_DEPRECATED...) si el código produce un aviso. No debe aparecer
//  ningún aviso en la salida, y al terminar debe quedar el manejador de errores que había.
// =============================================================================================
titulo('Problema 1');
$codigos = [
    'suma' => fn() => 2 + 2,
    'dividir entre 0' => fn() => 10 % 0,
    'strlen de un array' => fn() => strlen([]),
    'excepción' => fn() => throw new RuntimeException('no hay stock'),
    'fichero que no existe' => fn() => file_get_contents(rutaDatos('no-existe.txt')),
    'clave que no existe' => fn() => ['a' => 1]['b'],
];
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 2. Leer la configuración sin avisos
//  Escribe leerConfig(string $fichero): array que lea un fichero .ini con parse_ini_file y, si no se puede
//  (no existe o tiene un error de sintaxis), lance RuntimeException("No se puede leer la configuración:
//  nombre.ini") con el aviso original como excepción anterior (getPrevious). Sin avisos en la salida.
// =============================================================================================
titulo('Problema 2');
file_put_contents(rutaDatos('bd.ini'), "host = localhost\npuerto = 3306\nbd = proyecto\n");
file_put_contents(rutaDatos('roto.ini'), "host = localhost\n[seccion\n");
// completa aquí tu solución
unlink(rutaDatos('bd.ini'));
unlink(rutaDatos('roto.ini'));

// =============================================================================================
// PROBLEMA 3. Abrir y cerrar SIEMPRE
//  Escribe conRecurso(callable $trabajo, array &$registro): mixed que anote "abrir" en $registro, ejecute
//  el trabajo y devuelva su resultado, anote "error: mensaje" si lanza una excepción (y la relance), y
//  anote "cerrar" SIEMPRE, también tras el return o la excepción.
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 4. El stock con mysqli
//  Escribe stockMysqli(mysqli $conexion, int $producto): array [nombre de la tienda => unidades] con una
//  consulta preparada de mysqli (prepare, bind_param, execute, bind_result, fetch) y comprueba que da lo
//  mismo que la versión PDO que se da.
// =============================================================================================
titulo('Problema 4');
$pdo = conexionEjemplos();
$conPdo = $pdo->prepare('SELECT t.nombre, s.unidades FROM stocks s JOIN tiendas t ON t.id = s.tienda WHERE s.producto = ? ORDER BY t.id');
$conPdo->execute([15]);
$esperado = $conPdo->fetchAll(PDO::FETCH_KEY_PAIR);
ver('con PDO', $esperado);                                             // ['CENTRAL' => 2, 'SUCURSAL2' => 1]
$mysqli = new mysqli(DB_HOST, DB_USUARIO, DB_CLAVE, DB_NOMBRE, (int) DB_PUERTO);
$mysqli->set_charset('utf8mb4');
// completa aquí tu solución
$mysqli->close();

// =============================================================================================
// PROBLEMA 5. Registrar toda la cadena de excepciones
//  Escribe registrarError(Throwable $e, string $fichero): void que añada al fichero una línea por cada
//  excepción de la cadena (la de fuera y todas sus anteriores): la primera "[Clase] mensaje" y las demás
//  "  causada por [Clase] mensaje". Compruébalo leyendo el fichero.
// =============================================================================================
titulo('Problema 5');
$cadena = new RuntimeException('No se ha podido guardar el pedido', 0,
    new LogicException('Stock insuficiente', 0, new PDOException('SQLSTATE[22003]: 1690 out of range')));
// completa aquí tu solución
