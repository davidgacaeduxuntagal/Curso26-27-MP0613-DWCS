<?php
/*
 * 13-seguridad/csrf.php
 * CSRF con htmx: el token de la sesión viaja en la cabecera X-CSRF-Token, que se pone UNA vez en el <body>
 * con hx-headers (funciones.php → vistaPagina) y la heredan todas las peticiones de htmx de la página. El
 * servidor la compara con hash_equals() y, si falta o no coincide, responde 403 sin cambiar nada.
 *
 * Por qué hace falta: otra web (atacante.example) puede tener un formulario que envíe un POST a
 * cambiar-email.php; el navegador añadiría la cookie de sesión... pero esa web no conoce el token.
 * (La cookie con SameSite=Lax ya impide que se envíe en un POST desde otro sitio: son dos capas.)
 *
 * Pruébalo desde la consola (sin cookie de sesión ni token: 403):
 *     curl -i -X POST -d "email=atacante@example.com" http://localhost:8000/13-seguridad/cambiar-email.php
 * y en la página, el botón "Enviar SIN token" (su propio hx-headers sustituye al del <body>).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/13-seguridad/csrf.php   F12 → Red → cabeceras de la petición: X-CSRF-Token.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$email = e($_SESSION['email'] ?? 'uxia@example.com');
$csrf = e(tokenCsrf());
echo vistaPagina('CSRF: token en hx-headers', <<<HTML
    <form class="caja" action="cambiar-email.php" method="post" hx-post="cambiar-email.php" hx-target="#resultado-email">
        <!-- Sin JavaScript, el token va en el campo oculto; con htmx, además, en la cabecera X-CSRF-Token -->
        <input type="hidden" name="_csrf" value="$csrf">
        <p>Email para los avisos: <strong id="email-actual">$email</strong></p>
        <p><label>Nuevo email: <input type="email" name="email" required></label></p>
        <button>Cambiar (con token)</button>
        <!-- "Enviar SIN token": su hx-headers pone X-CSRF-Token vacío (las claves del propio elemento ganan a
             las heredadas del <body>) y hx-params="email" hace que, de los campos del formulario, solo se
             envíe email (sin el campo oculto _csrf). Resultado: 403. -->
        <button type="button" class="secundario" hx-post="cambiar-email.php" hx-target="#resultado-email"
                hx-headers='{"X-CSRF-Token": ""}' hx-params="email">Enviar SIN token</button>
        <div id="resultado-email"></div>
    </form>
    HTML);
