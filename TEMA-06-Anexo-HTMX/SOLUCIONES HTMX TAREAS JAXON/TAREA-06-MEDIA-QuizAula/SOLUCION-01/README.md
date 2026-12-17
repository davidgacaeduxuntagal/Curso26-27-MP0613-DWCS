# TAREA-06 MEDIA: QuizAula, cuestionarios en directo en clase — SOLUCIÓN-01 con htmx (sin Jaxon)

**Enfoque**: el mismo juego, las mismas reglas, los mismos mensajes y la misma base de datos `t06_quiz` que la
solución con Jaxon, pero **sin Jaxon, sin Composer y sin un solo fichero `.js` propio**. Las páginas
(`index.php`, `profesor.php`, `alumno.php`) dibujan con PHP sus bloques al cargar; después, cada botón hace una
petición de **htmx 2.0.11** (`public/js/htmx.min.js`, nuestra copia, sin CDN) a uno de los dos **puntos de entrada**,
`public/panel.php` (lo que con Jaxon era la clase `PanelProfesor`) o `public/pantalla.php` (`PantallaAlumno`). El
servidor contesta con **HTML**: cada bloque con su `id` y `hx-swap-oob`, que htmx coloca en el elemento de la página
que tiene ese `id`. Con Jaxon el servidor mandaba órdenes (`html('partida', …)`, `alert`, `redirect`, `call`); con
htmx manda el HTML y las cabeceras `HX-*`.

Lo que comparten todos los navegadores de la clase (partidas, jugadores, respuestas) sigue en la base de datos; en
la **sesión** solo están el rol, el id y el token CSRF. Las pantallas se actualizan solas con un **sondeo**: un
formulario oculto con `hx-trigger="every 2s"` envía la **firma** (`md5`) del HTML que tiene cada bloque y el servidor
contesta solo los bloques que han cambiado, **204** si no ha cambiado ninguno y **286** (htmx deja de preguntar)
cuando la partida del alumno ha terminado.

| Fichero | Qué hace |
|---|---|
| `config.php` | Datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`). |
| `arranque.php` | Lo incluyen las páginas y los dos puntos de entrada: `config.php`, un **autoload propio** (`QuizAula\…` → `src/…`, lo que hacía Composer), `Sesion::iniciar()` y las funciones comunes: `e()`, `esPeticionHtmx()`, `campo()`, `avisoDeLaUrl()`, `fragmento()` (el HTML de una vista), `irA()` (`HX-Redirect` con htmx, `Location` sin él), `terminar()` (un error con su código), `accionPedida()` (solo POST de htmx, acción de la lista blanca, campos de texto: si no, **400**), `echarFuera()` (**403** + `HX-Redirect` con el aviso), `exigirToken()` (**403** + `HX-Refresh`) y `firmasRecibidas()`. |
| `public/panel.php` | Las peticiones de htmx del panel: `accion` = `estado`, `crearPartida` (con `cuestionario`), `abrir`, `cerrar`, `siguiente`, `terminar` o `salir`. Comprueba en este orden la petición, la sesión de profesor, el token y los datos; actúa sobre **su** partida en curso. |
| `public/pantalla.php` | Las de la pantalla del alumno: `estado`, `responder` (con `numero` y `opcion`) y `salir`. Las mismas comprobaciones, con la sesión de un alumno cuyo jugador existe. |
| `public/profesor.php` | Sin sesión, el formulario de acceso (se envía a esta misma página: con htmx o sin JavaScript); con ella, el panel con sus tres bloques ya dibujados, la caja `#aviso` y el formulario del sondeo. |
| `public/index.php` | La portada: unirse con código y alias (también funciona sin JavaScript). |
| `public/alumno.php` | La pantalla del alumno con sus dos bloques, `#aviso` y el sondeo; sin sesión de alumno, a la portada. |
| `src/Pantalla.php` | El HTML de los bloques (`panel()`, `alumno()`), que usan **igual** las páginas al cargar y los puntos de entrada al responder; `oob()` (los bloques para htmx, solo los que han cambiado), `aviso()` y `firma()`. |
| `src/Sesion.php` | `iniciar()`, `entrar(rol, id)` (con `session_regenerate_id(true)`), `id(rol)`, `salir()`, `token()` y `tokenValido()` (CSRF, con `hash_equals`). |
| `src/Conexion.php`, `src/Modelo/`, `src/QuizException.php` | **Los mismos que con Jaxon**: el SQL no sabe nada de cómo llega la petición. |
| `vistas/` | Los bloques. Solo cambian los botones de `panel-partida.php` y `alumno-pregunta.php` (atributos `hx-*` en lugar de `data-*`). |
| `public/js/htmx.min.js` | htmx 2.0.11 (licencia 0BSD), copiado tal cual. **No hay más JavaScript.** |

## Qué hace cada atributo `hx-*`

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<script src="js/htmx.min.js">` | — | — | Carga htmx: busca en la página los atributos `hx-*` (también en el HTML que llega después). |
| `<body>` de `profesor.php` y `alumno.php` | `hx-headers='{"X-CSRF-Token": "…"}'` | Se **hereda**: todas las peticiones de htmx de la página llevan la cabecera `X-CSRF-Token`. | — |
| `<form id="fLogin">` (profesor.php) | `method="post" action="profesor.php"`, `hx-post="profesor.php"`, `hx-target="#error"` | `POST profesor.php` con `usuario`, `clave` y `csrf` (campo oculto) | Mal: el texto del error dentro de `#error` y `<input id="clave" … hx-swap-oob="true">` (la contraseña vacía, por su `id`). Bien: **204** + `HX-Redirect: profesor.php`. Sin JavaScript: la página con el error, o **303** a `profesor.php`. |
| `<form id="fUnirse">` (index.php) | `method="post" action="index.php"`, `hx-post="index.php"`, `hx-target="#error"` | `POST index.php` con `codigo`, `alias` y `csrf` | Mal: el error en `#error`. Bien: **204** + `HX-Redirect: alumno.php`. El navegador comprueba antes `required`, `pattern`, `minlength`… (htmx no envía un formulario que no los cumple). |
| Botón *Salir* (las dos páginas) | `hx-post="panel.php"` (o `pantalla.php`), `name="accion" value="salir"` | `POST` con `accion=salir` (htmx envía el `name`/`value` del botón) | Nada: **204** + `HX-Redirect`. |
| `<main id="panel">` / `<main id="pantalla">` | `hx-swap="none"` | Se **hereda**: las respuestas no se meten en el botón pulsado. | Solo los elementos fuera de banda: cada bloque (`<div id="partida" hx-swap-oob="innerHTML">`), su firma y `#aviso`. |
| *Empezar* (panel-partida) | `hx-post="panel.php"`, `name="accion" value="crearPartida"`, `hx-vals='{"cuestionario": 2}'` | `POST panel.php` con `accion` y `cuestionario` | Los tres bloques del panel y `#aviso` vacío; si no se puede, solo `#aviso` con el mensaje. |
| *Abrir*, *Cerrar*, *Siguiente* | `hx-post="panel.php"`, `name="accion" value="abrir"`… | `POST panel.php` | Igual. |
| *Terminar la partida* | lo mismo + `hx-confirm="¿Seguro que quieres terminar la partida?"` | `confirm()` y, si se acepta, `POST panel.php` | Igual. |
| `<div class="respuestas">` (alumno-pregunta) | `hx-vals='{"accion": "responder", "numero": 1}'`, `hx-disabled-elt="#pregunta button"` | Se heredan en los cuatro botones | Mientras la respuesta va de camino, los cuatro botones están desactivados (R12). |
| Botones de las opciones | `hx-post="pantalla.php"`, `name="opcion" value="b"` | `POST pantalla.php` con `accion=responder`, `numero=1`, `opcion=b` | `#pregunta` («Has respondido…»), `#marcador`, sus firmas y `#aviso` vacío; si no se admite, solo `#aviso`. |
| `<form id="sondeo">` | `hx-post="panel.php"` (o `pantalla.php`), `hx-trigger="every 2s"` | Cada 2 s, `POST` con `accion=estado` y los campos ocultos `firmas[partida]`, `firmas[respuestas]`… (`md5` del HTML que tiene cada bloque) | Solo los bloques cuya firma ha cambiado, con su firma nueva (`<input id="firma-respuestas" … hx-swap-oob="true">`, que sustituye al campo del formulario). **204**: nada. **286** (alumno, partida terminada): se intercambia lo que traiga y htmx **deja de preguntar**. |

## Puntos clave

- **Cualquiera puede enviar un POST a `panel.php`**, no solo nuestra página (copiando una petición de la pestaña
  Red, con `curl`…). Por eso **cada petición** pasa por: `accionPedida()` (solo POST con `HX-Request`, una acción de
  la lista blanca y todos los campos de texto: si no, **400** «Petición no válida.»), la sesión y el rol
  (`Sesion::id(Sesion::PROFESOR)`; sin ella, **403** + `HX-Redirect: profesor.php?aviso=permiso`), el token CSRF
  (`exigirToken()`: **403** + `HX-Refresh`) y los datos validados (`filter_var(…, FILTER_VALIDATE_INT)`,
  `in_array(…, Pregunta::OPCIONES, true)`). `HX-Request` **no** es seguridad (cualquiera la envía): solo decide qué
  se contesta.
- **Lo que no está en la lista blanca no se puede ejecutar**: con Jaxon, todos los métodos públicos de una clase
  registrada se podían pedir (los privados y los heredados de `FuncComponent`, Jaxon 5 los rechaza); con htmx el navegador solo pide URLs, y qué se ejecuta lo decide el `switch`
  de cada punto de entrada.
- **El servidor decide**, igual que con Jaxon: el profesor nunca envía el id de la partida (`Partida::enCursoDe()`);
  responder solo si la partida está `abierta` y `numero` es la pregunta actual; las transiciones con
  `UPDATE … WHERE estado = ?` y `rowCount()`; «una sola vez» con los `UNIQUE` y el error **1062**.
- **Un solo código para cada bloque**: `Pantalla::panel()` y `Pantalla::alumno()` dan el HTML de los bloques; la
  página lo escribe al cargar y el punto de entrada lo envía con `hx-swap-oob="innerHTML"` (cambia el contenido de
  la `<section id="partida">`, que conserva su clase).
- **Escapar también lo que va a htmx**: las vistas usan `e()`; la pregunta 2 de «PHP: lo básico» tiene `<b>` en el
  enunciado y en una opción y se ve como texto.
- **El sondeo sin estado en el servidor**: con Jaxon, las firmas se guardaban en la sesión (y dos pestañas del mismo
  navegador se «comían» los cambios la una a la otra); aquí las envía el navegador en el formulario del sondeo y
  cada pestaña recibe lo que le falta a ella.

## Cómo instalar y probar

1. Crea la base de datos con [`../quizaula.sql`](../quizaula.sql) (la misma que con Jaxon):
   `mysql -u root -p < quizaula.sql` o, en phpMyAdmin, *Importar*. Se puede volver a ejecutar para empezar de cero.
2. **No hace falta `composer install`** (no hay dependencias). Desde esta carpeta:

   ```bash
   php -S localhost:8000 -t public
   ```

   (O copia la carpeta a `htdocs` y abre `http://localhost/.../public/`.) Si tu MySQL / MariaDB no está en el
   puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `config.php`. Funciona **sin Internet**: htmx va en
   `public/js/`.
3. Para jugar hacen falta **dos navegadores** (o una ventana normal y otra privada, que no comparten la cookie de
   la sesión): en uno, http://localhost:8000/profesor.php con `xian` / `Xian.2026`, *Empezar* un cuestionario y
   *Abrir la pregunta*; en el otro (o en el móvil, con `php -S 0.0.0.0:8000 -t public` y la IP del ordenador),
   http://localhost:8000 con el código que se ve en el panel y un alias.

| Usuario | Contraseña | Nombre | Cuestionarios |
|---|---|---|---|
| `xian` | `Xian.2026` | Xián Bouzas | PHP: lo básico (3 preguntas), Sesiones y seguridad (4) |
| `marta` | `Marta.2026` | Marta Iglesias | SQL: consultas (3) |

## Qué mirar con las herramientas del navegador (F12)

- **Red** (filtro *Fetch/XHR*): cada 2 segundos sale un `POST` a `panel.php` (o `pantalla.php`). En la **Carga
  útil**: `accion=estado` y `firmas[partida]`, `firmas[respuestas]`… En **Encabezados de la solicitud**:
  `HX-Request: true`, `HX-Trigger: sondeo` (el `id` del formulario), `HX-Current-URL` y `X-CSRF-Token` (la pone
  `hx-headers`). Casi siempre la respuesta es **204 No Content**; cuando un alumno responde, el `POST` del panel trae
  **200** con `<div id="respuestas" hx-swap-oob="innerHTML">…` y la firma nueva. Cuando termina la partida, el sondeo
  del alumno recibe **286** y no vuelve a salir.
- Pulsa un botón del panel y mira la **Respuesta**: HTML, no JSON. Y los **Encabezados de la respuesta** de *Salir*:
  `204` y `HX-Redirect: profesor.php`.
- **Elementos**: el campo oculto `firma-respuestas` del formulario `#sondeo` cambia de valor cuando llegan respuestas.
- Prueba la seguridad: con la sesión de un alumno, en la pestaña Red, botón derecho sobre un sondeo → *Copiar como
  cURL* (o *Editar y reenviar* en Firefox) y cámbialo a `panel.php` con `accion=terminar`: **403** y
  `HX-Redirect: profesor.php?aviso=permiso`. Sin la cabecera `X-CSRF-Token`, **403**. Con `accion=dibujar`, **400**.

## Qué mirar con el depurador (Xdebug + VS Code)

- Un punto de ruptura en `accionPedida()` y otro en el `switch` de `panel.php`: mira `$_POST` cuando pulsas
  *Empezar* (el `name`/`value` del botón y lo de `hx-vals`).
- En `Pantalla::oob()`: compara `$firmas[$id]` con `md5($contenido)` en dos sondeos seguidos.
- En `Jugador::responder()`: el `catch` del 1062 (responde dos veces copiando la petición).

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene el proyecto completo tal como queda al
terminar cada paso. Todos se pueden ejecutar (necesitan la base de datos).

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase con sus métodos, las funciones de `arranque.php`, los puntos de entrada con sus comprobaciones en orden y las páginas con el esqueleto HTML, **sin atributos `hx-*`** ni código PHP. |
| paso2 | htmx, la sesión y el acceso del profesorado: `arranque.php` (autoload propio, sesión, funciones), `Conexion`, `Sesion` (con el token CSRF), `Profesor`; el formulario de acceso con `hx-post` (error en `#error`, contraseña vacía fuera de banda, `HX-Redirect`; sin JavaScript, PRG) y `panel.php` con sus comprobaciones (400, 403 + `HX-Redirect`, token) y *Salir*. |
| paso3 | El panel del profesor: `Cuestionario`, `Pregunta`, `Estado`, `Partida`, `QuizException`, `Pantalla` (`panel()`, `oob()`, `aviso()`), la vista `panel-partida` con sus botones (`name`/`value`, `hx-vals`, `hx-confirm`) y las acciones de `panel.php`; `hx-swap="none"` y los bloques fuera de banda. Un botón *Actualizar* hace de sondeo manual. |
| paso4 | El alumnado: `Jugador` (alias único con el 1062, `responder()`), la portada con `hx-post`, `alumno.php`, `pantalla.php`, la vista `alumno-pregunta` (`hx-vals` heredado y `hx-disabled-elt`). El panel muestra los jugadores. |
| paso5 | Resultados: `Partida::recuento()` y `clasificacion()`, las vistas `panel-respuestas`, `clasificacion` y `alumno-marcador` (lado servidor puro: htmx no cambia nada). |
| **paso6 (último)** | **Solución completa.** El sondeo: el formulario `#sondeo` con `hx-trigger="every 2s"`, las firmas que envía el navegador (`Pantalla::firma()`, `firmasRecibidas()`), solo los bloques que cambian, **204** y **286**; desaparecen los botones *Actualizar*. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso2" "SOLUCION PASO A PASO/paso3"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso5" "SOLUCION PASO A PASO/paso6"
```

## Propuesta de uso en clase

1. Entregar el enunciado, `quizaula.sql`, el [ADAPTACION-HTMX.md](../ADAPTACION-HTMX.md) y el **paso1**, y pedir
   que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, jugar una partida de verdad (el profesor proyecta su panel; el alumnado entra con el móvil) y
   revisar en clase:
   - paso1 → paso2, `panel.php`: las cuatro comprobaciones que se repiten en **cada** petición (lo que con Jaxon
     se repetía en cada método) y por qué `Location` no sirve con htmx (`irA()`);
   - paso2 → paso3: `Pantalla::oob()` frente a `$respuesta->html('partida', …)` de Jaxon, y `hx-swap="none"`;
   - paso5 → paso6: el sondeo en la pestaña Red (204 casi siempre) y las firmas que viajan en el formulario.
