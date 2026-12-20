<?php
/*
 * ej4_2.php — Errores y excepciones en PHP 8, paso a paso
 *
 * ENUNCIADO EJEMPLO: comprueba cómo trata PHP 8 los distintos fallos: un Error (división por cero), un aviso
 * (warning) capturado con set_error_handler() y convertido en ErrorException, varios catch con finally, y los
 * errores típicos de una base de datos con PDO (clave duplicada 1062, clave ajena inexistente 1452, contraseña
 * incorrecta 1045) y con MySQLi. No cambia la base de datos.
 *
 * Ejecútalo en la terminal (php ej4_2.php) o en el navegador, y mejor aún con el depurador, línea a línea.
 *
 * ENLACE: https://www.php.net/manual/es/language.exceptions.php
 */
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';                 // en algunos XAMPP el puerto es 3307
$dsn    = "mysql:host=$host;port=$puerto;dbname=proyecto;charset=utf8mb4";

// 1) En PHP 8 dividir entre cero ya no es un aviso: lanza DivisionByZeroError (una clase de Error, no de Exception).
//    ENLACE: https://www.php.net/manual/es/class.divisionbyzeroerror.php
$dividendo = 10;
$divisor   = 0;
try {
    $resultado = $dividendo / $divisor;
} catch (DivisionByZeroError $e) {
    echo "1) ", $e::class, ": ", $e->getMessage(), PHP_EOL;   // DivisionByZeroError: Division by zero
}

// 2) Los avisos (E_WARNING) no son excepciones: el script sigue. Con set_error_handler() decidimos qué hacer.
//    La función recibe nivel, mensaje, fichero y línea (el quinto parámetro, $errcontext, desapareció en PHP 8.0)
//    y devuelve true si ha tratado el error. ENLACE: https://www.php.net/manual/es/function.set-error-handler.php
function miGestorDeErrores(int $nivel, string $mensaje, string $fichero, int $linea): bool
{
    $tipo = match ($nivel) {
        E_WARNING => 'WARNING',
        E_NOTICE  => 'NOTICE',
        E_DEPRECATED, E_USER_DEPRECATED => 'DEPRECATED',
        default   => "nivel $nivel",
    };
    echo "2) Error de tipo $tipo en la línea $linea: $mensaje", PHP_EOL;
    return true;                                          // true: PHP no muestra su propio mensaje
}
set_error_handler('miGestorDeErrores');
$notas = ['Uxía' => 8];
$nota  = $notas['Brais'];                                 // 2) Error de tipo WARNING ...: Undefined array key "Brais"
restore_error_handler();                                  // vuelve el gestor que hubiera antes

// 3) Convertir los avisos en excepciones con ErrorException: así un solo try/catch lo controla todo
//    ENLACE: https://www.php.net/manual/es/class.errorexception.php
set_error_handler(function (int $nivel, string $mensaje, string $fichero, int $linea): bool {
    throw new ErrorException($mensaje, 0, $nivel, $fichero, $linea);
});
try {
    $contenido = file_get_contents('no-existe.txt');
    echo "Esto no se llega a ejecutar", PHP_EOL;
} catch (ErrorException $e) {
    echo "3) ErrorException: ", $e->getMessage(), PHP_EOL;   // file_get_contents(no-existe.txt): Failed to open stream: ...
} finally {
    restore_error_handler();
}

// 4) Varios catch (del más concreto al más general), catch con | y finally, que se ejecuta SIEMPRE
function comprobarUnidades(mixed $valor): int
{
    if (!is_numeric($valor)) {
        throw new InvalidArgumentException("\"$valor\" no es un número");
    }
    if ($valor < 0) {
        throw new RangeException("las unidades no pueden ser negativas ($valor)");
    }
    return (int) $valor;
}
foreach (['5', 'abc', '-2'] as $entrada) {
    try {
        $unidades = comprobarUnidades($entrada);           // si lanza una excepción, la línea siguiente no se ejecuta
        echo "4) $unidades unidades";
    } catch (InvalidArgumentException | RangeException $e) {
        echo "4) ", $e::class, ": ", $e->getMessage();
    } catch (Exception $e) {
        echo "4) Otro problema: ", $e->getMessage();       // aquí no se llega
    } finally {
        echo " (finally)", PHP_EOL;                        // se ejecuta en los tres casos
    }
}
// 4) 5 unidades (finally)
// 4) InvalidArgumentException: "abc" no es un número (finally)
// 4) RangeException: las unidades no pueden ser negativas (-2) (finally)

// 5) PDOException: getCode() devuelve el SQLSTATE (una cadena de 5 caracteres) y errorInfo[1], el código de MySQL
//    ENLACE: https://www.php.net/manual/es/class.pdoexception.php
$pdo = new PDO($dsn, 'gestor', 'secreto', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->beginTransaction();                                 // por si acaso: al final se deshace todo
try {
    $pdo->prepare('INSERT INTO familias (cod, nombre) VALUES (?, ?)')->execute(['CONSOL', 'Consolas otra vez']);
} catch (PDOException $e) {
    echo "5) SQLSTATE ", $e->getCode(), ", código MySQL ", $e->errorInfo[1], ": ";
    echo match ($e->errorInfo[1]) {
        1062    => 'esa familia ya existe',               // clave primaria o UNIQUE repetida
        default => $e->getMessage(),
    }, PHP_EOL;                                           // 5) SQLSTATE 23000, código MySQL 1062: esa familia ya existe
}
try {
    $pdo->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?)')->execute([999, 1, 3]);
} catch (PDOException $e) {
    echo "5) SQLSTATE ", $e->getCode(), ", código MySQL ", $e->errorInfo[1], ": no existe el producto 999", PHP_EOL;
    // 5) SQLSTATE 23000, código MySQL 1452: no existe el producto 999 (clave ajena)
}
$pdo->rollBack();

// 6) Con ERRMODE_SILENT no hay excepción: hay que mirar el valor devuelto y errorInfo() (forma antigua)
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
$r = $pdo->query('SELECT * FROM tabla_que_no_existe');
echo "6) query() devuelve ", var_export($r, true), "; errorInfo: ", $pdo->errorInfo()[1], PHP_EOL;   // false; errorInfo: 1146
$pdo = null;

// 7) Error de conexión: la contraseña no es correcta (código 1045). Con PDO SIEMPRE es una excepción.
try {
    new PDO($dsn, 'gestor', '1234');
} catch (PDOException $e) {
    echo "7) ", $e->getMessage(), PHP_EOL;    // SQLSTATE[HY000] [1045] Access denied for user 'gestor'@'localhost' (using password: YES)
}

// 8) MySQLi lanza mysqli_sql_exception (por defecto desde PHP 8.1): getCode() es el código de MySQL y
//    getSqlState() el SQLSTATE. ENLACE: https://www.php.net/manual/es/class.mysqli-sql-exception.php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$con = new mysqli($host, 'gestor', 'secreto', 'proyecto', (int) $puerto);
try {
    $con->query("INSERT INTO tiendas (id, nombre) VALUES (1, 'CENTRAL repetida')");
} catch (mysqli_sql_exception $e) {
    echo "8) mysqli_sql_exception ", $e->getCode(), " (", $e->getSqlState(), "): ", $e->getMessage(), PHP_EOL;
    // 8) mysqli_sql_exception 1062 (23000): Duplicate entry '1' for key 'PRIMARY'
} finally {
    $con->close();
}

// 9) Throwable es la interfaz común de Exception y Error: un catch (Throwable) lo atrapa TODO.
//    Úsalo solo en el nivel más alto (para mostrar una página de error y registrarlo), no para esconder fallos.
try {
    $sinDefinir = null;
    $sinDefinir->metodo();                                // Error: Call to a member function metodo() on null
} catch (Throwable $t) {
    echo "9) ", $t::class, ": ", $t->getMessage(), PHP_EOL;
}
