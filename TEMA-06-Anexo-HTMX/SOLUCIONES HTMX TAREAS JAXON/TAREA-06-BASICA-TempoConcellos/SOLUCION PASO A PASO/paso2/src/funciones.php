<?php
/*
 * >>> PASO 2 de 4: los concellos en config.php, la página con el desplegable y htmx: hx-get a prever.php al cargar y al cambiar, aviso «Consultando...» con hx-indicator, validación del id y aviso fuera de banda (hx-swap-oob); la previsión es todavía un texto provisional <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  src/funciones.php: funciones auxiliares para escribir los datos en la página. No escriben nada: devuelven
 *  textos. Los datos que llegan de la API pueden faltar (null), así que las que los reciben admiten mixed.
 *  Con htmx el servidor devuelve HTML: htmlPrevision() y htmlAviso() son los trozos (fragmentos) que
 *  public/prever.php envía al navegador, y todo lo que llevan dentro pasa por e().
 */
declare(strict_types=1);

// función auxiliar e(string $texto): string -> el texto escapado para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función htmlAviso(string $texto): string -> el párrafo #aviso "fuera de banda" (hx-swap-oob): vacío, o con el texto como error
function htmlAviso(string $texto): string
{
    // hx-swap-oob="true": htmx no mete este párrafo en #tempo (el destino de la petición), sino que sustituye
    // entero (outerHTML) el elemento de la página que tiene su mismo id: <p id="aviso">. Así una sola respuesta
    // cambia dos sitios, como hacían los dos comandos de Jaxon (html en #tempo y assign en #aviso).
    $clase = $texto === '' ? 'aviso' : 'aviso error';
    return '<p id="aviso" class="' . $clase . '" role="status" hx-swap-oob="true">' . e($texto) . '</p>';
}

// TODO: función auxiliar grados(mixed $valor): string -> "14,3 °C" (o "–" si el dato no es un número)

// TODO: función auxiliar milimetros(mixed $valor): string -> "2,5 mm" (o "–" si el dato no es un número)

// TODO: función auxiliar textoTiempo(mixed $codigo): string -> icono y texto del código del tiempo (weather_code de la OMM)

// TODO: función auxiliar nombreDia(mixed $fecha): string -> "2026-12-15" pasa a "martes 15 de diciembre"

// TODO: función htmlPrevision(array $concello, array $prevision): string -> el HTML de la previsión: el tiempo de ahora y la tabla de los 3 días
    // TODO: la nota avisa si los datos salen de la caché
