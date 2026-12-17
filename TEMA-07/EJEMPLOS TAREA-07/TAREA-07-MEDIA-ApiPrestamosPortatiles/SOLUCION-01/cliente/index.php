<?php
/*
 * cliente/index.php — Cliente web de la API de préstamos, en PHP con cURL.
 *  Es OTRA aplicación: solo habla con la API por HTTP, como lo haría una app de móvil. El token de la API se
 *  guarda en la sesión de PHP del cliente y nunca llega al navegador.
 *  Para probarlo hacen falta DOS servidores (php -S atiende una petición cada vez y el cliente llama a la API
 *  mientras atiende al navegador), cada uno en su terminal, desde la carpeta del proyecto:
 *      php -S 127.0.0.1:8000 -t public public/index.php      la API
 *      php -S 127.0.0.1:8001 -t cliente                       el cliente: http://127.0.0.1:8001
 *  Otra dirección para la API: variable de entorno API_URL (p. ej. http://localhost/prestamos/public/api/v1).
 */
declare(strict_types=1);

// cargar ApiPrestamos, la URL de la API (variable de entorno API_URL) y la función e() para escapar
require __DIR__ . '/ApiPrestamos.php';

define('API_URL', getenv('API_URL') ?: 'http://127.0.0.1:8000/api/v1');

function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// portátiles por página en el cliente
const POR_PAGINA = 5;

// las franjas (sesiones de clase) y errorCampo(): el error de la API para un campo del formulario
const FRANJAS = [1 => '08:45-09:35', 2 => '09:35-10:25', 3 => '10:25-11:15', 4 => '11:45-12:35', 5 => '12:35-13:25',
                 6 => '13:25-14:15'];

function errorCampo(array $formulario, string $campo): string
{
    $error = $formulario['errores'][$campo] ?? null;
    return is_string($error) ? '<span class="error-campo">' . e($error) . '</span>' : '';
}

// sesión del cliente (con el token de la API), token CSRF, flash() y campo() para leer $_POST sin avisos
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function flash(string $tipo, string $texto): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
}

function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? $valor : '';          // ?usuario[]=... llega como array: se trata como vacío
}

// el objeto ApiPrestamos lleva el token de la sesión (si se ha entrado)
$api = new ApiPrestamos(API_URL, $_SESSION['token'] ?? null);
$conectado = isset($_SESSION['token']);

// acciones (POST con el token CSRF): entrar y salir; al terminar, redirigir (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = campo('accion');
    if (!hash_equals($_SESSION['csrf'], campo('csrf'))) {
        flash('error', 'La petición no es válida: recarga la página y vuelve a intentarlo.');
    } else {
        try {
            if ($accion === 'entrar') {
                $r = $api->enviar('POST', '/tokens', ['usuario' => trim(campo('usuario')), 'clave' => campo('clave')]);
                if ($r['estado'] === 201) {
                    session_regenerate_id(true);
                    $_SESSION['token'] = $r['datos']['token'];
                    $_SESSION['usuario'] = $r['datos']['usuario'];
                    flash('ok', 'Hola, ' . $r['datos']['usuario']['nombre'] . '.');
                } else {
                    flash('error', ApiPrestamos::mensaje($r));
                }
            }
            if ($accion === 'salir' && $conectado) {
                $api->enviar('DELETE', '/tokens/actual');
                unset($_SESSION['token'], $_SESSION['usuario'], $_SESSION['formulario']);
                flash('ok', 'Has cerrado la sesión.');
            }
            // crear un préstamo: 201 → aviso con la URL nueva (Location); 422 → errores por campo y lo escrito, en la sesión; 409 → ocupado
            if ($accion === 'crear' && $conectado) {
                // se envían tal cual: la que valida es la API
                $datos = ['portatil_id' => campo('portatil_id'), 'fecha' => campo('fecha'), 'franja' => campo('franja'),
                          'grupo' => campo('grupo'), 'observaciones' => campo('observaciones')];
                $r = $api->enviar('POST', '/prestamos', $datos);
                if ($r['estado'] === 201) {
                    $p = $r['datos'];
                    flash('ok', "Préstamo creado: {$p['portatil']} el {$p['fecha']} de {$p['horario']} ("
                        . ($r['cabeceras']['location'] ?? '') . ').');
                } else {
                    $_SESSION['formulario'] = ['valores' => $datos, 'errores' => $r['datos']['errors'] ?? []];
                    flash('error', $r['estado'] === 422 ? 'Revisa los datos marcados en el formulario.' : ApiPrestamos::mensaje($r));
                }
            }
            // anular: DELETE con If-Match = el ETag leído al confirmar (si alguien lo ha cambiado, 412)
            if ($accion === 'anular' && $conectado) {
                $id = (int) campo('id');
                $etag = preg_replace('/[^\x21-\x7E]/', '', campo('etag'));    // sin saltos de línea en la cabecera
                $r = $api->enviar('DELETE', "/prestamos/$id", null, ['If-Match: ' . $etag]);
                if ($r['estado'] === 204) {
                    flash('ok', "Préstamo $id anulado.");
                } else {
                    flash('error', ApiPrestamos::mensaje($r));
                }
            }
        } catch (RuntimeException $e) {
            flash('error', 'No se puede conectar con la API (' . API_URL . '). ¿Está arrancada?');
        }
    }
    header('Location: index.php');
    exit;
}

// pedir a la API lo que se muestra (los errores, en $avisos)
$avisos = [];
$portatiles = [];
$carro = isset($_GET['carro']) && is_string($_GET['carro']) && preg_match('/^[A-C]$/', $_GET['carro']) ? $_GET['carro'] : '';
$pagina = filter_var($_GET['pagina'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$total = 0;
$paginas = 1;
$prestamos = [];
$disponibles = [];
$confirmar = null;
if ($conectado) {
    try {
        // el carro y la página del cliente → parámetros carro, page y per_page de la API
        $consulta = ['page' => $pagina, 'per_page' => POR_PAGINA] + ($carro === '' ? [] : ['carro' => $carro]);
        $r = $api->enviar('GET', '/portatiles?' . http_build_query($consulta));
        // si el token ha caducado o ya no vale (401), se cierra la sesión del cliente
        if ($r['estado'] === 401) {
            unset($_SESSION['token'], $_SESSION['usuario']);
            flash('error', 'Tu sesión en la API ha caducado: vuelve a entrar.');
            header('Location: index.php');
            exit;
        }
        if ($r['estado'] === 200) {
            $portatiles = $r['datos']['datos'];
            // el total (cabecera X-Total-Count) da el número de páginas
            $total = (int) ($r['cabeceras']['x-total-count'] ?? 0);
            $paginas = max(1, (int) ceil($total / POR_PAGINA));
        } else {
            $avisos[] = ApiPrestamos::mensaje($r);
        }
        // mis préstamos (a la coordinación TIC, la API le da todos) y los portátiles disponibles para el formulario
        $r = $api->enviar('GET', '/prestamos?per_page=50');
        if ($r['estado'] === 200) {
            $prestamos = $r['datos']['datos'];
        } else {
            $avisos[] = ApiPrestamos::mensaje($r);
        }
        $r = $api->enviar('GET', '/portatiles?estado=disponible&per_page=50');
        if ($r['estado'] === 200) {
            $disponibles = $r['datos']['datos'];
        }
        // ?anular=id: pedir ese préstamo (GET) para confirmar; su ETag va oculto en el formulario
        $idAnular = filter_var($_GET['anular'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($idAnular !== false) {
            $r = $api->enviar('GET', "/prestamos/$idAnular");
            if ($r['estado'] === 200) {
                $confirmar = ['prestamo' => $r['datos'], 'etag' => $r['cabeceras']['etag'] ?? ''];
            } else {
                $avisos[] = ApiPrestamos::mensaje($r);
            }
        }
    } catch (RuntimeException $e) {
        $avisos[] = 'No se puede conectar con la API (' . API_URL . '). ¿Está arrancada?';
    }
}

// el mensaje flash (se muestra una sola vez)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
// el formulario que volvió con errores (lo escrito y el error de cada campo)
$formulario = $_SESSION['formulario'] ?? ['valores' => [], 'errores' => []];
unset($_SESSION['formulario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Préstamos de portátiles — IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Préstamos de portátiles <small>IES de Rodeira</small></h1>
    <!-- con sesión: nombre, rol y botón Salir (POST con el token CSRF) -->
    <?php if ($conectado): ?>
        <form method="post" class="sesion">
            <span><?= e($_SESSION['usuario']['nombre']) ?> (<?= e($_SESSION['usuario']['rol']) ?>)</span>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <button name="accion" value="salir">Salir</button>
        </form>
    <?php endif; ?>
</header>
<main>
    <!-- el mensaje flash -->
    <?php if ($flash !== null): ?>
        <p class="aviso <?= e($flash['tipo']) ?>"><?= e($flash['texto']) ?></p>
    <?php endif; ?>
    <!-- los errores de la API -->
    <?php foreach ($avisos as $aviso): ?>
        <p class="aviso error"><?= e($aviso) ?></p>
    <?php endforeach; ?>

    <!-- sin sesión: formulario para entrar (POST con el token CSRF) -->
    <?php if (!$conectado): ?>
    <section>
        <h2>Entrar</h2>
        <form method="post" class="formulario">
            <label>Usuario <input name="usuario" required autocomplete="username"></label>
            <label>Contraseña <input type="password" name="clave" required autocomplete="current-password"></label>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <button name="accion" value="entrar">Entrar</button>
        </form>
    </section>
    <?php else: ?>

    <!-- confirmar la anulación: el formulario lleva el ETag del préstamo que se está viendo -->
    <?php if ($confirmar !== null): ?>
    <section class="confirmar">
        <h2>¿Anular este préstamo?</h2>
        <p><?= e($confirmar['prestamo']['portatil']) ?>, <?= e($confirmar['prestamo']['fecha']) ?>
            de <?= e($confirmar['prestamo']['horario']) ?> (<?= e($confirmar['prestamo']['grupo']) ?>)</p>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($confirmar['prestamo']['id']) ?>">
            <input type="hidden" name="etag" value="<?= e($confirmar['etag']) ?>">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <button name="accion" value="anular">Sí, anular</button>
            <a href="index.php">No</a>
        </form>
    </section>
    <?php endif; ?>

    <section>
        <h2>Portátiles</h2>
        <!-- filtro por carro (GET) -->
        <form method="get" class="filtro">
            <label>Carro
                <select name="carro">
                    <option value="">Todos</option>
                    <?php foreach (['A', 'B', 'C'] as $letra): ?>
                        <option <?= $letra === $carro ? 'selected' : '' ?>><?= $letra ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button>Filtrar</button>
        </form>
        <table>
            <thead><tr><th>Código</th><th>Carro</th><th>Modelo</th><th>Estado</th></tr></thead>
            <tbody>
            <!-- una fila por portátil -->
            <?php foreach ($portatiles as $p): ?>
                <tr>
                    <td><?= e($p['codigo']) ?></td>
                    <td><?= e($p['carro']) ?></td>
                    <td><?= e($p['modelo']) ?></td>
                    <td class="estado-<?= e($p['estado']) ?>"><?= e($p['estado']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <!-- enlaces de página (el número de páginas sale de X-Total-Count) -->
        <p class="paginas">
            <?php if ($pagina > 1): ?>
                <a href="?<?= e(http_build_query(['carro' => $carro, 'pagina' => $pagina - 1])) ?>">« Anterior</a>
            <?php endif; ?>
            Página <?= $pagina ?> de <?= $paginas ?> (<?= $total ?> portátiles)
            <?php if ($pagina < $paginas): ?>
                <a href="?<?= e(http_build_query(['carro' => $carro, 'pagina' => $pagina + 1])) ?>">Siguiente »</a>
            <?php endif; ?>
        </p>
    </section>

    <!-- tabla de préstamos (a la coordinación TIC, la API le da todos) -->
    <section>
        <h2>Préstamos</h2>
        <?php if ($prestamos === []): ?>
            <p>No hay préstamos.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Fecha</th><th>Horario</th><th>Portátil</th><th>Grupo</th><th>Profesor</th><th>Observaciones</th>
                    <th></th>
                </tr></thead>
                <tbody>
                <?php foreach ($prestamos as $p): ?>
                    <tr>
                        <td><?= e($p['fecha']) ?></td>
                        <td><?= e($p['horario']) ?></td>
                        <td><?= e($p['portatil']) ?></td>
                        <td><?= e($p['grupo']) ?></td>
                        <td><?= e($p['profesor']) ?></td>
                        <td><?= e($p['observaciones']) ?></td>
                        <!-- enlace para anular (primero se confirma) -->
                        <td><a href="?anular=<?= e($p['id']) ?>">Anular…</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- formulario para pedir un portátil; los errores de la API (422) salen junto a cada campo -->
    <section>
        <h2>Pedir un portátil</h2>
        <form method="post" class="formulario">
            <label>Portátil
                <select name="portatil_id">
                    <option value="">— elige —</option>
                    <?php foreach ($disponibles as $p): ?>
                        <option value="<?= e($p['id']) ?>" <?= (string) $p['id'] === ($formulario['valores']['portatil_id'] ?? '') ? 'selected' : '' ?>>
                            <?= e($p['codigo']) ?> (<?= e($p['modelo']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= errorCampo($formulario, 'portatil_id') ?>
            </label>
            <label>Fecha
                <input type="date" name="fecha" value="<?= e($formulario['valores']['fecha'] ?? '') ?>">
                <?= errorCampo($formulario, 'fecha') ?>
            </label>
            <label>Sesión
                <select name="franja">
                    <?php foreach (FRANJAS as $numero => $horario): ?>
                        <option value="<?= $numero ?>" <?= (string) $numero === ($formulario['valores']['franja'] ?? '') ? 'selected' : '' ?>>
                            <?= $numero ?>.ª (<?= $horario ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= errorCampo($formulario, 'franja') ?>
            </label>
            <label>Grupo
                <input name="grupo" value="<?= e($formulario['valores']['grupo'] ?? '') ?>" placeholder="1º DAW">
                <?= errorCampo($formulario, 'grupo') ?>
            </label>
            <label>Observaciones
                <textarea name="observaciones" rows="2"><?= e($formulario['valores']['observaciones'] ?? '') ?></textarea>
                <?= errorCampo($formulario, 'observaciones') ?>
            </label>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <button name="accion" value="crear">Pedir</button>
        </form>
    </section>

    <?php endif; ?>
</main>
</body>
</html>
