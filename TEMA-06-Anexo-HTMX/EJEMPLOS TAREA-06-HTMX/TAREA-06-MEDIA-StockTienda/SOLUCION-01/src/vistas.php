<?php
/*
 * src/vistas.php: funciones de vista. Cada trozo de HTML que se repite (el formulario de login, la tabla, una fila,
 * la fila de edición, el resumen) se escribe UNA sola vez aquí: lo usan las páginas completas y las respuestas a
 * htmx, así que una fila se pinta igual al cargar la página que al guardarla. Todo lo que viene de la base de
 * datos o del usuario se escapa con e().
 * Cada función usa ob_start() / ob_get_clean(): el HTML se escribe como en una plantilla y se devuelve como texto.
 * Dentro de las plantillas los comentarios son de PHP, no de HTML: así no viajan en cada fila de los fragmentos.
 */
// función precio(string $pvp): string -> '270.00' => '270,00 €'
declare(strict_types=1);

function precio(string $pvp): string
{
    return number_format((float) $pvp, 2, ',', '.') . ' €';
}

// función htmlFormLogin(string $usuario, string $error): string -> el formulario de entrada (pegajoso) con su error
function htmlFormLogin(string $usuario, string $error): string
{
    ob_start();
    // htmx: hx-post envía el formulario a login.php y la respuesta (este mismo formulario, con el error) sustituye al formulario entero (hx-target="this" + outerHTML); sin JavaScript, action y method
    ?>
    <form id="form-login" method="post" action="login.php" hx-post="login.php" hx-target="this" hx-swap="outerHTML">
    <?php
    if ($error !== ''): ?>
        <p class="error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>
        <label>Usuario <input name="usuario" value="<?= e($usuario) ?>" required maxlength="20" autocomplete="username"></label>
        <label>Contraseña <input type="password" name="clave" required autocomplete="current-password"></label>
        <button>Entrar</button>
    </form>
    <?php
    return ob_get_clean();
}

// función htmlZonaStock(array $tienda, ?array $familia, array $productos, Usuario $usuario): string -> la tabla (o el aviso si no hay productos)
function htmlZonaStock(array $tienda, ?array $familia, array $productos, Usuario $usuario): string
{
    ob_start();
    if ($productos === []): ?>
        <p class="vacio">No hay productos de la familia <?= e($familia['nombre'] ?? '') ?>.</p>
    <?php else: ?>
        <table class="stock">
            <caption><?= e($tienda['nombre']) ?> · <?= e($familia['nombre'] ?? 'Todas las familias') ?> · <?= count($productos) ?> productos</caption>
            <thead>
            <tr>
                <th>Código</th><th>Producto</th><th>Familia</th><th class="num">PVP</th><th class="num">Unidades</th>
                <?php
                // solo quien puede editar ve esa columna
                if ($usuario->puedeEditar()):
                // la columna de los botones
                ?>
                <th>Acciones</th>
                <?php
                endif;
                ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($productos as $producto): ?>
                <?= htmlFila($producto, (int) $tienda['id'], $usuario) ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif;
    return ob_get_clean();
}

// función htmlFila(array $p, int $tienda, Usuario $usuario): string -> <tr id="stock-19"> con las celdas del producto, todo escapado
function htmlFila(array $p, int $tienda, Usuario $usuario): string
{
    // las filas sin unidades llevan la clase agotado (en rojo)
    $clase = (int) $p['unidades'] === 0 ? ' class="agotado"' : '';
    // la URL que pide la fila de edición
    $editar = http_build_query(['producto' => $p['id'], 'tienda' => $tienda, 'modo' => 'editar']);
    ob_start();
    ?>
    <tr id="stock-<?= (int) $p['id'] ?>"<?= $clase ?>>
        <td><?= e($p['nombre_corto']) ?></td>
        <td><?= e($p['nombre']) ?></td>
        <td><?= e($p['familia']) ?></td>
        <td class="num"><?= precio($p['pvp']) ?></td>
        <td class="num unidades"><?= (int) $p['unidades'] ?></td>
        <?php
        // el botón Editar solo para quien puede cambiar las unidades (el rol consulta solo mira)
        if ($usuario->puedeEditar()):
        // botón Editar: hx-get pide la fila de edición y la cambia por esta fila entera (closest tr + outerHTML)
        ?>
        <td class="acciones">
            <button type="button" hx-get="fila.php?<?= e($editar) ?>" hx-target="closest tr" hx-swap="outerHTML">Editar</button>
        </td>
        <?php
        endif;
        ?>
    </tr>
    <?php
    return ob_get_clean();
}

// función htmlFilaEdicion(array $p, int $tienda, string $valor, ?string $error): string -> la fila con el input de las unidades, el error y los botones Guardar y Cancelar
function htmlFilaEdicion(array $p, int $tienda, string $valor, ?string $error): string
{
    $id = (int) $p['id'];
    $ver = http_build_query(['producto' => $id, 'tienda' => $tienda]);
    ob_start();
    ?>
    <tr id="stock-<?= $id ?>" class="editando">
        <td><?= e($p['nombre_corto']) ?></td>
        <td><?= e($p['nombre']) ?></td>
        <td><?= e($p['familia']) ?></td>
        <td class="num"><?= precio($p['pvp']) ?></td>
        <td class="num">
            <input type="number" name="unidades" value="<?= e($valor) ?>" min="0" max="9999" step="1" required
                   aria-label="Unidades de <?= e($p['nombre_corto']) ?>" autofocus>
            <?php if ($error !== null): ?>
                <span class="error"><?= e($error) ?></span>
            <?php endif; ?>
        </td>
        <td class="acciones">
            <input type="hidden" name="producto" value="<?= $id ?>">
            <input type="hidden" name="tienda" value="<?= $tienda ?>">
            <button type="button" hx-put="stock.php" hx-include="closest tr" hx-target="closest tr" hx-swap="outerHTML">Guardar</button>
            <button type="button" hx-get="fila.php?<?= e($ver) ?>" hx-target="closest tr" hx-swap="outerHTML">Cancelar</button>
        </td>
    </tr>
    <?php
    return ob_get_clean();
}

// función htmlResumen(array $tienda, array $resumen): string -> el contenido del resumen: unidades en total y productos agotados
function htmlResumen(array $tienda, array $resumen): string
{
    ob_start();
    ?>
    <h2>Resumen de <?= e($tienda['nombre']) ?></h2>
    <p>
        <strong id="total-unidades"><?= $resumen['unidades'] ?></strong> unidades en total ·
        <strong id="agotados"><?= $resumen['agotados'] ?></strong> de <?= $resumen['productos'] ?> productos agotados
    </p>
    <?php
    return ob_get_clean();
}
