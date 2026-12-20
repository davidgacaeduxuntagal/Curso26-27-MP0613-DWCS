<?php
/*
 * 07-crud-carta/index.php
 * Mantenimiento de la carta del Bar Baio (altas, modificaciones y bajas) en una sola página, con htmx:
 *   - alta: formulario con hx-post; la fila nueva se AÑADE al final de la tabla (hx-swap="beforeend") y el
 *     contador de platos se actualiza fuera de banda (hx-swap-oob);
 *   - editar en la fila: "Editar" cambia la fila por otra con campos; "Guardar" la envía con hx-put;
 *     "Cancelar" vuelve a pedir la fila normal;
 *   - borrar: hx-delete + hx-confirm, y la fila se desvanece (outerHTML swap:500ms + CSS).
 * Las filas se pintan con las mismas funciones aquí y en las respuestas (pintarFila, pintarFilaEdicion).
 *
 * Seguridad: token CSRF en hx-headers del <body> (lo heredan TODAS las peticiones de htmx de la página) y en un
 * campo oculto del formulario de alta (para cuando no hay JavaScript).
 * Sin JavaScript solo funciona el alta (un <form> no sabe hacer PUT ni DELETE).
 *
 * Usa SQLite (pdo_sqlite): la base de datos se crea sola en datos/carta.sqlite la primera vez.
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/07-crud-carta/
 * F12 > Red: el método de cada petición (GET, POST, PUT, DELETE), la cabecera X-CSRF-Token y, en el alta con
 * errores, las cabeceras de respuesta HX-Retarget y HX-Reswap.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
$alta = is_array($_SESSION['alta'] ?? null) ? $_SESSION['alta'] : [];   // resultado de un alta sin JavaScript (PRG)
unset($_SESSION['alta']);
$valoresAlta = $alta['valores'] ?? ['nombre' => '', 'categoria' => '', 'precio' => ''];
$erroresAlta = $alta['errores'] ?? [];

try {
    $platos = platos();
    $error = '';
} catch (PDOException $ex) {
    error_log('index.php: ' . $ex->getMessage());
    $platos = [];
    $error = 'No se puede abrir la base de datos de la carta.';
}
$token = tokenCsrf();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Los 422 (errores de validación) también se intercambian -->
    <meta name="htmx-config" content='{"responseHandling":[{"code":"204","swap":false},{"code":"[23]..","swap":true},{"code":"422","swap":true},{"code":"[45]..","swap":false,"error":true}]}'>
    <title>Carta del Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body hx-headers="<?= e(json_encode(['X-CSRF-Token' => $token], JSON_THROW_ON_ERROR)) ?>">
<header class="cabecera"><strong>Bar Baio · mantenimiento de la carta</strong><?= pintarContador(count($platos)) ?></header>
<main>
    <h1>Carta del Bar Baio</h1>
    <?php if ($error !== ''): ?>
        <p class="aviso-error"><?= e($error) ?></p>
    <?php endif; ?>

    <h2>Nuevo plato</h2>
    <!-- action/method/_csrf: sin JavaScript. hx-post: con htmx. La respuesta (una fila) se añade al final de
         #filas. Si todo va bien (200), se vacía el formulario; se mira el código porque, con la configuración
         del <meta>, un 422 también cuenta como "successful". -->
    <form action="plato.php" method="post" hx-post="plato.php" hx-target="#filas" hx-swap="beforeend"
          hx-on::after-request="if (event.detail.xhr.status === 200) this.reset()">
        <input type="hidden" name="_csrf" value="<?= e($token) ?>">
        <?php if (isset($alta['ok'])): ?>
            <p class="ok"><?= e($alta['ok']) ?></p>
        <?php endif; ?>
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($valoresAlta['nombre']) ?>" maxlength="60" required>
        </div>
        <div class="campo">
            <label for="categoria">Categoría</label>
            <select id="categoria" name="categoria">
                <?php foreach (CATEGORIAS as $categoria): ?>
                    <option<?= $categoria === $valoresAlta['categoria'] ? ' selected' : '' ?>><?= e($categoria) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="precio">Precio (€)</label>
            <input type="text" id="precio" name="precio" value="<?= e($valoresAlta['precio']) ?>" size="7"
                   placeholder="3,50" required>
        </div>
        <button>Añadir</button>
        <!-- Aquí pone el servidor los errores del alta (HX-Retarget: #errores-alta) -->
        <div id="errores-alta">
            <?php if ($erroresAlta !== []): ?>
                <ul class="aviso-error">
                    <?php foreach ($erroresAlta as $mensaje): ?>
                        <li><?= e($mensaje) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </form>

    <h2>La carta</h2>
    <table>
        <thead>
        <tr><th>Plato</th><th>Categoría</th><th class="numero">Precio</th><th>Acciones</th></tr>
        </thead>
        <!-- hx-target y hx-swap en el <tbody>: los heredan todos los botones de las filas (también los de las filas
             que lleguen después), y "closest tr" se busca desde el botón pulsado -->
        <tbody id="filas" hx-target="closest tr" hx-swap="outerHTML">
        <?php foreach ($platos as $plato): ?>
            <?= pintarFila($plato) ?>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
