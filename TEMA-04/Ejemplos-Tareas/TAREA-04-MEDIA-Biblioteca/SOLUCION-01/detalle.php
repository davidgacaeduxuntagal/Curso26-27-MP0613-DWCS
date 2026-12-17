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

// acciones (POST): prestar (validar el lector) o devolver, cada una en su transacción; si va bien, redirigir (PRG)
$error = null;
$lector = '';
try {
    if (isset($_POST['prestar'])) {
        [$lector, $error] = validarLector(entrada($_POST, 'lector'));
        if ($error === null) {
            $error = prestar($id, $lector);
            if ($error === null) {
                redirigir("detalle.php?id=$id&msg=prestado");
            }
        }
    } elseif (isset($_POST['devolver'])) {
        $idPrestamo = idValido($_POST['devolver']);
        $error = $idPrestamo === null ? 'Ese préstamo no existe o ya está devuelto' : devolver($idPrestamo, $id);
        if ($error === null) {
            redirigir("detalle.php?id=$id&msg=devuelto");
        }
    }
} catch (PDOException $e) {
    $error = 'Error de la base de datos: ' . $e->getMessage();
}

// préstamos sin devolver de este libro
$prestamos = prestamosActivos($id);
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

<!-- préstamos sin devolver: lector, fecha, días (en rojo si son más de DIAS_PRESTAMO) y botón Devolver -->
<h2 class="h5 mt-4">Préstamos sin devolver</h2>
<?php alerta($error, 'danger') ?>
<?php if (!$prestamos): ?>
    <p class="text-muted">Ninguno: todos los ejemplares están en la estantería.</p>
<?php else: ?>
    <form method="post">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Lector</th>
                    <th>Fecha</th>
                    <th>Días</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prestamos as $prestamo): ?>
                    <tr class="<?= $prestamo['dias'] > DIAS_PRESTAMO ? 'retrasado' : '' ?>">
                        <td><?= e($prestamo['lector']) ?></td>
                        <td><?= fecha($prestamo['fecha_prestamo']) ?></td>
                        <td><?= $prestamo['dias'] ?></td>
                        <td class="text-end">
                            <button name="devolver" value="<?= $prestamo['id'] ?>" class="btn btn-sm btn-outline-success">Devolver</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
<?php endif; ?>

<?php if ($libro['disponibles'] > 0): ?>
    <form method="post" class="row g-2 mt-2">
        <div class="col-md-6">
            <input name="lector" class="form-control" placeholder="Nombre del lector" value="<?= e($lector) ?>">
        </div>
        <div class="col-md-3"><button name="prestar" class="btn btn-primary w-100">Prestar</button></div>
    </form>
<?php endif; ?>

<p class="mt-4">
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
    <!-- botón Editar -->
    <a href="editar.php?id=<?= $id ?>" class="btn btn-warning">Editar</a>
</p>

<!-- pie -->
<?php pie() ?>
