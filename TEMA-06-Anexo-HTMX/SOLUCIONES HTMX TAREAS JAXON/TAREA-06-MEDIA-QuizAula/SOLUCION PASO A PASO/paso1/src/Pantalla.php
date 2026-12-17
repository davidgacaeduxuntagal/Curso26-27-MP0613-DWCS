<?php
/*
 * QuizAula\Pantalla: el HTML de los bloques de las pantallas (los del panel del profesor y los de la pantalla del
 * alumno), leídos de la base de datos, y cómo se envían a htmx. Los MISMOS métodos sirven para dibujar la página
 * al cargarla (profesor.php, alumno.php) y para responder a htmx (panel.php, pantalla.php): un bloque no puede
 * salir distinto en un sitio y en otro.
 *
 * Con Jaxon, cada bloque era una orden de la respuesta: $respuesta->html('partida', $html). Con htmx, el servidor
 * envía el HTML con su id y la marca hx-swap-oob: <div id="partida" hx-swap-oob="innerHTML">...</div>, y htmx lo
 * pone dentro del elemento de la página que tiene ese id ("fuera de banda": no hace falta que sea el destino).
 */

// TODO: final class Pantalla (solo métodos static)
    // TODO: public static function panel(int $profesorId): array -> los bloques del panel ['partida' => HTML, ...], leídos de la base de datos (desde el paso 5, también respuestas y clasificación)
            // TODO: los alias de los jugadores que se han unido
        // TODO: respuestas recibidas y % de cada opción; la clasificación (también la final, si ha terminado)
    // TODO: public static function alumno(Jugador $jugador): array -> los bloques de la pantalla del alumno: pregunta (y, desde el paso 5, el marcador)
        // TODO: el marcador: sus puntos, su puesto y los cinco primeros
    // TODO: public static function oob(array $bloques): string -> los bloques para htmx, cada uno con su id y hx-swap-oob="innerHTML" (desde el paso 6, solo los que el navegador no tiene ya)
            // TODO: si el navegador ya tiene ese mismo HTML (la firma que ha enviado es la de ahora), no se envía
            // TODO: y su firma nueva, que sustituye (outerHTML, por su id) al campo oculto del formulario del sondeo
    // TODO: public static function aviso(string $texto = '', bool $oob = false): string -> la caja #aviso (lo que con Jaxon era un alert); vacía, no se ve
    // TODO: public static function firma(string $id, string $html, bool $oob = false): string -> el campo oculto firmas[id] con el md5 del HTML del bloque (lo envía el sondeo)
