<?php
/*
 * detalle.php?id=N — Todos los datos de un libro y sus préstamos
 *  Si el id no es válido o el libro no existe, vuelve al listado.
 */
// incluir bd.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/plantilla.php';

// comprobar el id (GET): entero >= 1 y de un libro que existe; si no, redirigir al listado
$id = idValido($_GET['id'] ?? null);
$libro = $id === null ? null : libro($id);
if ($libro === null) {
    redirigir('index.php');
}

// mensaje después de redirigir (msg de la URL, solo de la lista fija)
$mensaje = mensaje(entrada($_GET, 'msg'));

// TODO: acciones (POST): prestar (validar el lector) o devolver, cada una en su transacción; si va bien, redirigir (PRG)

// TODO: préstamos sin devolver de este libro
?>
<!-- cabecera con el título del libro -->
<?php cabecera($libro['titulo']) ?>

<!-- mensaje de la operación anterior -->
<?php alerta($mensaje) ?>

<!-- datos del libro: ISBN con guiones, autor, género, año ("desconocido" si es NULL), ejemplares y disponibles -->
<dl class="row">
    <dt class="col-sm-3">ISBN</dt>
    <dd class="col-sm-9"><?= e(isbnConGuiones($libro['isbn'])) ?></dd>
    <dt class="col-sm-3">Autor</dt>
    <dd class="col-sm-9"><?= e($libro['autor']) ?></dd>
    <dt class="col-sm-3">Género</dt>
    <dd class="col-sm-9"><?= e($libro['nombre_genero']) ?></dd>
    <dt class="col-sm-3">Año</dt>
    <dd class="col-sm-9"><?= $libro['anio'] ?? 'desconocido' ?></dd>
    <dt class="col-sm-3">Ejemplares</dt>
    <dd class="col-sm-9"><?= $libro['disponibles'] ?> de <?= $libro['ejemplares'] ?> disponibles</dd>
</dl>

<!-- TODO: préstamos sin devolver: lector, fecha, días (en rojo si son más de DIAS_PRESTAMO) y botón Devolver -->

<p class="mt-4">
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
    <!-- botón Editar -->
    <a href="editar.php?id=<?= $id ?>" class="btn btn-warning">Editar</a>
</p>

<!-- pie -->
<?php pie() ?>
