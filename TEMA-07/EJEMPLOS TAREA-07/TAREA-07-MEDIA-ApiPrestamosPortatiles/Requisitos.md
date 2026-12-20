# Requisitos — TAREA-07 (MEDIA): API REST de préstamos de portátiles del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna **Origen**
indica el requisito del enunciado (R1…R15) del que procede cada uno. Los criterios de aceptación usan los datos de
[`datos/prestamos.sql`](SOLUCION-01/datos/prestamos.sql) recién creados y **hoy = lunes 2027-01-11**
(`PRESTAMOS_HOY=2027-01-11`). "Con el token de Uxía" significa con la cabecera `Authorization: Bearer <token>` que
devuelve `POST /api/v1/tokens` para `uxia` / `Uxia.2026`.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Recurso | Cada "cosa" de la API con su URI: la colección `/api/v1/prestamos` y cada préstamo `/api/v1/prestamos/7`. |
| Controlador frontal | Un único script (`public/index.php`) por el que pasan todas las peticiones; el enrutador decide qué código las atiende. |
| Token Bearer | Cadena aleatoria que el cliente envía en cada petición (`Authorization: Bearer ...`) para decir quién es. Quien lo tiene ("el portador") puede usarlo: por eso caduca y se guarda solo su hash. |
| problem+json | Formato estándar de los errores de una API HTTP (RFC 9457): `type`, `title`, `status`, `detail` y campos propios como `errors`. |
| Lista blanca | Lista de valores permitidos: lo que no está en ella se rechaza (orden, estado...). |
| ETag | Huella de una versión de un recurso. Con `If-None-Match` el cliente pregunta "¿ha cambiado?" (304 = no); con `If-Match` dice "cámbialo solo si sigue como yo lo vi" (412 = alguien lo cambió antes). |
| Franja | Una sesión de clase (1 a 6). Un préstamo ocupa un portátil un día en una franja. |
| JSON Merge Patch | Formato de `PATCH`: se envían solo los campos que cambian; `null` borra el valor (aquí, deja las observaciones vacías). |

---

## 1. Requisitos funcionales

### RF-01. Base de datos que se crea sola
| | |
|---|---|
| **Origen** | R1 |
| **Descripción** | La API abre el SQLite de `PRESTAMOS_BD` (o `datos/prestamos.sqlite`) y, si no existe, lo crea con `datos/prestamos.sql`. |
| **Criterios de aceptación** | Sin el fichero, la primera petición lo crea y `GET /api/v1/portatiles` (con token) da `X-Total-Count: 15`. Borrar el fichero devuelve los datos iniciales. Si la ruta no se puede abrir (por ejemplo, `PRESTAMOS_BD` es una carpeta), cualquier petición responde **500** "Error interno" en problem+json, sin `SQLSTATE` ni rutas. |

### RF-02. Controlador frontal y enrutador
| | |
|---|---|
| **Origen** | R2 |
| **Descripción** | Todas las peticiones pasan por `public/index.php`; el enrutador ejecuta la acción de MÉTODO + RUTA. |
| **Criterios de aceptación** | `GET /` → 200 con "Préstamos de portátiles del IES de Rodeira" y `/openapi.yaml`. `GET /openapi.yaml` → 200, `Content-Type: application/yaml`, contiene `openapi: 3.0.3`. `GET /no-existe`, `GET /api/v1/portatiles/abc`, `/api/v1/portatiles/0` y `/api/v1/portatiles/1%20OR%201=1` → **404**. `DELETE /api/v1/portatiles` → **405** con `Allow: GET`; `GET /api/v1/tokens` → 405 con `Allow: POST`; `PUT /api/v1/prestamos/1` → 405 con `Allow: GET, PATCH, DELETE`; `DELETE /api/v1/prestamos` → 405 con `Allow: GET, POST`. `/api/v1/portatiles/` (barra final) = `/api/v1/portatiles`. |

### RF-03. Errores problem+json
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | Todos los errores tienen `Content-Type: application/problem+json` y los campos `type` (`about:blank`), `title`, `status`, `detail` y, si hay, `errors`. |
| **Criterios de aceptación** | `GET /api/v1/portatiles/99` (con token) → 404, `"status": 404`, "No existe el portátil 99.". Todas las respuestas llevan `X-Content-Type-Options: nosniff`. Ninguna respuesta de error repite el `<script>` que se envía en un parámetro. |

### RF-04. Iniciar sesión
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | `POST /api/v1/tokens` con `usuario` y `clave` en JSON devuelve un token Bearer que caduca a las 2 horas. |
| **Criterios de aceptación** | Cuerpo `usuario=uxia&clave=...` como formulario → **415**. `{"usuario": "uxia", "clave": ` → **400** "JSON mal formado". `["uxia", "Uxia.2026"]` → 400 "...objeto JSON...". `{}` → **422** con `errors.usuario` "Escribe el nombre de usuario" y `errors.clave` "Escribe la contraseña"; `{"usuario": ["uxia"], "clave": 1234}` → 422. `uxia` / `mala`, `nadie` / `Uxia.2026` y `' OR '1'='1` / `' OR '1'='1` → **401** "Usuario o contraseña incorrectos." con `WWW-Authenticate: Bearer realm="prestamos"`. `uxia` / `Uxia.2026` → **201** con `"tipo": "Bearer"`, `"nombre": "Uxía Rodal"`, `"rol": "docente"`, `caduca`, `Cache-Control: no-store` y `Location: /api/v1/tokens/actual`, y sin el hash de la contraseña. `" brais "` (con espacios) también entra. |

### RF-05. Rutas protegidas (401)
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Todo lo que empieza por `/api/`, salvo `POST /api/v1/tokens`, exige un token válido. |
| **Criterios de aceptación** | Sin `Authorization` → **401** "Falta la cabecera Authorization..." y `WWW-Authenticate: Bearer realm="prestamos"`. `Authorization: Basic ...` → 401 "...debe ser \"Bearer \"..." con `error="invalid_token"`. El token caducado de los datos de prueba (`cad0` × 16) → 401 "El token ha caducado". 64 `f` → 401 "El token no es válido". Un token con `' OR '1'='1` detrás → 401. Con el token de Uxía, `GET /api/v1/portatiles` → 200. |

### RF-06. Cerrar sesión
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | `DELETE /api/v1/tokens/actual` borra el token de la petición. |
| **Criterios de aceptación** | Antía entra, `GET /api/v1/portatiles/1` → 200; `DELETE /api/v1/tokens/actual` → **204**; con el mismo token, `GET /api/v1/portatiles/1` → 401 "...ya se ha cerrado esa sesión" y otro `DELETE /api/v1/tokens/actual` → 401. |

### RF-07. Lista de portátiles: filtros, orden y paginación
| | |
|---|---|
| **Origen** | R7, R8 |
| **Descripción** | `GET /api/v1/portatiles` con `estado`, `carro`, `orden`, `page` y `per_page`; `X-Total-Count` y `Link`. |
| **Criterios de aceptación** | Sin parámetros: 10 portátiles (de A-01 a B-05, sin C-01), `"total": 15`, `"paginas": 2`, `X-Total-Count: 15` y `Link` con `</api/v1/portatiles?page=2&per_page=10>; rel="next"`. `?estado=disponible&per_page=5&page=2&orden=-codigo` → B-03 ... A-03 (ni A-04, ni B-05, ni C-01), `X-Total-Count: 12`, `Link` con `...?page=3&per_page=5&estado=disponible&orden=-codigo>; rel="next"` y `...?page=1...>; rel="prev"`. `?carro=B&estado=averiado` → solo B-05. `?orden=modelo&per_page=1` → Acer TravelMate P2 y `rel="last"` con `page=15`. `?carro=Z` → `"datos": []`, `X-Total-Count: 0`. `?page=99` → `"datos": []` y `rel="prev"` a la página 2. `GET /api/v1/portatiles/6` → B-01, HP ProBook 440. |

### RF-08. Parámetros no válidos (400)
| | |
|---|---|
| **Origen** | R8, R9 |
| **Descripción** | Un error por parámetro en `errors`; nada llega al SQL sin validar. |
| **Criterios de aceptación** | `?page=abc&per_page=500&estado=roto&orden=precio&carro=AB` → **400** "Parámetros no válidos" con `page`, `per_page`, `estado`, `orden` y `carro` en `errors`. `?page[]=1&estado[]=disponible`, `?page=0`, `?per_page=-1`, `?page=1.5`, `?orden=codigo; DROP TABLE portatiles` y `?carro=A' OR '1'='1` → 400 sin avisos de PHP, y después siguen saliendo 15 portátiles. `?estado=<script>alert(1)</script>` → 400 y el `<script>` no aparece en la respuesta. En préstamos, `?fecha=2027-02-30` y `?fecha=hoy&page=x` → 400 con `fecha` (y `page`). |

### RF-09. Ver préstamos
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | La lista y cada préstamo, según el rol. |
| **Criterios de aceptación** | Con el token de Uxía, `GET /api/v1/prestamos` → sus 3 préstamos (`X-Total-Count: 3`, "Examen práctico", "Prácticas de HTML", `"horario": "09:35-10:25"`), sin ninguno de Brais. Brais ve 2. Rosa (`tic`) ve los 6 y, con `?fecha=2027-01-12`, 2 (A-01 y A-02); con `?per_page=2&page=2`, `Link` con `page=3&per_page=2>; rel="next"`. Sin token → 401. `GET /api/v1/prestamos/1` (Uxía) → "Prácticas de HTML", `"portatil": "A-01"`. `GET /api/v1/prestamos/3` (de Brais) → **403** "Ese préstamo es de otro profesor..." para Uxía y 200 ("Kahoot de Historia") para Rosa. `/api/v1/prestamos/999` → 404. |

### RF-10. Pedir un portátil
| | |
|---|---|
| **Origen** | R10, R11 |
| **Descripción** | `POST /api/v1/prestamos`: validación con un error por campo, conflicto por el `UNIQUE` y 201 + `Location`. |
| **Criterios de aceptación** | Sin token → 401. `text/plain` → 415. `{'portatil_id': 5}` → 400; `5` → 400 "...objeto JSON...". `{}` → **422** con `portatil_id`, `fecha`, `franja` y `grupo` (no `observaciones`). Portátil 4, sábado 2027-01-16, franja 0, grupo `<script>alert(1)</script>` y 201 caracteres de observaciones → 422 con "El portátil A-04 está averiado", "Los portátiles se prestan de lunes a viernes", "La franja es una sesión de 1 a 6", "El grupo tiene de 2 a 30 caracteres" y "200 caracteres como mucho", sin el `<script>`. Portátil 15, 2027-01-08, franja 7, grupo `X` → "El portátil C-05 está retirado", "La fecha no puede ser anterior a hoy". Portátil 99, 2027-03-01, franja 2.5 → "No existe ningún portátil con ese id", "30 días de antelación". `"portatil_id": "abc"`, fecha `2027-02-30`, `"franja": true`, `"grupo": ["1º DAW"]`, `"observaciones": 5` → 422 en los cinco campos. Fecha `18/01/2027` → error solo en `fecha`. Uxía pide el portátil 5 el 2027-01-18 en la franja 3 para `" 1º DAW "` con `"usuario_id": 3, "id": 1` → **201**, `Location: /api/v1/prestamos/7`, `"id": 7`, `"usuario_id": 2`, `"grupo": "1º DAW"`, `"horario": "10:25-11:15"`; `GET` de esa `Location` → "Prácticas de PHP". Brais pide lo mismo → **409** "El portátil A-05 ya está prestado el 2027-01-18 en la sesión 3."; con `"portatil_id": "6"`, 2027-01-13, `"franja": "4"` → 409 (B-01). Brais pide el portátil 5 ese día en la franja 4 → 201, id 8. Uxía tiene ahora 4 préstamos y no puede ver el 8 (403). |

### RF-11. ETag e If-None-Match
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | Los recursos individuales llevan `ETag` y `Cache-Control: private, no-cache`; si el cliente ya tiene esa versión, 304. |
| **Criterios de aceptación** | `GET /api/v1/portatiles/6` trae `ETag` entre comillas; repetido con `If-None-Match` y ese ETag → **304** sin cuerpo; con `If-None-Match: "otra-version"` → 200. Lo mismo con `GET /api/v1/prestamos/7`. La respuesta de `POST` (201) también trae `ETag`. |

### RF-12. Cambiar un préstamo (PATCH)
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | `PATCH` con `If-Match`; los cambios se mezclan con los datos actuales y se validan como al crear. |
| **Criterios de aceptación** | Sobre el préstamo 7 (de Uxía): sin `If-Match` → **428**; `If-Match: "version-antigua"` → **412** "El préstamo ha cambiado desde que lo leíste..." con el `ETag` actual; con el token de Brais → 403; préstamo 999 → 404; formulario → 415; `{"grupo": }` → 400; `{"franja": 9, "fecha": "2027-01-17"}` → 422; pasarlo al portátil 1 el 2027-01-12 en la franja 2 → 409. `{"grupo": "2º DAW", "observaciones": null, "usuario_id": 3}` como `application/merge-patch+json` → 200 con `"grupo": "2º DAW"`, `"observaciones": ""`, `"usuario_id": 2` y el resto igual (A-05, franja 3), y un ETag nuevo. Repetir un `PATCH` con el ETag **antiguo** → 412 (no se pierde el cambio anterior). El préstamo 6 (de un día pasado) → 422 "La fecha no puede ser anterior a hoy". Rosa cambia las observaciones del préstamo 3 de Brais con `If-Match: *` → 200. |

### RF-13. Anular un préstamo (DELETE)
| | |
|---|---|
| **Origen** | R14 |
| **Descripción** | `DELETE` con `If-Match`: solo el dueño o la coordinación TIC. |
| **Criterios de aceptación** | Préstamo 7: sin `If-Match` → 428; con el ETag antiguo → 412; con el actual → **204**; después `GET` y `DELETE` → 404. Uxía no puede anular el 8 (403); Rosa, sí (204). Rosa vuelve a ver 6 préstamos. El siguiente préstamo que se crea tiene el id 9 (los ids anulados no se repiten) y la franja que quedó libre se puede volver a pedir. |

### RF-14. Cliente con cURL
| | |
|---|---|
| **Origen** | R15 |
| **Descripción** | `cliente/index.php` usa la API con `ApiPrestamos` (cURL) desde otro servidor (`php -S 127.0.0.1:8001 -t cliente`). |
| **Criterios de aceptación** | (Con la API arrancada con `PRESTAMOS_HOY=2027-01-11`.) Sin sesión, solo el formulario Entrar. `uxia` / `mala` → "Usuario o contraseña incorrectos. (HTTP 401)". `uxia` / `Uxia.2026` → "Hola, Uxía Rodal.", su nombre y el botón Salir, 5 portátiles por página ("Página 1 de 3 (15 portátiles)") con filtro por carro y la tabla de sus préstamos. El formulario con grupo `<script>alert(1)</script>` y sin portátil → "Revisa los datos marcados en el formulario." y el error de la API junto a cada campo, con lo escrito escapado (`&lt;script&gt;`). Un portátil ya prestado → aviso con el 409. Un préstamo válido → "Préstamo creado: B-04 el 2027-01-19 de 12:35-13:25 (/api/v1/prestamos/8).". "Anular…" muestra el préstamo y un formulario con su ETag; si mientras tanto alguien lo cambia → aviso del 412; si es de otro profesor → aviso del 403. Un POST sin el token CSRF no hace nada. Con la API parada, "No se puede conectar con la API (...)". Ningún aviso de PHP. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | **PHP 8.2** o posterior, sin avisos en PHP 8.4/8.5; extensiones `pdo_sqlite` y `curl`. Funciona con `php -S` (y con Apache gracias a `public/.htaccess`). | Enunciado |
| RNF-02 | Composer solo para el autoload PSR-4 `Prestamos\` → `src/`; se entrega `composer.lock` y nunca `vendor/`. | Enunciado |
| RNF-03 | Un único punto de entrada (`public/index.php`) y rutas versionadas bajo `/api/v1`. | R2 |
| RNF-04 | La API no usa sesiones ni cookies: cada petición se autentica con su token (sin estado). | R5 |
| RNF-05 | La API cumple el contrato `openapi.yaml` (rutas, códigos, cabeceras y formato de los errores). | Enunciado |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-06 | Capas: `Http` (petición, respuesta, error, enrutador), `Datos` (conexión y repositorios con todo el SQL), `Validador`, `Paginacion`, `Autenticacion` y `Controlador`. Un fichero por clase, `declare(strict_types=1)`, tipos en parámetros y retornos. | Enunciado |
| RNF-07 | Las reglas de validación genéricas están en `Validador` y se reutilizan para la consulta (400) y el cuerpo (422). | R8, R10 |
| RNF-08 | Rutas y variables de entorno (`PRESTAMOS_BD`, `PRESTAMOS_HOY`, `API_URL`) en vez de valores fijos, para poder probar siempre con los mismos datos. | R1, R11 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Consultas preparadas; los nombres de columna y el `ORDER BY` salen de listas blancas, nunca del cliente. | R8 |
| RNF-10 | Contraseñas con `password_verify`; tokens de `random_bytes` guardados como hash SHA-256 y con caducidad; el mismo mensaje si falla el usuario o la contraseña. | R4 |
| RNF-11 | 401 (no se sabe quién es, con `WWW-Authenticate`) frente a 403 (se sabe, pero no puede). El usuario de un préstamo es siempre el del token. | R5, R9, R10 |
| RNF-12 | Ninguna entrada (arrays en la consulta, JSON mal formado, tipos inesperados, `<script>`, SQL) produce avisos de PHP ni un 500; los 500 no enseñan detalles técnicos. | R3 |
| RNF-13 | Cliente: `htmlspecialchars` en toda la salida, token CSRF en los POST, `session_regenerate_id(true)` al entrar, sin saltos de línea en las cabeceras que se reenvían a la API, y el token de la API solo en la sesión del servidor. | R15 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | Mensajes de error en castellano que dicen qué corregir; JSON con sangría y tildes legibles. | R3 |
| RNF-15 | El cliente tiene un `estilos.css` propio (sin CDN) y muestra los errores junto a cada campo. | R15 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | El trabajo se entrega en el repositorio privado de GitHub del alumno, sin `vendor/` ni el fichero `.sqlite`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Cambiar el estado de un portátil (`PATCH /api/v1/portatiles/{id}`, solo la coordinación TIC).
- Pedir varios portátiles en una sola petición (transacción de todo o nada).
- Límite de intentos de inicio de sesión (429 + `Retry-After`).
- Un cliente JavaScript con `fetch` y CORS; negociación de contenido JSON / XML (`Accept`, 406).
