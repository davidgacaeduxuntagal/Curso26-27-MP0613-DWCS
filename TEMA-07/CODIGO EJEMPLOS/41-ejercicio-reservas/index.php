<?php
/*
 * 41-ejercicio-reservas/index.php
 *  EJERCICIO RESUELTO de los apuntes: la API REST de reservas del Bar Baio.
 *    GET    /reservas?fecha=AAAA-MM-DD&pagina=N   reservas de un día (paginadas de 10 en 10)
 *    POST   /reservas                             crear: 201 + Location | 422 | 409 si el turno está lleno
 *    GET    /reservas/{id}                        una reserva | 404
 *    DELETE /reservas/{id}                        anular: 204 | 404
 *  Cada turno (comida y cena) admite como mucho 40 personas.
 *
 *  Arrancar (desde esta carpeta):  php -S 127.0.0.1:8041 index.php
 *  Probar:  curl -i -X POST 127.0.0.1:8041/reservas -H "Content-Type: application/json"
 *                -d "{\"nombre\":\"Uxía\",\"fecha\":\"2026-12-24\",\"hora\":\"21:30\",\"personas\":4}"
 */
declare(strict_types=1);

if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\ErrorHttp;
use Api\Peticion;
use Api\Respuesta;
use Api\Router;

const AFORO_TURNO = 40;

// 1) La base de datos (SQLite: se crea sola la primera vez)
$pdo = new PDO('sqlite:' . (getenv('RESERVAS_BD') ?: rutaDatos('reservas.sqlite')), null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('CREATE TABLE IF NOT EXISTS reservas (
    id INTEGER PRIMARY KEY AUTOINCREMENT, nombre TEXT NOT NULL, fecha TEXT NOT NULL,
    hora TEXT NOT NULL, personas INTEGER NOT NULL, turno TEXT NOT NULL)');

// 2) Funciones de apoyo
function turnoDe(string $hora): ?string
{
    return match (true) {
        $hora >= '13:00' && $hora <= '15:30' => 'comida',
        $hora >= '20:00' && $hora <= '23:00' => 'cena',
        default => null,
    };
}

function validar(array $d): array
{
    $errores = [];
    if (!is_string($d['nombre'] ?? null) || mb_strlen(trim($d['nombre'])) < 2 || mb_strlen(trim($d['nombre'])) > 40) {
        $errores['nombre'] = 'De 2 a 40 caracteres';
    }
    $fecha = is_string($d['fecha'] ?? null) ? DateTimeImmutable::createFromFormat('!Y-m-d', $d['fecha']) : false;
    if ($fecha === false || $fecha->format('Y-m-d') !== $d['fecha'] || $d['fecha'] < date('Y-m-d')) {
        $errores['fecha'] = 'Una fecha AAAA-MM-DD desde hoy';
    }
    if (!is_string($d['hora'] ?? null) || !preg_match('/^\d\d:\d\d$/', $d['hora']) || turnoDe($d['hora']) === null) {
        $errores['hora'] = 'De 13:00 a 15:30 o de 20:00 a 23:00';
    }
    if (!is_int($d['personas'] ?? null) || $d['personas'] < 1 || $d['personas'] > 12) {
        $errores['personas'] = 'Un entero de 1 a 12';
    }
    return $errores;
}

function buscar(PDO $pdo, int $id): array
{
    $consulta = $pdo->prepare('SELECT id, nombre, fecha, hora, personas FROM reservas WHERE id = ?');
    $consulta->execute([$id]);
    $reserva = $consulta->fetch();
    if ($reserva === false) {
        throw new ErrorHttp(404, 'No encontrada', "No existe la reserva $id");
    }
    return ['id' => (int) $reserva['id'], 'personas' => (int) $reserva['personas']] + $reserva;   // SQLite da textos: a enteros
}

// 3) Las rutas
$router = new Router();

$router->get('/reservas', function (Peticion $p) use ($pdo): Respuesta {
    $fecha = $p->consulta('fecha') ?? date('Y-m-d');
    $pagina = filter_var($p->consulta('pagina') ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!preg_match('/^\d{4}-\d\d-\d\d$/', $fecha) || $pagina === false) {
        throw new ErrorHttp(400, 'Parámetros no válidos', 'fecha=AAAA-MM-DD y pagina >= 1');
    }
    $total = $pdo->prepare('SELECT count(*) FROM reservas WHERE fecha = ?');
    $total->execute([$fecha]);
    $total = (int) $total->fetchColumn();
    $consulta = $pdo->prepare('SELECT id, nombre, hora, personas FROM reservas WHERE fecha = ? ORDER BY hora, id LIMIT 10 OFFSET ?');
    $consulta->bindValue(1, $fecha);
    $consulta->bindValue(2, ($pagina - 1) * 10, PDO::PARAM_INT);
    $consulta->execute();
    $datos = array_map(fn($r) => ['id' => (int) $r['id'], 'personas' => (int) $r['personas']] + $r, $consulta->fetchAll());
    $cabeceras = ['X-Total-Count' => (string) $total];
    if ($pagina * 10 < $total) {
        $cabeceras['Link'] = '</reservas?' . http_build_query(['fecha' => $fecha, 'pagina' => $pagina + 1]) . '>; rel="next"';
    }
    return Respuesta::json(['fecha' => $fecha, 'datos' => $datos], 200, $cabeceras);
});

$router->get('/reservas/{id:\d+}', fn(Peticion $p) => buscar($pdo, (int) $p->parametros['id']));

$router->post('/reservas', function (Peticion $p) use ($pdo): Respuesta {
    $d = $p->json();                                               // 415 o 400 si no es JSON
    $errores = validar($d);
    if ($errores !== []) {
        throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
    }
    $turno = turnoDe($d['hora']);
    $pdo->beginTransaction();                                      // comprobar y guardar sin que otro se cuele
    $ocupadas = $pdo->prepare('SELECT coalesce(sum(personas), 0) FROM reservas WHERE fecha = ? AND turno = ?');
    $ocupadas->execute([$d['fecha'], $turno]);
    $libres = AFORO_TURNO - (int) $ocupadas->fetchColumn();
    if ($d['personas'] > $libres) {
        $pdo->rollBack();
        throw new ErrorHttp(409, 'Turno completo', "Quedan $libres plazas en la $turno del {$d['fecha']}", ['libres' => $libres]);
    }
    $insertar = $pdo->prepare('INSERT INTO reservas (nombre, fecha, hora, personas, turno) VALUES (?, ?, ?, ?, ?)');
    $insertar->execute([trim($d['nombre']), $d['fecha'], $d['hora'], $d['personas'], $turno]);
    $id = (int) $pdo->lastInsertId();
    $pdo->commit();
    return Respuesta::json(buscar($pdo, $id), 201, ['Location' => "/reservas/$id"]);
});

$router->delete('/reservas/{id:\d+}', function (Peticion $p) use ($pdo): Respuesta {
    $id = (int) $p->parametros['id'];
    buscar($pdo, $id);                                             // 404 si no existe
    $pdo->prepare('DELETE FROM reservas WHERE id = ?')->execute([$id]);
    return Respuesta::vacia(204);
});

// 4) Atender la petición y enviar la respuesta
$router->despachar(Peticion::desdeGlobales())->enviar();
