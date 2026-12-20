<?php
/*
 * >>> PASO 2 de 4: datos de la carta y traducciones, e() y t(), la carta con las preferencias por defecto y el formulario pegajoso (sin guardar) <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - index.php: muestra la carta aplicando las preferencias del cliente (idioma, tema de color, tamaño de letra
 *    y alérgenos), que se leen de las cookies con preferencia(). También cuenta las visitas de este navegador.
 *  - preferencias.php: el formulario que guarda (o borra) esas cookies.
 */
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// TODO: contar la visita y cambiar la fecha de la última ANTES de escribir nada (setcookie envía una cabecera)

// preferencias con las que se muestra la carta
$idioma = preferencia('idioma');
$tema = preferencia('tema');
$letra = preferencia('letra');
$verAlergenos = preferencia('alergenos') === 'si';

// agrupar los platos por categoría, en el orden de CATEGORIAS
$carta = array_fill_keys(array_keys(CATEGORIAS), []);
foreach (PLATOS as $plato) {
    $carta[$plato['categoria']][] = $plato;
}

// TODO: aviso si venimos de guardar las preferencias (index.php?guardado=1; cualquier otro valor se ignora)
// TODO: ... o de restablecerlas (index.php?restablecido=1)
?>
<!DOCTYPE html>
<!-- idioma de la página, título traducido y clases del tema y de la letra en <body> -->
<html lang="<?= e($idioma) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(t('titulo')) ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="tema-<?= e($tema) ?> letra-<?= e($letra) ?>">
<header class="cabecera">
    <h1><?= e(t('titulo')) ?></h1>
    <p class="subtitulo"><?= e(t('subtitulo')) ?></p>
    <nav><a href="preferencias.php">&#9881; <?= e(t('ir_preferencias')) ?></a></nav>
</header>
<main>
    <!-- TODO: aviso de preferencias guardadas -->

    <!-- TODO: número de visitas y fecha de la anterior -->

    <!-- la carta por categorías: nombre en el idioma elegido, precio y alérgenos (si se quieren ver) -->
    <?php foreach ($carta as $categoria => $platos): ?>
        <section class="categoria">
            <h2><?= e(CATEGORIAS[$categoria][$idioma]) ?></h2>
            <ul class="platos">
                <?php foreach ($platos as $plato): ?>
                    <li class="plato">
                        <span class="nombre"><?= e($plato['nombre'][$idioma]) ?></span>
                        <span class="precio"><?= e(euros($plato['precio'])) ?></span>
                        <?php if ($verAlergenos): ?>
                            <?php
                            // nombres de los alérgenos del plato en el idioma elegido
                            $alergenos = array_map(fn(string $clave): string => ALERGENOS[$clave][$idioma], $plato['alergenos']);
                            ?>
                            <span class="alergenos"><?= e(t('lista_alergenos')) ?>:
                                <?= e($alergenos ? implode(', ', $alergenos) : t('sin_alergenos')) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</main>
<footer>
    <!-- pie traducido -->
    <p><?= e(t('iva')) ?></p>
</footer>
</body>
</html>
