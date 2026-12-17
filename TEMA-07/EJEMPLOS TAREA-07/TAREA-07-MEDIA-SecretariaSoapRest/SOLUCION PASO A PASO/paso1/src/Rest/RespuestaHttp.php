<?php
/*
 * src/Rest/RespuestaHttp.php — Una respuesta HTTP preparada pero todavía NO enviada (código, cabeceras y cuerpo).
 * Así ApiRest no escribe nada por su cuenta: public/index.php la envía con enviar() y el cliente local de las
 * pruebas (ClienteRestLocal) la lee sin que pase por la red.
 */

// TODO: final class RespuestaHttp: estado, cuerpo y cabeceras (readonly)
    // TODO: public static function json(int $estado, mixed $datos, array $cabeceras = []): self -> application/json
    // TODO: public static function problema(int $estado, string $titulo, string $detalle, ...): self -> application/problem+json
    // TODO: public function enviar(): void -> http_response_code, header() de cada cabecera y echo del cuerpo
