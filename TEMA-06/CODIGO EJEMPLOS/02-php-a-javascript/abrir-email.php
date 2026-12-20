<?php
/*
 * 02-php-a-javascript/abrir-email.php
 * PHP escribe JavaScript: el valor de una variable PHP llega al navegador dentro del código JavaScript, y un valor
 * de JavaScript llega a PHP como parámetro GET de una URL.
 *
 *  - En una URL, los valores se codifican: en PHP con urlencode() o, mejor, http_build_query() (codifica todos
 *    los parámetros de una vez); en JavaScript con encodeURIComponent(). Sin codificar, el "+" de
 *    ana+boletin@example.com llega a PHP como un espacio.
 *  - Para meter un valor PHP en el código JavaScript se usa json_encode(): produce un literal de JavaScript
 *    válido (con sus comillas y caracteres escapados). Las opciones JSON_HEX_* se explican en datos-php-js.php.
 *  - window.open() se ejecuta al pulsar un botón: si se ejecuta al cargar la página, el navegador lo bloquea
 *    como ventana emergente.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/02-php-a-javascript/abrir-email.php
 * (mira también "Ver código fuente": así ve el navegador lo que ha escrito PHP).
 */
declare(strict_types=1);

$email = 'ana+boletin@example.com';
$url = 'email.php?' . http_build_query(['email' => $email]);   // email.php?email=ana%2Bboletin%40example.com

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Opciones para json_encode() cuando el resultado va dentro de una página HTML
const JSON_EN_HTML = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>De PHP a JavaScript y de JavaScript a PHP</title>
</head>
<body>
<h1>De PHP a JavaScript (y vuelta)</h1>

<h2>1. Un enlace escrito por PHP</h2>
<ul>
    <!-- Sin codificar: email.php recibirá "ana boletin@example.com" (el + significa espacio en una URL) -->
    <li><a href="email.php?email=<?= e($email) ?>">Sin codificar</a></li>
    <!-- Codificado con http_build_query (y escapado con htmlspecialchars, porque va dentro de un atributo) -->
    <li><a href="<?= e($url) ?>">Codificado con http_build_query()</a></li>
</ul>

<h2>2. Un valor PHP dentro del código JavaScript</h2>
<button type="button" id="abrir">Abrir email.php en una ventana nueva</button>

<h2>3. Un valor JavaScript enviado a PHP</h2>
<label>Escribe un email: <input type="text" id="otro" value="noe&amp;uxia@example.com"></label>
<button type="button" id="enviar">Enviar a email.php</button>

<script>
    // PHP escribe el literal: const url = "email.php?email=ana%2Bboletin%40example.com";
    const url = <?= json_encode($url, JSON_EN_HTML) ?>;
    document.getElementById('abrir').addEventListener('click', () => window.open(url));

    // De JavaScript a PHP: el valor viaja en la URL, codificado con encodeURIComponent
    document.getElementById('enviar').addEventListener('click', () => {
        const valor = document.getElementById('otro').value;
        location.href = 'email.php?email=' + encodeURIComponent(valor);
    });
</script>
</body>
</html>
