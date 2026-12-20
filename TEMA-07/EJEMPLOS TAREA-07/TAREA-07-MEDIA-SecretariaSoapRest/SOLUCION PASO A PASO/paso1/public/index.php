<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-07 MEDIA: Notas para las familias (la secretaría del IES de Rodeira por SOAP y por REST)
 *  - Controlador frontal: TODAS las peticiones entran por aquí y se reparten según la ruta:
 *        /api/v1/...  la API REST (src/Rest)
 *        /soap        el servicio SOAP (src/Soap y notas.wsdl): GET /soap?wsdl da el WSDL
 *        lo demás     la web de las familias (cliente.php), que es un CLIENTE de uno de los dos servicios
 *  - Los dos servicios publican la MISMA capa de servicio (src/ServicioNotas.php): cambia el "envoltorio".
 *  - Arrancar: php -S localhost:8000 -t public public/index.php      (y abrir http://localhost:8000)
 */

// TODO: dejar que php -S sirva los ficheros que existen (estilos.css)

// TODO: cargar la configuración, el autoload y las funciones, y averiguar la ruta pedida

// TODO: /api/v1/...: la API REST atiende la petición (sin /api/v1) y envía la respuesta

// TODO: /soap: GET ?wsdl → el WSDL con la dirección de ESTE servidor; POST → un sobre SOAP (handle)

// TODO: el resto de rutas son la web de las familias (el cliente)
