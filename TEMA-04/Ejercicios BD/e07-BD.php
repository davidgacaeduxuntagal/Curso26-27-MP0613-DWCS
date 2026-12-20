<?php
/*
 * e07-BD.php
 *  BASES DE DATOS (7): ERRORES Y EXCEPCIONES EN PHP 8 (Y MYSQLI EN PHP 8.1)
 *  Funciones y clases: error_reporting, Throwable, Error, Exception, DivisionByZeroError, TypeError,
 *  set_error_handler, ErrorException, finally, getPrevious, set_exception_handler, error_log,
 *  mysqli_report, mysqli_sql_exception, bind_param('d')
 *  (apartado 7 de los apuntes)
 *
 *  El apartado 4 de los apuntes del tema se escribió para PHP 5 y 7: en PHP 8 muchos errores que antes
 *  eran avisos son ahora excepciones, y mysqli también lanza excepciones desde PHP 8.1. Aquí está lo que
 *  ha cambiado y cómo organizar el tratamiento de errores de una aplicación.
 *
 *  Necesita la base de datos "proyecto" del tema (datos/proyecto-completo.sql) y MariaDB arrancado.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/utilidades.php';

// ---------------------------------------------------------------------------------------------
// error_reporting — En PHP 8 se notifica TODO por defecto
// ENLACE: https://www.php.net/manual/es/function.error-reporting.php
// ENUNCIADO EJEMPLO: Carlos lee en los apuntes que el valor por defecto es E_ALL & ~E_NOTICE.
// NOTA: desde PHP 8.0 el valor por defecto es E_ALL (y el php.ini del XAMPP también lo pone). En
//       desarrollo, display_errors = On para verlos; en producción, Off y log_errors = On (al registro).
// ---------------------------------------------------------------------------------------------
titulo('error_reporting');
ver('error_reporting() === E_ALL', error_reporting() === E_ALL);        // true (con el php.ini del XAMPP)
ver('E_ALL', E_ALL);                                                   // 32767

// ---------------------------------------------------------------------------------------------
// Throwable — Dos familias: Error (fallos del programa) y Exception (situaciones previstas)
// ENLACE: https://www.php.net/manual/es/language.errors.php7.php
// ENUNCIADO EJEMPLO: la página del carrito divide el total entre el número de artículos... que es 0.
// NOTA: en PHP 8 dividir entre 0 lanza DivisionByZeroError. El truco de los apuntes (bajar
//       error_reporting antes de dividir) ya no sirve: no es un aviso, es una excepción. Se captura con
//       try/catch o, mejor, se evita comprobando el divisor. catch (Throwable) atrapa las dos familias.
// ---------------------------------------------------------------------------------------------
titulo('Error y Exception');
$articulos = 0;
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);                       // lo que proponen los apuntes...
verError('dividir entre 0', fn() => 100 / $articulos);                 // "DivisionByZeroError: Division by zero"
error_reporting(E_ALL);
ver('es un Error', is_subclass_of(DivisionByZeroError::class, Error::class)); // true
ver('no es una Exception', is_subclass_of(DivisionByZeroError::class, Exception::class)); // false
ver('fdiv(100, 0)', fdiv(100, 0));                                     // INF
ver('media evitando el error', $articulos === 0 ? 0 : 100 / $articulos); // 0
verError('un tipo equivocado', fn() => strlen([]));                     // "TypeError: strlen(): Argument #1 ($string) must be of type string, array given"
verError('una función que no existe', fn() => calcularIva(10));         // "Error: Call to undefined function calcularIva()"

// ---------------------------------------------------------------------------------------------
// El operador @ — No silencia las excepciones
// ENLACE: https://www.php.net/manual/es/language.operators.errorcontrol.php
// ENUNCIADO EJEMPLO: el ejemplo de los apuntes hace @$conProyecto = new mysqli(...).
// NOTA: @ solo oculta los AVISOS (warnings, notices). Las excepciones y los Error siguen saltando. Además
//       oculta información útil: es mejor comprobar las cosas antes (is_file, isset...) que callarlas.
// ---------------------------------------------------------------------------------------------
titulo('El operador @');
verError('@ con una división entre 0', fn() => @(100 / $articulos));  // "DivisionByZeroError: Division by zero"
$contenido = @file_get_contents(rutaDatos('no-existe.txt'));
ver('@ con un fichero que no existe', $contenido);                     // false (el aviso no se ve)

// ---------------------------------------------------------------------------------------------
// set_error_handler y ErrorException — Convertir avisos en excepciones
// ENLACE: https://www.php.net/manual/es/class.errorexception.php
// ENUNCIADO EJEMPLO: que un "fichero no encontrado" se pueda tratar con try/catch como un error de BD.
// NOTA: los avisos (Warning) NO se pueden capturar con try. Con un manejador que lanza ErrorException,
//       sí. Es lo que hace verError() de utilidades.php. restore_error_handler() vuelve al anterior.
// ---------------------------------------------------------------------------------------------
titulo('Avisos como excepciones');
set_error_handler(function (int $nivel, string $mensaje, string $fichero, int $linea): bool {
    throw new ErrorException($mensaje, 0, $nivel, $fichero, $linea);
});
try {
    $contenido = file_get_contents(rutaDatos('no-existe.txt'));
} catch (ErrorException $e) {
    ver('capturado', str_contains($e->getMessage(), 'Failed to open stream')); // true
    ver('clase', get_class($e));                                       // "ErrorException"
    ver('nivel E_WARNING', $e->getSeverity() === E_WARNING);           // true
}
restore_error_handler();

// ---------------------------------------------------------------------------------------------
// Varios catch, catch (A | B) y finally
// ENLACE: https://www.php.net/manual/es/language.exceptions.php
// ENUNCIADO EJEMPLO: importar un fichero de precios: puede faltar el fichero o fallar la base de datos.
// NOTA: los catch se prueban en orden (del más concreto al más general). finally se ejecuta SIEMPRE:
//       haya excepción o no, e incluso si dentro del try hay un return. Sirve para cerrar o limpiar.
// ---------------------------------------------------------------------------------------------
titulo('catch y finally');
function importar(string $caso, array &$traza): string
{
    try {
        $traza[] = "empieza $caso";
        return match ($caso) {
            'bien' => 'importado',
            'fichero' => throw new RuntimeException('falta el fichero'),
            'bd' => throw new PDOException('la base de datos no responde'),
            'datos' => throw new InvalidArgumentException('precio no válido'),
        };
    } catch (PDOException | RuntimeException $e) {                    // PDOException hereda de RuntimeException
        return 'error de recursos: ' . $e->getMessage();
    } catch (InvalidArgumentException $e) {
        return 'error en los datos: ' . $e->getMessage();
    } finally {
        $traza[] = "termina $caso";                                    // también tras los return
    }
}

$traza = [];
ver('bien', importar('bien', $traza));                                 // "importado"
ver('fichero', importar('fichero', $traza));                           // "error de recursos: falta el fichero"
ver('bd', importar('bd', $traza));                                     // "error de recursos: la base de datos no responde"
ver('datos', importar('datos', $traza));                               // "error en los datos: precio no válido"
ver('traza', $traza);                                                  // ['empieza bien', 'termina bien', 'empieza fichero', 'termina fichero', 'empieza bd', 'termina bd', 'empieza datos', 'termina datos']

// ---------------------------------------------------------------------------------------------
// getPrevious — Envolver una excepción sin perder la original
// ENLACE: https://www.php.net/manual/es/exception.getprevious.php
// ENUNCIADO EJEMPLO: la capa de datos lanza "No se ha podido guardar el pedido" pero el registro de
//       errores necesita el detalle de MariaDB.
// NOTA: el tercer parámetro del constructor de una excepción es la anterior. Al usuario se le enseña el
//       mensaje de fuera; al registro se le manda toda la cadena.
// ---------------------------------------------------------------------------------------------
titulo('Excepciones encadenadas');
$pdo = conexionEjemplos();
try {
    try {
        $pdo->exec("INSERT INTO familias (cod, nombre) VALUES ('CONSOL', 'Repetida')");
    } catch (PDOException $e) {
        throw new RuntimeException('No se ha podido guardar la familia', 0, $e);
    }
} catch (RuntimeException $e) {
    ver('para el usuario', $e->getMessage());                          // "No se ha podido guardar la familia"
    ver('la anterior', get_class($e->getPrevious()));                  // "PDOException"
    ver('su código de MariaDB', $e->getPrevious()->errorInfo[1]);      // 1062
}

// ---------------------------------------------------------------------------------------------
// mysqli en PHP 8.1 — También lanza excepciones
// ENLACE: https://www.php.net/manual/es/mysqli-driver.report-mode.php
// ENUNCIADO EJEMPLO: el código de los apuntes: @$con = new mysqli(...); if ($con->connect_errno) ...
// NOTA: desde PHP 8.1 mysqli trabaja por defecto con MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT (3): un
//       error lanza mysqli_sql_exception, así que el if de connect_errno nunca se llega a ejecutar (y la @
//       no lo evita). Usa try/catch o, si mantienes código antiguo, mysqli_report(MYSQLI_REPORT_OFF).
// ---------------------------------------------------------------------------------------------
titulo('mysqli en PHP 8.1');
ver('modo de mysqli por defecto', (new mysqli_driver())->report_mode); // 3
verError('el código de los apuntes', function () {
    @$conexion = new mysqli(DB_HOST, DB_USUARIO, 'clave-mala', DB_NOMBRE, (int) DB_PUERTO);
    if ($conexion->connect_errno) {
        echo 'Esto no se llega a ejecutar';
    }
});                                                                    // "mysqli_sql_exception: Access denied for user 'gestor'@'localhost' (using password: YES)"
mysqli_report(MYSQLI_REPORT_OFF);                                      // el comportamiento antiguo
$conexion = @new mysqli(DB_HOST, DB_USUARIO, 'clave-mala', DB_NOMBRE, (int) DB_PUERTO);
ver('con MYSQLI_REPORT_OFF, connect_errno', $conexion->connect_errno); // 1045
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);             // volvemos al de PHP 8.1

// ---------------------------------------------------------------------------------------------
// bind_param — 'd' para los decimales (la tabla de los apuntes pone 'i' dos veces)
// ENLACE: https://www.php.net/manual/es/mysqli-stmt.bind-param.php
// ENUNCIADO EJEMPLO: buscar con mysqli los productos de menos de 26,75 €.
// NOTA: i = entero, d = double (decimal), s = string, b = blob. Si pasas un precio con 'i' se trunca a
//       entero sin avisar: 26.75 se convierte en 26.
// ---------------------------------------------------------------------------------------------
titulo('bind_param con decimales');
$mysqli = new mysqli(DB_HOST, DB_USUARIO, DB_CLAVE, DB_NOMBRE, (int) DB_PUERTO);
$mysqli->set_charset('utf8mb4');
$baratos = $mysqli->prepare('SELECT COUNT(*) FROM productos WHERE pvp < ?');
$precio = 26.75;
$baratos->bind_param('d', $precio);
$baratos->execute();
$baratos->bind_result($cuantos);
$baratos->fetch();
ver("con 'd' (26.75)", $cuantos);                                      // 3
$baratos->bind_param('i', $precio);                                    // se queda en 26
$baratos->execute();
$baratos->bind_result($cuantos);
$baratos->fetch();
ver("con 'i' (26)", $cuantos);                                         // 2
$mysqli->close();

// ---------------------------------------------------------------------------------------------
// set_exception_handler — El último recurso: lo que nadie ha capturado
// ENLACE: https://www.php.net/manual/es/function.set-exception-handler.php
// ENUNCIADO EJEMPLO: si algo imprevisto falla, la tienda muestra "Lo sentimos..." y guarda el detalle.
// NOTA: se ejecuta con cualquier Throwable que llegue al final sin capturar y después el script TERMINA.
//       En una aplicación se registra en el fichero de configuración común (junto a la conexión). Aquí
//       es el último bloque precisamente porque termina el script.
// ---------------------------------------------------------------------------------------------
titulo('Manejador de excepciones');
set_exception_handler(function (Throwable $e): void {
    error_log(date('Y-m-d H:i:s') . ' ' . get_class($e) . ': ' . $e->getMessage() . PHP_EOL, 3, rutaDatos('errores.log'));
    if (PHP_SAPI !== 'cli') {
        http_response_code(500);
    }
    ver('lo que ve el usuario', 'Lo sentimos, se ha producido un error. Inténtalo más tarde.');
    $registro = file(rutaDatos('errores.log'), FILE_IGNORE_NEW_LINES);
    ver('lo que queda en el registro', substr(end($registro), 20));    // "PDOException: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'proyecto.pedidos' doesn't exist"
    unlink(rutaDatos('errores.log'));                                  // para que el ejemplo se pueda repetir
});
$pdo->query('SELECT * FROM pedidos');                                  // no existe la tabla: nadie lo captura
ver('esto no se ejecuta', true);
