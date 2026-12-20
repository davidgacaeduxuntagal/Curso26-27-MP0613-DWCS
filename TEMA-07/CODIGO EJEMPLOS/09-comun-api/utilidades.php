<?php
/*
 * 09-comun-api/utilidades.php
 *  Funciones auxiliares de los ejemplos de la unidad. Funcionan desde la terminal o el depurador de VS Code
 *  (CLI) y desde el navegador. Cada ejemplo empieza con:
 *      require_once __DIR__ . '/../09-comun-api/utilidades.php';
 *  y así tiene cargadas las clases de 09-comun-api/src (Api\..., Baio\...), las de la API de la tienda
 *  (Tienda\..., en 32-api-tienda/src) y las librerías de Composer de 09-comun-api/vendor.
 *
 *  CONSEJO para depurar: pon un punto de ruptura en la primera línea del ejemplo y avanza con F10 ("Step
 *  Over"); con F11 ("Step Into") entras en las funciones y métodos.
 *
 *  Para las APIs web:
 *   - pedir($api, 'GET', '/productos/3') llama a la API SIN servidor web (en el mismo proceso): con F11 entras
 *     en el router y en la acción que atiende la petición;
 *   - verHttp() muestra una petición o una respuesta tal como viaja por la red;
 *   - servidorLocal() arranca "php -S" en segundo plano para probar un cliente HTTP de verdad (cURL).
 */

date_default_timezone_set('Europe/Madrid');

// Autocarga de Composer: Api\ y Baio\ (09-comun-api/src), Tienda\ (32-api-tienda/src), GraphQL, Protobuf y YAML
require_once __DIR__ . '/vendor/autoload.php';

/**
 * Ruta de un fichero dentro de la carpeta "datos" del ejemplo que se está ejecutando (la crea si no
 * existe): rutaDatos('carta.sqlite') -> .../50-graphql/datos/carta.sqlite
 */
function rutaDatos(string $nombre = ''): string
{
    $carpeta = dirname(get_included_files()[0]) . '/datos';     // el primer fichero incluido es el script principal
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }
    return $nombre === '' ? $carpeta : $carpeta . '/' . $nombre;
}

/**
 * Muestra una etiqueta y un valor: los strings entre comillas dobles; los objetos, con su clase y sus
 * propiedades; el resto (números, true/false/null, arrays...) como en var_export, pero más compacto.
 */
function ver(string $etiqueta, mixed $valor): void
{
    $texto = $etiqueta . ' => ' . (is_string($valor) ? '"' . $valor . '"' : volcar($valor));
    if (PHP_SAPI === 'cli') {
        echo $texto, PHP_EOL;
    } else {
        echo '<pre>', htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), '</pre>';
    }
}

/** Representación en texto de cualquier valor (recursiva). */
function volcar(mixed $valor, int $nivel = 0): string
{
    $sangria = str_repeat('  ', $nivel + 1);
    $cierre = str_repeat('  ', $nivel);
    if ($valor instanceof UnitEnum) {
        return 'enum ' . get_class($valor) . '::' . $valor->name;
    }
    if ($valor instanceof Closure) {
        return 'Closure';
    }
    if ($valor instanceof DateTimeInterface) {
        return get_class($valor) . '(' . $valor->format('Y-m-d H:i') . ')';
    }
    if (is_object($valor)) {
        $partes = [];
        foreach ((array) $valor as $clave => $dato) {
            // (array) marca las protegidas con "\0*\0nombre" y las privadas con "\0Clase\0nombre"
            $trozos = explode("\0", (string) $clave);
            $nombre = count($trozos) === 3 ? $trozos[2] . ($trozos[1] === '*' ? ':protected' : ':private') : (string) $clave;
            $partes[] = $nombre . ': ' . volcar($dato, $nivel + 1);
        }
        return get_class($valor) . ' {' . implode(', ', $partes) . '}';
    }
    if (is_array($valor)) {
        if ($valor === []) {
            return '[]';
        }
        if (array_is_list($valor) && count(array_filter($valor, 'is_array')) === 0) {   // lista sencilla en una línea
            return '[' . implode(', ', array_map(fn($e) => volcar($e, $nivel + 1), $valor)) . ']';
        }
        $lineas = [];
        foreach ($valor as $clave => $dato) {
            $lineas[] = $sangria . var_export($clave, true) . ' => ' . volcar($dato, $nivel + 1);
        }
        return "[\n" . implode(",\n", $lineas) . "\n$cierre]";
    }
    return var_export($valor, true);
}

/**
 * Ejecuta un trozo de código que DEBE fallar y muestra la excepción que produce, sin detener el ejemplo.
 * Los avisos de PHP se convierten en excepciones ErrorException mientras se ejecuta.
 */
function verError(string $etiqueta, callable $codigo): void
{
    set_error_handler(function (int $nivel, string $mensaje): bool {
        throw new ErrorException($mensaje, 0, $nivel);
    });
    try {
        $codigo();
        ver($etiqueta, '(no ha fallado)');
    } catch (Throwable $e) {
        ver($etiqueta, get_class($e) . ': ' . $e->getMessage());
    } finally {
        restore_error_handler();
    }
}

/** Muestra un título de sección. */
function titulo(string $texto): void
{
    if (PHP_SAPI === 'cli') {
        echo PHP_EOL, '===== ', $texto, ' =====', PHP_EOL;
    } else {
        echo '<h3>', htmlspecialchars($texto), '</h3>';
    }
}

/** Salto de línea adecuado para la salida (en el navegador, <br>). */
function nl(): string
{
    return PHP_SAPI === 'cli' ? PHP_EOL : '<br>';
}

/** Rellena con espacios hasta $ancho caracteres (str_pad cuenta bytes: "á" son 2; mb_str_pad es de PHP 8.3). */
function rellenar(string $texto, int $ancho): string
{
    return $texto . str_repeat(' ', max(1, $ancho - mb_strlen($texto)));
}

// =============================================================================================
// Ayudas para las APIs web
// =============================================================================================

/**
 * Llama a una API (un Api\Router o un objeto con despachar(), como Tienda\ApiTienda) SIN servidor web:
 * crea la Peticion y devuelve la Respuesta. Un array en $cuerpo se envía como JSON.
 *   pedir($api, 'POST', '/productos', ['Authorization' => "Bearer $token"], ['nombre' => 'Raspberry Pi 5', ...]);
 */
function pedir(object $api, string $metodo, string $url, array $cabeceras = [], string|array|null $cuerpo = null): Api\Respuesta
{
    $peticion = Api\Peticion::de($metodo, $url, $cabeceras, $cuerpo);
    return $api->despachar($peticion);
}

/** Muestra una petición o una respuesta como el texto que viaja por la red (\r\n -> salto de línea). */
function verHttp(string $etiqueta, Api\Peticion|Api\Respuesta|string $mensaje): void
{
    $texto = str_replace("\r\n", "\n", (string) $mensaje);
    $sangrado = '    ' . str_replace("\n", "\n    ", rtrim($texto));
    if (PHP_SAPI === 'cli') {
        echo $etiqueta, ' =>', PHP_EOL, $sangrado, PHP_EOL;
    } else {
        echo '<pre>', htmlspecialchars($etiqueta . " =>\n" . $sangrado), '</pre>';
    }
}

/**
 * Arranca el servidor integrado de PHP (php -S) en segundo plano, en un puerto libre, y devuelve su URL
 * base (http://127.0.0.1:PUERTO). Se para solo al terminar el script.
 *  $carpeta: raíz de documentos; $enrutador: script que atiende TODAS las peticiones (el "front
 *  controller" de la API); $entorno: variables de entorno extra para la aplicación.
 * Sirve para probar un cliente HTTP real (cURL) contra nuestra propia API desde un único script: "php -S"
 * atiende una sola petición cada vez, así que el cliente y la API tienen que ir en procesos distintos.
 */
function servidorLocal(string $carpeta, ?string $enrutador = 'index.php', array $entorno = []): string
{
    $puerto = puertoLibre();
    $orden = [PHP_BINARY, '-d', 'xdebug.mode=off', '-S', "127.0.0.1:$puerto", '-t', $carpeta];
    if ($enrutador !== null) {
        $orden[] = $enrutador;
    }
    procesoEnSegundoPlano($orden, $puerto, $carpeta, $entorno);
    return "http://127.0.0.1:$puerto";
}

/** Un puerto TCP libre en este equipo (lo elige el sistema operativo). */
function puertoLibre(): int
{
    $libre = stream_socket_server('tcp://127.0.0.1:0');
    $puerto = (int) substr(strrchr(stream_socket_get_name($libre, false), ':'), 1);
    fclose($libre);
    return $puerto;
}

/**
 * Lanza un programa en segundo plano (por ejemplo, [PHP_BINARY, 'servidor.php', '8052']), espera a que
 * escuche en $puerto y lo detiene al terminar el script.
 */
function procesoEnSegundoPlano(array $orden, int $puerto, string $carpeta, array $entorno = []): void
{
    $nulo = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
    $proceso = proc_open($orden, [['file', $nulo, 'r'], ['file', $nulo, 'w'], ['file', $nulo, 'w']], $tuberias,
                         $carpeta, $entorno + getenv());
    for ($i = 0; $i < 50; $i++) {                                  // esperar (como mucho 5 s) a que escuche
        $prueba = @stream_socket_client("tcp://127.0.0.1:$puerto", $codigo, $mensaje, 0.1);
        if ($prueba !== false) {
            fclose($prueba);
            break;
        }
        usleep(100_000);
    }
    register_shutdown_function(function () use ($proceso): void {
        proc_terminate($proceso);
        proc_close($proceso);
    });
}

/**
 * La API de la tienda para los ejemplos que la llaman SIN servidor (pedir): conecta con la base de datos
 * "proyecto" y abre una TRANSACCIÓN que se deshace (rollBack) al terminar el script, así cada ejecución
 * empieza con los mismos datos aunque el ejemplo cree, cambie o borre productos. (Los números de los
 * productos creados sí avanzan: AUTO_INCREMENT no vuelve atrás.)
 * Usa una clave JWT y unas claves de API de prueba y un "ahora" fijo (15/12/2026 10:00) para que los tokens
 * y los resultados sean siempre iguales.
 *
 * @return array{0: Tienda\ApiTienda, 1: Tienda\RepositorioTienda, 2: PDO}
 */
function apiTiendaDePrueba(string $claveJwt = 'clave-de-prueba', ?int $instante = 1797325200): array
{
    try {
        $pdo = Tienda\Conexion::abrir();
    } catch (PDOException $e) {
        echo 'No se puede conectar con la base de datos "proyecto": créala con los scripts de la carpeta datos', nl();
        echo '(y si tu MariaDB no usa el puerto 3306, define la variable de entorno DB_PUERTO).', nl();
        exit(1);
    }
    $pdo->beginTransaction();
    register_shutdown_function(function () use ($pdo): void {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();                                     // deshacer los cambios del ejemplo
        }
    });
    $clavesApi = [hash('sha256', 'almacen-c4e8a1f07d3b9265') => ['cliente' => 'Programa del almacén']];
    $repositorio = new Tienda\RepositorioTienda($pdo);
    return [new Tienda\ApiTienda($repositorio, $claveJwt, $clavesApi, '/api/v1', $instante), $repositorio, $pdo];
}
