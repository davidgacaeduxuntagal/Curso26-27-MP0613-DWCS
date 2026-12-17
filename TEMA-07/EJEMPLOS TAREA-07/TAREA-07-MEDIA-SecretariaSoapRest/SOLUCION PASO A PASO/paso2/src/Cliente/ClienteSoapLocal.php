<?php
/*
 * src/Cliente/ClienteSoapLocal.php — Un SoapClient que NO usa la red: pasa cada petición a un SoapServer creado en
 * el mismo proceso y devuelve su respuesta. Todo lo demás (construir el sobre con el WSDL, classmap, SoapFault,
 * trace...) lo hace el SoapClient de verdad.
 *
 * ¿Para qué? "php -S" atiende UNA petición cada vez: si la página del cliente llama con SoapClient al servicio
 * /soap del MISMO php -S, se queda esperando una respuesta que nunca llega. Con SERVICIO_LOCAL=1 (config.php) el
 * cliente usa esta clase y las pruebas funcionan con un solo servidor. Con Apache, o con el servicio en otro
 * php -S, no hace falta.
 */

// TODO: final class ClienteSoapLocal extends SoapClient: __doRequest() llama a handle() del SoapServer local
