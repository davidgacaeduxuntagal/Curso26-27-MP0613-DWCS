<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  src/funciones.php: funciones auxiliares para escribir los datos en la página. No escriben nada: devuelven
 *  textos. Los datos que llegan de la API pueden faltar (null), así que las que los reciben admiten mixed.
 *  Con htmx el servidor devuelve HTML: htmlPrevision() y htmlAviso() son los trozos (fragmentos) que
 *  public/prever.php envía al navegador, y todo lo que llevan dentro pasa por e().
 */

// TODO: función auxiliar e(string $texto): string -> el texto escapado para escribirlo en HTML

// TODO: función htmlAviso(string $texto): string -> el párrafo #aviso "fuera de banda" (hx-swap-oob): vacío, o con el texto como error

// TODO: función auxiliar grados(mixed $valor): string -> "14,3 °C" (o "–" si el dato no es un número)

// TODO: función auxiliar milimetros(mixed $valor): string -> "2,5 mm" (o "–" si el dato no es un número)

// TODO: función auxiliar textoTiempo(mixed $codigo): string -> icono y texto del código del tiempo (weather_code de la OMM)

// TODO: función auxiliar nombreDia(mixed $fecha): string -> "2026-12-15" pasa a "martes 15 de diciembre"

// TODO: función htmlPrevision(array $concello, array $prevision): string -> el HTML de la previsión: el tiempo de ahora y la tabla de los 3 días
    // TODO: la nota avisa si los datos salen de la caché
