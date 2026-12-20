<?php
/*
 * 13-seguridad/comentarios-datos.php
 * Los comentarios se guardan en un fichero JSON (con flock). Se crea solo, la primera vez, copiando
 * datos/comentarios-iniciales.json, que trae tres comentarios "maliciosos" para la demostración. Por defecto
 * está en datos/ (con la variable de entorno DATOS_EJEMPLOS, en otra carpeta). Para empezar de cero, borra
 * datos/comentarios.json.
 *
 * Se guarda el texto TAL CUAL lo escribió el usuario: se escapa al escribirlo en el HTML (e()), no al
 * guardarlo (si se escapara al guardar, se escaparía dos veces o se olvidaría en otra salida, como un JSON).
 */
declare(strict_types=1);

const MAX_COMENTARIOS = 30;

function rutaComentarios(): string
{
    $ruta = (getenv('DATOS_EJEMPLOS') ?: __DIR__ . '/datos') . '/comentarios.json';
    if (!is_file($ruta)) {
        copy(__DIR__ . '/datos/comentarios-iniciales.json', $ruta);
    }
    return $ruta;
}

/** @return list<array{id: int, autor: string, texto: string}> del más nuevo al más antiguo */
function leerComentarios(): array
{
    $f = fopen(rutaComentarios(), 'r');
    flock($f, LOCK_SH);
    $comentarios = json_decode(stream_get_contents($f), true, flags: JSON_THROW_ON_ERROR);
    flock($f, LOCK_UN);
    fclose($f);
    return array_reverse($comentarios);
}

/** Añade un comentario y lo devuelve (con su id). */
function anadirComentario(string $autor, string $texto): array
{
    $f = fopen(rutaComentarios(), 'c+');
    flock($f, LOCK_EX);
    $comentarios = json_decode(stream_get_contents($f), true, flags: JSON_THROW_ON_ERROR);
    $nuevo = ['id' => max(array_column($comentarios, 'id') ?: [0]) + 1, 'autor' => $autor, 'texto' => $texto];
    $comentarios[] = $nuevo;
    $comentarios = array_slice($comentarios, -MAX_COMENTARIOS);
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, json_encode($comentarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    fflush($f);
    flock($f, LOCK_UN);
    fclose($f);
    return $nuevo;
}

/**
 * Un comentario en HTML.
 *  - $formato = false (lo CORRECTO): todo con e(). El HTML del usuario se ve como texto.
 *  - $formato = true (INCORRECTO, solo para la demostración): strip_tags() dejando <b>, <i>, <div>... para
 *    "permitir formato". ¡strip_tags NO quita los atributos de las etiquetas permitidas! Pasan
 *    onmouseover="..." y también hx-get="..." hx-trigger="load", que htmx ejecutaría si no fuera por hx-disable.
 *    La solución de verdad: e(), o un sanitizador que use una lista blanca de etiquetas Y de atributos
 *    (p. ej. la librería HTML Purifier).
 */
function vistaComentario(array $c, bool $formato): string
{
    $texto = $formato ? strip_tags($c['texto'], '<b><i><em><strong><p><div><span>') : e($c['texto']);
    return '<div class="comentario"><strong>' . e($c['autor']) . ':</strong> ' . $texto . "</div>\n";
}
