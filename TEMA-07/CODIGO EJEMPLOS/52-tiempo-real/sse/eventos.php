<?php
/*
 * 52-tiempo-real/sse/eventos.php
 *  Server-Sent Events (SSE): el servidor ENVÍA avisos al navegador por una respuesta HTTP normal que no
 *  se cierra enseguida (Content-Type: text/event-stream). Cada evento es un bloque de texto:
 *      id: 7
 *      event: listo
 *      data: {"pedido":23,"mesa":4}
 *      (línea en blanco)
 *  En el navegador, new EventSource('eventos.php') recibe los eventos y, si se corta la conexión,
 *  VUELVE A CONECTAR SOLO enviando la cabecera Last-Event-ID con el último id que recibió: así el
 *  servidor solo le manda lo que se perdió. Es unidireccional (servidor -> navegador), pero es HTTP puro:
 *  funciona con PHP, Apache y php -S sin nada más.
 *
 *  OJO con php -S: atiende UNA petición cada vez. Si esta respuesta se quedara abierta un minuto, la
 *  página no podría publicar nada mientras tanto. Por eso aquí se envía lo pendiente, se espera como
 *  mucho SSE_SEGUNDOS (por defecto 0) y se cierra con "retry: 2000": el navegador vuelve a preguntar a
 *  los 2 s. Con Apache (varios procesos) se puede poner SSE_SEGUNDOS=30 y la conexión dura más.
 */
declare(strict_types=1);

require_once __DIR__ . '/../../09-comun-api/utilidades.php';

header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no');                          // que nginx no guarde la respuesta en su búfer

$fichero = rutaDatos('pedidos-listos.json');
$ultimo = (int) ($_SERVER['HTTP_LAST_EVENT_ID'] ?? $_GET['desde'] ?? 0);
$segundos = (int) (getenv('SSE_SEGUNDOS') ?: 0);
$fin = time() + $segundos;

echo "retry: 2000\n\n";                                   // si se corta, reconectar a los 2 segundos
do {
    $eventos = is_file($fichero) ? json_decode((string) file_get_contents($fichero), true) : [];
    foreach ($eventos as $evento) {
        if ($evento['id'] > $ultimo) {
            echo "id: {$evento['id']}\n";
            echo "event: {$evento['tipo']}\n";
            echo 'data: ' . json_encode($evento['datos'], JSON_UNESCAPED_UNICODE) . "\n\n";
            $ultimo = $evento['id'];
        }
    }
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();                                              // enviar YA lo escrito, sin esperar al final
    if (time() >= $fin || connection_aborted()) {
        break;
    }
    sleep(1);
} while (true);
