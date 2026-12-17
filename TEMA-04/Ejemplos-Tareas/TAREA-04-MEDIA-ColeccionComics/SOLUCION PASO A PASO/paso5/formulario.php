<?php
declare(strict_types=1);
/*
 * formulario.php — Alta (formulario.php) y edición (formulario.php?id=N) de un cómic
 *  GET: el formulario vacío o con los datos del cómic. POST: validar; si todo es correcto, INSERT o UPDATE y
 *  redirigir al listado con un mensaje (PRG). Si hay errores, el formulario conserva lo escrito.
 *  El formulario no tiene action: se envía a la misma dirección, así que en la edición el ?id=N se conserva.
 */
// incluir la conexión, el repositorio y las funciones de ayuda; crear el repositorio
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/ComicRepositorio.php';
require_once __DIR__ . '/funciones.php';
$repo = new ComicRepositorio(conectar());

// datos iniciales: formulario vacío para un alta y las editoriales para el desplegable
$editoriales = $repo->editoriales();
$id = null;                                  // null = alta; un número = edición de ese cómic
$datos = ['titulo' => '', 'numero' => '1', 'editorial' => '', 'anio' => date('Y'), 'precio' => '', 'leido' => false];
$errores = [];
$tituloPagina = 'Añadir un cómic';

// edición: si llega ?id=N, comprobarlo y cargar el cómic con buscar(); si no es válido o no existe, volver al listado
if (isset($_GET['id'])) {
    $id = enteroPositivo($_GET['id']);
    $actual = $id === null ? null : $repo->buscar($id);
    if ($actual === null) {
        redirigir('index.php?msg=no-existe');           // ?id=abc, ?id[]=1, ?id=999...
    }
    $datos = datosDeComic($actual);                     // el formulario sale relleno con lo guardado
    $tituloPagina = 'Editar «' . $actual->tituloCompleto() . '»';
}

// al enviar (POST): leer y validar los datos; si son correctos, guardar y redirigir al listado (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = datosDelFormulario($_POST);
    [$comic, $errores] = validarComic($datos, $editoriales);
    if (!$errores) {
        // guardar; si la base de datos lo rechaza por repetido (error 1062), avisar sin perder lo escrito
        try {
            // edición: UPDATE del cómic que tiene ese id
            if ($id !== null) {
                $comic->id = $id;
                $repo->actualizar($comic);
                redirigir('index.php?msg=editado');
            }
            $repo->crear($comic);
            redirigir('index.php?msg=creado');
        } catch (PDOException $e) {
            // todos los errores de integridad tienen el SQLSTATE 23000 ($e->getCode()); el código propio de
            // MySQL / MariaDB está en errorInfo[1]: 1062 = clave duplicada (aquí, el UNIQUE titulo-numero-editorial)
            if (($e->errorInfo[1] ?? null) === 1062) {
                $errores['general'] = 'Ese cómic ya está en la colección';
            } else {
                error_log($e->getMessage());               // el detalle técnico, solo para el programador
                $errores['general'] = 'No se ha podido guardar el cómic. Inténtalo de nuevo más tarde.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cómic · Colección de cómics</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <!-- título de la página ("Añadir un cómic" o "Editar «…»") -->
        <h1><?= e($tituloPagina) ?></h1>

        <!-- error general (cómic repetido o fallo de la base de datos) -->
        <?php if (isset($errores['general'])): ?>
            <p class="mensaje error"><?= e($errores['general']) ?></p>
        <?php endif; ?>

        <!-- formulario POST pegajoso: título, número, editorial (desplegable), año, precio y leído; cada campo con su error -->
        <form method="post" class="ficha" novalidate>
            <label for="titulo">Título</label>
            <div>
                <input id="titulo" name="titulo" maxlength="120" value="<?= e($datos['titulo']) ?>">
                <?= errorCampo($errores, 'titulo') ?>
            </div>

            <label for="numero">Número</label>
            <div>
                <input id="numero" name="numero" type="number" min="1" max="<?= NUMERO_MAX ?>" value="<?= e($datos['numero']) ?>">
                <?= errorCampo($errores, 'numero') ?>
            </div>

            <label for="editorial">Editorial</label>
            <div>
                <select id="editorial" name="editorial">
                    <option value="">Elige una editorial</option>
                    <?php foreach ($editoriales as $idEditorial => $nombre): ?>
                        <option value="<?= $idEditorial ?>" <?= (string) $idEditorial === $datos['editorial'] ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= errorCampo($errores, 'editorial') ?>
            </div>

            <label for="anio">Año</label>
            <div>
                <input id="anio" name="anio" type="number" min="<?= ANIO_MIN ?>" max="<?= date('Y') ?>" value="<?= e($datos['anio']) ?>">
                <?= errorCampo($errores, 'anio') ?>
            </div>

            <label for="precio">Precio (€)</label>
            <div>
                <input id="precio" name="precio" inputmode="decimal" placeholder="12,95" value="<?= e($datos['precio']) ?>">
                <?= errorCampo($errores, 'precio') ?>
            </div>

            <span></span>
            <label class="casilla">
                <input type="checkbox" name="leido" value="1" <?= $datos['leido'] ? 'checked' : '' ?>> Ya lo he leído
            </label>

            <span></span>
            <div class="botones">
                <button name="guardar">Guardar</button>
                <a href="index.php">Cancelar</a>
            </div>
        </form>
    </main>
</body>

</html>
