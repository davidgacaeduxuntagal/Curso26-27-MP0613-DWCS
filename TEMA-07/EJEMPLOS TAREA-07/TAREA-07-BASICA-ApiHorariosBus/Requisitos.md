# Requisitos — TAREA-07 (BÁSICA): API de horarios del bus urbano

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R11) del que procede cada uno. Los criterios de aceptación usan
los datos de `datos/horarios.json` y suponen la API arrancada con
`php -S 127.0.0.1:8000 -t public public/index.php` (las rutas se escriben sin `http://127.0.0.1:8000`).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| API REST | Conjunto de URL (recursos) que se consultan con los métodos de HTTP y responden datos (aquí JSON). |
| Recurso / colección | Una línea (`/api/v1/lineas/2`) / todas las líneas (`/api/v1/lineas`). |
| Controlador frontal | Único script (`public/index.php`) que recibe todas las peticiones y decide qué acción las atiende. |
| Script enrutador | El fichero que se pasa al final de `php -S`: el servidor le envía todas las peticiones. |
| Problem Details | Formato estándar de los errores de una API (RFC 9457): `application/problem+json` con `type`, `title`, `status`, `detail` y, si hace falta, `errors`. |
| Hora de paso | Hora de salida de una línea + minutos que tarda en llegar a la parada. |
| CORS | Permiso que da el servidor (`Access-Control-Allow-Origin`) para que el JavaScript de otra web lea sus respuestas. |
| Petición OPTIONS | Pregunta qué métodos admite una ruta; el navegador la usa como «comprobación previa» de CORS. |

---

## 1. Requisitos funcionales

### RF-01. Controlador frontal y rutas inexistentes
| | |
|---|---|
| **Origen** | R1, R3 |
| **Descripción** | `public/index.php` recibe todas las peticiones, sirve los ficheros que existen y busca la ruta en una tabla de expresiones regulares. |
| **Criterios de aceptación** | `GET /horarios.html` devuelve la página. `GET /api/v1/lineas/` (barra final) es igual que `/api/v1/lineas`. `GET /api/v1/autobuses`, `/api/v2/lineas`, `/api/v1/lineas/abc`, `/api/v1/lineas/-1` y `/api/v1/lineas/2.5` → **404** con `Content-Type: application/problem+json` y `"detail":"No existe la ruta /api/v1/autobuses"` (o la que sea). |

### RF-02. Métodos no permitidos
| | |
|---|---|
| **Origen** | R1, R8 |
| **Descripción** | La API es de solo lectura: con otro método, 405 y la cabecera `Allow`. |
| **Criterios de aceptación** | `POST /api/v1/lineas` (con un cuerpo JSON), `DELETE /api/v1/lineas/1`, `PUT /api/v1/lineas/1`, `PATCH /api/v1/lineas/9` y `POST /api/v1/paradas/4/proximos` → **405** con `Allow: GET, HEAD, OPTIONS`, `"status":405` y un `detail` que dice que la API es de solo lectura. `DELETE /api/v1/nada` → 404 (la ruta no existe). |

### RF-03. Índice de la API
| | |
|---|---|
| **Origen** | R2, R4 |
| **Criterios de aceptación** | `GET /api/v1` y `GET /` → 200, `Content-Type: application/json; charset=utf-8` y `"nome":"API de horarios do bus urbano de Vilagarcía de Arousa"`, `"version":"1"`, `"actualizado":"2026-11-02"` y `"lineas":"/api/v1/lineas"` en `enlaces`. |

### RF-04. Lista de líneas y una línea
| | |
|---|---|
| **Origen** | R2, R4 |
| **Criterios de aceptación** | `GET /api/v1/lineas` → `"total":3`; la L2 sale como `"nome":"Carril – Vilaxoán"` (no `á`) y la L3 con `"num_paradas":5` y `"enlace":"/api/v1/lineas/3"` (no `\/api`). `GET /api/v1/lineas/2` → `"destino":"Peirao de Vilaxoán"`, `"laborable":["07:00","07:45",...]`, `"festivo":[]` y `"paradas":"/api/v1/lineas/2/paradas"`. `GET /api/v1/lineas/1?x[]=1` → 200 sin avisos. `GET /api/v1/lineas/9`, `/api/v1/lineas/0` y `/api/v1/lineas/99999999999999999999999` → **404** «No existe la línea 9» (o el número pedido). |

### RF-05. Paradas de una línea
| | |
|---|---|
| **Origen** | R5 |
| **Criterios de aceptación** | `GET /api/v1/lineas/2/paradas` → `"linea":{"id":2,"codigo":"L2",...}`, `"total":6`; la primera es `{"orden":1,"id":7,"nome":"Praza de Carril","lat":42.6108,"lon":-8.7736,"minutos":0,...}` y la sexta *Peirao de Vilaxoán* con `"minutos":24` y el enlace `/api/v1/paradas/10/proximos`. `GET /api/v1/lineas/9/paradas` → 404 «No existe la línea 9». |

### RF-06. Buscar paradas por nombre
| | |
|---|---|
| **Origen** | R6 |
| **Criterios de aceptación** | `GET /api/v1/paradas` → `"total":13`. `?nome=PRAZA` → 3 paradas (*Praza de Galicia*, *Praza de Ravella (Concello)* con `"lineas":["L1","L2","L3"]`, *Praza de Carril*). `?nome=vilaxoan` → 1: `{"id":10,"nome":"Peirao de Vilaxoán","lat":42.5847,"lon":-8.7895,"lineas":["L2"],...}`. `?nome=SALNÉS` → *Hospital do Salnés*; `?nome=%20rúa%20` → *Rúa Castelao*; `?nome=saude` → *Centro de saúde* (`["L3"]`). `?nome=zzz` y `?nome=<script>alert(1)</script>` → 200 con `"total":0,"datos":[]`. `?nome=a`, `?nome=`, `?nome=%20%20%20`, un texto de 41 letras y `?nome=%FF%FE` (no es UTF-8) → **400** con `"errors":{"nome":...}`; `?nome[]=praza` → 400 ««nome» debe ser un único valor». |

### RF-07. Próximos autobuses
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Próximos pasos de todas las líneas por la parada, desde la hora indicada (incluida), ordenados por hora y como mucho `limite`. |
| **Criterios de aceptación** | `GET /api/v1/paradas/4/proximos?dia=laborable&desde=08:10` → `"parada":{"id":4,"nome":"Praza de Ravella (Concello)"}`, `"dia":"laborable"`, `"desde":"08:10"`, `"total":5` y, en orden: 08:19 (9 min, L3, *Hospital do Salnés*, `#2a9d8f`), 08:37 (27, L1), 08:43 (33, L2), 09:07 (57, L1), 09:19 (69, L3); no sale el de las 08:07. `...&desde=08:19&limite=2` → 2: 08:19 con `"minutos":0` y 08:37. `dia=festivo&desde=09:00` → 10:07 (L1), 10:19 (L3), 12:07, 16:19, 17:07, ninguno de la L2 (no circula en festivos). Parada 10 en festivo → `"total":0,"datos":[]`; en sábado desde las 20:24 → 1 (20:24). Parada 13 laborable desde las 23:59 → 0. `GET /api/v1/paradas/1/proximos` sin parámetros → 200 con el día y la hora de ahora. `GET /api/v1/paradas/99/proximos` → 404 «No existe la parada 99»; `/api/v1/paradas/abc/proximos` y `/api/v1/paradas/4` → 404. |

### RF-08. Validar los parámetros de los próximos autobuses
| | |
|---|---|
| **Origen** | R3, R7 |
| **Criterios de aceptación** | Todos → **400** `application/problem+json`. `dia=domingo` → `"errors":{"dia":"Debe ser laborable, sabado, festivo"}`; también `dia=LABORABLE` y `dia[]=laborable`. `desde=25:00` → `"errors":{"desde":"Debe ser una hora HH:MM entre 00:00 y 23:59"}`; también `8:10`, `08:60`, `ocho`, `08:10` seguido de un salto de línea (`%0A`) y `desde[]=08:10` (««desde» debe ser un único valor»). `limite=0`, `21` o `2.5` → `"limite":"Debe ser un número entero entre 1 y 20"`. `dia=xoves&desde=99:99&limite=abc` → los tres errores en la misma respuesta. |

### RF-09. OPTIONS y HEAD
| | |
|---|---|
| **Origen** | R8 |
| **Criterios de aceptación** | `OPTIONS /api/v1/lineas` → **204** sin cuerpo, `Allow: GET, HEAD, OPTIONS`, `Access-Control-Allow-Origin: *`, `Access-Control-Allow-Methods: GET, HEAD, OPTIONS` y `Access-Control-Max-Age: 86400`; lo mismo con `Origin` y `Access-Control-Request-Method: GET` en `/api/v1/paradas/4/proximos`. `OPTIONS /api/v1/nada` → 404. `HEAD /api/v1/lineas` → 200 con `Content-Type: application/json` y `Cache-Control`, sin cuerpo. |

### RF-10. CORS y caché
| | |
|---|---|
| **Origen** | R9 |
| **Criterios de aceptación** | `GET /api/v1/lineas` (con o sin `Origin`) y `GET /api/v1/paradas?nome=praza` → `Access-Control-Allow-Origin: *` y `Cache-Control: public, max-age=3600`. `GET /api/v1/paradas/4/proximos?dia=sabado&desde=12:00` → primer autobús 12:07 y `Cache-Control: public, max-age=60`. Los errores (`/api/v1/lineas/9`, `?nome=a`) → `Cache-Control: no-store` y también `Access-Control-Allow-Origin: *`. |

### RF-11. Página de los próximos autobuses
| | |
|---|---|
| **Origen** | R10 |
| **Criterios de aceptación** | Al abrir `horarios.html`: desplegable de líneas con *Todas las paradas*, *L1 · Circular centro*, *L2 · Carril – Vilaxoán* y *L3 · Centro – Hospital do Salnés*; 13 paradas; el día y la hora de ahora. Elegir L2 → 6 paradas, de *Praza de Carril* a *Peirao de Vilaxoán*. Elegir *Praza de Ravella*, laborable, 08:10 y pulsar el botón → título «Praza de Ravella (Concello): laborable, desde las 08:10» y 5 filas, la primera «08:19 · 9 min · L3 · Hospital do Salnés» y la última con «1 h 9 min». Escribir `VILAXOAN` en la búsqueda → solo *Peirao de Vilaxoán*; `zzz` → «Ninguna parada contiene «zzz».». *Peirao de Vilaxoán* en festivo → «No quedan autobuses…». Una parada inexistente (cambiando su `value` con F12 a 99) → «No se pudo consultar: No existe la parada 99». La página no se recarga en ningún caso (pestaña Red: solo peticiones `fetch`). |

### RF-12. Documentación
| | |
|---|---|
| **Origen** | R11 |
| **Criterios de aceptación** | `public/openapi.yaml` se abre sin errores en Swagger Editor y documenta `/lineas`, `/lineas/{id}`, `/lineas/{id}/paradas`, `/paradas` y `/paradas/{id}/proximos` con sus parámetros (`nome` de 2 a 40, `dia` con `enum`, `desde` con `pattern`, `limite` de 1 a 20) y las respuestas 200, 400 y 404. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 sin Composer ni base de datos; funciona con `php -S 127.0.0.1:8000 -t public public/index.php` y en XAMPP (con `.htaccess` o escribiendo `index.php/` en la URL). | Enunciado |
| RNF-02 | Un único punto de entrada (`public/index.php`); los datos y el código de `src/` quedan fuera de la carpeta pública. | R1 |
| RNF-03 | Todas las rutas de la API empiezan por `/api/v1`. | Enunciado |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Añadir una ruta es añadir una línea a la tabla de rutas y una función en `src/acciones.php`. | R1 |
| RNF-05 | Las funciones de `src/horarios.php` reciben y devuelven arrays, sin HTTP ni `echo`: se pueden probar por separado. | Organización |
| RNF-06 | Los límites, los tipos de día, los métodos admitidos y los segundos de caché son constantes de `src/config.php`. | R7, R9 |
| RNF-07 | `declare(strict_types=1)`, tipos en parámetros y retornos, y comentarios que guían la lectura. | Calidad |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-08 | Se valida todo lo que llega en la URL: ids solo con cifras, `dia` con lista blanca, `desde` con expresión regular, `limite` con `filter_var`, `nome` con longitud y codificación; ningún parámetro como array provoca avisos. | R6, R7 |
| RNF-09 | Ningún aviso ni mensaje técnico de PHP en las respuestas (`set_error_handler` + 500 genérico; el detalle, con `error_log`). | R3 |
| RNF-10 | En JavaScript, los datos de la API se escriben con `textContent`, `append()` o `new Option()`, nunca con `innerHTML`. | R10 |
| RNF-11 | `Access-Control-Allow-Origin: *` solo porque la API es pública, de solo lectura y no usa cookies ni claves. | R9 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Los errores de la API son útiles para quien la usa: `detail` en castellano y `errors` con el problema de cada parámetro. | R3 |
| RNF-13 | La página usa un `estilos.css` propio, sin CDN; los errores se distinguen por el color. | R10 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- `GET /api/v1/paradas/{id}` y la búsqueda de las paradas más cercanas a unas coordenadas.
- `ETag` + `If-None-Match` → 304.
- Swagger UI o un mapa de las paradas con Leaflet.
- Calendario de festivos entre semana.
- Escribir en la API (crear o cambiar horarios) con autenticación: no se pide; la API es de solo lectura.
