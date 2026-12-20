<?php
/*
 * 02-php-a-javascript/datos-php-js.php
 * Pasar DATOS de PHP a JavaScript al generar la página (sin AJAX): un array de productos de la tienda.
 *
 *  1) json_encode() dentro de <script>: el array PHP se convierte en un literal de JavaScript (array de objetos).
 *     Las opciones JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT escriben < > & ' " como <...
 *     Así, un texto que contenga "</script>" no puede cerrar la etiqueta <script> ni inyectar código (XSS).
 *     JSON_THROW_ON_ERROR: si algo no se puede convertir (un texto que no es UTF-8 válido), lanza una excepción
 *     en lugar de devolver false sin avisar.
 *  2) Atributos data-*: cada elemento HTML lleva sus propios datos (data-id, data-pvp...). Se escriben con
 *     htmlspecialchars() y JavaScript los lee con elemento.dataset.
 *  3) Un objeto entero en un atributo: data-producto con el JSON, escapado con htmlspecialchars();
 *     JavaScript lo recupera con JSON.parse(elemento.dataset.producto).
 *
 * Los productos están en un array para no depender de la base de datos; en la tienda vendrían de la tabla
 * productos (el ejemplo 05 los pide a la base de datos con fetch). El último tiene un nombre "malicioso".
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/02-php-a-javascript/datos-php-js.php
 * Mira "Ver código fuente" para ver cómo ha escrito PHP cada dato.
 */
declare(strict_types=1);

$productos = [
    ['id' => 1, 'nombre' => 'Nintendo 3DS negro', 'pvp' => 270.0, 'familia' => 'CONSOL'],
    ['id' => 19, 'nombre' => 'PS3 con disco duro de 320GB', 'pvp' => 380.0, 'familia' => 'CONSOL'],
    ['id' => 99, 'nombre' => 'Cable "HDMI" de 2 m </script><script>alert(\'XSS\')</script>', 'pvp' => 9.95, 'familia' => 'TV'],
];

const JSON_EN_HTML = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR;

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de PHP a JavaScript</title>
</head>
<body>
<h1>Datos de PHP a JavaScript</h1>

<h2>1. json_encode() dentro de &lt;script&gt;</h2>
<ul id="lista"></ul>

<h2>2. Atributos data-*</h2>
<?php foreach ($productos as $p): ?>
    <button type="button" class="ver" data-id="<?= e($p['id']) ?>" data-pvp="<?= e($p['pvp']) ?>"
            data-nombre="<?= e($p['nombre']) ?>">Producto <?= e($p['id']) ?></button>
<?php endforeach; ?>
<p id="elegido"></p>

<h2>3. Un objeto JSON en un atributo data-*</h2>
<div id="destacado" data-producto="<?= e(json_encode($productos[0], JSON_THROW_ON_ERROR)) ?>"></div>

<script>
    // 1) PHP escribe aquí un array de JavaScript. Nunca se pone el dato entre comillas "a mano" con echo:
    //    unas comillas o una etiqueta de cierre de script dentro del dato romperían el código o lo
    //    convertirían en un ataque (¡ni siquiera en un comentario puede aparecer esa etiqueta!).
    const productos = <?= json_encode($productos, JSON_EN_HTML) ?>;

    const lista = document.getElementById('lista');
    for (const p of productos) {
        const li = document.createElement('li');
        li.textContent = `${p.id}: ${p.nombre} (${p.pvp.toFixed(2)} €)`;   // textContent: texto, nunca HTML
        lista.appendChild(li);
    }

    // 2) dataset.pvp es SIEMPRE un string: para operar se convierte con Number()
    for (const boton of document.querySelectorAll('button.ver')) {
        boton.addEventListener('click', () => {
            const pvp = Number(boton.dataset.pvp);
            document.getElementById('elegido').textContent =
                `${boton.dataset.nombre}: ${pvp.toFixed(2)} € (con un 10 % de descuento: ${(pvp * 0.9).toFixed(2)} €)`;
        });
    }

    // 3) El atributo contiene un JSON: JSON.parse lo convierte en un objeto
    const destacado = document.getElementById('destacado');
    const producto = JSON.parse(destacado.dataset.producto);
    destacado.textContent = `Producto destacado: ${producto.nombre}, ${producto.pvp} €`;
</script>
</body>
</html>
