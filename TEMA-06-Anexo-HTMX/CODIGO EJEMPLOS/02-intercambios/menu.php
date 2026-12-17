<?php
/*
 * 02-intercambios/menu.php
 * Una página COMPLETA (ábrela en http://localhost:8000/02-intercambios/menu.php). En index.php se pide con
 * hx-select="#menu-del-dia" para quedarse solo con la <section id="menu-del-dia">.
 * Sin hx-select, htmx coloca todo el <body> de esta página y, como trae <title>, cambia el título de la pestaña.
 */
declare(strict_types=1);

require __DIR__ . '/datos.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú del día · Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera"><strong>Bar Baio</strong><span>Rúa do Mar, Baio</span></header>
<main>
    <section id="menu-del-dia" class="aparece">
        <h3>Menú del día (<?= hora() ?>)</h3>
        <ul>
            <li>Primero: caldo galego o <?= e(TAPAS[3]['nombre']) ?></li>
            <li>Segundo: <?= e(TAPAS[1]['nombre']) ?> o <?= e(TAPAS[4]['nombre']) ?></li>
            <li>Postre: <?= e(TAPAS[5]['nombre']) ?></li>
        </ul>
        <p><strong><?= euros(14.5) ?></strong>, con pan, bebida y café.</p>
    </section>
    <p class="pequeno">Este párrafo NO aparece cuando se pide con hx-select="#menu-del-dia".</p>
</main>
</body>
</html>
