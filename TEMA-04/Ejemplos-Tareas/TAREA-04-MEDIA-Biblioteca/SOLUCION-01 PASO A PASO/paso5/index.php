<?php
/*
 * >>> PASO 5 de 6: búsqueda combinada en el listado y borrado por POST <<<
 *
 * TAREA-04 MEDIA: La biblioteca del instituto
 *  - index.php: listado y búsqueda de libros. Las demás páginas: detalle.php, crear.php, editar.php y borrar.php
 *  - todo el SQL está en bd.php (PDO y consultas preparadas); las ayudas, en funciones.php; el HTML común, en
 *    plantilla.php; los datos de conexión, en config.php. La base de datos se crea con ../biblioteca.sql
 */
// incluir bd.php (conexión y consultas) y plantilla.php (HTML común, que incluye funciones.php)
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/plantilla.php';

// entrada de datos: texto y género de la búsqueda (GET); un género que no existe = todos
$generos = generos();
$texto = entrada($_GET, 'texto');
$genero = entrada($_GET, 'genero');
if (!isset($generos[$genero])) {
    $genero = '';
}

// consultar los libros (buscarLibros de bd.php)
$libros = buscarLibros($texto, $genero);
?>
<!-- cabecera de la página (plantilla.php) -->
<?php cabecera('Libros') ?>

<!-- botón "Nuevo libro" (crear.php) -->
<p><a href="crear.php" class="btn btn-success">➕ Nuevo libro</a></p>

<!-- formulario de búsqueda (GET): texto y select de géneros con "Todos"; recuerda lo buscado -->
<form method="get" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="search" name="texto" class="form-control" placeholder="Título o autor" value="<?= e($texto) ?>">
    </div>
    <div class="col-md-4">
        <select name="genero" class="form-select">
            <option value="">Todos los géneros</option>
            <?php foreach ($generos as $cod => $nombre): ?>
                <option value="<?= e($cod) ?>" <?= $cod === $genero ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100">🔍 Buscar</button></div>
</form>

<!-- número de libros encontrados (o "No hay libros que cumplan la búsqueda") -->
<?php if (!$libros): ?>
    <?php alerta('No hay libros que cumplan la búsqueda', 'warning') ?>
<?php else: ?>
    <p class="text-muted"><?= count($libros) ?> libro<?= count($libros) === 1 ? '' : 's' ?> encontrado<?= count($libros) === 1 ? '' : 's' ?></p>
<?php endif; ?>

<!-- tabla de libros: título, autor, género, disponibles / ejemplares y botones de cada fila -->
<table class="table table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Género</th>
            <th class="text-center">Disponibles</th>
            <th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?= e($libro['titulo']) ?></td>
                <td><?= e($libro['autor']) ?></td>
                <td><?= e($libro['genero']) ?></td>
                <td class="text-center"><?= $libro['disponibles'] ?> / <?= $libro['ejemplares'] ?></td>
                <td class="text-end text-nowrap">
                    <a href="detalle.php?id=<?= $libro['id'] ?>" class="btn btn-sm btn-info">Detalle</a>
                    <!-- botón Editar (editar.php?id=N) -->
                    <a href="editar.php?id=<?= $libro['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <!-- botón Borrar: formulario POST a borrar.php con el id oculto y confirmación -->
                    <form action="borrar.php" method="post" class="d-inline"
                        onsubmit="return confirm('¿Borrar este libro?')">
                        <input type="hidden" name="id" value="<?= $libro['id'] ?>">
                        <button class="btn btn-sm btn-danger">Borrar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- pie de la página (plantilla.php) -->
<?php pie() ?>
