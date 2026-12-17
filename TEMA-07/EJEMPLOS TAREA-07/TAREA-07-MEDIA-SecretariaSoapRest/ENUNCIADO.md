# TAREA-07 (nivel MEDIO): Notas para las familias — la secretaría por SOAP y por REST

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

## Caso práctico

La secretaría del IES de Rodeira guarda las notas de cada evaluación en su base de datos y, cada trimestre, imprime
los boletines para que el alumnado los lleve a casa. Las familias piden poder consultarlas desde el móvil. La
dirección le encarga a **BK Programación** un **servicio web** de la secretaría: la consellería tiene una
plataforma antigua que solo sabe hablar **SOAP**, y la aplicación nueva para móviles la quiere hacer un
colaborador con **REST** y JSON.

—No vamos a programar las reglas dos veces —dice **Juan**—. Una **capa de servicio** con todo el SQL y las reglas:
quién puede ver qué notas. Encima, dos envoltorios finos: un `SoapServer` con su WSDL y una API REST. Si una familia
pide las notas de un alumno que no es suyo, el servicio dice "permiso denegado" una sola vez, y cada envoltorio lo
cuenta en su idioma: un `SoapFault` o un 403.

**María** se encarga de la web de las familias: un **cliente** que no toca la base de datos y que puede usar
cualquiera de los dos servicios. **Carlos** quiere aprovecharla en la reunión con la dirección para enseñar las
diferencias entre SOAP y REST con datos de verdad: cuánto ocupa cada mensaje, cómo se ven los errores, qué
herramientas hacen falta.

## Enunciado

Programa en PHP el servicio y el cliente sobre la base de datos `t07_secretaria`, que se crea con
[`secretaria.sql`](secretaria.sql):

- `alumnos` (`nia` de 8 cifras, `nombre`, `apellidos`, `grupo`), `modulos` (`codigo`, `nombre`, `curso`),
  `evaluaciones` (`numero`, `nombre`: 1ª, 2ª y 3ª; la 3ª todavía no tiene notas) y `notas` (`nia`, `modulo`,
  `evaluacion`, `nota` de 1 a 10);
- `familias` (`id`, `usuario`, `nombre`, `hash` con el resultado de `password_hash()`) y `familia_alumno`
  (relación N:M: Antía y Xoán tienen dos familias, la madre y el padre);
- `tokens` (`hash` SHA-256 del token, `familia_id`, `caduca`).

El script crea el usuario de MySQL `gestor` (contraseña `secreto`). Familias de prueba:

| Usuario | Contraseña | Hijos (NIA) |
|---|---|---|
| `rosa.vilas` | `Rosa.2026` | Antía Barreiro Vilas (10230001, 1º DAW) y Xoán Barreiro Vilas (10230002, 2º DAW) |
| `manuel.barreiro` | `Manuel.2026` | los mismos |
| `carme.lago` | `Carme.2026` | Iria Novoa Lago (10230003, 1º DAW) |
| `pilar.outeiro` | `Pilar.2026` | Brais Castro Outeiro (10230004, 2º DAW) |

Sabela Fontán (10230005) no tiene ninguna familia dada de alta. El token `token-caducado-de-prueba` ya ha caducado.

Restricciones:

- **Composer solo para el autoload** (`Secretaria\` → `src/`, PSR-4). Se entrega `composer.lock`, nunca `vendor/`.
- Acceso a datos con **PDO** y consultas preparadas, todo dentro de la capa de servicio.
- **Un único punto de entrada** (`public/index.php`, controlador frontal) para la API, el servicio SOAP y la web:
  `php -S localhost:8000 -t public public/index.php`.
- La web de las familias **no usa la base de datos**: todo lo pide al servicio.
- Sin librerías externas ni CDN; estilos en un `public/estilos.css` propio.

Estructura que se propone:

```
composer.json  composer.lock  config.php  arranque.php  notas.wsdl  cliente.php
public/     index.php  estilos.css  .htaccess
src/        Bd.php  TipoError.php  ErrorServicio.php  ServicioNotas.php
            Modelo/Alumno.php  Modelo/Nota.php
            Rest/RespuestaHttp.php  Rest/ApiRest.php
            Soap/FachadaSoap.php
            Cliente/ClienteNotas.php  Cliente/ErrorCliente.php  Cliente/ClienteSoap.php  Cliente/ClienteSoapLocal.php
            Cliente/ClienteRest.php  Cliente/ClienteRestLocal.php
vistas/     cabecera.php  pie.php  entrar.php  notas.php  error.php
```

### La capa de servicio

- **R1. Modelos.** `Alumno` (`nia`, `nombre`, `apellidos`, `grupo`) y `Nota` (`modulo`, `nombreModulo`, `nota`) con
  propiedades **públicas** y sin constructor con parámetros (las rellenará el `classmap` del `SoapClient`), un
  método estático `desdeArray()` para crearlas desde una fila o desde un JSON, `Alumno::nombreCompleto()`,
  `Nota::aprobada()` (5 o más) y `Nota::media(array $notas): ?float`.
- **R2. Errores del servicio.** Un `enum TipoError` con `Autenticacion`, `Permiso`, `NoEncontrado` y `Validacion`, y
  una excepción `ErrorServicio` con su tipo y un mensaje para el usuario (nada técnico).
- **R3. `ServicioNotas`** (recibe el `PDO` en el constructor):
  - `login(usuario, clave): string` comprueba la contraseña con `password_verify()` y devuelve un **token**
    aleatorio (`bin2hex(random_bytes(32))`) que vale `TOKEN_MINUTOS` (60). En la tabla `tokens` se guarda su
    `hash('sha256', ...)`, nunca el token. Si no es correcto: `Autenticacion`, "Usuario o contraseña incorrectos.".
  - `alumnos(token): Alumno[]`: los hijos de la familia del token, por apellidos y nombre.
  - `notas(token, nia, evaluacion): Nota[]`: ordenadas por código de módulo. Errores: token que no existe o ha
    caducado → `Autenticacion`; NIA que no tiene 8 cifras → `Validacion`; alumno que no es de la familia →
    `Permiso` ("No puedes consultar las notas de ese alumno.", **el mismo mensaje** si el NIA no existe);
    evaluación que no existe → `NoEncontrado` ("No existe la evaluación 9."). La 3ª evaluación devuelve una lista
    vacía.

### La API REST (`/api/v1`)

- **R4. Controlador frontal y respuestas.** `public/index.php` manda las rutas `/api/v1/...` a una clase `ApiRest`
  con una tabla de rutas (método + expresión regular). Las respuestas son JSON; los errores,
  `application/problem+json` (`type`, `title`, `status`, `detail` y, en los 422, `errors`). Ruta desconocida → 404;
  método no admitido → 405 con `Allow`; cualquier excepción inesperada → 500 sin detalles.
- **R5. `POST /api/v1/tokens`** con `{"usuario": "...", "clave": "..."}` → **201** `{"token": "...", "tipo":
  "Bearer", "caduca_en": 3600}`. JSON mal formado → 400; falta un campo o no es un texto → 422 con `errors`;
  credenciales incorrectas → 401 con la cabecera `WWW-Authenticate: Bearer`.
- **R6. `GET /api/v1/alumnos`** con `Authorization: Bearer <token>` → 200 con la lista de alumnos. Sin cabecera,
  con otro esquema (`Basic`) o con un token que no vale → 401.
- **R7. `GET /api/v1/alumnos/{nia}/notas?evaluacion=2`** → 200 `{"nia": ..., "evaluacion": 2, "notas": [...]}`.
  `evaluacion` que falta, no es un entero o llega como array → 422; alumno de otra familia → 403; evaluación que no
  existe → 404. `{nia}` debe tener 8 cifras (si no, la ruta no existe: 404).

### El mismo servicio por SOAP

- **R8. WSDL escrito a mano** (`notas.wsdl`, estilo **rpc/encoded**, espacio de nombres `urn:secretaria-rodeira`):
  tipos complejos `Alumno` y `Nota` y sus arrays `ArrayOfAlumno` y `ArrayOfNota`; operaciones
  `login(usuario, clave): string`, `getAlumnos(token): ArrayOfAlumno` y
  `getNotas(token, nia, evaluacion: int): ArrayOfNota`. Puedes generarlo a partir de la clase y después
  revisarlo, pero el entregado debe ser este contrato.
- **R9. Servidor.** `GET /soap?wsdl` devuelve el WSDL con la `soap:address` de **este** servidor; `POST /soap`
  atiende el sobre con un `SoapServer` (WSDL, `classmap` y `setObject()` de una clase `FachadaSoap` que recibe el
  `ServicioNotas`); `GET /soap` sin `?wsdl` → 405.
- **R10. Errores SOAP.** `FachadaSoap` traduce `ErrorServicio` a `SoapFault` con códigos propios:
  `Client.Autenticacion`, `Client.Permiso` y `Client.Datos` (`NoEncontrado` y `Validacion`), con el mensaje del
  servicio. Si a un sobre le falta un parámetro → `Client.Datos` "Faltan parámetros en la petición.". Cualquier
  otro error → Fault `Server` con un mensaje genérico (el detalle, con `error_log()`).

### La web de las familias (el cliente)

- **R11. Una interfaz, dos clientes.** `ClienteNotas` con `login()`, `alumnos()`, `notas()`, `nombre()` y
  `ultimosMensajes()`. `ClienteSoap` usa un `SoapClient` con el WSDL, `classmap` (llegan objetos `Alumno` y
  `Nota`), `trace` y `SOAP_SINGLE_ELEMENT_ARRAYS`. `ClienteRest` usa **cURL** (`CURLOPT_RETURNTRANSFER`,
  `CURLOPT_HTTPHEADER` con el Bearer, `CURLOPT_TIMEOUT`, `curl_getinfo(..., CURLINFO_RESPONSE_CODE)`) y convierte
  el JSON con `desdeArray()`. Los dos traducen los errores a `ErrorCliente`: el mensaje del servicio si es un error
  de la petición; "El servicio de la secretaría no responde. Inténtalo más tarde." si no hay conexión o el error es
  del servidor; y una marca `volverAEntrar` si es de autenticación.
- **R12. Entrar y salir.** `GET /` sin sesión muestra el formulario (usuario, contraseña y el servicio: SOAP o REST,
  marcado el de `CLIENTE_SERVICIO` de `config.php`). `POST /entrar` comprueba el token CSRF (400 si falta), valida
  los campos ("Escribe el usuario y la contraseña."), pide el token al servicio elegido (lista blanca: si llega otro
  valor, el de `config.php`), lo guarda en la sesión con `session_regenerate_id(true)` y redirige a `/` con un
  mensaje *flash* (PRG). Si falla, el mismo formulario con el error y el usuario escrito. `POST /salir` (con CSRF)
  cierra la sesión. Otras rutas → 404.
- **R13. Las notas.** Con sesión, `GET /?nia=...&evaluacion=...` muestra los hijos como enlaces (el elegido
  resaltado; por defecto el primero), un selector de evaluación (por defecto la 1ª) y una tabla con código, módulo y
  nota (los suspensos resaltados), la **media** con dos decimales y coma (`6,80`) y el número de suspensos. `nia`
  que no tiene 8 cifras o `evaluacion` que no es un entero → aviso, sin llamar al servicio para las notas. Los
  errores del servicio (permiso, evaluación inexistente) se muestran tal cual; si el token ha caducado, se cierra la
  sesión de la web con "Tu sesión ha caducado: vuelve a entrar.". Sin notas: "Todavía no hay notas de esta
  evaluación.".
- **R14. Comparar SOAP y REST.** Debajo de la tabla, "Conectado por SOAP" o "Conectado por REST", el tamaño en bytes
  de la petición y de la respuesta de la última llamada y, en un `<details>`, los dos mensajes (escapados, con el
  token recortado). En el README, una tabla con la comparación (tamaño, contrato, errores, autenticación,
  herramientas).
- **R15. Probar con un solo `php -S`.** `php -S` atiende una petición cada vez: si la web llama a un servicio de su
  propio servidor, se bloquea. Con la variable de entorno `SERVICIO_LOCAL=1`, el cliente usa `ClienteSoapLocal`
  (un `SoapClient` cuyo `__doRequest()` pasa el sobre a un `SoapServer` del mismo proceso) y `ClienteRestLocal`
  (cuyo método de envío llama a `ApiRest::atender()` sin red). Por eso `ApiRest` devuelve un objeto
  `RespuestaHttp` en vez de escribir la respuesta. Sin la variable, los clientes de verdad contra `URL_SERVICIO`.

### Pistas

- Escribe primero la capa de servicio y la API REST: se prueban enseguida con `curl -i` o con la extensión
  *REST Client* de VS Code. Luego el WSDL (léelo de abajo arriba: `service` → `binding` → `portType` → `message`
  → `types`) y comprueba con un script `new SoapClient('http://localhost:8000/soap?wsdl')`,
  `__getFunctions()` y `__getTypes()`.
- `SoapServer::setObject($objeto)` publica un objeto ya creado (con su `ServicioNotas` dentro); `setClass()` lo
  crearía sin parámetros.
- Los códigos de Fault propios (`Client.Permiso`) llegan tal cual a `$fault->faultcode`; los estándar llevan
  prefijo (`SOAP-ENV:Server`). Un Fault viaja con HTTP 500.
- Si a un sobre escrito a mano le falta un parámetro, llega `null`: si la operación tiene
  `string $token`, el `TypeError` sale en el Fault con el nombre de tu clase. Declara los parámetros como
  `?string` y compruébalos.
- `SoapServer::handle()` escribe la respuesta y pone sus cabeceras (`Content-Type: text/xml`, `Content-Length` y,
  si es un Fault, el estado 500). En `ClienteSoapLocal` recoge la salida con `ob_start()` y, después, quita
  `Content-Length` con `header_remove()` y vuelve a poner el estado 200 y el `Content-Type` HTML de la página.
- `getallheaders()` lee la cabecera `Authorization` tanto con `php -S` como con Apache.
- Desde PHP 8.0 no hace falta `curl_close()` (en PHP 8.5 está obsoleta).
- El token nunca se enseña entero en la página: `str_replace($token, substr($token, 0, 8) . '…', $mensajes)`.

### Ampliaciones opcionales

- El token en un `SoapHeader` (`<Autenticacion><token>...</token></Autenticacion>`) en lugar de como parámetro: en
  el cliente, `__setSoapHeaders()`; en el servidor, un método con el nombre del elemento de la cabecera.
- `DELETE /api/v1/tokens/actual` y una operación `logout` para que "Salir" anule también el token en el servicio.
- Documentar la API con un `openapi.yaml`.
- `ETag` en `GET .../notas` y respuesta 304 con `If-None-Match`.
- Un estilo document/literal del WSDL y comparar los sobres con los de rpc/encoded.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Proyecto Composer, `config.php`, `arranque.php`, `Bd` y modelos con `desdeArray()` (R1). | 0,75 |
| 2. `TipoError` y `ErrorServicio`; `ServicioNotas` con login, token con SHA-256 y caducidad, y las reglas de `notas()` (R2, R3). | 1,75 |
| 3. Controlador frontal, `RespuestaHttp`, tabla de rutas, 404 / 405 + `Allow` / 500 y problem+json (R4). | 1,00 |
| 4. `POST /tokens`, Bearer y las dos rutas GET con 401, 403, 404 y 422 (R5-R7). | 1,25 |
| 5. WSDL escrito a mano con tipos complejos y arrays; `/soap?wsdl` con la dirección real (R8, R9). | 1,25 |
| 6. `FachadaSoap`: `classmap`, `setObject` y `SoapFault` con códigos propios; parámetros que faltan (R9, R10). | 1,00 |
| 7. `ClienteNotas`, `ClienteSoap` y `ClienteRest` con la traducción de errores (R11). | 1,00 |
| 8. Web: entrar / salir con CSRF y PRG, hijos, tabla, media y suspensos, errores y sesión caducada (R12, R13). | 1,00 |
| 9. Comparación SOAP / REST en la página y en el README; clientes locales para probar (R14, R15). | 0,50 |
| 10. Seguridad general (`e()` en toda salida, sin avisos de PHP con ninguna entrada ni mensajes técnicos), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md), con las instrucciones para
arrancar los servicios y el cliente y la tabla de comparación SOAP / REST) y construida en 6 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (capa de servicio y
`POST /tokens`), `paso3` (Bearer y las rutas de alumnos y notas), `paso4` (el mismo servicio por SOAP), `paso5`
(la web como cliente SOAP) y `paso6` (cliente REST, elegir servicio y comparar = solución completa).
Pon un punto de ruptura en `ServicioNotas::notas()` y entra en la web primero por SOAP y luego por REST: la pila
de llamadas es distinta, pero las dos acaban en el mismo método.
