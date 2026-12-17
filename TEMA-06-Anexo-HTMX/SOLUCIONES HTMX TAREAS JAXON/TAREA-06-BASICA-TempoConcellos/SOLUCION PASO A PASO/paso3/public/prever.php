<?php
/*
 * >>> PASO 3 de 4: la primera API web: pedir la previsión a Open-Meteo desde PHP (URL, file_get_contents, json_decode), dibujar la tabla y avisar si el servicio no responde <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  public/prever.php: lo que con Jaxon era el método Tempo::prever(). htmx lo pide con GET
 *  (prever.php?concello=fisterra) y mete en #tempo el HTML que devuelve. No devuelve una página entera, sino un
 *  trozo (fragmento): la previsión, más el párrafo #aviso marcado con hx-swap-oob, que htmx coloca en su sitio.
 *  - Todo lo que llega en $_GET viene del navegador: se valida antes de usarlo (igual que con Jaxon).
 *  - Todo el HTML que se devuelve se escapa con e(), igual que si se escribiera en la página con PHP.
 *  - Ya no hay "clase registrada": el navegador solo puede pedir ficheros .php; las funciones auxiliares
 *    (htmlPrevision()...) y los métodos de OpenMeteo no se pueden llamar desde fuera.
 *  Ábrelo también tú en el navegador (http://localhost:8000/prever.php?concello=cangas) para ver el fragmento.
 */
declare(strict_types=1);

// cargar las constantes y las funciones
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/funciones.php';
// cargar la clase que habla con la API de Open-Meteo
require __DIR__ . '/../src/OpenMeteo.php';

// 1) validar el id: llega del navegador y puede ser cualquier cosa (nada, un array: ?concello[]=x, un <script>...)
$idConcello = $_GET['concello'] ?? null;
if (!is_string($idConcello) || !isset(CONCELLOS[$idConcello])) {
    // #tempo se queda vacío (no se devuelve nada para él) y el aviso va "fuera de banda" a #aviso
    echo htmlAviso('Elige un concello de la lista.');
    exit;
}
$concello = CONCELLOS[$idConcello];

// 2) pedir la previsión a Open-Meteo; si el servicio no responde, un aviso claro (sin detalles técnicos)
try {
    $prevision = (new OpenMeteo())->prevision($idConcello);
} catch (RuntimeException $ex) {
    error_log($ex->getMessage());               // el detalle técnico va al registro de errores del servidor
    echo htmlAviso("Ahora mismo no se puede consultar el tiempo de {$concello['nombre']}: "
        . 'el servicio no responde. Inténtalo dentro de un rato.');
    exit;
}

// 3) devolver la previsión (va a #tempo) y el aviso vacío (borra el error anterior, si lo había)
echo htmlPrevision($concello, $prevision);
echo htmlAviso('');
