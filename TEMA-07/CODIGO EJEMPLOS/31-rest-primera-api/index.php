<?php
/*
 * 31-rest-primera-api/index.php
 *  LA PRIMERA API REST DE LA TIENDA, en un solo fichero y sin librerías: ofrece lo mismo que el servicio
 *  SOAP de la tienda (20-servicio-tienda), pero como recursos con su URL y el método GET:
 *    GET /api/familias                          getFamilias()            -> lista de familias
 *    GET /api/familias/{cod}/productos          getProductosFamilia(cod) -> productos de la familia
 *    GET /api/productos/{id}                    getPVP(id)               -> el producto con su pvp
 *    GET /api/productos/{id}/stock/{tienda}     getStock(id, tienda)     -> unidades en esa tienda
 *  Responde en JSON con el código de estado correcto: 200, 404 (no existe), 405 (otro método, con la
 *  cabecera Allow) y 500 (sin detalles: el error técnico va al registro del servidor).
 *
 *  Arrancar (en esta carpeta):    php -S 127.0.0.1:8031 index.php
 *  Probar:  http://127.0.0.1:8031/api/familias      curl -i http://127.0.0.1:8031/api/productos/1
 *           o el cliente: php cliente.php
 *  Con Apache: el .htaccess manda todas las peticiones a este fichero.
 *  Necesita la base de datos "proyecto" (carpeta datos). La versión completa (paginación, filtros, ETag,
 *  autenticación, crear y modificar...) está en 32-api-tienda.
 */
declare(strict_types=1);

const BD_USUARIO = 'gestor';
const BD_CLAVE = 'secreto';

/** Envía una respuesta JSON con su código de estado (siempre ANTES del cuerpo). */
function responder(int $estado, mixed $datos, array $cabeceras = [], string $tipo = 'application/json'): void
{
    http_response_code($estado);
    header("Content-Type: $tipo; charset=utf-8");
    foreach ($cabeceras as $nombre => $valor) {
        header("$nombre: $valor");
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
}

/** Respuesta de error en el formato estándar Problem Details (RFC 9457). */
function problema(int $estado, string $titulo, string $detalle, array $cabeceras = []): void
{
    $problema = ['type' => 'about:blank', 'title' => $titulo, 'status' => $estado, 'detail' => $detalle];
    responder($estado, $problema, $cabeceras, 'application/problem+json');
}

function conectar(): PDO
{
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        getenv('DB_HOST') ?: 'localhost', getenv('DB_PUERTO') ?: '3306', getenv('DB_NOMBRE') ?: 'proyecto');
    return new PDO($dsn, BD_USUARIO, BD_CLAVE, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

// 1) La ruta (sin la carpeta en la que esté la API con Apache) y el método
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = PHP_SAPI === 'cli-server' ? '' : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');   // la subcarpeta con Apache
if ($base !== '' && str_starts_with($ruta, $base)) {
    $ruta = substr($ruta, strlen($base));
}
$metodo = $_SERVER['REQUEST_METHOD'];

// 2) Las rutas: expresión regular => función que recibe los trozos de la URL y la base de datos
$rutas = [
    '#^/api/familias$#' => function (array $m, PDO $bd): void {
        $familias = $bd->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll();
        responder(200, $familias);
    },
    '#^/api/familias/([A-Za-z0-9]+)/productos$#' => function (array $m, PDO $bd): void {
        $consulta = $bd->prepare('SELECT cod FROM familias WHERE cod = ?');
        $consulta->execute([$m[1]]);
        if ($consulta->fetch() === false) {
            problema(404, 'No encontrada', "No existe la familia {$m[1]}");
            return;
        }
        $consulta = $bd->prepare('SELECT id, nombre, pvp FROM productos WHERE familia = ? ORDER BY nombre');
        $consulta->execute([$m[1]]);
        $productos = array_map(fn(array $p) => ['id' => (int) $p['id'], 'nombre' => $p['nombre'], 'pvp' => (float) $p['pvp']],
                               $consulta->fetchAll());
        responder(200, $productos);
    },
    '#^/api/productos/(\d+)$#' => function (array $m, PDO $bd): void {
        $consulta = $bd->prepare('SELECT id, nombre, nombre_corto, pvp, familia FROM productos WHERE id = ?');
        $consulta->execute([(int) $m[1]]);
        $producto = $consulta->fetch();
        if ($producto === false) {
            problema(404, 'No encontrado', "No existe el producto {$m[1]}");
            return;
        }
        // Los tipos de JSON importan: id y pvp como números (MariaDB devuelve el DECIMAL como texto)
        responder(200, ['id' => (int) $producto['id'], 'pvp' => (float) $producto['pvp']] + $producto);
    },
    '#^/api/productos/(\d+)/stock/(\d+)$#' => function (array $m, PDO $bd): void {
        $consulta = $bd->prepare('SELECT (SELECT count(*) FROM productos WHERE id = ?) AS producto,
                                         (SELECT count(*) FROM tiendas WHERE id = ?) AS tienda');
        $consulta->execute([(int) $m[1], (int) $m[2]]);
        $existen = $consulta->fetch();
        if (!$existen['producto'] || !$existen['tienda']) {
            problema(404, 'No encontrado', 'No existe el producto o la tienda');
            return;
        }
        $consulta = $bd->prepare('SELECT unidades FROM stocks WHERE producto = ? AND tienda = ?');
        $consulta->execute([(int) $m[1], (int) $m[2]]);
        responder(200, ['producto' => (int) $m[1], 'tienda' => (int) $m[2], 'unidades' => (int) $consulta->fetchColumn()]);
    },
];

// 3) Buscar la ruta y atender la petición
foreach ($rutas as $patron => $accion) {
    if (!preg_match($patron, $ruta, $m)) {
        continue;
    }
    if ($metodo !== 'GET' && $metodo !== 'HEAD') {               // la ruta existe, pero esta API solo lee
        problema(405, 'Método no permitido', "$metodo no se admite en $ruta", ['Allow' => 'GET, HEAD']);
        return;
    }
    try {
        $accion($m, conectar());
    } catch (PDOException $e) {
        error_log('API de la tienda: ' . $e->getMessage());      // el detalle, solo en el registro del servidor
        problema(500, 'Error interno', 'Inténtalo más tarde');
    }
    return;
}
problema(404, 'No encontrado', "No existe la ruta $ruta");
