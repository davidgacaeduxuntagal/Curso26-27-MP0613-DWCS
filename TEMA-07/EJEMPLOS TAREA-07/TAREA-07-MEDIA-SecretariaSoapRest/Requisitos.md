# Requisitos — TAREA-07 (MEDIA): Notas para las familias — la secretaría por SOAP y por REST

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R15) del que procede cada uno. Los criterios de aceptación usan los
datos de [`secretaria.sql`](secretaria.sql) recién cargado. `{token}` es un token obtenido con `rosa.vilas` /
`Rosa.2026`.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Capa de servicio | `ServicioNotas`: las reglas y el SQL. No sabe si la llaman por SOAP o por REST. |
| Envoltorio | La clase que publica la capa de servicio en un protocolo: `FachadaSoap` (SOAP) y `ApiRest` (REST). |
| Cliente | Programa que usa un servicio web. Aquí, la web de las familias (`cliente.php` + `ClienteNotas`). |
| NIA | Número de identificación del alumnado: 8 cifras. |
| Token | Cadena aleatoria que el servicio entrega al entrar y que el cliente envía en cada llamada; caduca a los 60 minutos. |
| Bearer | Esquema de la cabecera `Authorization: Bearer <token>`: quien "porta" el token tiene acceso. |
| WSDL | Documento XML que describe un servicio SOAP: tipos, mensajes, operaciones, *binding* y dirección. |
| `classmap` | Opción de `SoapClient` / `SoapServer` que asocia un tipo complejo del WSDL a una clase de PHP. |
| Fault | Respuesta SOAP de error (`faultcode`, `faultstring`); en PHP, `SoapFault`. Viaja con HTTP 500. |
| problem+json | Formato estándar de error de una API HTTP (RFC 9457): `type`, `title`, `status`, `detail` (y `errors`). |
| Controlador frontal | Un único script (`public/index.php`) por el que entran todas las peticiones y que las reparte por la ruta. |
| Modo local | `SERVICIO_LOCAL=1`: el cliente llama a los servicios dentro del mismo proceso, sin HTTP (para probar con `php -S`). |

---

## 1. Requisitos funcionales

### RF-01. Entrar en la API (token)
| | |
|---|---|
| **Origen** | R3, R5 |
| **Descripción** | `POST /api/v1/tokens` con un objeto JSON `usuario` / `clave` devuelve un token nuevo. |
| **Reglas** | La contraseña se comprueba con `password_verify()`. En la BD se guarda el SHA-256 del token y su caducidad (`NOW() + 60 min`). |
| **Salida** | 201 `{"token": "<64 hex>", "tipo": "Bearer", "caduca_en": 3600}`. |
| **Criterios de aceptación** | `rosa.vilas` / `Rosa.2026` → 201 con `"tipo":"Bearer"`. `rosa.vilas` / `mala` y `nadie` / `Rosa.2026` → 401 "Usuario o contraseña incorrectos." con `WWW-Authenticate: Bearer` y `Content-Type: application/problem+json`. Cuerpo `{"usuario": ` → 400 "JSON mal formado". `{"usuario": ["rosa.vilas"]}` → 422 con `errors.usuario` y `errors.clave`. `GET /api/v1/tokens` → 405 con `Allow: POST`. |

### RF-02. Hijos de la familia por REST
| | |
|---|---|
| **Origen** | R3, R6 |
| **Descripción** | `GET /api/v1/alumnos` con `Authorization: Bearer {token}`. |
| **Salida** | 200 con la lista de `Alumno` (`nia`, `nombre`, `apellidos`, `grupo`) por apellidos y nombre. |
| **Criterios de aceptación** | Con `{token}` → Antía (`"nia":"10230001"`, `"grupo":"1º DAW"`) y Xoán; no aparecen Iria ni Sabela. Con el token de `carme.lago` → solo Iria. Sin cabecera, con `Basic ...`, con `basura` o con `token-caducado-de-prueba` → 401. `POST /api/v1/alumnos` → 405 con `Allow: GET`. |

### RF-03. Notas por REST
| | |
|---|---|
| **Origen** | R3, R7 |
| **Descripción** | `GET /api/v1/alumnos/{nia}/notas?evaluacion=N` con Bearer. |
| **Salida** | 200 `{"nia": "...", "evaluacion": N, "notas": [{"modulo", "nombreModulo", "nota"}...]}` por código de módulo. |
| **Criterios de aceptación** | `10230001`, evaluación 2 → 5 notas, la primera `MP0373` (Lenguajes de marcas…) con 9, y `MP0487` con 4. Evaluación 3 → `"notas":[]`. `10230005` (de otra familia) y `99999999` (no existe) → 403 "No puedes consultar las notas de ese alumno." (mismo mensaje). Evaluación 9 → 404 "No existe la evaluación 9.". `evaluacion=abc`, sin `evaluacion` o `evaluacion[]=2` → 422 con `errors.evaluacion`. `/alumnos/abc/notas` → 404 "No existe la ruta". Con el token de `carme.lago`, `10230001` → 403. Con `token-caducado-de-prueba` → 401. |

### RF-04. Errores generales de la API
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Todas las respuestas de error son `application/problem+json`. |
| **Criterios de aceptación** | `GET /api/v1/nada` → 404 "No existe la ruta /api/v1/nada"; `GET /api/v1` → 404. Una excepción inesperada dentro de la API → 500 "Error interno" en problem+json. Si ni siquiera se puede conectar con la BD (MariaDB parado), el manejador de excepciones de `arranque.php` responde 500 "Error interno del servidor. Inténtalo más tarde." (también en `/soap` y en la web), sin rutas ni mensajes de PDO: el detalle va a `error_log()`. |

### RF-05. WSDL
| | |
|---|---|
| **Origen** | R8, R9 |
| **Descripción** | `GET /soap?wsdl` devuelve el contrato del servicio. |
| **Criterios de aceptación** | Contiene `<definitions`, el tipo `ArrayOfNota`, `<operation name="getNotas">`, `style="rpc"`, `use="encoded"` y una `soap:address` con la dirección del servidor que lo sirve (`http://127.0.0.1:PUERTO/soap` si se pide a 127.0.0.1). `GET /soap` sin `?wsdl` → 405. Con `SoapClient`, `__getFunctions()` devuelve `string login(string $usuario, string $clave)`, `ArrayOfAlumno getAlumnos(string $token)` y `ArrayOfNota getNotas(string $token, string $nia, int $evaluacion)`. |

### RF-06. Operaciones SOAP
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `POST /soap` con un sobre rpc/encoded. |
| **Criterios de aceptación** | `login(rosa.vilas, Rosa.2026)` → `loginResponse` con un token de 64 caracteres hexadecimales. `getAlumnos(token)` → `arrayType="ns1:Alumno[2]"` con Antía y Xoán. El token de la API REST también vale en `getAlumnos` (el servicio es el mismo). `getNotas(token, 10230001, 2)` → `Nota[5]` con `<nota xsi:type="xsd:int">9</nota>`; con la evaluación 3 → `Nota[0]`. Con `SoapClient` y `classmap`, `getNotas` devuelve objetos `Nota`. |

### RF-07. Errores SOAP
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Los errores del servicio llegan como Fault con código propio (HTTP 500). |
| **Criterios de aceptación** | `login` con clave `mala` → `Client.Autenticacion` "Usuario o contraseña incorrectos.". `getNotas` de `10230005` → `Client.Permiso`; evaluación 9 → `Client.Datos` "No existe la evaluación 9."; NIA `12` → `Client.Datos` "…8 cifras"; sin `evaluacion` → `Client.Datos` "Faltan parámetros en la petición."; `getAlumnos(token-caducado-de-prueba)` → `Client.Autenticacion`. Operación `borrarTodo` → Fault "not present". Un cuerpo que no es XML → Fault. Ninguna respuesta lleva avisos de PHP ni nombres de clases o ficheros de la aplicación. |

### RF-08. Entrar en la web
| | |
|---|---|
| **Origen** | R11, R12 |
| **Descripción** | `GET /` sin sesión muestra el formulario; `POST /entrar` pide el token al servicio elegido. |
| **Criterios de aceptación** | `GET /` → "Entrar", campo oculto `csrf` y el radio `soap` marcado (por defecto). `rosa.vilas` / `mala` → "Usuario o contraseña incorrectos." con `value="rosa.vilas"`. Usuario `<script>alert(1)</script>` → aparece escapado. `usuario[]=rosa.vilas` → "Escribe el usuario y la contraseña.". Sin `csrf` → 400. `rosa.vilas` / `Rosa.2026` → redirección a `/` con "Hola, rosa.vilas.", los dos hijos y la tabla de la 1ª evaluación de Antía (media 5,80); al recargar, el saludo ya no sale. Con `servicio=rest`, `carme.lago` → "Conectado por REST"; con `servicio=ftp` → el servicio de `config.php` (SOAP). |

### RF-09. Notas en la web
| | |
|---|---|
| **Origen** | R11, R13 |
| **Descripción** | Con sesión: hijos, selector de evaluación, tabla, media y suspensos. |
| **Criterios de aceptación** | `/?nia=10230001&evaluacion=2` → media "6,80", 1 módulo suspenso (fila con la clase `suspenso`) y la 2ª evaluación seleccionada. `/?nia=10230002&evaluacion=2` → "6,75". `/?nia=10230005&evaluacion=2` → "No puedes consultar las notas de ese alumno." sin tabla. `evaluacion=9` → "No existe la evaluación 9.". `evaluacion=3` → "Todavía no hay notas de esta evaluación.". `nia=abc` → "Elige uno de tus hijos de la lista."; `nia[]=1&evaluacion[]=2` → "Elige una evaluación de la lista." sin avisos; `<script>` en los parámetros no aparece sin escapar. Como `carme.lago` por REST: 7,80 (1ª) y 8,60 (2ª); `pilar.outeiro`: Brais 4,25. Si el servicio responde que el token no vale → vuelta al formulario con "Tu sesión ha caducado: vuelve a entrar.". |

### RF-10. Salir y rutas desconocidas
| | |
|---|---|
| **Origen** | R12 |
| **Criterios de aceptación** | `POST /salir` con un `csrf` falso → 400; con el correcto → formulario de entrada, y `/?nia=10230001&evaluacion=2` ya no enseña notas. `GET /nada` y `GET /entrar` → 404 "Esa página no existe.". |

### RF-11. Comparación de los mensajes
| | |
|---|---|
| **Origen** | R14 |
| **Descripción** | La página de notas enseña el servicio usado y los mensajes de la última llamada. |
| **Criterios de aceptación** | Por SOAP: "Conectado por SOAP", tamaños en bytes y, en "Ver los mensajes", el sobre `getNotasResponse`. Por REST: "Conectado por REST", la línea `GET /api/v1/alumnos/10230003/notas?evaluacion=1` y `HTTP 200` (o `HTTP 403` si se pide un alumno ajeno). El token no aparece entero. |

### RF-12. Cliente real y cliente local
| | |
|---|---|
| **Origen** | R11, R15 |
| **Criterios de aceptación** | Con `SERVICIO_LOCAL=1` y un solo `php -S`, la web funciona por SOAP y por REST. Sin la variable, con los servicios en el puerto 8000 y la web en el 8001, funciona igual. Con los servicios parados, la web muestra "El servicio de la secretaría no responde. Inténtalo más tarde." sin avisos de PHP. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 (XAMPP) sin avisos en PHP 8.4/8.5; funciona con `php -S localhost:8000 -t public public/index.php` y en Apache con el `.htaccess`. | Normas del módulo |
| RNF-02 | Composer solo para el autoload PSR-4 (`Secretaria\` → `src/`); `composer.lock` entregado, `vendor/` no. | R1 |
| RNF-03 | MariaDB/MySQL con PDO (excepciones, `FETCH_ASSOC`, preparadas reales); datos de conexión en `config.php`. | R3 |
| RNF-04 | Extensiones `soap` y `curl` de PHP; sin librerías externas ni CDN. | R8, R11 |
| RNF-05 | Un único controlador frontal para la API, el servicio SOAP y la web. | R4 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-06 | Las reglas y el SQL solo en `ServicioNotas`; `ApiRest` y `FachadaSoap` solo traducen (entrada y errores). | R3, R4, R10 |
| RNF-07 | Los errores se definen una vez (`TipoError`) y cada envoltorio los traduce con un método del `enum` (`estadoHttp()`, `codigoSoap()`). | R2 |
| RNF-08 | La web solo depende de la interfaz `ClienteNotas`: cambiar de SOAP a REST no cambia `cliente.php` salvo al crear el cliente. | R11 |
| RNF-09 | HTML solo en `vistas/`; `declare(strict_types=1)` y tipos en parámetros y retornos. | R12, R13 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-10 | Contraseñas con `password_hash()` / `password_verify()`; tokens aleatorios guardados como SHA-256 y con caducidad. | R3 |
| RNF-11 | Una familia solo ve las notas de sus hijos; el mensaje no revela si un NIA ajeno existe. | R3 |
| RNF-12 | `e()` (`htmlspecialchars`) en toda salida, también en los mensajes SOAP y JSON que enseña la página; el token nunca se muestra entero. | R13, R14 |
| RNF-13 | Formularios POST con token CSRF (`hash_equals`), `session_regenerate_id(true)` al entrar y PRG (`header('Location')` + `exit`). | R12 |
| RNF-14 | Todo lo que llega se valida (JSON, parámetros de la consulta y de los sobres, campos); ninguna entrada produce avisos de PHP ni mensajes técnicos (el detalle va a `error_log()`). | R4, R10, R13 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-15 | Media con dos decimales y coma decimal; suspensos resaltados; hijo y evaluación elegidos marcados; formulario pegajoso. | R12, R13 |
| RNF-16 | Mensajes claros y en castellano para cada error (credenciales, permiso, evaluación, servicio caído, sesión caducada). | R11-R13 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-17 | Se entrega en el repositorio privado de GitHub del alumno, con un README que explique cómo arrancar los servicios y el cliente e incluya la comparación SOAP / REST. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Token en un `SoapHeader` en lugar de como parámetro.
- Anular el token al salir (`logout` en SOAP, `DELETE /api/v1/tokens/actual` en REST).
- Documentación OpenAPI (`openapi.yaml`) de la API.
- `ETag` / `If-None-Match` → 304 en las notas.
- Estilo document/literal del WSDL.
