# Requisitos — TAREA-06 (MEDIA): Stock de la tienda con htmx

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y htmx**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R10) del que procede cada uno. Los criterios de aceptación usan los
datos de [`stock.sql`](stock.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Stock | Unidades de un producto en una tienda (tabla `stocks`). Sin fila, 0 unidades. |
| Agotado | Producto con 0 unidades en la tienda elegida. |
| htmx | Librería JavaScript que, con atributos `hx-*`, hace peticiones al servidor y mete el HTML de la respuesta en la página. |
| Fragmento | Trozo de HTML que devuelve el servidor a htmx (la tabla, una fila, el resumen), no una página completa. |
| Petición de htmx | La que lleva la cabecera `HX-Request: true`. Cualquiera puede enviarla: solo sirve para decidir qué HTML se devuelve. |
| Endpoint | Cada PHP de `public/` que recibe peticiones: `login.php`, `logout.php`, `panel.php`, `fila.php`, `stock.php`, `resumen.php`. |
| Token CSRF | Valor aleatorio guardado en la sesión que acompaña a las peticiones que cambian datos (cabecera `X-CSRF-Token` o campo `csrf`). |

---

## 1. Requisitos funcionales

### RF-01. Entrar y salir sin JavaScript
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | `login.php` (formulario POST) comprueba el usuario con `password_verify()`; si es correcto, `session_regenerate_id(true)`, el id en la sesión y redirección al panel (PRG). `logout.php` cierra la sesión solo por POST. |
| **Criterios de aceptación** | Sin sesión, `panel.php` lleva al login. `antia` / `mala` → "Usuario o contraseña incorrectos." con `antia` en el campo. `nadie` / `encargado123`, los campos vacíos o `usuario[]=antia` → el mismo mensaje, sin avisos. Usuario `<script>alert(1)</script>` → se ve escapado. `antia` / `encargado123` → panel con "Antía Lorenzo Pazos · rol: encargado" y Salir; abrir `login.php` lleva al panel. Un GET a `logout.php` no cierra la sesión; Salir (POST con el token) lleva al login con "Has cerrado la sesión. ¡Hasta pronto!". `login.php?aviso=<script>` no escribe nada. |

### RF-02. Entrar con htmx
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | El formulario de login se envía con `hx-post`; la respuesta de htmx es el formulario con el error o un `HX-Redirect`. |
| **Criterios de aceptación** | POST con `HX-Request: true` y `antia` / `mala` → código 200 y **solo** `<form id="form-login" ... hx-post="login.php" hx-target="this" hx-swap="outerHTML">` con el error y `value="antia"` (sin `<!DOCTYPE`). Con `antia` / `encargado123` → código **204**, cabecera `HX-Redirect: panel.php` y la cookie de la sesión nueva. |

### RF-03. Panel y tabla
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | La página del panel con el usuario, Salir, los filtros y la tabla de la tienda elegida (todos los productos de la familia elegida con sus unidades en esa tienda). |
| **Criterios de aceptación** | Sin filtro: "CENTRAL · Todas las familias · 26 productos", fila `<tr id="stock-1">` con `3DSNG`, "Nintendo 3DS negro", "270,00 €". `?tienda=1&familia=CONSOL` → 2 productos (n.º 1 con 2 unidades y n.º 19 con 1). `?tienda=3&familia=CONSOL` → los dos con 0. `?tienda=2&familia=ROUTER` → "No hay productos de la familia Routers.". `?tienda=99`, `abc`, `0`, `1.5`, vacío, `tienda[]=1`, `familia=XXXX`, `familia[]=TV`, `familia=<script>…` → **400** "La tienda o la familia no son válidas.". |

### RF-04. Filtrar con htmx
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Al cambiar un desplegable, `hx-get` a `panel.php` y el fragmento de la tabla se mete en `#zona-stock`. |
| **Criterios de aceptación** | La página carga `js/htmx.min.js` y el formulario lleva `hx-get="panel.php" hx-trigger="change" hx-target="#zona-stock"` y `hx-replace-url="true"`; «Ver» está dentro de `<noscript>`. GET con `HX-Request: true` a `panel.php?tienda=3&familia=CONSOL` → solo la tabla de SUCURSAL2 (sin `<!DOCTYPE`, sin `<form`, sin `id="zona-stock"`) y `Vary: HX-Request`. La misma URL con además `HX-History-Restore-Request: true` → la página completa con SUCURSAL2 y Consolas seleccionadas. Filtro mal con htmx → 400 con el mensaje en texto plano. |

### RF-05. Editar en la fila
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Editar pide la fila de edición; Cancelar, la fila normal; las dos sustituyen a la fila entera. |
| **Criterios de aceptación** | Cada fila (como `antia`) tiene `hx-get="fila.php?producto=1&amp;tienda=1&amp;modo=editar"` con `hx-target="closest tr" hx-swap="outerHTML"`. `fila.php?producto=19&tienda=1&modo=editar` → `<tr id="stock-19" class="editando">` con `<input type="number" name="unidades" value="1" min="0" max="9999"`, los ocultos `producto` = 19 y `tienda` = 1, Guardar (`hx-put="stock.php" hx-include="closest tr"`) y Cancelar. Sin `modo` o con `modo=ver` → la fila normal. `producto=abc`, `producto[]=19`, sin tienda, `producto=0`, `modo=borrar` o `modo[]=editar` → **400** "Petición no válida."; `producto=999` o `tienda=99` → **404** "Ese producto o esa tienda no existen.". |

### RF-06. Guardar las unidades
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | PUT a `stock.php` con `producto`, `tienda` y `unidades` en el cuerpo; 422 con la fila de edición si las unidades no valen. |
| **Criterios de aceptación** | `producto=19&tienda=1&unidades=5` → 200 y `<tr id="stock-19">` con 5 unidades; al volver a pedir la fila, 5. `unidades` = `-1`, `10000`, `abc`, vacío, `   `, `2.5`, `1e3`, `+5`, `0x1A`, `<script>alert(1)</script>`, `unidades[]=3` o sin `unidades` → **422**, `<tr id="stock-19" class="editando">` con "Escribe un número entero de 0 a 9999." y lo escrito escapado; no cambia nada. ` 0007 ` → 7. `producto=abc`, `producto[]=19` o cuerpo vacío → 400; `producto=999` o `tienda=99` → 404. El producto n.º 2 (sin fila en SUCURSAL1) con 4 unidades → la fila se crea y la tabla de SUCURSAL1 · Ordenadores lo muestra con 4. La página lleva `<meta name="htmx-config">` con `{"code":"422","swap":true}`. |

### RF-07. Resumen y agotados
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | El resumen de la tienda (unidades en total y productos agotados) se recarga solo con el evento `stockCambiado` que envía el servidor al guardar; las filas con 0 unidades, en rojo. |
| **Criterios de aceptación** | Datos de partida: SUCURSAL2 → `id="total-unidades">18<` y `id="agotados">15<` ("de 26 productos agotados"). Un PUT correcto lleva `HX-Trigger: stockCambiado`. Producto n.º 4 en SUCURSAL2 a 10 → total 27; n.º 1 en SUCURSAL2 (sin fila) a 3 → total 30 y 14 agotados; n.º 4 a 0 → total 20, 15 agotados y la fila `<tr id="stock-4" class="agotado">`. La sección lleva `hx-trigger="stockCambiado from:body, change from:#filtro-tienda" hx-include="#filtro-tienda"`. `resumen.php?tienda=abc`, `tienda[]=1` o sin tienda → 400; `tienda=99` → 404 "Esa tienda no existe.". |

### RF-08. Sesión en cada endpoint
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Sin sesión, o con la sesión caducada por inactividad, ningún endpoint devuelve datos. |
| **Criterios de aceptación** | Sin cookie o con una cookie de una sesión que no existe, `panel.php` (con `HX-Request`), `fila.php`, `resumen.php` y el PUT a `stock.php` → **401** con `HX-Redirect: login.php?aviso=caducada` y sin filas; la base de datos no cambia. `panel.php` sin `HX-Request` → 302 a `login.php`. Después de `INACTIVIDAD` segundos sin peticiones, la siguiente petición de htmx → 401 + `HX-Redirect` y `login.php?aviso=caducada` muestra "Tu sesión ha caducado. Vuelve a entrar.". |

### RF-09. Rol de solo consulta
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | El rol `consulta` ve el panel, los filtros y el resumen, pero no puede editar. |
| **Criterios de aceptación** | Como `brais`: "Brais Otero Castro · rol: consulta", sin `<th>Acciones</th>` ni botones Editar (tampoco en el fragmento de los filtros ni en `fila.php`). `fila.php?...&modo=editar` y el PUT (con su token) → **403** "Tu usuario solo puede consultar el stock." y nada cambia. |

### RF-10. Token CSRF y método
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | El PUT exige la cabecera `X-CSRF-Token` de la sesión; `stock.php` solo admite PUT; Salir exige el token del campo oculto. |
| **Criterios de aceptación** | `<body hx-headers='{"X-CSRF-Token":"…"}'>` (64 cifras hexadecimales) y el mismo valor en `<input type="hidden" name="csrf">` del formulario de Salir. PUT sin la cabecera, con 64 ceros o vacía → **403** "La petición no es válida: recarga la página." y nada cambia; con la buena → 200. GET, POST o DELETE a `stock.php` → **405** "Método no permitido." con `Allow: PUT`. POST a `logout.php` sin `csrf` o con `csrf=falso` → 403 y la sesión sigue abierta. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MariaDB / MySQL; funciona con `php -S localhost:8000 -t public` o en XAMPP. Sin avisos en PHP 8.4/8.5. | Módulo |
| RNF-02 | htmx 2.0.11 en una copia local (`public/js/htmx.min.js`), sin CDN; ningún `.js` propio (como mucho, atributos `hx-on` cortos). | Enunciado |
| RNF-03 | El servidor responde con HTML: páginas completas o fragmentos; nunca JSON. | Enunciado |
| RNF-04 | PDO con `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`, DSN con puerto y `utf8mb4`; una sola conexión por petición. | R2 |
| RNF-05 | Sin Composer: `arranque.php` carga las clases con `require`. | R1 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-06 | Todo el SQL en `Usuario` y `Stock`; las páginas no tienen SQL. | R2 |
| RNF-07 | Cada trozo de HTML que se repite (formulario de login, tabla, fila, fila de edición, resumen) se escribe en una sola función de `src/vistas.php`, que usan la página completa y los fragmentos. | R5-R9 |
| RNF-08 | Las comprobaciones que se repiten (sesión, rol, token, método) son funciones de `src/funciones.php` llamadas al principio de cada endpoint. | R10 |
| RNF-09 | `declare(strict_types=1)` y tipos en parámetros, propiedades y retornos. | Módulo |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-10 | Contraseñas con `password_hash()` / `password_verify()`; el mismo mensaje si falla el usuario o la contraseña; `session_regenerate_id(true)` al entrar; logout solo por POST; cookie `httponly` y `SameSite=Lax`; modo estricto. | R3 |
| RNF-11 | La cabecera `HX-Request` solo decide qué HTML se devuelve; la sesión, el rol y el token se comprueban en **cada** endpoint, aunque la página no muestre el botón. | R10 |
| RNF-12 | Token CSRF aleatorio (`random_bytes`) en la sesión, enviado con `hx-headers` (heredado desde `<body>`) y comparado con `hash_equals`; los cambios de datos van por PUT, nunca por GET. | R10 |
| RNF-13 | Todos los parámetros (de la URL y del cuerpo) se validan: ids con `filter_var`, existencia en la base de datos, tipos (`is_string`), unidades 0-9999. Consultas preparadas siempre. | R5-R9 |
| RNF-14 | `htmlspecialchars` (función `e()`) en toda salida, también en los fragmentos; ningún `<script>` en las respuestas; ningún aviso de PHP con ninguna entrada; ningún mensaje técnico al usuario (el detalle con `error_log()`). | R10 |
| RNF-15 | `header('Location: ...')` siempre seguido de `exit`; con htmx, `HX-Redirect`. | R3, R4, R10 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | Sin JavaScript se puede entrar, filtrar (botón «Ver») y salir; editar requiere JavaScript (aviso en `<noscript>`). | R3, R5 |
| RNF-17 | Los errores de validación aparecen dentro de la fila; las filas agotadas en rojo; el resto de errores de htmx (403, 404, 405) en un aviso visible. | R8-R10 |
| RNF-18 | Estilos propios en `public/estilos.css`, sin librerías ni CDN. | Enunciado |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-19 | El trabajo se entrega en el repositorio privado de GitHub del alumno, con `stock.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Guardar con Intro y cancelar con Escape (`hx-trigger` con filtro de teclas).
- Historial de cambios en otra tabla, guardado en la misma transacción que el stock.
- Aviso de éxito con `hx-swap-oob`.
- Sondeo del resumen (`hx-trigger="every 30s"`) para ver los cambios de otras personas.
