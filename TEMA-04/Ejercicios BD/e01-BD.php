<?php
/*
 * e01-BD.php
 *  BASES DE DATOS (1): UNA CONEXIÓN BIEN HECHA
 *  Clases y métodos: PDO::__construct (DSN, opciones), getAttribute, PDOException (getCode, getMessage),
 *  error_log, #[SensitiveParameter], conexión única con static, cerrar con null
 *  (apartado 1 de los apuntes)
 *
 *  La conexión es lo primero que hace cualquier página que usa la base de datos. Si se hace bien una vez
 *  (en una función o un fichero aparte), todas las páginas ganan: errores que se pueden capturar, textos
 *  con tildes sin problemas y ningún dato secreto en pantalla.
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
// new PDO — Conectar con un DSN completo
// ENLACE: https://www.php.net/manual/es/pdo.construct.php
// ENLACE: https://www.php.net/manual/es/ref.pdo-mysql.connection.php
// ENUNCIADO EJEMPLO: la tienda online de BK Programación se conecta a la base de datos "proyecto".
// NOTA: el DSN lleva el controlador (mysql:) y, separados por punto y coma, host, port, dbname y
//       charset. Pon SIEMPRE charset=utf8mb4: si no, las tildes y los emojis pueden llegar mal.
// ---------------------------------------------------------------------------------------------
titulo('new PDO con un DSN completo');
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
$pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE);
ver('clase', get_class($pdo));                                          // "PDO"
ver('versión del servidor', $pdo->getAttribute(PDO::ATTR_SERVER_VERSION)); // "10.4.32-MariaDB" (depende del equipo)
$juego = $pdo->query('SELECT @@character_set_connection')->fetchColumn();
ver('juego de caracteres de la conexión', $juego);                     // "utf8mb4"
$familia = $pdo->query("SELECT nombre FROM familias WHERE cod = 'CAMARA'")->fetchColumn();
ver('un texto con tilde', $familia);                                    // "Cámaras digitales"

// ---------------------------------------------------------------------------------------------
// getAttribute — Los valores por defecto en PHP 8
// ENLACE: https://www.php.net/manual/es/pdo.getattribute.php
// ENUNCIADO EJEMPLO: Carlos lee en unos apuntes antiguos que PDO "no avisa de los errores".
// NOTA: desde PHP 8.0 el modo de error por defecto es ERRMODE_EXCEPTION (antes era ERRMODE_SILENT,
//       como dicen muchos apuntes y tutoriales). Los otros dos valores por defecto conviene cambiarlos:
//       FETCH_BOTH repite cada columna dos veces y la emulación de sentencias preparadas tiene trampas
//       (ver e03-BD.php).
// ---------------------------------------------------------------------------------------------
titulo('Valores por defecto');
$modoError = $pdo->getAttribute(PDO::ATTR_ERRMODE);
ver('modo de error', $modoError);                                       // 2
ver('es ERRMODE_EXCEPTION', $modoError === PDO::ERRMODE_EXCEPTION);     // true
ver('modo de lectura (FETCH_BOTH = 4)', $pdo->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE)); // 4
ver('emula las sentencias preparadas', $pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES));  // 1 (getAttribute devuelve 1 o 0)
$filaDoble = $pdo->query('SELECT cod, nombre FROM familias WHERE cod = "CAMARA"')->fetch();
ver('una fila con FETCH_BOTH', $filaDoble);                             // ['cod' => 'CAMARA', 0 => 'CAMARA', 'nombre' => 'Cámaras digitales', 1 => 'Cámaras digitales']

// ---------------------------------------------------------------------------------------------
// Opciones del constructor — Configurar la conexión al crearla
// ENLACE: https://www.php.net/manual/es/pdo.setattribute.php
// ENUNCIADO EJEMPLO: todas las páginas de la tienda deben usar las mismas opciones.
// NOTA: el cuarto parámetro de new PDO es un array de opciones. En el tutorial del material el array
//       se crea pero NO se pasa al constructor, así que no sirve de nada: compruébalo siempre con
//       getAttribute. setAttribute() hace lo mismo después de conectar.
// ---------------------------------------------------------------------------------------------
titulo('Opciones en el constructor');
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$olvidadas = new PDO($dsn, DB_USUARIO, DB_CLAVE);                       // el error del tutorial: $opciones no se pasa
ver('sin pasar las opciones: modo de lectura', $olvidadas->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE)); // 4
$olvidadas = null;
$configurada = new PDO($dsn, DB_USUARIO, DB_CLAVE, $opciones);
ver('pasándolas: modo de lectura (FETCH_ASSOC = 2)', $configurada->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE)); // 2
ver('pasándolas: emula', $configurada->getAttribute(PDO::ATTR_EMULATE_PREPARES)); // 0
$fila = $configurada->query('SELECT cod, nombre FROM familias WHERE cod = "CAMARA"')->fetch();
ver('la misma fila con FETCH_ASSOC', $fila);                            // ['cod' => 'CAMARA', 'nombre' => 'Cámaras digitales']
$configurada = null;

// ---------------------------------------------------------------------------------------------
// PDOException al conectar — Qué ha fallado
// ENLACE: https://www.php.net/manual/es/class.pdoexception.php
// ENLACE: https://mariadb.com/kb/en/mariadb-error-codes/
// ENUNCIADO EJEMPLO: la página tiene que decir algo útil si MariaDB está parado o la contraseña cambió.
// NOTA: aunque el modo de error fuese SILENT, un fallo al CONECTAR siempre lanza PDOException.
//       Al conectar, getCode() devuelve el número de error de MariaDB (un int): 1045 contraseña o
//       usuario incorrecto, 1044 sin permiso en esa base de datos (o no existe), 2002 el servidor no
//       responde (MariaDB parado, puerto equivocado).
// ---------------------------------------------------------------------------------------------
titulo('Errores de conexión');
function probarConexion(string $dsn, string $usuario, string $clave): string
{
    try {
        new PDO($dsn, $usuario, $clave);
        return 'conectado';
    } catch (PDOException $e) {
        return 'código ' . $e->getCode() . ' (' . get_debug_type($e->getCode()) . ')';
    }
}

ver('datos correctos', probarConexion($dsn, DB_USUARIO, DB_CLAVE));    // "conectado"
ver('contraseña mala', probarConexion($dsn, DB_USUARIO, '1234'));     // "código 1045 (int)"
$dsnOtraBd = str_replace('dbname=' . DB_NOMBRE, 'dbname=noexiste', $dsn);
ver('base de datos que no existe', probarConexion($dsnOtraBd, DB_USUARIO, DB_CLAVE)); // "código 1044 (int)"
$dsnOtroPuerto = str_replace('port=' . DB_PUERTO, 'port=3399', $dsn);
ver('puerto donde no hay nadie', probarConexion($dsnOtroPuerto, DB_USUARIO, DB_CLAVE)); // "código 2002 (int)"
verError('sin capturar la excepción', fn() => new PDO($dsn, DB_USUARIO, '1234')); // "PDOException: SQLSTATE[HY000] [1045] Access denied for user 'gestor'@'localhost' (using password: YES)"

// ---------------------------------------------------------------------------------------------
// Mensaje para el usuario y registro para el programador
// ENLACE: https://www.php.net/manual/es/function.error-log.php
// ENUNCIADO EJEMPLO: un cliente de la tienda no debe ver "Access denied for user 'gestor'@'localhost'".
// NOTA: getMessage() da pistas a un atacante (usuario, servidor, nombres de tablas). Al usuario se le
//       muestra un texto general y el detalle se guarda en el registro de errores con error_log().
//       Aquí el registro va a datos/errores.log para poder verlo; en un servidor iría al log de PHP.
// ---------------------------------------------------------------------------------------------
titulo('Mensaje para el usuario');
function mensajeConexion(PDOException $e): string
{
    error_log(date('Y-m-d H:i:s') . ' ' . $e->getMessage() . PHP_EOL, 3, rutaDatos('errores.log'));
    return match ($e->getCode()) {
        2002 => 'La tienda no está disponible en este momento. Inténtalo dentro de unos minutos.',
        default => 'Se ha producido un error. Ya estamos trabajando en ello.',
    };
}

try {
    new PDO($dsnOtroPuerto, DB_USUARIO, DB_CLAVE);
} catch (PDOException $e) {
    ver('lo que ve el cliente', mensajeConexion($e));                    // "La tienda no está disponible en este momento. Inténtalo dentro de unos minutos."
}
$registro = file(rutaDatos('errores.log'), FILE_IGNORE_NEW_LINES);
ver('última línea del registro', substr(end($registro), 20, 22));      // "SQLSTATE[HY000] [2002]" (tras la fecha y la hora)
unlink(rutaDatos('errores.log'));                                      // para que el ejemplo se pueda repetir

// ---------------------------------------------------------------------------------------------
// #[SensitiveParameter] — La contraseña no aparece en la traza
// ENLACE: https://www.php.net/manual/es/class.sensitiveparameter.php
// ENUNCIADO EJEMPLO: Juan recuerda que en PHP 7 una excepción sin capturar mostraba la contraseña.
// NOTA: desde PHP 8.2 el parámetro de la contraseña de new PDO está marcado como sensible: en la traza
//       (getTraceAsString, el mensaje de un error sin capturar) sale Object(SensitiveParameterValue).
//       Aun así, no muestres nunca trazas al usuario (display_errors = Off en producción).
// ---------------------------------------------------------------------------------------------
titulo('La contraseña en la traza');
try {
    new PDO($dsn, DB_USUARIO, 'miClaveSecreta');
} catch (PDOException $e) {
    $traza = $e->getTraceAsString();
    ver('¿sale la contraseña?', str_contains($traza, 'miClaveSecreta'));   // false
    ver('en su lugar', str_contains($traza, 'Object(SensitiveParameterValue)')); // true
}

// ---------------------------------------------------------------------------------------------
// Una sola conexión por petición — static dentro de una función
// ENLACE: https://www.php.net/manual/es/language.variables.scope.php#language.variables.scope.static
// ENUNCIADO EJEMPLO: la página del carrito llama a cinco funciones y cada una necesita la base de datos.
// NOTA: abrir una conexión cuesta tiempo (milisegundos). Una variable static guarda la conexión la
//       primera vez y las siguientes llamadas devuelven LA MISMA. Otra opción es crear la conexión al
//       principio y pasarla como parámetro a quien la necesite (lo que hace e06-BD.php).
// ---------------------------------------------------------------------------------------------
titulo('Una conexión para toda la página');
function bd(): PDO
{
    static $conexion = null;
    if ($conexion === null) {
        $conexion = conectar();                                          // solo la primera vez
    }
    return $conexion;
}

$primera = bd();
$segunda = bd();
ver('¿es el mismo objeto?', $primera === $segunda);                     // true
$idPrimera = $primera->query('SELECT CONNECTION_ID()')->fetchColumn();
$idSegunda = $segunda->query('SELECT CONNECTION_ID()')->fetchColumn();
ver('mismo número de conexión en el servidor', $idPrimera === $idSegunda); // true

// ---------------------------------------------------------------------------------------------
// $pdo = null — Cerrar la conexión
// ENLACE: https://www.php.net/manual/es/pdo.connections.php
// ENUNCIADO EJEMPLO: un script de la tienda importa un fichero enorme y no necesita tener la conexión
//       abierta mientras tanto.
// NOTA: PDO no tiene close(): la conexión se cierra cuando no queda NINGUNA variable que la use. Ojo:
//       los PDOStatement también la mantienen viva. Al terminar el script PHP cierra todo, por eso en una
//       página normal no hace falta.
// ---------------------------------------------------------------------------------------------
titulo('Cerrar la conexión');
$pdo = null;                                                            // cerramos la del primer bloque (ya no se usa)
$contar = fn() => bd()->query("SELECT COUNT(*) FROM information_schema.PROCESSLIST WHERE USER = 'gestor'")->fetchColumn();
ver('conexiones de gestor', $contar());                                 // 1
$extra = conectar();
ver('con otra abierta', $contar());                                     // 2
$sentencia = $extra->query('SELECT 1');
$extra = null;
ver('$extra = null, pero queda $sentencia', $contar());                // 2
$sentencia = null;
ver('$sentencia = null', $contar());                                    // 1

// ---------------------------------------------------------------------------------------------
// Aplicación: la conexión de los ejemplos (conectar() de utilidades.php)
// ENUNCIADO EJEMPLO: el resto de ejemplos del tema empiezan con $pdo = conexionEjemplos();
// NOTA: los datos están en config.php (un solo sitio para cambiarlos) y las opciones, en conectar().
//       conexionEjemplos() explica qué falta si no hay conexión, en lugar de terminar con un error fatal.
// ---------------------------------------------------------------------------------------------
titulo('conectar() de utilidades.php');
$pdo = conexionEjemplos();
ver('modo de error', $pdo->getAttribute(PDO::ATTR_ERRMODE) === PDO::ERRMODE_EXCEPTION);    // true
ver('modo de lectura', $pdo->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE) === PDO::FETCH_ASSOC); // true
ver('emula', $pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES));            // 0
$numero = $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
ver('productos', $numero);                                              // 26
