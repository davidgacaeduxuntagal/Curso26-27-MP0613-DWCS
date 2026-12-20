<?php
/*
 * 10-jaxon-chat/public/index.php
 * Un chat sencillo con Jaxon: los mensajes se guardan en un fichero del servidor (../datos/chat.log) y cada
 * navegador pide el contenido cada 2 segundos con setInterval (a esto se le llama "polling").
 *
 *  - enviarMensaje($mensaje) añade una línea al fichero y responde con el chat actualizado.
 *  - getLogDelChat() responde con las últimas líneas del fichero, que se colocan en el <div id="cajaDeChat">.
 *  - Las dos funciones son void: escriben sus órdenes en la respuesta de Jaxon (jaxon()->getResponse()); por eso
 *    pueden compartir ponerElChat(), que añade a esa misma respuesta la orden de rellenar la caja.
 *  - Los mensajes los escriben otros usuarios: antes de meterlos en innerHTML se escapan con htmlspecialchars()
 *    (strip_tags no basta: deja pasar, por ejemplo, un "<" suelto o comillas en atributos).
 *  - El fichero está fuera de public/ (no se puede descargar desde el navegador) y se usa __DIR__ para su ruta.
 *    FILE_APPEND | LOCK_EX: añade al final y bloquea el fichero mientras escribe (dos usuarios a la vez no
 *    mezclan sus líneas).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/10-jaxon-chat/public/  en DOS ventanas (o dos navegadores) y escribe en una.
 * El servidor necesita permiso de escritura en la carpeta datos/ (en Linux, el usuario del servidor web).
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;

const FICHERO_CHAT = __DIR__ . '/../datos/chat.log';
const LINEAS_VISIBLES = 50;

// 1. El objeto Jaxon
$jaxon = jaxon();
// Para usar una copia local de la librería JavaScript (la carpeta dist de jaxon-js 5, con jaxon.core.js y
// libs/chibi/chibi.js) en lugar del CDN:
// $jaxon->setOption('js.lib.uri', '/js');

/** Añade a la respuesta la orden de colocar en la caja del chat las últimas líneas del fichero, escapadas. */
function ponerElChat(): void
{
    $lineas = is_file(FICHERO_CHAT) ? file(FICHERO_CHAT, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
    $lineas = array_slice($lineas, -LINEAS_VISIBLES);
    $html = implode('<br>', array_map(fn(string $l) => htmlspecialchars($l, ENT_QUOTES, 'UTF-8'), $lineas));

    jaxon()->getResponse()->assign('cajaDeChat', 'innerHTML', $html);
}

// 2. La función que guarda un mensaje nuevo
function enviarMensaje(mixed $mensaje): void
{
    // Una sola línea (sin saltos), sin espacios sobrantes y de 200 caracteres como mucho
    $mensaje = is_string($mensaje) ? trim(preg_replace('/\s+/u', ' ', $mensaje) ?? '') : '';
    $mensaje = mb_substr($mensaje, 0, 200);
    if ($mensaje !== '') {
        file_put_contents(FICHERO_CHAT, date('H:i') . ' ' . $mensaje . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
    ponerElChat();     // así quien escribe ve su mensaje sin esperar al siguiente "polling"
}

// 3. La función que envía el contenido del chat
function getLogDelChat(): void
{
    ponerElChat();
}

// 4. Registrar las funciones y 5. procesar la petición AJAX antes de escribir nada
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'enviarMensaje');
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'getLogDelChat');
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();
    }
} catch (Throwable $ex) {               // función o método que no existe, parámetro de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat con Jaxon</title>
    <style>
        #cajaDeChat { border: 1px solid #999; height: 15rem; overflow-y: auto; padding: .5rem; margin-bottom: .5rem; }
    </style>
</head>
<body>
<h1>Chat de BK Programación</h1>
<div id="cajaDeChat"></div>
<form onsubmit="return enviar();">
    <input type="text" id="entrada" placeholder="Escribe un mensaje..." size="50" maxlength="200" autocomplete="off">
    <button type="submit">Enviar</button>
</form>

<script>
    // Envía el mensaje al servidor con la función que ha creado Jaxon y vacía la caja de texto
    function enviar() {
        const entrada = document.getElementById('entrada');
        jaxon_enviarMensaje(entrada.value);
        entrada.value = '';
        return false;                      // evita el envío normal del formulario
    }
</script>
<?php
// 6. El JavaScript de Jaxon (antes de usar jaxon_getLogDelChat)
echo $jaxon->getJs();
echo $jaxon->getScript();
?>
<script>
    // 7. Pedir el chat al cargar la página y después cada 2 segundos
    jaxon_getLogDelChat();
    setInterval(jaxon_getLogDelChat, 2000);
</script>
</body>
</html>
