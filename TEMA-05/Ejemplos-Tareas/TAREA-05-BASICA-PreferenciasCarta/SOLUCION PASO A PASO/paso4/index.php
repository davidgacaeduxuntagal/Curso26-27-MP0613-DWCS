<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - index.php: muestra la carta aplicando las preferencias del cliente (idioma, tema de color, tamaño de letra
 *    y alérgenos), que se leen de las cookies con preferencia(). También cuenta las visitas de este navegador.
 *  - preferencias.php: el formulario que guarda (o borra) esas cookies.
 */
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// contar la visita y cambiar la fecha de la última ANTES de escribir nada (setcookie envía una cabecera)
$visitas = contarVisita();
$visitaAnterior = cambiarUltimaVisita();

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

// aviso si venimos de guardar las preferencias (index.php?guardado=1; cualquier otro valor se ignora)
$aviso = '';
if (($_GET['guardado'] ?? '') === '1') {
    $aviso = t('guardado');
}
// ... o de restablecerlas (index.php?restablecido=1)
if (($_GET['restablecido'] ?? '') === '1') {
    $aviso = t('restablecido');
}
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
    <!-- aviso de preferencias guardadas -->
    <?php if ($aviso !== ''): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>

    <!-- número de visitas y fecha de la anterior -->
    <p class="visitas">
        <?php if ($visitas === 1): ?>
            <?= e(t('primera_visita')) ?>
        <?php else: ?>
            <?= e(sprintf(t('visita_numero'), $visitas)) ?>
            <?php if ($visitaAnterior !== null): ?>
                <?= e(sprintf(t('visita_anterior'), fechaLarga($visitaAnterior, $idioma))) ?>
            <?php endif; ?>
        <?php endif; ?>
    </p>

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
