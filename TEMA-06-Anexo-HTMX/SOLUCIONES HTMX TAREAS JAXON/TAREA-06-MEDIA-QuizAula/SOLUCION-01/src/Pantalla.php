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
declare(strict_types=1);

namespace QuizAula;

use QuizAula\Modelo\Cuestionario;
use QuizAula\Modelo\Partida;
use QuizAula\Modelo\Jugador;

// final class Pantalla (solo métodos static)
final class Pantalla
{
    // public static function panel(int $profesorId): array -> los bloques del panel ['partida' => HTML, ...], leídos de la base de datos (desde el paso 5, también respuestas y clasificación)
    public static function panel(int $profesorId): array
    {
        $ultima = Partida::ultimaDe($profesorId);
        $partida = $ultima !== null && $ultima->enCurso() ? $ultima : null;
        $bloques = [];
        $bloques['partida'] = fragmento('panel-partida', [
            'ultima' => $ultima,
            'partida' => $partida,
            'pregunta' => $partida?->pregunta(),
            'cuestionarios' => $partida === null ? Cuestionario::delProfesor($profesorId) : [],
            // los alias de los jugadores que se han unido
            'jugadores' => $partida?->jugadores() ?? [],
        ]);
        // respuestas recibidas y % de cada opción; la clasificación (también la final, si ha terminado)
        $bloques['respuestas'] = fragmento('panel-respuestas', [
            'partida' => $partida,
            'pregunta' => $partida?->pregunta(),
            'recuento' => $partida?->recuento() ?? [],
            'jugadores' => count($partida?->jugadores() ?? []),
        ]);
        $bloques['clasificacion'] = fragmento('clasificacion', [
            'clasificacion' => $ultima?->clasificacion() ?? [],
            'limite' => null,
            'yo' => null,
        ]);
        return $bloques;
    }

    // public static function alumno(Jugador $jugador): array -> los bloques de la pantalla del alumno: pregunta (y, desde el paso 5, el marcador)
    public static function alumno(Jugador $jugador): array
    {
        $partida = $jugador->partida();
        $pregunta = $partida->pregunta();
        $bloques = [];
        $bloques['pregunta'] = fragmento('alumno-pregunta', [
            'partida' => $partida,
            'pregunta' => $pregunta,
            'mia' => $jugador->respuestaA($pregunta),
        ]);
        // el marcador: sus puntos, su puesto y los cinco primeros
        $clasificacion = $partida->clasificacion();
        $puesto = array_search($jugador->alias, array_column($clasificacion, 'alias'), true);
        $bloques['marcador'] = fragmento('alumno-marcador', [
            'clasificacion' => $clasificacion,
            'alias' => $jugador->alias,
            'puesto' => $puesto === false ? 0 : $puesto + 1,
            'puntos' => $puesto === false ? 0 : $clasificacion[$puesto]['puntos'],
        ]);
        return $bloques;
    }

    // public static function oob(array $bloques): string -> los bloques para htmx, cada uno con su id y hx-swap-oob="innerHTML" (desde el paso 6, solo los que el navegador no tiene ya)
    public static function oob(array $bloques, array $firmas = []): string
    {
        $html = '';
        foreach ($bloques as $id => $contenido) {
            // si el navegador ya tiene ese mismo HTML (la firma que ha enviado es la de ahora), no se envía
            if (($firmas[$id] ?? null) === md5($contenido)) {
                continue;
            }
            // innerHTML: htmx cambia el CONTENIDO del elemento de la página con ese id (la <section> y su clase se quedan)
            $html .= '<div id="' . e($id) . '" hx-swap-oob="innerHTML">' . $contenido . "</div>\n";
            // y su firma nueva, que sustituye (outerHTML, por su id) al campo oculto del formulario del sondeo
            $html .= self::firma($id, $contenido, true) . "\n";
        }
        return $html;
    }

    // public static function aviso(string $texto = '', bool $oob = false): string -> la caja #aviso (lo que con Jaxon era un alert); vacía, no se ve
    public static function aviso(string $texto = '', bool $oob = false): string
    {
        // role="alert": los lectores de pantalla la leen en cuanto aparece. Con $oob = true lleva hx-swap-oob="true":
        // htmx la pone en el sitio del elemento con el mismo id (outerHTML), sea cual sea el destino de la petición.
        return '<div id="aviso" role="alert"' . ($oob ? ' hx-swap-oob="true"' : '') . '>' . e($texto) . '</div>';
    }

    // public static function firma(string $id, string $html, bool $oob = false): string -> el campo oculto firmas[id] con el md5 del HTML del bloque (lo envía el sondeo)
    public static function firma(string $id, string $html, bool $oob = false): string
    {
        return '<input type="hidden" id="firma-' . e($id) . '" name="firmas[' . e($id) . ']" value="' . md5($html) . '"'
            . ($oob ? ' hx-swap-oob="true"' : '') . '>';
    }
}
