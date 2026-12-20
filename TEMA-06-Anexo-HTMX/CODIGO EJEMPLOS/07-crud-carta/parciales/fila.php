<?php
/*
 * 07-crud-carta/parciales/fila.php
 * Una fila de la carta. La pinta pintarFila() al cargar la página, al dar de alta, al guardar y al cancelar.
 * Los botones heredan hx-target="closest tr" y hx-swap="outerHTML" del <tbody id="filas"> (index.php):
 *  - Editar: hx-get de la fila de edición, que SUSTITUYE a esta fila.
 *  - Borrar: hx-delete (el id va en la URL) con hx-confirm (pregunta con confirm() antes de enviar).
 *    hx-swap="outerHTML swap:500ms": la respuesta (vacía) sustituye a la fila medio segundo después; mientras,
 *    la fila lleva la clase htmx-swapping y el CSS la desvanece (tr.htmx-swapping en estilos.css).
 *
 * @var array $plato  id, nombre, categoria, precio (céntimos)
 * @var bool  $nueva  true en la respuesta del alta: la clase "aparece" la resalta un momento
 */
$id = (int) $plato['id'];
?>
<tr id="plato-<?= $id ?>"<?= $nueva ? ' class="aparece"' : '' ?>>
    <td><?= e($plato['nombre']) ?></td>
    <td><?= e($plato['categoria']) ?></td>
    <td class="numero"><?= euros((int) $plato['precio']) ?></td>
    <td>
        <button class="secundario" hx-get="plato.php?id=<?= $id ?>&amp;modo=editar">Editar</button>
        <button class="peligro" hx-delete="plato.php?id=<?= $id ?>" hx-swap="outerHTML swap:500ms"
                hx-confirm="<?= e('¿Borrar «' . $plato['nombre'] . '» de la carta?') ?>">Borrar</button>
    </td>
</tr>
