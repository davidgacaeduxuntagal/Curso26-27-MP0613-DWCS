<?php
/*
 * 09-chat/vistas.php
 * Funciones de vista del chat. Las usan la página completa y las respuestas a htmx: un mensaje se pinta con el
 * mismo código al cargar la página y cuando llega por el sondeo.
 * TODO lo que escriben los usuarios (alias y textos) se escapa con e(): si alguien escribe
 * <img src=x onerror=alert(1)>, los demás ven ese texto, no una imagen que ejecuta JavaScript.
 */
declare(strict_types=1);

/** Un mensaje del chat. */
function vistaMensaje(array $m): string
{
    return '<div class="mensaje"><span class="hora">' . e($m['hora']) . '</span><strong>' . e($m['alias'])
        . ':</strong> ' . e($m['texto']) . "</div>\n";
}

/** Varios mensajes seguidos. */
function vistaMensajes(array $mensajes): string
{
    return implode('', array_map('vistaMensaje', $mensajes));
}

/**
 * El campo oculto con el id del último mensaje que tiene el navegador. El sondeo lo envía (hx-include="#desde")
 * para pedir solo los mensajes nuevos. Con $oob = true lleva hx-swap-oob="true": dentro de una respuesta,
 * htmx lo saca del resto y sustituye con él al elemento que tiene el mismo id (fuera del destino).
 */
function vistaDesde(int $ultimoId, bool $oob = false): string
{
    return '<input type="hidden" id="desde" name="desde" value="' . $ultimoId . '"'
        . ($oob ? ' hx-swap-oob="true"' : '') . ">\n";
}

/** Aviso de chat cerrado (lo añade al final de los mensajes la respuesta 286 que para el sondeo). */
function vistaChatCerrado(): string
{
    return '<p class="aviso">El chat está cerrado. Cuando se vuelva a abrir, recarga la página.</p>' . "\n";
}

/** Formulario para elegir el alias. */
function vistaAlias(string $valor = '', string $error = ''): string
{
    $csrf = e(tokenCsrf());
    $valor = e($valor);
    $error = $error !== '' ? '<p class="error">' . e($error) . '</p>' : '';
    // Mejora progresiva: action/method para que funcione sin JavaScript; con htmx, hx-post envía el formulario
    // por AJAX y la respuesta (el chat o el formulario con el error) sustituye al contenido de #app.
    return <<<HTML
        <form class="caja" action="alias.php" method="post" hx-post="alias.php" hx-target="#app">
            <input type="hidden" name="_csrf" value="$csrf">
            <label>¿Con qué alias quieres entrar en el chat?
                <input type="text" name="alias" value="$valor" required minlength="2" maxlength="20" autofocus>
            </label>
            <button>Entrar</button>
            $error
        </form>
        HTML;
}

/** El chat: mensajes, sondeo, formulario de envío y botones. */
function vistaChat(string $alias, array $chat): string
{
    $csrf = e(tokenCsrf());
    $mensajes = array_slice($chat['mensajes'], -50);
    ob_start();
    ?>
    <div>Has entrado como <strong><?= e($alias) ?></strong>.
        <form class="en-linea" action="salir.php" method="post" hx-post="salir.php">
            <input type="hidden" name="_csrf" value="<?= $csrf ?>">
            <button class="secundario">Salir</button>
        </form>
    </div>
    <?php if ($chat['abierto']): ?>
        <!-- El sondeo ("polling"): cada 2 s, y también en cuanto alguien de esta página envía un mensaje
             (evento mensajeEnviado, que lanza el servidor con la cabecera HX-Trigger), se pide
             nuevos.php?desde=N. Las respuestas se AÑADEN al final (beforeend) y se baja hasta el final
             (scroll:bottom). Respuesta 204 = nada nuevo (htmx no toca nada); 286 = parar el sondeo. -->
        <div id="mensajes" class="chat"
             hx-get="nuevos.php"
             hx-trigger="every 2s, mensajeEnviado from:body"
             hx-include="#desde"
             hx-swap="beforeend scroll:bottom">
            <?= vistaMensajes($mensajes) ?>
        </div>
    <?php else: ?>
        <div id="mensajes" class="chat"><?= vistaMensajes($mensajes) . vistaChatCerrado() ?></div>
    <?php endif; ?>
    <?= vistaDesde($chat['ultimo_id']) ?>

    <!-- Enviar: hx-post y hx-swap="none" (la respuesta es un 204 vacío: los mensajes los trae el sondeo).
         hx-on::after-request se ejecuta al terminar la petición: si fue bien, vacía el formulario. Si el
         servidor responde con un error (4xx), htmx no intercambia nada y lanza htmx:responseError: con
         hx-on::response-error se escribe el texto del error en #error-envio. -->
    <form action="enviar.php" method="post"
          hx-post="enviar.php" hx-swap="none"
          hx-on::before-request="document.getElementById('error-envio').textContent = ''"
          hx-on::after-request="if (event.detail.successful) this.reset()"
          hx-on::response-error="document.getElementById('error-envio').textContent = event.detail.xhr.responseText">
        <input type="hidden" name="_csrf" value="<?= $csrf ?>">
        <input type="text" name="texto" placeholder="Escribe un mensaje..." size="50" required
               maxlength="<?= MAX_LONGITUD ?>" autocomplete="off" <?= $chat['abierto'] ? 'autofocus' : 'disabled' ?>>
        <button<?= $chat['abierto'] ? '' : ' disabled' ?>>Enviar</button>
        <span id="error-envio" class="error"></span>
    </form>
    <noscript><p class="nota">Sin JavaScript, recarga la página para ver los mensajes nuevos.</p></noscript>

    <!-- Para probar el 286: cualquiera puede cerrar el chat (en una aplicación real, solo quien modere).
         hx-vals añade el parámetro abierto=0 / abierto=1 a la petición. -->
    <p class="nota">
        <?php if ($chat['abierto']): ?>
            <button class="secundario" hx-post="estado.php" hx-vals='{"abierto": "0"}' hx-swap="none">Cerrar el chat</button>
        <?php else: ?>
            <button class="secundario" hx-post="estado.php" hx-vals='{"abierto": "1"}' hx-swap="none">Abrir el chat</button>
        <?php endif; ?>
    </p>
    <?php
    return (string) ob_get_clean();
}

/** Página completa con el contenido dado dentro de <main id="app">. */
function vistaPagina(string $contenido): string
{
    // hx-headers en el <body>: TODAS las peticiones de htmx de la página (que lo heredan) llevan la cabecera
    // X-CSRF-Token. El JSON va entre comillas simples y json_encode + e() lo dejan bien escapado.
    $cabecera = e(json_encode(['X-CSRF-Token' => tokenCsrf()], JSON_THROW_ON_ERROR));
    return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Chat con htmx</title>
            <link rel="stylesheet" href="estilos.css">
            <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
            <script src="js/htmx.min.js"></script>
        </head>
        <body hx-headers='$cabecera'>
        <h1>Chat de BK Programación (htmx)</h1>
        <main id="app">
        $contenido
        </main>
        </body>
        </html>
        HTML;
}
