<?php
/*
 * ClienteSoapLocal.php — Cliente SOAP para probar la página con el servidor integrado de PHP (php -S).
 *  Este fichero SE DA HECHO: no es parte de lo que hay que programar.
 *
 *  El problema: php -S atiende las peticiones DE UNA EN UNA. Mientras atiende index.php, la llamada del
 *  SoapClient a servidor.php (del mismo php -S) se queda en la cola... esperando a que termine index.php,
 *  que a su vez espera la respuesta. Con Apache (XAMPP) no pasa: atiende varias peticiones a la vez.
 *
 *  La solución para probar: un SoapClient que, en lugar de enviar la petición por HTTP, se la pasa a un
 *  SoapServer creado en el mismo proceso. Todo lo demás (construir el sobre, interpretar la respuesta,
 *  lanzar SoapFault, trace...) lo hace el SoapClient de verdad. Se activa con la variable de entorno
 *  SOAP_LOCAL=1 (mira crearCliente() en funciones.php).
 */
// TODO: tipos estrictos

// TODO: class ClienteSoapLocal extends SoapClient (se da hecha): __doRequest() pasa la petición a un SoapServer de este mismo proceso
