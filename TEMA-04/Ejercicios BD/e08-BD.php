<?php
/*
 * e08-BD.php
 *  BASES DE DATOS (8): APLICACIÓN — EL LISTADO DE LA TIENDA, PAGINADO Y CON BORRADO SEGURO
 *  Se ven juntos: ProductoRepositorio (e06), filter_input, lista blanca de orden, http_build_query,
 *  htmlspecialchars, borrado por POST con confirmación, redirección después del POST (PRG, 303)
 *  (apartado 8 de los apuntes)
 *
 *  Es una PÁGINA: no se ejecuta en la terminal sino en el navegador. Desde esta carpeta:
 *      php -S localhost:8000
 *  y abre http://localhost:8000/e08-BD.php  (o ponla en htdocs y ábrela con Apache).
 *  Para depurarla: "Listen for Xdebug" en VS Code, un punto de ruptura y recarga la página.
 *
 *  Es el listado.php de la tarea con lo que suele faltar: búsqueda, orden, paginación, enlaces que
 *  conservan el estado y un borrado que no se puede disparar con un simple enlace.
 *
 *  ¡OJO! El botón Borrar borra de verdad (y en cascada su stock). Para recuperar los datos, ejecuta
 *  datos/proyecto-completo.sql en phpMyAdmin.
 */
require_once __DIR__ . '/utilidades.php';

spl_autoload_register(function (string $clase): void {
    $fichero = __DIR__ . '/e06-src/' . $clase . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});

const POR_PAGINA = 8;
const ORDENES = ['nombre' => 'Nombre', 'precio' => 'Precio', 'codigo' => 'Código'];
const MENSAJES = ['borrado' => 'Producto borrado.', 'no-existe' => 'Ese producto ya no existe.'];

/** htmlspecialchars corto: TODO lo que se escribe en la página pasa por aquí. */
function e(string|int|float|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** El estado del listado (búsqueda, orden, sentido, página), validado: lo que no vale se cambia por el valor por defecto. */
function leerEstado(array $datos): array
{
    $orden = $datos['orden'] ?? 'nombre';
    return [
        'q' => mb_substr(trim((string) ($datos['q'] ?? '')), 0, 50),
        'orden' => array_key_exists($orden, ORDENES) ? $orden : 'nombre',
        'sentido' => ($datos['sentido'] ?? '') === 'desc' ? 'desc' : 'asc',
        'pagina' => filter_var($datos['pagina'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 1]]),
    ];
}

/** URL de esta página con el estado actual y algunos cambios: urlListado($estado, ['pagina' => 2]). */
function urlListado(array $estado, array $cambios = []): string
{
    $parametros = array_filter(array_merge($estado, $cambios), fn($valor) => $valor !== '' && $valor !== null);
    return basename(__FILE__) . '?' . http_build_query($parametros);
}

// ----- Conexión y repositorio --------------------------------------------------------------------
try {
    $productos = new ProductoRepositorio(conectar());
} catch (PDOException $e) {
    error_log('e08-BD.php: ' . $e->getMessage());
    http_response_code(503);
    exit('<p>La tienda no está disponible en este momento. Inténtalo dentro de unos minutos.</p>');
}

// ----- Acciones que cambian datos: SOLO por POST ------------------------------------------------
// Un enlace (GET) lo puede seguir cualquiera: un buscador, una vista previa, un enlace trampa en otra web.
// Por eso borrar va en un formulario POST, y antes se pide confirmación.
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$estado = leerEstado($metodo === 'POST' ? $_POST : $_GET);
$confirmar = null;                                         // producto pendiente de confirmar el borrado
if ($metodo === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $accion = $_POST['accion'] ?? '';
    if ($id && $accion === 'borrar') {
        $mensaje = $productos->borrar($id) ? 'borrado' : 'no-existe';
        // PRG (Post/Redirect/Get): tras el POST se redirige; recargar la página no repite el borrado
        header('Location: ' . urlListado($estado, ['mensaje' => $mensaje]), true, 303);
        exit;                                                  // ¡sin exit, el script seguiría!
    }
    if ($id && $accion === 'confirmar') {
        $confirmar = $productos->buscar($id);
    }
}

// ----- Datos del listado ------------------------------------------------------------------------
$total = $productos->contar($estado['q']);
$paginas = max(1, (int) ceil($total / POR_PAGINA));
$estado['pagina'] = min($estado['pagina'], $paginas);     // ?pagina=999 -> la última
$lista = $productos->pagina($estado['pagina'], POR_PAGINA, $estado['q'], $estado['orden'], $estado['sentido'] === 'desc');
$mensaje = MENSAJES[$_GET['mensaje'] ?? ''] ?? null;      // solo textos nuestros, nunca el que llega
$detalle = null;
if ($metodo === 'GET' && isset($_GET['ver'])) {
    $idVer = filter_input(INPUT_GET, 'ver', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $detalle = $idVer ? $productos->buscar($idVer) : null;
    $mensaje = $detalle === null ? MENSAJES['no-existe'] : $mensaje;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos de la tienda</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 1em auto; padding: 0 1em; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 4px 8px; text-align: left; }
        th a { color: inherit; } td.precio { text-align: right; }
        .mensaje { background: #e8f5e9; border: 1px solid #7cb342; padding: 6px 10px; }
        .aviso { background: #fff3e0; border: 1px solid #e08a2e; padding: 6px 10px; }
        .paginas a, .paginas strong { margin-right: 6px; }
        form.enlinea { display: inline; }
    </style>
</head>
<body>
<h1>Productos de la tienda</h1>

<?php if ($mensaje !== null): ?>
    <p class="mensaje"><?= e($mensaje) ?></p>
<?php endif; ?>

<?php if ($confirmar !== null): ?>
    <div class="aviso">
        <p>¿Seguro que quieres borrar <strong><?= e($confirmar->nombre) ?></strong> (<?= e($confirmar->nombreCorto) ?>)?
            Se borrará también su stock en todas las tiendas.</p>
        <form method="post" action="<?= e(urlListado($estado)) ?>" class="enlinea">
            <input type="hidden" name="id" value="<?= e($confirmar->id) ?>">
            <input type="hidden" name="accion" value="borrar">
            <?php foreach ($estado as $nombre => $valor): ?>
                <input type="hidden" name="<?= e($nombre) ?>" value="<?= e($valor) ?>">
            <?php endforeach; ?>
            <button type="submit">Sí, borrar</button>
        </form>
        <a href="<?= e(urlListado($estado)) ?>">Cancelar</a>
    </div>
<?php endif; ?>

<?php if ($detalle !== null): ?>
    <div class="mensaje">
        <h2><?= e($detalle->nombre) ?></h2>
        <p>Código <?= e($detalle->id) ?> · <?= e($detalle->nombreCorto) ?> · familia <?= e($detalle->familia) ?> ·
            <?= e($detalle->precioFormateado()) ?></p>
        <p><?= nl2br(e($detalle->descripcion ?? 'Sin descripción')) ?></p>
        <a href="<?= e(urlListado($estado)) ?>">Cerrar</a>
    </div>
<?php endif; ?>

<form method="get" action="<?= e(basename(__FILE__)) ?>">
    <label>Buscar: <input type="search" name="q" value="<?= e($estado['q']) ?>" maxlength="50"></label>
    <input type="hidden" name="orden" value="<?= e($estado['orden']) ?>">
    <input type="hidden" name="sentido" value="<?= e($estado['sentido']) ?>">
    <button type="submit">Buscar</button>
    <?php if ($estado['q'] !== ''): ?><a href="<?= e(urlListado($estado, ['q' => '', 'pagina' => 1])) ?>">Quitar la búsqueda</a><?php endif; ?>
</form>

<p><?= e($total) ?> productos<?= $estado['q'] !== '' ? ' con «' . e($estado['q']) . '»' : '' ?>.</p>

<table>
    <tr>
        <?php foreach (ORDENES as $clave => $titulo): ?>
            <?php $sentido = $estado['orden'] === $clave && $estado['sentido'] === 'asc' ? 'desc' : 'asc'; ?>
            <th><a href="<?= e(urlListado($estado, ['orden' => $clave, 'sentido' => $sentido, 'pagina' => 1])) ?>"><?= e($titulo) ?></a>
                <?= $estado['orden'] === $clave ? ($estado['sentido'] === 'asc' ? '▲' : '▼') : '' ?></th>
        <?php endforeach; ?>
        <th>Acciones</th>
    </tr>
    <?php foreach ($lista as $producto): ?>
        <tr>
            <td><?= e($producto->nombre) ?> <small>(<?= e($producto->nombreCorto) ?>)</small></td>
            <td class="precio"><?= e($producto->precioFormateado()) ?></td>
            <td><?= e($producto->id) ?></td>
            <td>
                <a href="<?= e(urlListado($estado, ['ver' => $producto->id])) ?>">Detalle</a>
                <form method="post" action="<?= e(urlListado($estado)) ?>" class="enlinea">
                    <input type="hidden" name="id" value="<?= e($producto->id) ?>">
                    <input type="hidden" name="accion" value="confirmar">
                    <?php foreach ($estado as $nombre => $valor): ?>
                        <input type="hidden" name="<?= e($nombre) ?>" value="<?= e($valor) ?>">
                    <?php endforeach; ?>
                    <button type="submit">Borrar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p class="paginas">
    <?php if ($estado['pagina'] > 1): ?>
        <a href="<?= e(urlListado($estado, ['pagina' => $estado['pagina'] - 1])) ?>">« Anterior</a>
    <?php endif; ?>
    <?php for ($numero = 1; $numero <= $paginas; $numero++): ?>
        <?php if ($numero === $estado['pagina']): ?>
            <strong><?= $numero ?></strong>
        <?php else: ?>
            <a href="<?= e(urlListado($estado, ['pagina' => $numero])) ?>"><?= $numero ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($estado['pagina'] < $paginas): ?>
        <a href="<?= e(urlListado($estado, ['pagina' => $estado['pagina'] + 1])) ?>">Siguiente »</a>
    <?php endif; ?>
</p>
</body>
</html>
