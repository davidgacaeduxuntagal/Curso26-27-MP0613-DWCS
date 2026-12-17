<?php
/*
 * 13-seguridad/cabecera-hx.php
 * HX-Request NO es autenticación: dos endpoints con las "notas de la evaluación":
 *   secreto-mal.php   solo mira si llega HX-Request: true  → cualquiera con curl se las lleva;
 *   secreto-bien.php  comprueba la sesión y el rol en cada petición.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/13-seguridad/cabecera-hx.php ; después, desde una consola:
 *     curl -H "HX-Request: true" http://localhost:8000/13-seguridad/secreto-mal.php
 *     curl -i -H "HX-Request: true" http://localhost:8000/13-seguridad/secreto-bien.php
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$sesion = isset($_SESSION['rol'])
    ? 'Has entrado como <strong>' . e($_SESSION['nombre']) . '</strong> (' . e($_SESSION['rol']) . ').'
      . ' <button class="secundario" hx-post="salir.php">Salir</button>'
    : 'No has entrado. <button class="secundario" hx-post="entrar.php">Entrar como María (profesorado)</button>';

echo vistaPagina('HX-Request no es autenticación', <<<HTML
    <p class="caja">$sesion</p>
    <div class="caja">
        <button hx-get="secreto-mal.php" hx-target="#resultado-secreto">Ver notas (secreto-mal.php)</button>
        <button hx-get="secreto-bien.php" hx-target="#resultado-secreto">Ver notas (secreto-bien.php)</button>
        <div id="resultado-secreto"></div>
    </div>
    <p>Sin sesión, desde una consola:</p>
    <pre>curl -H "HX-Request: true" http://localhost:8000/13-seguridad/secreto-mal.php
    curl -i -H "HX-Request: true" http://localhost:8000/13-seguridad/secreto-bien.php</pre>
    <p class="nota">El primero devuelve las notas; el segundo, 401. La cabecera HX-Request la puede enviar
        cualquiera: sirve para decidir qué HTML devolver (fragmento o página entera), nunca quién puede verlo.</p>
    HTML);
