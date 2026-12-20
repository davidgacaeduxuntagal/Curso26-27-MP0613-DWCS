# Ejemplos de tarea: Web APIs (servicios web SOAP y REST)

Cinco tareas de ejemplo, de menos a más, sobre los contenidos de los apuntes: **XML** con SimpleXML, servicios
**SOAP** sin WSDL y con WSDL (`SoapServer`, `SoapClient`, tipos complejos con `classmap`, `SoapFault`) y **APIs
REST** (controlador frontal, códigos de estado, `application/problem+json`, CORS, caché, autenticación con token,
paginación, concurrencia con ETag, OpenAPI y clientes con `fetch` y cURL).

| Carpeta | Nivel | Contenidos principales |
|---|---|---|
| [`TAREA-07-BASICA-CambioDivisasXml`](TAREA-07-BASICA-CambioDivisasXml/ENUNCIADO.md) | Básico | **XML + SOAP sin WSDL.** Conversor de divisas de la oficina Erasmus+ con los cambios oficiales del BCE: SimpleXML con espacios de nombres (`registerXPathNamespace`, `children()`, `attributes()`), `SoapServer(null, ['uri' => …])` con `setClass`, `SoapFault` Client/Server, cliente `SoapClient` sin WSDL y los sobres SOAP a la vista con `trace`. Funciona sin red con una copia real del XML. |
| [`TAREA-07-BASICA-SoapCartaBaio`](TAREA-07-BASICA-SoapCartaBaio/ENUNCIADO.md) | Básico | **SOAP con WSDL escrito a mano.** La carta del Bar Baio para una empresa de reparto: `types` con XML Schema (`Plato` y sus listas), `message`, `portType`, `binding` y `service`; `classmap` en el servidor y en el cliente, `SOAP_SINGLE_ELEMENT_ARRAYS`, `__getFunctions()` / `__getTypes()` y `soap:address` calculada. |
| [`TAREA-07-BASICA-ApiHorariosBus`](TAREA-07-BASICA-ApiHorariosBus/ENUNCIADO.md) | Básico | **Primera API REST (solo lectura).** Horarios del autobús urbano como datos abiertos: controlador frontal con rutas por expresiones regulares, JSON y `problem+json` (400, 404, 405 + `Allow`), `OPTIONS`, `HEAD`, CORS, `Cache-Control`, cliente con `fetch` y `openapi.yaml`. |
| [`TAREA-07-MEDIA-ApiPrestamosPortatiles`](TAREA-07-MEDIA-ApiPrestamosPortatiles/ENUNCIADO.md) | Medio | **API REST CRUD completa.** Préstamos de los carros de portátiles del instituto con SQLite y capas (`src/` con PSR-4): tokens Bearer, 401/403, 415, 422 con errores por campo, 409, 201 + `Location`, filtros, orden y paginación (`X-Total-Count`, `Link`), ETag / `If-None-Match` (304) e `If-Match` (412, 428), OpenAPI y un cliente PHP con cURL. |
| [`TAREA-07-MEDIA-SecretariaSoapRest`](TAREA-07-MEDIA-SecretariaSoapRest/ENUNCIADO.md) | Medio | **El mismo servicio por SOAP y por REST.** Notas del alumnado para las familias sobre una capa de servicio común (PDO): WSDL con tipos complejos y `SoapFault` con códigos propios, API REST con Bearer y `problem+json`, y un cliente que puede usar cualquiera de los dos y compara los mensajes. Base de datos `t07_secretaria`. |

Cada tarea incluye:

- `ENUNCIADO.md`: caso práctico, requisitos numerados (R1, R2…), pistas, ampliaciones y criterios de puntuación sobre 10;
- `Requisitos.md`: requisitos funcionales y no funcionales con sus criterios de aceptación;
- `SOLUCION-01/`: la solución completa, con un `README.md` que explica el enfoque y cómo instalarla y probarla;
- `SOLUCION PASO A PASO/`: la construcción de la solución en 4 pasos (básicas) o 6 (medias). El **paso 1** solo
  tiene la descomposición del problema en comentarios `TODO`; cada paso añade una idea; el **último paso es la
  solución completa**. Para ver qué añade cada paso, desde la carpeta de la tarea:

  ```
  git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
  ```

**Probar un cliente y un servicio a la vez.** El servidor de desarrollo de PHP (`php -S`) atiende una petición cada
vez, así que una página que llama a un servicio del **mismo** servidor se queda esperando. Hay dos soluciones, que
explican los README: arrancar el servicio y el cliente en dos puertos distintos (`php -S 127.0.0.1:8000` y
`php -S 127.0.0.1:8001`), o usar Apache (XAMPP). Las pruebas automáticas usan además un cliente "local" que pasa la
petición al servidor dentro del mismo proceso. Usa `127.0.0.1` en vez de `localhost`: en Windows, `localhost` puede
retrasar cada llamada unos 2 segundos.

Las tareas con base de datos traen su `.sql` (se puede ejecutar varias veces). Las que usan Composer no incluyen
`vendor/`: ejecuta `composer install` antes de probarlas.

Todas las soluciones y todos los pasos se han probado automáticamente con PHP 8.2 (y MariaDB 10.4 o SQLite), con
entradas malintencionadas incluidas.
