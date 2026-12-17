<?php
/*
 * e07-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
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
// ---- SOLUCIÓN ----
function tipoDeFallo(callable $codigo): string
{
    $nombres = [E_WARNING => 'E_WARNING', E_NOTICE => 'E_NOTICE', E_DEPRECATED => 'E_DEPRECATED', E_USER_WARNING => 'E_USER_WARNING'];
    set_error_handler(function (int $nivel, string $mensaje): bool {
        throw new ErrorException($mensaje, 0, $nivel);
    });
    try {
        $codigo();
        return 'correcto';
    } catch (ErrorException $e) {
        return 'aviso: ' . ($nombres[$e->getSeverity()] ?? $e->getSeverity());
    } catch (Error $e) {
        return 'Error: ' . get_class($e);
    } catch (Exception $e) {
        return 'Exception: ' . get_class($e);
    } finally {
        restore_error_handler();
    }
}

ver('suma', tipoDeFallo($codigos['suma']));                                // "correcto"
ver('dividir entre 0', tipoDeFallo($codigos['dividir entre 0']));          // "Error: DivisionByZeroError"
ver('strlen de un array', tipoDeFallo($codigos['strlen de un array']));    // "Error: TypeError"
ver('excepción', tipoDeFallo($codigos['excepción']));                      // "Exception: RuntimeException"
ver('fichero que no existe', tipoDeFallo($codigos['fichero que no existe'])); // "aviso: E_WARNING"
ver('clave que no existe', tipoDeFallo($codigos['clave que no existe']));  // "aviso: E_WARNING"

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
// ---- SOLUCIÓN ----
function leerConfig(string $fichero): array
{
    set_error_handler(function (int $nivel, string $mensaje): bool {
        throw new ErrorException($mensaje, 0, $nivel);
    });
    try {
        $datos = parse_ini_file($fichero);
        if ($datos === false) {
            throw new ErrorException('parse_ini_file ha devuelto false');
        }
        return $datos;
    } catch (ErrorException $e) {
        throw new RuntimeException('No se puede leer la configuración: ' . basename($fichero), 0, $e);
    } finally {
        restore_error_handler();
    }
}

ver('bd.ini', leerConfig(rutaDatos('bd.ini')));                            // ['host' => 'localhost', 'puerto' => '3306', 'bd' => 'proyecto']
$probar = function (string $nombre): string {
    try {
        return 'leído: ' . count(leerConfig(rutaDatos($nombre))) . ' valores';
    } catch (RuntimeException $e) {
        return $e->getMessage() . ' (anterior: ' . get_class($e->getPrevious()) . ')';
    }
};
ver('no-existe.ini', $probar('no-existe.ini'));                            // "No se puede leer la configuración: no-existe.ini (anterior: ErrorException)"
ver('roto.ini', $probar('roto.ini'));                                      // "No se puede leer la configuración: roto.ini (anterior: ErrorException)"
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
// ---- SOLUCIÓN ----
function conRecurso(callable $trabajo, array &$registro): mixed
{
    $registro[] = 'abrir';
    try {
        return $trabajo();
    } catch (Throwable $e) {
        $registro[] = 'error: ' . $e->getMessage();
        throw $e;
    } finally {
        $registro[] = 'cerrar';
    }
}

$registro = [];
ver('trabajo correcto', conRecurso(fn() => 'importados 20 precios', $registro)); // "importados 20 precios"
verError('trabajo que falla', function () use (&$registro) {
    conRecurso(fn() => throw new RuntimeException('fichero vacío'), $registro);
});
ver('registro', $registro);                                                // ['abrir', 'cerrar', 'abrir', 'error: fichero vacío', 'cerrar']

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
// ---- SOLUCIÓN ----
function stockMysqli(mysqli $conexion, int $producto): array
{
    $consulta = $conexion->prepare('SELECT t.nombre, s.unidades FROM stocks s JOIN tiendas t ON t.id = s.tienda WHERE s.producto = ? ORDER BY t.id');
    $consulta->bind_param('i', $producto);
    $consulta->execute();
    $consulta->bind_result($tienda, $unidades);
    $stock = [];
    while ($consulta->fetch()) {
        $stock[$tienda] = $unidades;
    }
    $consulta->close();
    return $stock;
}

ver('con mysqli', stockMysqli($mysqli, 15));                               // ['CENTRAL' => 2, 'SUCURSAL2' => 1]
ver('¿iguales?', stockMysqli($mysqli, 15) === $esperado);                  // true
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
// ---- SOLUCIÓN ----
function registrarError(Throwable $e, string $fichero): void
{
    $lineas = [];
    for ($actual = $e; $actual !== null; $actual = $actual->getPrevious()) {
        $prefijo = $lineas === [] ? '' : '  causada por ';
        $lineas[] = $prefijo . '[' . get_class($actual) . '] ' . $actual->getMessage();
    }
    file_put_contents($fichero, implode(PHP_EOL, $lineas) . PHP_EOL, FILE_APPEND);
}

registrarError($cadena, rutaDatos('errores-problema.log'));
ver('registro', file(rutaDatos('errores-problema.log'), FILE_IGNORE_NEW_LINES)); // (ver salida)
unlink(rutaDatos('errores-problema.log'));
