<?php
/*
 * 53-webhooks/webhooks.php
 *  WEBHOOKS, LA API AL REVÉS: firmar y verificar (HMAC-SHA256 con instante), recibir sin repetir
 *  (idempotencia) y enviar con reintentos espaciados.
 *  Clases y funciones: hash_hmac, hash_equals, json_encode, json_decode
 *  Ejecutar: php webhooks.php. No usa la red.
 *
 *  Un WEBHOOK es una "API al revés": en lugar de que nosotros preguntemos a otro servicio si ha pasado
 *  algo, ese servicio nos hace un POST a una URL nuestra cuando pasa (el pago se ha completado, han
 *  reservado mesa desde otra web...). Como cualquiera podría hacer ese POST, el mensaje va FIRMADO.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; F11 en firmarWebhook() y verificarWebhook().
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

const SECRETO_WEBHOOK = 'whsec_baio_3f9a1c7e';                       // lo comparten la pasarela y el bar
$ahora = 1792742400;                                                  // 23/10/2026 10:00 (fijo)

// ---------------------------------------------------------------------------------------------
// Firmar un webhook — HMAC-SHA256 de "instante.cuerpo" con un secreto compartido
// ENLACE: https://www.php.net/manual/es/function.hash-hmac.php
// ENLACE: https://docs.stripe.com/webhooks#verify-manually (el esquema que usa Stripe)
// ENUNCIADO EJEMPLO: la pasarela de pago avisa al bar de que el pedido 1042 está pagado.
// NOTA: la firma va en una cabecera (X-Baio-Firma: t=instante,v1=firma). Incluir el instante impide
//       "repetir" un mensaje viejo capturado (ataque de repetición o replay).
// ---------------------------------------------------------------------------------------------
titulo('Firmar');
function firmarWebhook(string $cuerpo, string $secreto, int $instante): string
{
    $firma = hash_hmac('sha256', "$instante.$cuerpo", $secreto);
    return "t=$instante,v1=$firma";
}
$cuerpo = json_encode(['id' => 'evt_7781', 'tipo' => 'pago.completado', 'datos' => ['pedido' => 1042, 'importe' => 38.5]]);
$cabecera = firmarWebhook($cuerpo, SECRETO_WEBHOOK, $ahora);
ver('cuerpo', $cuerpo);                                      // "{"id":"evt_7781","tipo":"pago.completado","datos":{"pedido":1042,"importe":38.5}}"
ver('X-Baio-Firma', $cabecera);                              // "t=1792742400,v1=c0e91bbcb7bc180395acc83a44b4308fefd8d7a04f03abb50eb8894164b314d5"

// ---------------------------------------------------------------------------------------------
// Verificar un webhook — Con el cuerpo TAL CUAL llega, hash_equals y tolerancia de tiempo
// ENLACE: https://www.php.net/manual/es/function.hash-equals.php
// ENUNCIADO EJEMPLO: recibir.php del bar comprueba que el aviso viene de verdad de la pasarela.
// NOTA: se firma el texto EXACTO recibido (file_get_contents('php://input')). Si se decodifica y se
//       vuelve a codificar el JSON, los bytes cambian (espacios, orden, \u00e1...) y la firma no coincide.
// ---------------------------------------------------------------------------------------------
titulo('Verificar');
function verificarWebhook(string $cuerpo, string $cabecera, string $secreto, int $ahora, int $tolerancia = 300): string
{
    if (!preg_match('/^t=(\d+),v1=([0-9a-f]{64})$/', $cabecera, $m)) {
        return 'cabecera mal formada';
    }
    [, $instante, $firma] = $m;
    if (abs($ahora - (int) $instante) > $tolerancia) {
        return 'demasiado antiguo (¿repetición?)';
    }
    $esperada = hash_hmac('sha256', "$instante.$cuerpo", $secreto);
    return hash_equals($esperada, $firma) ? 'válido' : 'firma incorrecta';
}
ver('auténtico', verificarWebhook($cuerpo, $cabecera, SECRETO_WEBHOOK, $ahora + 2)); // "válido"
$falso = str_replace('38.5', '0.01', $cuerpo);
ver('importe cambiado', verificarWebhook($falso, $cabecera, SECRETO_WEBHOOK, $ahora + 2)); // "firma incorrecta"
ver('el mismo, una hora después', verificarWebhook($cuerpo, $cabecera, SECRETO_WEBHOOK, $ahora + 3600)); // "demasiado antiguo (¿repetición?)"
$reCodificado = json_encode(json_decode($cuerpo, true), JSON_PRETTY_PRINT);
ver('JSON vuelto a codificar', verificarWebhook($reCodificado, $cabecera, SECRETO_WEBHOOK, $ahora + 2)); // "firma incorrecta"

// ---------------------------------------------------------------------------------------------
// Recibir bien — Idempotencia (el mismo evento puede llegar dos veces) y responder rápido
// ENLACE: https://docs.github.com/es/webhooks/using-webhooks/best-practices-for-using-webhooks
// ENUNCIADO EJEMPLO: la pasarela no recibió nuestro 200 a tiempo y reenvía el aviso.
// NOTA: guardar los id de evento ya procesados y no repetir la acción (no marcar dos veces el pedido
//       como pagado ni mandar dos correos). Responder 2xx enseguida y hacer el trabajo pesado después
//       (en una cola): si tardamos, el emisor da el envío por fallido y reintenta.
// ---------------------------------------------------------------------------------------------
titulo('Recibir');
$procesados = [];
$cola = [];
$recibir = function (string $cuerpo, string $cabecera) use (&$procesados, &$cola, $ahora): int {
    if (verificarWebhook($cuerpo, $cabecera, SECRETO_WEBHOOK, $ahora) !== 'válido') {
        return 401;
    }
    $evento = json_decode($cuerpo, true);
    if (isset($procesados[$evento['id']])) {
        return 200;                                                   // ya lo teníamos: OK sin hacer nada
    }
    $procesados[$evento['id']] = true;
    $cola[] = $evento;                                                // el trabajo de verdad, después
    return 202;                                                       // Accepted: recibido, se procesará
};
ver('primera entrega', $recibir($cuerpo, $cabecera));        // 202
ver('reenvío', $recibir($cuerpo, $cabecera));                // 200
ver('falsificado', $recibir($falso, $cabecera));             // 401
ver('eventos en la cola', count($cola));                     // 1

// ---------------------------------------------------------------------------------------------
// Enviar webhooks — Nuestra API avisa a sus suscriptores (con reintentos espaciados)
// ENLACE: https://www.svix.com/resources/webhook-best-practices/retries/
// ENUNCIADO EJEMPLO: cuando cambia un precio, la API de la carta avisa a la web del hotel.
// NOTA: si el receptor no responde 2xx se reintenta más tarde y cada vez más espaciado (1 min, 5 min,
//       30 min, 2 h...). Pasados varios fallos se desactiva la suscripción y se avisa al dueño.
// ---------------------------------------------------------------------------------------------
titulo('Enviar');
function prepararEnvio(array $evento, string $secreto, int $instante): array
{
    $cuerpo = json_encode($evento, JSON_UNESCAPED_UNICODE);
    return [
        'cabeceras' => ['Content-Type' => 'application/json', 'X-Baio-Firma' => firmarWebhook($cuerpo, $secreto, $instante)],
        'cuerpo' => $cuerpo,
    ];
}
$envio = prepararEnvio(['id' => 'evt_9001', 'tipo' => 'plato.precio_cambiado', 'datos' => ['plato' => 1, 'precio' => 15.0]], SECRETO_WEBHOOK, $ahora);
ver('cuerpo enviado', $envio['cuerpo']);                     // "{"id":"evt_9001","tipo":"plato.precio_cambiado","datos":{"plato":1,"precio":15}}"
ver('el hotel lo acepta', verificarWebhook($envio['cuerpo'], $envio['cabeceras']['X-Baio-Firma'], SECRETO_WEBHOOK, $ahora + 1)); // "válido"
$esperas = [60, 300, 1800, 7200, 43200];                              // segundos entre reintentos
ver('reintentos (minutos)', array_map(fn($s) => $s / 60, $esperas)); // [1, 5, 30, 120, 720]

