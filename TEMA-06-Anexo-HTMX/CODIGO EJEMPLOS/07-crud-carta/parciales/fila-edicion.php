<?php
/*
 * 07-crud-carta/parciales/fila-edicion.php
 * La fila en modo edición: los campos en la propia tabla ("editar en la fila"). Tiene el mismo id que la fila
 * normal (plato-N) y la sustituye (outerHTML).
 *  - Un <form> no puede ir dentro de un <tr>: por eso "Guardar" lleva hx-include="closest tr", que envía todos
 *    los campos de la fila.
 *  - Guardar: hx-put a plato.php?id=N. Respuesta 200: la fila normal ya guardada; 422: esta misma fila con los
 *    errores (gracias a responseHandling en el <meta> de index.php).
 *  - Cancelar: hx-get de la fila normal (sin guardar nada).
 *
 * @var int   $id
 * @var array $valores  nombre, categoria, precio (texto, tal como se ve en el campo)
 * @var array $errores  por campo
 */
?>
<tr id="plato-<?= $id ?>" class="editando">
    <td>
        <input name="nombre" value="<?= e($valores['nombre']) ?>" maxlength="60" required aria-label="Nombre">
        <?php if (isset($errores['nombre'])): ?><div class="error"><?= e($errores['nombre']) ?></div><?php endif; ?>
    </td>
    <td>
        <select name="categoria" aria-label="Categoría">
            <?php foreach (CATEGORIAS as $categoria): ?>
                <option<?= $categoria === $valores['categoria'] ? ' selected' : '' ?>><?= e($categoria) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errores['categoria'])): ?><div class="error"><?= e($errores['categoria']) ?></div><?php endif; ?>
    </td>
    <td>
        <input name="precio" value="<?= e($valores['precio']) ?>" size="7" required aria-label="Precio">
        <?php if (isset($errores['precio'])): ?><div class="error"><?= e($errores['precio']) ?></div><?php endif; ?>
    </td>
    <td>
        <button hx-put="plato.php?id=<?= $id ?>" hx-include="closest tr">Guardar</button>
        <button class="secundario" hx-get="plato.php?id=<?= $id ?>">Cancelar</button>
    </td>
</tr>
