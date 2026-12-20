<?php
/*
 * 06-login-tienda/parciales/cabecera.php
 * Cabecera de las páginas con sesión: menú, usuario y botón "Salir". La incluye pintarCabecera($usuario).
 *
 *  - hx-boost="true" en el <nav>: sus enlaces siguen siendo enlaces normales (funcionan sin JavaScript), pero
 *    con htmx se piden por AJAX y se cambia solo el <body> (y el <title>), sin volver a cargar CSS ni
 *    JavaScript; la URL de la barra cambia igual que con un enlace normal. Esas peticiones llevan
 *    HX-Request: true y además HX-Boosted: true. El PHP devuelve la página completa, como siempre.
 *  - "Salir": formulario normal (sin JavaScript) que con htmx se envía con hx-post; cerrar.php contesta
 *    HX-Redirect: login.php.
 *
 * @var string $usuario
 */
?>
<header class="cabecera">
    <nav hx-boost="true">
        <a href="listado.php">Productos</a>
        <a href="familias.php">Familias</a>
    </nav>
    <span>Usuario: <strong><?= e($usuario) ?></strong></span>
    <form action="cerrar.php" method="post" hx-post="cerrar.php">
        <button class="secundario">Salir</button>
    </form>
</header>
