<?php
/*
 * e01-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: la conexión (DSN, opciones, errores de conexión, registro, una sola conexión)
 *  (repasa los ejemplos de ../e01-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado (los datos de conexión están en ../config.php).
 */
require_once __DIR__ . '/../utilidades.php';

// =============================================================================================
// PROBLEMA 1. Construir el DSN
//  Escribe dsnMysql(array $config): string que reciba un array con 'host', 'bd' y, opcionalmente,
//  'puerto' y 'charset', y devuelva el DSN de MySQL/MariaDB. Si no se indica el puerto, no se pone; si no
//  se indica el charset, se usa utf8mb4.
//  Esperado: "mysql:host=localhost;port=3306;dbname=proyecto;charset=utf8mb4" para el primer caso.
// =============================================================================================
titulo('Problema 1');
$configuraciones = [
    ['host' => 'localhost', 'puerto' => 3306, 'bd' => 'proyecto'],
    ['host' => '192.168.1.20', 'bd' => 'tienda', 'charset' => 'latin1'],
];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function dsnMysql(array $config): string
{
    $partes = ['host=' . $config['host']];
    if (isset($config['puerto'])) {
        $partes[] = 'port=' . $config['puerto'];
    }
    $partes[] = 'dbname=' . $config['bd'];
    $partes[] = 'charset=' . ($config['charset'] ?? 'utf8mb4');
    return 'mysql:' . implode(';', $partes);
}

ver('con puerto', dsnMysql($configuraciones[0]));                          // "mysql:host=localhost;port=3306;dbname=proyecto;charset=utf8mb4"
ver('sin puerto y con charset', dsnMysql($configuraciones[1]));            // "mysql:host=192.168.1.20;dbname=tienda;charset=latin1"

// =============================================================================================
// PROBLEMA 2. Las opciones que "no se aplican"
//  Este código de un compañero quiere trabajar con FETCH_ASSOC, pero sus filas siguen saliendo con las
//  claves repetidas. Encuentra el fallo y escribe conexionConOpciones(array $opciones): PDO, que conecte con
//  los datos de config.php aplicando de verdad las opciones recibidas. Comprueba con getAttribute que las tres
//  se han aplicado (las tres comprobaciones deben dar true).
// =============================================================================================
titulo('Problema 2');
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
$delCompanero = new PDO($dsn, DB_USUARIO, DB_CLAVE);
$delCompanero->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
ver('fila del compañero', $delCompanero->query("SELECT cod FROM familias WHERE cod = 'TV'")->fetch()); // ['cod' => 'TV', 0 => 'TV']
$delCompanero = null;
// completa aquí tu solución
// ---- SOLUCIÓN ----
// El fallo: $opciones se prepara pero no se pasa a new PDO (es el cuarto parámetro).
function conexionConOpciones(array $opciones): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
    return new PDO($dsn, DB_USUARIO, DB_CLAVE, $opciones);
}

$buena = conexionConOpciones($opciones);
ver('excepciones', $buena->getAttribute(PDO::ATTR_ERRMODE) === PDO::ERRMODE_EXCEPTION); // true
ver('FETCH_ASSOC', $buena->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE) === PDO::FETCH_ASSOC); // true
ver('sin emulación', $buena->getAttribute(PDO::ATTR_EMULATE_PREPARES) == false); // true
ver('fila', $buena->query("SELECT cod FROM familias WHERE cod = 'TV'")->fetch()); // ['cod' => 'TV']

// =============================================================================================
// PROBLEMA 3. ¿Por qué no conecta?
//  Escribe diagnostico(string $dsn, string $usuario, string $clave): string que intente conectar y
//  devuelva "conexión correcta" o un mensaje para el administrador según el código del error:
//  1045 -> "usuario o contraseña incorrectos", 1044 o 1049 -> "la base de datos no existe o no hay
//  permiso", 2002 -> "el servidor no responde (¿MariaDB arrancado? ¿puerto?)", otro -> "error N".
// =============================================================================================
titulo('Problema 3');
$dsnBueno = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE;
$dsnSinBd = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=tienda_antigua';
$dsnSinServidor = 'mysql:host=' . DB_HOST . ';port=3399;dbname=' . DB_NOMBRE;
// completa aquí tu solución
// ---- SOLUCIÓN ----
function diagnostico(string $dsn, string $usuario, string $clave): string
{
    try {
        new PDO($dsn, $usuario, $clave);
        return 'conexión correcta';
    } catch (PDOException $e) {
        return match ($e->getCode()) {
            1045 => 'usuario o contraseña incorrectos',
            1044, 1049 => 'la base de datos no existe o no hay permiso',
            2002 => 'el servidor no responde (¿MariaDB arrancado? ¿puerto?)',
            default => 'error ' . $e->getCode(),
        };
    }
}

ver('todo bien', diagnostico($dsnBueno, DB_USUARIO, DB_CLAVE));            // "conexión correcta"
ver('contraseña', diagnostico($dsnBueno, DB_USUARIO, 'abc123'));           // "usuario o contraseña incorrectos"
ver('base de datos', diagnostico($dsnSinBd, DB_USUARIO, DB_CLAVE));        // "la base de datos no existe o no hay permiso"
ver('servidor', diagnostico($dsnSinServidor, DB_USUARIO, DB_CLAVE));       // "el servidor no responde (¿MariaDB arrancado? ¿puerto?)"

// =============================================================================================
// PROBLEMA 4. Un registro sin secretos
//  Un compañero guarda en el registro de errores el DSN y los datos de conexión cuando algo falla. Escribe
//  ocultarSecretos(string $texto, array $secretos): string que sustituya cada secreto que aparezca en el
//  texto por "***" (no distingue mayúsculas: SECRETO también se oculta), y lineaRegistro(string $mensaje,
//  DateTimeInterface $momento, array $secretos): string que devuelva "2025-03-14 10:30:00 mensaje" ya sin
//  secretos.
// =============================================================================================
titulo('Problema 4');
$mensaje = 'No conecta con usuario gestor y clave secreto (probado también SECRETO) en localhost';
$momento = new DateTimeImmutable('2025-03-14 10:30:00');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function ocultarSecretos(string $texto, array $secretos): string
{
    foreach ($secretos as $secreto) {
        if ($secreto !== '') {
            $texto = str_ireplace($secreto, '***', $texto);
        }
    }
    return $texto;
}

function lineaRegistro(string $mensaje, DateTimeInterface $momento, array $secretos): string
{
    return $momento->format('Y-m-d H:i:s') . ' ' . ocultarSecretos($mensaje, $secretos);
}

ver('línea', lineaRegistro($mensaje, $momento, [DB_CLAVE]));               // "2025-03-14 10:30:00 No conecta con usuario gestor y clave *** (probado también ***) en localhost"
ver('también el usuario', lineaRegistro($mensaje, $momento, [DB_CLAVE, DB_USUARIO])); // "2025-03-14 10:30:00 No conecta con usuario *** y clave *** (probado también ***) en localhost"

// =============================================================================================
// PROBLEMA 5. Una sola conexión, y cuántas veces se ha abierto
//  Escribe la clase BaseDatos con:
//   - static conexion(): PDO, que devuelve siempre la misma conexión (la crea con conectar() la primera vez),
//   - static cerrar(): void, que la olvida (la próxima llamada a conexion() abrirá otra),
//   - static aperturas(): int, cuántas conexiones se han abierto en total.
//  Comprueba: tres llamadas seguidas -> 1 apertura; cerrar y otra llamada -> 2 aperturas.
// =============================================================================================
titulo('Problema 5');
// escribe aquí la clase BaseDatos y las pruebas
// ---- SOLUCIÓN ----
final class BaseDatos
{
    private static ?PDO $pdo = null;
    private static int $aperturas = 0;

    public static function conexion(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = conectar();
            self::$aperturas++;
        }
        return self::$pdo;
    }

    public static function cerrar(): void
    {
        self::$pdo = null;
    }

    public static function aperturas(): int
    {
        return self::$aperturas;
    }
}

$a = BaseDatos::conexion();
$b = BaseDatos::conexion();
$c = BaseDatos::conexion();
ver('la misma', $a === $b && $b === $c);                                   // true
ver('aperturas', BaseDatos::aperturas());                                  // 1
$a = $b = $c = null;
BaseDatos::cerrar();
BaseDatos::conexion();
ver('aperturas tras cerrar', BaseDatos::aperturas());                      // 2
