<?php
declare(strict_types=1);
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 MEDIA: La colección de cómics de Carlos
 *  - index.php: listado paginado (10 por página) con filtro por editorial y orden elegido de una lista blanca.
 *    formulario.php: alta (sin id) y edición (?id=N). borrar.php: borrado, solo por POST.
 *  - Comic.php es la clase de un cómic; ComicRepositorio.php tiene todo el SQL (PDO, consultas preparadas y
 *    FETCH_CLASS); funciones.php, las ayudas; conexion.php y config.php, la conexión. Base de datos: ../comics.sql
 *  - Después de crear, editar o borrar se redirige aquí con ?msg=clave (PRG): el texto sale de una lista fija.
 */
// incluir la conexión, el repositorio (que incluye Comic.php) y las funciones de ayuda
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/ComicRepositorio.php';
require_once __DIR__ . '/funciones.php';

// crear el repositorio con la conexión PDO
$repo = new ComicRepositorio(conectar());

// mensaje después de redirigir (PRG): solo de la lista fija de funciones.php, nunca el texto de la URL
$mensaje = mensaje(entrada($_GET, 'msg'));

// resumen de la colección: número de cómics, leídos y valor total
$resumen = $repo->resumen();

// entrada de datos (GET): editorial (una que exista; si no, null = todas), orden (de la lista blanca) y página
$editoriales = $repo->editoriales();
$editorial = enteroPositivo($_GET['editorial'] ?? null);
if ($editorial !== null && !isset($editoriales[$editorial])) {
    $editorial = null;                   // ?editorial=99 (no existe) -> todas
}
$orden = entrada($_GET, 'orden');
if (!isset(ORDENES[$orden])) {
    $orden = 'titulo';                   // ?orden=precio;DROP... -> por título
}
$pagina = enteroPositivo($_GET['pagina'] ?? null) ?? 1;     // ?pagina=abc o ?pagina=0 -> la primera

// paginación: contar los cómics (con el filtro), calcular las páginas y dejar la página pedida dentro del rango
$total = $repo->contar($editorial);
$paginas = numeroPaginas($total, ComicRepositorio::POR_PAGINA);
$pagina = min($pagina, $paginas);        // ?pagina=99 -> la última

// consultar los cómics de la página: un array de objetos Comic
$comics = $repo->todos($pagina, $orden, $editorial);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colección de cómics</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>La colección de cómics de Carlos</h1>

        <!-- resumen: cuántos cómics hay, cuántos están leídos y cuánto vale la colección -->
        <p class="resumen">
            <?= $resumen['comics'] ?> cómics en la colección · <?= $resumen['leidos'] ?> leídos ·
            valor total <?= number_format($resumen['valor'], 2, ',', '.') ?> €
        </p>

        <!-- mensaje del resultado de la última operación (añadido, guardado, borrado...) -->
        <?php if ($mensaje !== null): ?>
            <p class="mensaje <?= e($mensaje['tipo']) ?>"><?= e($mensaje['texto']) ?></p>
        <?php endif; ?>

        <!-- enlace para añadir un cómic (formulario.php sin id) -->
        <p><a class="boton" href="formulario.php">+ Añadir un cómic</a></p>

        <!-- formulario de filtro (GET): desplegable de editoriales con "Todas" y desplegable de orden; recuerda lo elegido -->
        <form method="get" class="filtros">
            <label>Editorial
                <select name="editorial">
                    <option value="">Todas</option>
                    <?php foreach ($editoriales as $id => $nombre): ?>
                        <option value="<?= $id ?>" <?= $id === $editorial ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Ordenar por
                <select name="orden">
                    <?php foreach (ORDENES as $clave => $texto): ?>
                        <option value="<?= $clave ?>" <?= $clave === $orden ? 'selected' : '' ?>><?= e($texto) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button>Ver</button>
        </form>

        <!-- cuántos cómics cumplen el filtro y en qué página estamos -->
        <p class="info"><?= $total ?> <?= $total === 1 ? 'cómic' : 'cómics' ?> · página <?= $pagina ?> de <?= $paginas ?></p>

        <!-- tabla de cómics (título, número, editorial, año, precio y leído, con los métodos de Comic), o un aviso si no hay ninguno -->
        <?php if (!$comics): ?>
            <p class="mensaje aviso">No hay cómics que mostrar</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th class="num">Nº</th>
                        <th>Editorial</th>
                        <th class="num">Año</th>
                        <th class="num">Precio</th>
                        <th>Leído</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comics as $comic): ?>
                        <tr<?= $comic->estaLeido() ? ' class="leido"' : '' ?>>
                            <td><?= e($comic->titulo) ?></td>
                            <td class="num"><?= $comic->numero ?></td>
                            <td><?= e($comic->nombreEditorial) ?></td>
                            <td class="num"><?= $comic->anio ?></td>
                            <td class="num"><?= e($comic->precioFormateado()) ?></td>
                            <td><?= $comic->estaLeido() ? 'Sí' : 'No' ?></td>
                            <!-- acciones de cada fila: Editar (formulario.php?id=N) -->
                            <td class="acciones">
                                <a href="formulario.php?id=<?= $comic->id ?>">Editar</a>
                                <!-- Borrar: formulario POST a borrar.php con el id en un campo oculto y confirm() -->
                                <form action="borrar.php" method="post"
                                    onsubmit="return confirm('¿Seguro que quieres borrar este cómic?')">
                                    <input type="hidden" name="id" value="<?= $comic->id ?>">
                                    <button class="peligro">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- enlaces de paginación (Anterior, números y Siguiente) que conservan el filtro y el orden -->
        <?php if ($paginas > 1): ?>
            <nav class="paginacion">
                <?php if ($pagina > 1): ?>
                    <a href="<?= e(enlacePagina($pagina - 1, $orden, $editorial)) ?>">« Anterior</a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $paginas; $p++): ?>
                    <?php if ($p === $pagina): ?>
                        <span class="actual" aria-current="page"><?= $p ?></span>
                    <?php else: ?>
                        <a href="<?= e(enlacePagina($p, $orden, $editorial)) ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($pagina < $paginas): ?>
                    <a href="<?= e(enlacePagina($pagina + 1, $orden, $editorial)) ?>">Siguiente »</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </main>
</body>

</html>
