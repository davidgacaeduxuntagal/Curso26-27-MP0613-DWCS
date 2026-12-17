<?php
/*
 * >>> PASO 2 de 4: los concellos en config.php, la página con el desplegable y htmx: hx-get a prever.php al cargar y al cambiar, aviso «Consultando...» con hx-indicator, validación del id y aviso fuera de banda (hx-swap-oob); la previsión es todavía un texto provisional <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  src/OpenMeteo.php: el "cliente" de la API web de Open-Meteo. Construye la URL con sus parámetros, descarga la
 *  respuesta (o la lee de la caché, o de las respuestas guardadas en el modo sin red) y la convierte en un array.
 *  No escribe nada: si algo falla, lanza una RuntimeException y quien la llama decide qué mensaje enseña.
 *  No sabe nada de htmx ni de cómo se enseñan los datos: con Jaxon era exactamente la misma clase.
 *  (Sin Composer: no hay dependencias; public/prever.php la carga con require.)
 */

// TODO: class OpenMeteo: pide a la API web la previsión de un concello
    // TODO: constantes: las variables que se piden (cada una es una "columna" de la respuesta) y los días
    // TODO: public static function url(array $concello): string -> la URL de la API con los parámetros en la query string
    // TODO: public function prevision(string $id): array -> ['datos' => respuesta de la API como array, 'hora' => cuándo se descargó...]
        // TODO: 1) si hay una copia en la caché de menos de 30 minutos, se usa esa (sin llamar al servicio)
        // TODO: 2) descargar la respuesta y convertirla en un array (si falla, la excepción sigue hacia arriba)
        // TODO: 3) guardar la respuesta (ya comprobada) en la caché para las próximas consultas
    // TODO: private function descargar(string $url): string -> el texto de la respuesta (o el guardado, sin red)
    // TODO: private static function decodificar(string $texto): array -> el JSON como array, comprobando que trae lo que se pidió
