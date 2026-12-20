# Ejemplos de código: Web APIs (servicios web SOAP y REST)

Código de los apuntes, probado con PHP 8.2 (XAMPP del aula, extensiones `soap`, `curl`, `openssl` y `pdo_sqlite`)
y MariaDB 10.4. Las carpetas siguen el orden de los apuntes: **01-09** qué es una API web y HTTP (con las piezas
comunes de `09-comun-api`), **10-22** XML y servicios **SOAP**, **30-41** APIs **REST** y **50-54** otros estilos
(GraphQL, gRPC, tiempo real, webhooks) y cómo elegir. Las dos páginas con AJAX (`21-tienda-jaxon-soap` y
`39-cliente-jaxon`) usan **Jaxon 5** (`jaxon-php/jaxon-core` 5.8, PHP 8.1 o posterior) y traen su `vendor/`.

## Antes de empezar

### Ejemplos de XML y SOAP (10 a 22)

1. **Extensión SOAP**: comprueba que está activa (`php -m` debe listar `soap`; en `php.ini`, `extension=soap`).
2. **Base de datos** (carpetas 16, 20, 21 y 22): carga los scripts de `datos/` (`proyecto.sql`, `datosProyecto.sql` y
   `usuarios.sql`). Si tu MySQL / MariaDB no usa el puerto 3306, cámbialo en la conexión del ejemplo.
3. **Internet** (carpetas 11 a 14): usan servicios públicos reales (Universidad de Alicante y Banco Central de
   Armenia). Sin conexión avisan y terminan; en la carpeta `datos/` de cada una hay el WSDL y respuestas reales
   guardadas para ver el formato sin red.
4. **Caché del WSDL**: todos los ejemplos usan `'cache_wsdl' => WSDL_CACHE_NONE` para que los cambios en un WSDL se
   noten al momento (por defecto PHP guarda una copia durante un día: `soap.wsdl_cache_enabled`).
5. **Servicio y cliente, en dos servidores.** El servidor integrado de PHP (`php -S`) atiende las peticiones **de una
   en una**: si una página llama a un servicio del mismo `php -S`, se queda esperando para siempre. Arranca el
   servicio y el cliente en puertos distintos (dos terminales), por ejemplo:

   ```bash
   cd 20-servicio-tienda && php -S 127.0.0.1:8000 -t servidorSoap     # el servicio
   cd 21-tienda-jaxon-soap && php -S 127.0.0.1:8001 -t public         # la página que lo usa
   ```

   Los clientes "de terminal" (`php cliente.php`) no tienen ese problema. Con Apache (XAMPP) no pasa, pero hay que
   cambiar las direcciones (`http://localhost/<carpeta>/...`). Usa `127.0.0.1` mejor que `localhost`: en Windows,
   `localhost` prueba antes IPv6 y cada llamada tarda unos 2 segundos más.
   Otra opción, para depurar paso a paso o para pruebas automáticas, es el `ClienteSoapLocal` de la carpeta 18: un
   `SoapClient` que entrega la petición a un `SoapServer` del mismo script, sin HTTP.
6. **HTTPS**: PHP comprueba el certificado de los servicios `https://` con las autoridades de `openssl.cafile`
   (y `curl.cainfo` para cURL) del `php.ini`. Si sale "certificate verify failed", descarga un `cacert.pem` actual
   (https://curl.se/ca/cacert.pem) y apunta esas dos directivas a él. **No desactives la verificación**
   (`verify_peer => false`).
7. Los proyectos con Composer (13, 14, 17, 20 y 21) incluyen `vendor/` (sin las carpetas de pruebas de las
   librerías); si lo borras, `composer install`.

### Ejemplos de HTTP, REST y otros estilos (01 a 09 y 30 a 54)

1. Base de datos: los ejemplos de la API de la tienda (31 a 40) usan la base de datos `proyecto` con su tabla
   `usuarios`. Créala con los scripts de `datos/` en este orden: `proyecto.sql`, `datosProyecto.sql` y
   `usuarios.sql` (usuarios de prueba **admin / secreto**, rol admin, y **gestor / pass**, rol gestor). Si tu MariaDB
   no usa el puerto 3306, define la variable de entorno `DB_PUERTO` (o cambia el valor por defecto en
   `32-api-tienda/src/Conexion.php` y `31-rest-primera-api/index.php`). Los ejemplos de terminal que cambian datos
   lo hacen dentro de una transacción que se deshace al terminar, o lo dejan todo como estaba.
2. Copia toda la carpeta `CODIGO EJEMPLOS` (los ejemplos usan `09-comun-api`). Los ejemplos de terminal se
   ejecutan con `php fichero.php` (mejor con el depurador de VS Code, paso a paso: los comentarios a la derecha
   dicen el resultado esperado). Las aplicaciones web se arrancan con el servidor de PHP en el puerto que indica la
   tabla; `php -S` atiende **una petición cada vez**, por eso un cliente y la API que usa van en servidores
   distintos (los ejemplos de terminal los arrancan solos en segundo plano con `servidorLocal()`).
3. Composer: `09-comun-api`, `32-api-tienda` y `39-cliente-jaxon` incluyen `vendor/` (funcionan sin instalar nada;
   si lo borras: `composer install`). Los secretos van en `claves.php` (no se sube al repositorio; plantilla en
   `claves.ejemplo.php`): `32-api-tienda` (clave de los tokens JWT y huellas de las claves de API) y
   `39-cliente-jaxon` (URL de la API y clave de API de la web).
4. Internet: lo necesitan `01-open-meteo` (si no hay, lo dice y enseña la respuesta guardada en `datos/`), el bloque
   "gRPC real" de `51-grpc/grpc.php` (grpcb.in) y, en el navegador, Swagger UI (`docs.html`) y la librería
   JavaScript de Jaxon 5 (`jaxon.core.js` y `chibi.js`), que se cargan de una CDN.

## Contenido

### Qué es una API web y HTTP

| Carpeta | Contenido | Arrancar | Apartado |
|---|---|---|---|
| `01-open-meteo` | La API de Open-Meteo mirada como API REST: `1-file-get-contents.php` (URL y parámetros, código de estado, cabeceras, el 400 con `ignore_errors`), `2-curl.php` (cURL: cabeceras, compresión, tiempos máximos, error HTTP frente a fallo de red), `peticiones.http`, respuestas reales en `datos/` | `php 2-curl.php` | 1.3 y 2.7 |
| `02-http-mensajes` | `http-mensajes.php`: petición y respuesta como objetos, métodos seguros e idempotentes, códigos de estado, cabeceras, negociación de contenido | `php http-mensajes.php` | 2.1 a 2.5 |
| `03-http-en-php` | `eco.php` (servidor que cuenta lo que recibe PHP) y `cliente-eco.php` (GET, POST con formulario y con JSON, PUT, DELETE, HEAD, códigos, tiempo máximo) | `php cliente-eco.php` | 2.6 y 2.7 |
| `09-comun-api` | Piezas comunes: mini framework para APIs `src/Api` (Peticion, Respuesta, ErrorHttp con Problem Details, Router, Middleware, Jwt, ClienteRest, Grpc, WebSocket), la carta del Bar Baio `src/Baio` (SQLite, REST, GraphQL, gRPC), `proto/`, `utilidades.php` (`ver`, `pedir`, `servidorLocal`, `apiTiendaDePrueba`) y `vendor/` (webonyx/graphql-php, google/protobuf, symfony/yaml) | — | 10 a 16 |

### XML y servicios web SOAP

| Carpeta | Contenido | Apartado de los apuntes |
|---|---|---|
| `10-xml-simplexml` | XML con SimpleXML: leer (`prueba1`), recorrer, atributos y XPath (`prueba2`), crear con SimpleXML y DOM (`prueba3`), errores con `libxml_use_internal_errors` (`prueba4`), espacios de nombres en un mensaje SOAP (`prueba5`) | 3 |
| `11-soap-cliente-universidad` | Primer cliente con WSDL: titulaciones de la Universidad de Alicante (`probarClienteSoap.php`), `__getFunctions()`, `__getTypes()`, `trace` y `__getLastRequest()`..., página `titulaciones.php` | 6.1 y 6.2 |
| `12-soap-cliente-divisas` | Banco Central de Armenia: el campo `any` (XML dentro de la respuesta) leído con SimpleXML; tipos de cambio del día con `SOAP_SINGLE_ELEMENT_ARRAYS` | 6.3 |
| `13-clases-desde-wsdl` | Generar las clases del cliente a partir del WSDL con `wsdltophp/packagegenerator` (`public/generar.php`) y usarlas (`public/titulaciones2025.php`) | 6.5 |
| `14-ejercicio-divisas` | Ejercicio resuelto: conversor de euros a otras divisas con clases generadas (`public/formulario.php`, `src/ConversorDivisas.php`) | 6.5 (ejercicio resuelto) |
| `15-soap-servidor-sin-wsdl` | `SoapServer` sin WSDL (`servidorSoap/servidor.php`) y su cliente (`clienteSoap/consumir.php`) | 6.2 y 7.1 |
| `16-wsdl-escrito-a-mano` | WSDL escritos a mano: `operaciones.wsdl` + `servidorW.php`, `getPVP.wsdl` + `getPVP.php` (PVP de la tienda), `ejemplos-wsdl/usuarios.wsdl` (tipos complejos y arrays), mensajes SOAP reales y `leer-wsdl.php` | 4.1, 5.1 y 7.1 |
| `17-php2wsdl-servicio` | WSDL generado a partir de la clase con php2wsdl (`public/generarwsdl.php`), servidor con WSDL y cliente | 7.2 |
| `18-soap-sin-http` | `ClienteSoapLocal`: servicio y cliente en el mismo script, sin servidor web (para depurar y para pruebas) | 7.5 |
| `20-servicio-tienda` | Servicio SOAP de la tienda sobre la BD `proyecto` (clases de modelo con PDO, `Operaciones` con `@soap`): sin WSDL y con WSDL, `generarWsdl.php`, `generarClases.php`, tres clientes de prueba y `pruebas/probar-servicio.php` | 7.3, 7.4 y 8 |
| `21-tienda-jaxon-soap` | Página con Jaxon 5 que consulta el servicio de la tienda (familias, productos y stock): `TiendaAjax extends FuncComponent`, métodos `void` que escriben en `$this->response` | 8.1 |
| `22-tienda-base-tarea` | La tienda con sesiones (login, listado, cesta, pago): código de partida para añadirle funciones que usen el servicio | 8.2 (tarea) |

### APIs REST y otros estilos

| Carpeta | Contenido | Arrancar | Apartado |
|---|---|---|---|
| `30-rest-diseno` | `rest-diseno.php`: recursos y URIs, colección y elemento, idempotencia, PUT frente a PATCH (JSON Merge Patch), estados y enlaces (HATEOAS), sin estado, versiones; de las operaciones SOAP de la tienda a recursos REST | `php rest-diseno.php` | 9 |
| `31-rest-primera-api` | La primera API REST de la tienda en un fichero (`index.php`: getFamilias, getProductosFamilia, getPVP y getStock como recursos), `cliente.php` (cURL) y `soap-frente-a-rest.php` (lo que viaja con cada uno) | `php -S 127.0.0.1:8031 index.php` | 10.1 y 17.1 |
| `32-api-tienda` | **La API REST de la tienda** completa: `src/ApiTienda.php` (rutas, códigos 200/201/204/304/400/401/403/404/405/409/412/415/422/429, Problem Details, paginación, filtros, orden con lista blanca, campos, ETag, If-Match, JWT, clave de API), `RepositorioTienda.php`, `ValidadorProducto.php`, `Conexion.php`; `public/index.php` (front controller con CORS, límite de peticiones y registro), `.htaccess`, `public/openapi.yaml`, `public/docs.html` (Swagger UI), `peticiones.http` | `php -S 127.0.0.1:8032 -t public public/index.php` | 10.2, 10.6, 10.8, 13 y 15.1 |
| `33-rest-servidor` | `rest-servidor.php`: Router, 404/405/OPTIONS/HEAD, leer JSON (415, 400), validar (422), 201 + Location, 204, 500 sin detalles, middleware, front controller; al final, la API de la tienda | `php rest-servidor.php` | 10.3 a 10.8 |
| `34-rest-consultas` | `rest-consultas.php`: paginación LIMIT/OFFSET y cabecera Link, límites de los parámetros, filtros, orden con lista blanca (inyección en ORDER BY), campos, cursor, recorrer todas las páginas | `php rest-consultas.php` | 11 |
| `35-rest-cache` | `rest-cache.php`: ETag, If-None-Match y 304, Cache-Control, Last-Modified, If-Match y 412 (lost update), compresión | `php rest-cache.php` | 12 |
| `36-rest-seguridad` | `rest-seguridad.php`: Basic, claves de API con `hash_equals`, JWT HS256 a mano y sus ataques, 401 frente a 403, CORS y preflight, 429 + Retry-After, asignación masiva, Idempotency-Key | `php rest-seguridad.php` | 13 |
| `37-rest-cliente-php` | `rest-cliente.php`: cURL a mano y `Api\ClienteRest` contra la API real (errores, clave de API, token, 201, PATCH con If-Match, PUT idempotente, caché ETag, todas las páginas, reintentos con `inestable.php`) | `php rest-cliente.php` | 14.1 y 14.2 |
| `38-cliente-fetch` | `index.html`: cliente en el navegador con `fetch` (otro origen: CORS), paginación con Link, token JWT, PATCH con If-Match y PUT del stock | API en 8032 y `php -S 127.0.0.1:8038` | 14.3 |
| `39-cliente-jaxon` | La misma idea con **Jaxon 5**: `public/index.php`, `src/Catalogo.php` (métodos AJAX que llaman a la API con cURL desde el servidor; token en la sesión y clave de API en `claves.php`), `src/Pagina.php` | API en 8032 y `php -S 127.0.0.1:8039 -t public` | 14.4 |
| `40-rest-documentar-probar` | `rest-documentar-probar.php`: el OpenAPI de la tienda, código frente a documentación, pruebas de contrato, de humo, funcionales, negativas y de seguridad, fuzzing, tiempos, `CURLOPT_VERBOSE` y X-Request-Id | `php rest-documentar-probar.php` | 15 |
| `41-ejercicio-reservas` | Ejercicio resuelto: API REST de reservas del Bar Baio con aforo por turno (201, 409, 422, paginación), SQLite | `php -S 127.0.0.1:8041 index.php` | 18 (ejercicio resuelto) |
| `50-graphql` | `graphql.php` (esquema, consultas, variables, alias, fragmentos, errores, mutaciones, introspección, REST frente a GraphQL, N+1, profundidad) y `web/` (API GraphQL con explorador y `POST /token`) | `php -S 127.0.0.1:8050 index.php` en `web` | 16.1 |
| `51-grpc` | `grpc.php` (.proto, Protocol Buffers por dentro, evolución, tramas, gRPC-Web, gRPC real con grpcb.in) y `web/` (servidor gRPC-Web y `cliente.php`) | `php -S 127.0.0.1:8051 index.php` en `web` | 16.2 |
| `52-tiempo-real` | `tiempo-real.php` (sondeo, Server-Sent Events, WebSocket), `sse/` (pantalla de pedidos listos) y `websocket/` (chat en PHP puro) | `php -S 127.0.0.1:8052` en `sse`; `php servidor.php` en `websocket` (puerto 8053) | 16.3 |
| `53-webhooks` | `webhooks.php`: firmar y verificar con HMAC e instante, recibir sin repetir, enviar con reintentos | `php webhooks.php` | 16.4 |
| `54-elegir-estilo` | `elegir-estilo.php`: la misma pregunta en SOAP, REST, GraphQL y gRPC y una chuleta para elegir el estilo | `php elegir-estilo.php` | 17.2 |

Claves de API de prueba (en `32-api-tienda/claves.php` solo están sus huellas sha256):
`tienda-jaxon-6b1f0d3e9a2c4875` (la web con Jaxon) y `almacen-c4e8a1f07d3b9265` (el programa del almacén).
