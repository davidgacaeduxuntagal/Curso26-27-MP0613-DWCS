<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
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
// TODO: cargar las constantes y las funciones
// TODO: cargar la clase que habla con la API de Open-Meteo

// TODO: 1) validar el id: llega del navegador y puede ser cualquier cosa (nada, un array: ?concello[]=x, un <script>...)

// TODO: 2) pedir la previsión a Open-Meteo; si el servicio no responde, un aviso claro (sin detalles técnicos)

// TODO: 3) devolver la previsión (va a #tempo) y el aviso vacío (borra el error anterior, si lo había)
