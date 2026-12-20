# TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira — SOLUCIÓN-01 con htmx (sin Jaxon)

**Enfoque**: el mismo enunciado, resuelto con **htmx 2.0.11** en lugar de Jaxon. El login sigue siendo una página
"clásica" (formulario POST y redirección). Una vez dentro, la página del tablón se dibuja **una sola vez** con PHP
(contadores, formulario de alta, filtro y listado) y a partir de ahí todo funciona **sin recargar y sin JavaScript
propio**: los formularios y los botones llevan atributos `hx-*` que le dicen a htmx a qué PHP llamar y dónde poner
el **HTML** que devuelve. La clase `Tablon` de Jaxon se convierte en cinco **endpoints** de `public/`
(`filtrar.php`, `crear.php`, `resolver.php`, `estado.php` y `borrar.php`); cada uno comprueba la sesión, el método,
el token CSRF (los que cambian datos), el rol y los datos, igual que cada método de `Tablon`, y responde con un
**fragmento** de HTML escrito con las mismas funciones que la página. Sin Jaxon no hay dependencias: **no hay
Composer** (un autoload propio carga las clases).

Qué cambia respecto a Jaxon, requisito a requisito, en [`../ADAPTACION-HTMX.md`](../ADAPTACION-HTMX.md).

| Fichero | Qué hace |
|---|---|
| `config.php` | Datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`). |
| `arranque.php` | Lo incluye cada página y cada endpoint: configuración, **autoload propio** (`spl_autoload_register`: `Tic\Modelo\Usuario` → `src/Modelo/Usuario.php`, el PSR-4 de Composer escrito a mano), `src/funciones.php`, zona horaria, manejador de excepciones (detalle con `error_log`, al usuario un mensaje sin datos técnicos y código 500) y `Sesion::iniciar()`. |
| `src/Modelo/Conexion.php`, `Usuario.php`, `Estado.php`, `Incidencias.php` | **Igual que con Jaxon**: una única conexión PDO; el usuario `readonly` con `puedeBorrar()`; el `enum Estado` con `etiqueta()`, `desde()` (lista blanca) y `siguiente()`; todo el SQL con consultas preparadas (`listar()` con `LIKE` escapado, `cambiarEstado()` con el estado anterior en el `WHERE`, `borrar()` con la regla del profesorado en el `WHERE`). |
| `src/Modelo/Sesion.php` | Igual que con Jaxon (`iniciar()`, `entrar()`, `salir()`, `usuario()`) más `token()`: el **token CSRF** de la sesión. |
| `src/Peticion.php` | Lo que era `AyudasTablon`: lo que comparten los endpoints. `usuario()` (sin sesión: **401 + `HX-Redirect`** al login), `exigirMetodo()` (405), `exigirToken()` (403 si la cabecera `X-CSRF-Token` no es la de la sesión, con `hash_equals`), `aviso()` (un error en `#mensaje` con `HX-Retarget` + `HX-Reswap`), `texto()` e `id()`. |
| `src/funciones.php` | Las funciones que escriben HTML, **las mismas para la página y para las respuestas**: `e()`, `fecha()`, `htmlContadores()`, `htmlMensaje()`, `htmlSinResultados()`, `filaIncidencia()` (la fila con sus botones `hx-*`), `filaNuevaFueraDeBanda()`, `formularioNueva()`, `formularioResolver()` y `hxJson()` (JSON para `hx-vals` / `hx-headers`). |
| `public/index.php` | El tablón: exige la sesión y dibuja la página. En el `<head>`, la configuración de htmx (`responseHandling`) y `js/htmx.min.js`; en `<body>`, `hx-headers` con el token. |
| `public/filtrar.php` | `GET`: las filas del filtro (van a `#cuerpo`). Lo que era `Tablon::filtrar()`. |
| `public/crear.php` | `POST`: el alta. Con errores, **422** y el formulario con los errores; si va bien, el formulario vacío y, fuera de banda, la fila nueva arriba, el mensaje y los contadores. Lo que era `Tablon::crear()`. |
| `public/resolver.php` | `GET`: el formulario del comentario para la ventana `<dialog>` (solo la coordinación y solo incidencias en curso). Con Jaxon lo hacía `tablon.js` sin preguntar al servidor. |
| `public/estado.php` | `POST`: Empezar o Resolver. La respuesta es la **fila nueva**, que sustituye a la de la página, más el mensaje y los contadores. Lo que era `Tablon::cambiarEstado()`. |
| `public/borrar.php` | `DELETE`: borrar (el id en la URL). Lo que era `Tablon::borrar()`. |
| `public/login.php`, `public/logout.php` | Igual que con Jaxon (formularios normales), y el login enseña "Tu sesión ha terminado. Vuelve a entrar." cuando llega desde `HX-Redirect`. |
| `public/js/htmx.min.js` | htmx 2.0.11 (licencia 0BSD), copiado en el proyecto: sin CDN. |
| `public/estilos.css` | Estilos propios, sin CDN. |

**No hay `tablon.js`**. El único JavaScript escrito a mano son dos atributos `hx-on` de una línea en el `<dialog>`
(ver abajo): abrir una ventana **modal** solo se puede hacer con `showModal()`.

## Qué hace cada atributo de htmx

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<meta name="htmx-config">` | `responseHandling` | — | Además de los 2xx, htmx **intercambia** las respuestas **403, 404, 409 y 422** (por defecto, htmx 2 no intercambia ningún 4xx). Los 401 llevan `HX-Redirect` y los 5xx no se intercambian. |
| `<body>` | `hx-headers='{"X-CSRF-Token":"…"}'` | Todas las peticiones de htmx de la página llevan esa cabecera (**se hereda**). | — |
| `<form id="fFiltro">` | `hx-get="filtrar.php"`, `hx-target="#cuerpo"` | Al enviarlo (botón **Filtrar** o *Intro*): `GET filtrar.php?aula=3&estado=&texto=pc`. | Las filas, **dentro** de `<tbody id="cuerpo">` (`innerHTML`). Fuera de banda: `#sinResultados` y `#mensaje` (vacío). |
| `<input name="texto">` (dentro de `fFiltro`) | `hx-get="filtrar.php"`, `hx-trigger="input changed delay:400ms"`, `hx-include="#fFiltro"` | Mientras se escribe (400 ms después de la última tecla, solo si el texto ha cambiado). Un GET **no** incluye el formulario que lo contiene: `hx-include` añade el aula y el estado. | Lo mismo: hereda `hx-target="#cuerpo"` del formulario. |
| `<form id="fNueva">` (lo escribe `formularioNueva()`) | `hx-post="crear.php"`, `hx-target="this"`, `hx-swap="outerHTML"` | `POST crear.php` con aula, equipo y descripción (y el token en la cabecera). | **El formulario entero**: con errores (422), el mismo con lo escrito y cada error en su `<span>`; si va bien, uno vacío. Fuera de banda: la fila nueva (`<template><tbody hx-swap-oob="afterbegin:#cuerpo">`), `#mensaje`, `#contadores`, `#sinResultados`. |
| Botón **Empezar** (coordinación, incidencias abiertas) | `hx-post="estado.php"`, `hx-vals='{"id":1,"estado":"en_curso"}'`, `hx-target="closest tr"`, `hx-swap="outerHTML"` | `POST estado.php` con `id=1&estado=en_curso` (`hx-vals` añade valores que no están en ningún campo). | **La fila** (`<tr>` más cercano) se sustituye por la nueva: contenido, clase (color) y botones. Fuera de banda: `#mensaje` y `#contadores`. |
| Botón **Resolver** (coordinación, incidencias en curso) | `hx-get="resolver.php?id=2"`, `hx-target="#resolver"` | `GET resolver.php?id=2`. | El formulario del comentario, dentro de `<div id="resolver">`, en la ventana. |
| `<dialog id="dResolver">` | `hx-on::after-swap="if (!this.open) this.showModal()"`, `hx-on:cerrar-resolver="this.close()"` | — | Cuando llega el formulario a `#resolver`, el evento `htmx:afterSwap` sube hasta el `<dialog>` y lo **abre** (modal). El evento `cerrar-resolver` (cabecera `HX-Trigger` de `estado.php`) lo **cierra**. *Cancelar* es un `<form method="dialog">`: lo cierra el navegador, sin JavaScript. |
| `<form id="fResolver">` (lo escribe `formularioResolver()`) | `hx-post="estado.php"`, `hx-vals='{"id":2,"estado":"resuelta"}'`, `hx-target="#inc-2"`, `hx-swap="outerHTML"` | `POST estado.php` con id, estado y `comentario`. | Si va bien, **la fila** `#inc-2` (como Empezar) y `HX-Trigger: cerrar-resolver`. Si falta el comentario, 422 con `HX-Retarget: #fResolver`: el error va al propio formulario y la ventana sigue abierta. |
| Botón **Borrar** (quien puede) | `hx-delete="borrar.php?id=5"`, `hx-confirm="¿Seguro que quieres borrar la incidencia n.º 5?"`, `hx-target="closest tr"`, `hx-swap="delete"` | Después del `confirm()` del navegador, `DELETE borrar.php?id=5` (en htmx 2, los parámetros de un DELETE van en la URL). | `delete`: htmx **quita la fila**. Fuera de banda: `#mensaje` y `#contadores`. |
| Respuestas de error (`Peticion::aviso()`) | cabeceras `HX-Retarget: #mensaje`, `HX-Reswap: outerHTML` | — | Sea cual sea el destino del elemento que pidió, el error **sustituye a `#mensaje`** (con la clase `error`) y nada más cambia. Es lo que con Jaxon era el `alert`. |
| Sin sesión (`Peticion::usuario()`) | cabecera `HX-Redirect: login.php?sesion=caducada` (con código 401) | — | htmx **cambia de página** al login (con Jaxon, `alert` + `redirect`). Un `Location` no serviría: el XMLHttpRequest de htmx seguiría la redirección y el HTML del login acabaría dentro de la tabla. |

**¿Errores del alta con 422 o con 200?** Esta solución usa **422** (*Unprocessable Content*) y configura
`responseHandling` para que htmx lo intercambie. Así el código dice la verdad: en F12 → Red un alta con errores se
ve en rojo y distinta de una correcta (200), las pruebas automáticas lo comprueban por el código y el mismo
criterio sirve para los demás errores (403 sin permiso, 404 no existe, 409 estado que no toca). La alternativa (200
con el formulario y sus errores) funciona sin configurar nada, pero entonces "ha ido bien" y "los datos no valen"
tienen el mismo código. Ojo: con esa configuración un 422 cuenta como `event.detail.successful === true` para los
eventos de htmx; aquí no importa, porque el formulario no se vacía con JavaScript (`hx-on::after-request` +
`this.reset()`), sino porque el servidor devuelve uno vacío.

Con Jaxon, la respuesta eran **órdenes** (`assign`, `html`, `prepend`, `remove`, `alert`, `call`, `redirect`) que
aplicaba `jaxon.core.js`; con htmx la respuesta es el **HTML** que se ve, y los atributos (y las cabeceras `HX-*`)
dicen dónde va.

## Seguridad

- **Cada endpoint** empieza igual: `Peticion::usuario()` (sin sesión, 401 + `HX-Redirect`, o `Location` si la
  petición no es de htmx), `Peticion::exigirMetodo()` (405 "Petición no válida."), `Peticion::exigirToken()` en los
  que cambian datos (`crear`, `estado`, `borrar`) y después el rol y los datos. `filtrar.php` y `resolver.php` solo
  leen (GET) y por eso no piden token. La cabecera `HX-Request` **no** se usa como seguridad: cualquiera puede
  enviarla (`curl -H "HX-Request: true"`); solo decide si se responde con `HX-Redirect` o con `Location`.
- **CSRF**: el token se guarda en la sesión (`Sesion::token()`, `random_bytes`), la página lo pone en `hx-headers`
  del `<body>` y cada endpoint que cambia datos lo compara con `hash_equals()`. Además, la cookie es `SameSite=Lax`.
- Todo lo que llega se valida igual que con Jaxon: los ids con `filter_var` (`abc`, `0`, `-4`, `1.5`, `id[]=1`,
  inexistentes → "Esa incidencia no existe."), los estados con el `enum` (lista blanca), los textos por tipo
  (`is_string`: `aula[]=1` no vale) y por longitud.
- Ya no hay una "clase registrada" en la que cualquier método público se pueda pedir a mano (Jaxon 5 rechaza los
  privados, pero había que dejar las ayudas fuera de ella): el navegador solo puede pedir los ficheros de
  `public/`; `src/Peticion.php` y el modelo están fuera.
- Todo el HTML de las respuestas pasa por `e()`, igual que el de la página (las mismas funciones). Ningún fragmento
  lleva `<script>`.
- Las reglas se repiten en el SQL (`UPDATE ... AND estado = ?`, `DELETE ... AND usuario_id = ? AND estado =
  'abierta'`): si dos personas actúan a la vez, la segunda recibe "Alguien acaba de cambiar esa incidencia" (409).

## Cómo instalar y probar

1. Crea la base de datos con [`../incidencias.sql`](../incidencias.sql) (**el mismo** que en la versión con
   Jaxon): `mysql -u root -p < incidencias.sql` o, en phpMyAdmin, *Importar*. Se puede volver a ejecutar para
   empezar de cero.
2. No hay que instalar nada más (no hay Composer). Arranca el servidor con `public/` como raíz y abre
   http://localhost:8000:

   ```bash
   php -S localhost:8000 -t public
   ```

   (O copia la carpeta a `htdocs` y abre `http://localhost/.../public/`.) Si tu MariaDB no está en el puerto 3306
   (en algunos XAMPP es el 3307), cámbialo en `config.php`. htmx está en `public/js/`: funciona sin Internet.

Usuarios de prueba:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `xoan` | `Xoan.2026` | Xoán Vidal Rial | coordinación TIC |
| `antia` | `Antia.2026` | Antía Lorenzo Pazos | profesorado |
| `brais` | `Brais.2026` | Brais Otero Castro | profesorado |

## Qué mirar con las herramientas del navegador (F12)

- **Red** (filtra por *Fetch/XHR*): cada acción es una petición a su PHP: `GET filtrar.php?aula=3&estado=&texto=`,
  `POST crear.php`, `GET resolver.php?id=2`, `POST estado.php`, `DELETE borrar.php?id=5`. En las **cabeceras de la
  petición** verás las de htmx (`HX-Request: true`, `HX-Trigger` con el id del elemento, `HX-Target`,
  `HX-Current-URL`) y la del token, `X-CSRF-Token`. En la **respuesta**, HTML normal: compáralo con el JSON de
  órdenes de Jaxon. Fíjate en los códigos (200, 422 en un alta con errores, 403 si Antía intenta borrar la n.º 4) y
  en las **cabeceras de la respuesta** `HX-Retarget` / `HX-Reswap` (errores), `HX-Trigger: cerrar-resolver` (al
  resolver) y `HX-Redirect` (sin sesión: borra la cookie `PHPSESSID` en *Aplicación* y pulsa Filtrar).
- **Red → Editar y reenviar** (o `curl`): repite como `antia` un `POST estado.php` con `id=1&estado=en_curso`:
  403 "Solo la coordinación TIC…", y nada cambia. Quita la cabecera `X-CSRF-Token`: 403 "Petición no válida…".
- **Elementos**: quita el atributo `required` del formulario de alta y envíalo vacío: los errores llegan del
  servidor (422), junto a cada campo. Mira cómo `<p id="contadores">` y `<p id="mensaje">` se sustituyen enteros.
- Ninguna petición va a un CDN: no hay `jaxon.core.js` ni `tablon.js`.

## Qué mirar con el depurador (Xdebug + VS Code)

- Un punto de ruptura en `public/crear.php` (después de leer `$valores`) y envía el formulario: el depurador se para
  en la **petición de htmx**. Mira `$_POST` y `$_SERVER['HTTP_X_CSRF_TOKEN']`, y sigue hasta el `echo` del final.
- En `Peticion::aviso()`: pulsa Borrar en una incidencia que no puedes borrar (desde la consola o con *Editar y
  reenviar*) y mira las cabeceras que se envían antes del `exit`.
- En `Incidencias::listar()`: el SQL que se construye y el array `$valores` con cada filtro.
- Los endpoints también se pueden abrir en el navegador para depurarlos: `http://localhost:8000/filtrar.php?aula=3`.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene el proyecto completo tal como queda al
terminar cada paso. Todos los pasos se pueden ejecutar con `php -S localhost:8000 -t public` en la carpeta del paso.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase y cada endpoint con sus TODO (firma y descripción de cada función o método, partes de cada endpoint) y el esqueleto HTML con htmx cargado, sin atributos `hx-*` ni código PHP. |
| paso2 | Capas y acceso **sin Composer**: `config.php`, `arranque.php` con el autoload propio, `Conexion`, `Usuario`, `Estado` (etiquetas), `Sesion`, `Incidencias::contadores()`, `htmlContadores()`; login con `password_verify` y `session_regenerate_id`, logout por POST y la página protegida con los contadores. Todavía sin htmx. |
| paso3 | El listado y **el primer endpoint**: `filaIncidencia()`, `listar()` y `aulas()`; `Peticion` (sesión con `HX-Redirect`, método, `aviso()` con `HX-Retarget`); `filtrar.php` con lista blanca; en la página, `hx-get` + `hx-target` en `fFiltro`, `hx-include` en el texto, `#sinResultados` y `#mensaje` fuera de banda y `responseHandling` para los 4xx. |
| paso4 | Alta con `hx-post`: el token CSRF (`Sesion::token()`, `hx-headers` en `<body>`, `exigirToken()`), `formularioNueva()` (la página y la respuesta), errores con **422** junto a cada campo, la fila nueva arriba (`<template>` + `hx-swap-oob="afterbegin:#cuerpo"`), formulario vacío, mensaje y contadores fuera de banda. |
| paso5 | Cambio de estado solo para la coordinación: Empezar (`hx-post` + `hx-vals`, `closest tr` + `outerHTML`), Resolver (`resolver.php` + la ventana `<dialog>` con dos `hx-on`), `estado.php` con `Estado::siguiente()`, el `UPDATE` con el estado anterior, `HX-Retarget` para el error del comentario y `HX-Trigger` para cerrar la ventana. |
| **paso6 (último)** | **Solución completa.** Borrar: `Usuario::puedeBorrar()`, el botón solo a quien puede (`hx-delete`, `hx-confirm`, `hx-swap="delete"`), `borrar.php` con la regla en el `WHERE`. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso3" "SOLUCION PASO A PASO/paso4"
```

## Propuesta de uso en clase

1. Entregar el enunciado, [`ADAPTACION-HTMX.md`](../ADAPTACION-HTMX.md), `incidencias.sql` y el **paso1**, y pedir
   que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3: `filtrar.php` frente a `Tablon::filtrar()` (la misma validación, pero devuelve filas en vez de
     órdenes), por qué `Peticion::usuario()` usa `HX-Redirect` y no `Location`, y `hx-include` en un GET;
   - paso3 → paso4: el 422 con el formulario otra vez frente a los `assign` de cada error, y por qué la fila nueva
     va dentro de un `<template>`;
   - paso4 → paso5: llamar a `estado.php` con la sesión de una profesora (pestaña Red → *Editar y reenviar*), el
     `AND estado = ?` del `UPDATE`, y la ventana: qué hace el servidor (`HX-Trigger`) y qué hace `hx-on`.
