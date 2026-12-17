<?php
/*
 * >>> PASO 3 de 4: guardar las preferencias en cookies con setcookie() (lista blanca y PRG) y leerlas validándolas contra la lista blanca <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - preferencias.php: formulario pegajoso con las preferencias. "Gardar" valida cada valor contra su lista
 *    blanca, lo guarda en una cookie y redirige a la carta (PRG); "Restablecer" borra todas las cookies.
 */
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// TODO: botón "Restablecer": borrar todas las cookies de la carta y volver a ella con un mensaje (PRG)

// valores iniciales del formulario: las preferencias actuales (las de las cookies o las de por defecto)
$valores = [];
foreach (array_keys(LISTA_BLANCA) as $nombre) {
    $valores[$nombre] = preferencia($nombre);
}
$errores = [];
// TODO: ¿ya se están recordando las preferencias en este navegador? (la casilla sale marcada)
$recordar = true;      // provisional: de momento se recuerdan siempre 30 días

// si se ha pulsado "Gardar": validar cada preferencia contra su lista blanca (formulario pegajoso)
if (isset($_POST['guardar'])) {
    foreach (LISTA_BLANCA as $nombre => $permitidos) {
        $valor = $_POST[$nombre] ?? '';
        if (is_string($valor) && in_array($valor, $permitidos, true)) {
            $valores[$nombre] = $valor;
        } else {
            // falta, es un array (tema[]=x) o no está en la lista (idioma=fr): error y se queda el valor actual
            $errores[$nombre] = sprintf(t('error_valor'), t($nombre));
        }
    }
    // TODO: casilla "Recordar en este navegador" (una casilla sin marcar no se envía)

    // sin errores: guardar cada preferencia en su cookie y volver a la carta (PRG)
    if (!$errores) {
        foreach ($valores as $nombre => $valor) {
            guardarPreferencia($nombre, $valor, $recordar);
        }
        // TODO: guardar también si se recuerda o no (el navegador no nos dice cuándo caduca una cookie)
        // $_COOKIE no tendrá los valores nuevos hasta la petición siguiente: por eso se redirige
        header('Location: index.php?guardado=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<!-- idioma de la página, título traducido y clases del tema y de la letra en <body> -->
<html lang="<?= e(preferencia('idioma')) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(t('titulo_preferencias')) ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="tema-<?= e(preferencia('tema')) ?> letra-<?= e(preferencia('letra')) ?>">
<header class="cabecera">
    <h1><?= e(t('titulo_preferencias')) ?></h1>
    <p class="subtitulo"><?= e(t('explicacion')) ?></p>
    <nav><a href="index.php">&larr; <?= e(t('volver')) ?></a></nav>
</header>
<main>
    <form method="post" class="preferencias">
        <!-- un grupo de botones de radio por preferencia, marcado con su valor (pegajoso), y su error -->
        <?php foreach (LISTA_BLANCA as $nombre => $permitidos): ?>
            <fieldset>
                <legend><?= e(t($nombre)) ?></legend>
                <?php foreach ($permitidos as $valor): ?>
                    <label>
                        <input type="radio" name="<?= e($nombre) ?>" value="<?= e($valor) ?>"<?= $valores[$nombre] === $valor ? ' checked' : '' ?>>
                        <?= e(t($nombre . '_' . $valor)) ?>
                    </label>
                <?php endforeach; ?>
                <?php if (isset($errores[$nombre])): ?>
                    <p class="error"><?= e($errores[$nombre]) ?></p>
                <?php endif; ?>
            </fieldset>
        <?php endforeach; ?>

        <!-- TODO: casilla "Recordar en este navegador durante 30 días" (marcada si ya se recuerdan) -->

        <div class="botones">
            <!-- botón "Gardar" traducido (es el primero: el que pulsa Intro) -->
            <button name="guardar"><?= e(t('guardar')) ?></button>
            <!-- TODO: botón "Restablecer" (POST: borra datos, así que nunca un enlace GET) -->
        </div>
    </form>
</main>
</body>
</html>
