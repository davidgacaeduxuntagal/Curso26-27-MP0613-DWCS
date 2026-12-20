<?php
/*
 * src/funciones.php: funciones para escribir HTML (las carga arranque.php).
 * Las usan las páginas al dibujarse Y los endpoints de htmx al responder: con htmx el servidor devuelve HTML, así
 * que el HTML de una fila, de los contadores o de un formulario se escribe en UN solo sitio, siempre escapado, y
 * la página y la respuesta salen iguales. Los ids que escriben (inc-7, contadores, mensaje, fNueva...) son los que
 * usan los atributos hx-target y hx-swap-oob.
 */
declare(strict_types=1);

use Tic\Modelo\Estado;
use Tic\Modelo\Usuario;

// función e(string $texto): string -> htmlspecialchars con ENT_QUOTES y UTF-8
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función htmlContadores(array $contadores, bool $fueraDeBanda = false): string -> los tres contadores, cada número en un <strong id="cont-abierta">
function htmlContadores(array $contadores, bool $fueraDeBanda = false): string
{
    // $fueraDeBanda = true en las respuestas a htmx: el párrafo lleva hx-swap-oob="true" y htmx lo coloca en el
    // sitio del <p id="contadores"> de la página, aunque la petición tenga otro destino (hx-target)
    $oob = $fueraDeBanda ? ' hx-swap-oob="true"' : '';
    $html = '<p id="contadores" class="contadores"' . $oob . '>';
    foreach (Estado::cases() as $estado) {
        $html .= '<span class="estado-' . e($estado->value) . '">' . e($estado->etiqueta()) . ': <strong id="cont-'
            . e($estado->value) . '">' . ($contadores[$estado->value] ?? 0) . '</strong></span> ';
    }
    return $html . '</p>';
}

// función htmlMensaje(string $texto = '', bool $error = false, bool $fueraDeBanda = false): string -> el párrafo #mensaje (vacío, con un aviso o con un error)
function htmlMensaje(string $texto = '', bool $error = false, bool $fueraDeBanda = false): string
{
    $oob = $fueraDeBanda ? ' hx-swap-oob="true"' : '';
    $clase = $error ? 'mensaje error' : 'mensaje ok';
    return '<p id="mensaje" class="' . $clase . '" role="status"' . $oob . '>' . e($texto) . '</p>';
}

// función htmlSinResultados(string $texto, bool $fueraDeBanda = false): string -> el párrafo #sinResultados de debajo de la tabla
function htmlSinResultados(string $texto, bool $fueraDeBanda = false): string
{
    $oob = $fueraDeBanda ? ' hx-swap-oob="true"' : '';
    return '<p id="sinResultados"' . $oob . '>' . e($texto) . '</p>';
}

// función fecha(string $fechaHora): string -> '2026-12-14 13:35:00' => '14/12/2026 13:35'
function fecha(string $fechaHora): string
{
    return (new DateTimeImmutable($fechaHora))->format('d/m/Y H:i');
}

// función hxJson(array $valores): string -> JSON para un atributo hx-vals o hx-headers escrito entre comillas simples
function hxJson(array $valores): string
{
    // JSON_HEX_APOS: una comilla simple dentro de un valor no puede cerrar el atributo (y JSON_HEX_TAG / _AMP, por si acaso)
    return json_encode($valores, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_THROW_ON_ERROR);
}

// función filaIncidencia(array $incidencia, Usuario $usuario): string -> <tr id="inc-7" class="estado-abierta"> con sus celdas y sus botones, todo escapado
function filaIncidencia(array $incidencia, Usuario $usuario): string
{
    $id = (int) $incidencia['id'];
    $estado = Estado::from($incidencia['estado']);
    $descripcion = e($incidencia['descripcion']);
    if ($incidencia['comentario'] !== null) {
        $descripcion .= '<br><small>Resolución: ' . e($incidencia['comentario']) . '</small>';
    }
    $acciones = '';
    // la coordinación: Empezar (hx-post a estado.php con el id y el estado en hx-vals; la respuesta es la fila nueva, que sustituye a esta: closest tr + outerHTML) o Resolver (hx-get a resolver.php: el formulario del comentario va a la ventana)
    $siguiente = $estado->siguiente();
    if ($usuario->esCoordinacion() && $siguiente === Estado::EnCurso) {
        $acciones .= "<button type=\"button\" hx-post=\"estado.php\" hx-vals='"
            . hxJson(['id' => $id, 'estado' => $siguiente->value]) . "'"
            . ' hx-target="closest tr" hx-swap="outerHTML">Empezar</button>';
    } elseif ($usuario->esCoordinacion() && $siguiente === Estado::Resuelta) {
        $acciones .= '<button type="button" hx-get="resolver.php?id=' . $id . '" hx-target="#resolver">Resolver</button>';
    }
    // botón Borrar solo si este usuario puede borrarla: hx-delete con el id en la URL, hx-confirm (el confirm() del navegador) y hx-swap="delete" (la fila desaparece)
    if ($usuario->puedeBorrar($incidencia)) {
        $acciones .= ' <button type="button" class="peligro" hx-delete="borrar.php?id=' . $id . '"'
            . ' hx-confirm="¿Seguro que quieres borrar la incidencia n.º ' . $id . '?"'
            . ' hx-target="closest tr" hx-swap="delete">Borrar</button>';
    }
    return '<tr id="inc-' . $id . '" class="estado-' . e($estado->value) . '">'
        . '<td>' . $id . '</td>'
        . '<td>' . e(fecha($incidencia['creada'])) . '</td>'
        . '<td>' . e($incidencia['aula']) . '</td>'
        . '<td>' . e($incidencia['equipo']) . '</td>'
        . '<td>' . $descripcion . '</td>'
        . '<td>' . e($incidencia['autor']) . '</td>'
        . '<td><span class="estado">' . e($estado->etiqueta()) . '</span></td>'
        . '<td class="acciones">' . $acciones . '</td></tr>';
}

// función filaNuevaFueraDeBanda(array $incidencia, Usuario $usuario): string -> la fila nueva, para ponerla la primera de la tabla (afterbegin:#cuerpo) fuera de banda
function filaNuevaFueraDeBanda(array $incidencia, Usuario $usuario): string
{
    // Un <tr> o un <tbody> sueltos detrás de un <form> no sobreviven al análisis del HTML (el navegador los
    // descarta): por eso van dentro de un <template>, como recomienda la documentación de htmx. Con
    // "afterbegin:#cuerpo" htmx mete el CONTENIDO del <tbody> (la fila) al principio de <tbody id="cuerpo">.
    return '<template><tbody hx-swap-oob="afterbegin:#cuerpo">' . filaIncidencia($incidencia, $usuario)
        . '</tbody></template>';
}

// función formularioNueva(array $aulas, array $valores = [], array $errores = []): string -> el formulario de alta (fNueva) con lo escrito y el error de cada campo
function formularioNueva(array $aulas, array $valores = [], array $errores = []): string
{
    // La página lo dibuja vacío; crear.php lo devuelve con los errores (422) o vacío otra vez (incidencia creada).
    // hx-target="this" + hx-swap="outerHTML": la respuesta sustituye al formulario entero.
    $valor = fn (string $campo): string => e(is_string($valores[$campo] ?? null) ? $valores[$campo] : '');
    $error = fn (string $campo): string => e($errores[$campo] ?? '');
    ob_start();
    ?>
    <form id="fNueva" class="formulario" hx-post="crear.php" hx-target="this" hx-swap="outerHTML">
        <label>Aula
            <select name="aula" id="nueva-aula" required>
                <option value="">-- elige el aula --</option>
                <?php foreach ($aulas as $id => $nombre): ?>
                    <option value="<?= $id ?>"<?= (string) $id === ($valores['aula'] ?? null) ? ' selected' : '' ?>><?= e($nombre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <span class="error" id="error-aula"><?= $error('aula') ?></span>
        <label>Equipo
            <input name="equipo" id="nueva-equipo" maxlength="40" required placeholder="PC-07, proyector, impresora..."
                   value="<?= $valor('equipo') ?>">
        </label>
        <span class="error" id="error-equipo"><?= $error('equipo') ?></span>
        <label>Descripción
            <textarea name="descripcion" id="nueva-descripcion" maxlength="500" rows="3" required
                      placeholder="Qué pasa, desde cuándo..."><?= $valor('descripcion') ?></textarea>
        </label>
        <span class="error" id="error-descripcion"><?= $error('descripcion') ?></span>
        <p><button>Registrar la incidencia</button></p>
    </form>
    <?php
    return (string) ob_get_clean();
}

// función formularioResolver(int $id, string $comentario = '', string $error = ''): string -> el formulario de la ventana para resolver (fResolver)
function formularioResolver(int $id, string $comentario = '', string $error = ''): string
{
    // resolver.php lo trae a la ventana (#resolver); estado.php lo devuelve con el error del comentario (422).
    // Al enviarlo, la respuesta correcta es la fila nueva: hx-target="#inc-2" + outerHTML, igual que Empezar.
    ob_start();
    ?>
    <form id="fResolver" class="formulario" hx-post="estado.php" hx-vals='<?= hxJson(['id' => $id, 'estado' => Estado::Resuelta->value]) ?>'
          hx-target="#inc-<?= $id ?>" hx-swap="outerHTML">
        <h2>Resolver la incidencia n.º <?= $id ?></h2>
        <label>Cómo se ha resuelto
            <textarea name="comentario" id="resolver-comentario" maxlength="300" rows="3" required><?= e($comentario) ?></textarea>
        </label>
        <span class="error" id="error-comentario"><?= e($error) ?></span>
        <p><button>Marcar como resuelta</button></p>
    </form>
    <?php
    return (string) ob_get_clean();
}
