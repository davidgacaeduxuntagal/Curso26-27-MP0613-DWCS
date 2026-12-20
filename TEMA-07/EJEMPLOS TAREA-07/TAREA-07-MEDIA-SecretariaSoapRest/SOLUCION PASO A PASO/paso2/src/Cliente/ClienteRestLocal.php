<?php
/*
 * src/Cliente/ClienteRestLocal.php — El mismo cliente REST, pero sin red: en lugar de cURL, pasa la petición a
 * ApiRest::atender() en el mismo proceso (la misma idea que ClienteSoapLocal, por el mismo motivo: php -S atiende
 * una petición cada vez). Se usa con SERVICIO_LOCAL=1.
 */

// TODO: final class ClienteRestLocal extends ClienteRest: enviar() llama a ApiRest::atender()
