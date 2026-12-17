# TAREA-06 MEDIA: QuizAula, cuestionarios en directo en clase — SOLUCIÓN-01

**Enfoque**: una aplicación con `src/` + `public/` en la que **todo lo que pasa después de cargar la página va por
AJAX con Jaxon 5**. Las páginas (`index.php`, `profesor.php`, `alumno.php`) solo escriben el HTML fijo, con un
contenedor vacío (`id`) para cada bloque que cambia, y el JavaScript de Jaxon. Los bloques los rellena el servidor:
`JaxonPanelProfesor.estado()` y `JaxonPantallaAlumno.estado()` añaden a la respuesta órdenes `html('id', ...)` con
el HTML de una vista de `vistas/`. Todas las llamadas van a `public/ajax.php` (`core.request.uri`).

Lo que comparten todos los navegadores de la clase (partidas, jugadores, respuestas) está en la base de datos
`t06_quiz`; en la **sesión** solo se guarda quién es cada navegador: su rol (`profesor` o `alumno`) y su id.
Las pantallas se actualizan solas con un **sondeo**: un `setInterval` llama a `estado()` cada 2 segundos y el
servidor solo envía los bloques que han cambiado desde la última vez (compara una firma `md5` del HTML con la que
guardó en la sesión).

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | Jaxon (`jaxon-php/jaxon-core` ^5.0, necesita PHP 8.1 o posterior) y el autoload: PSR-4 `QuizAula\` → `src/` y `classmap` de `src/Ajax/` (las dos clases de Jaxon, que van **sin namespace**: Jaxon no sabe llamar a una clase registrada con espacio de nombres). `vendor/` se crea con `composer install` y no se entrega. |
| `config.php` | Datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`). |
| `arranque.php` | Lo incluyen todas las páginas y `ajax.php`: autoload, `Sesion::iniciar()`, las funciones `e()`, `campo()`, `fragmento()` (el HTML de una vista con `ob_start`) y `bloque()` (añade `html('id', ...)` a la respuesta si ha cambiado), y la configuración de Jaxon (`core.request.uri = 'ajax.php'` y las dos clases registradas). |
| `src/Ajax/PanelProfesor.php` | Clase registrada en Jaxon (`JaxonPanelProfesor.*`); hereda de `Jaxon\App\FuncComponent` y sus métodos (`void`) escriben en `$this->response`: `entrar`, `salir`, `estado`, `crearPartida`, `abrir`, `cerrar`, `siguiente`, `terminar`. Cada método comprueba la sesión y el rol, valida sus argumentos y lanza `QuizException` si no se cumple una regla. |
| `src/Ajax/PantallaAlumno.php` | Clase registrada en Jaxon (`JaxonPantallaAlumno.*`), también `extends FuncComponent`: `entrar` (código + alias), `estado`, `responder(numero, opcion)`, `salir`. |
| `src/Pantalla.php` | Añade a la respuesta que recibe (`$this->response` de la clase registrada) las órdenes que dibujan el panel y la pantalla del alumno, y los avisos de "sin permiso". **No** se registra en Jaxon. |
| `src/Sesion.php` | `iniciar()` (cookie `httponly`, `SameSite=Lax`, `use_strict_mode`), `entrar(rol, id)` (con `session_regenerate_id(true)`), `id(rol)`, `salir()`, `haCambiado()` y `olvidarFirmas()` (el sondeo). |
| `src/Conexion.php` | Una única conexión PDO por petición (excepciones, `FETCH_ASSOC`, preparadas reales). |
| `src/Modelo/` | `Profesor` (`password_verify`), `Cuestionario`, `Pregunta`, `Estado` (enum de la partida), `Partida` (código, estado y pregunta actual; `abrir()`, `cerrar()`, `siguiente()`, `terminar()`, `recuento()`, `clasificacion()`) y `Jugador` (`unirse()`, `responder()`). Todo el SQL, con consultas preparadas. |
| `src/QuizException.php` | Una regla del juego que no se cumple; su mensaje es para el usuario. |
| `vistas/` | Los bloques que se envían por AJAX: `panel-partida`, `panel-respuestas`, `clasificacion` (compartida), `alumno-pregunta` y `alumno-marcador`. Todo el texto pasa por `e()`. |
| `public/` | `index.php` (portada: unirse con código y alias), `profesor.php` (acceso y panel), `alumno.php` (pantalla del alumno), `ajax.php` (atiende las peticiones de Jaxon), `js/portada.js`, `js/profesor.js`, `js/alumno.js` y `estilos.css`. |

## Puntos clave

- **Cualquiera puede llamar a un método registrado**: basta con escribir `JaxonPanelProfesor.terminar()` en la
  consola del navegador o enviar un POST a `ajax.php` con
  `jxncall={"type":"class","name":"PanelProfesor","method":"terminar","args":[]}`. Por eso **cada
  método** empieza comprobando `Sesion::id(Sesion::PROFESOR)` (o `ALUMNO`): con la sesión de un alumno, o sin
  sesión, los métodos del profesor solo devuelven un aviso y una redirección. Además, el profesor nunca envía el id
  de la partida: se usa **su** partida en curso (`Partida::enCursoDe($profesorId)`), así que no puede tocar la de
  otro profesor; y `crearPartida()` comprueba que el cuestionario es suyo.
- **Las clases registradas solo tienen los métodos que puede llamar el navegador**. Jaxon rechaza las peticiones a
  los métodos privados o protegidos y a los públicos heredados de `FuncComponent` (`paginator`...): `ajax.php`
  responde 400. Pero **cualquier método público** de la clase registrada se puede llamar a mano, así que lo auxiliar
  (dibujar el panel con el id de un profesor, por ejemplo) está en `QuizAula\Pantalla`, que no se registra: no se
  puede llamar ni por descuido, y `PanelProfesor` se lee de un vistazo.
- **Los argumentos vienen del cliente**, y llegan **con su tipo JSON**: un número como `int`, `true`/`false`,
  `null`, el objeto de `jaxon.getFormValues()` como array asociativo... Los métodos los declaran `mixed` y los
  validan: el tipo (`is_int()` / `is_string()`; `true` o `1.5` no son un id) y luego `filter_var(...,
  FILTER_VALIDATE_INT)`, `in_array(..., Pregunta::OPCIONES, true)`, `campo()` para los formularios. Con un tipo
  estricto (`int $id`), una llamada con `"abc"` provocaría un `TypeError`. `ajax.php` rechaza con **400** las
  peticiones mal formadas (clase o método que no existen o no se pueden llamar, argumentos que no son una lista) y,
  si falla otra cosa, muestra un aviso sin detalles técnicos (el detalle va a `error_log`).
- **Las reglas del juego, con excepciones**: los métodos lanzan `QuizException` ("Solo se puede cerrar una pregunta
  abierta."). Jaxon captura las excepciones de nuestros métodos (y vacía la respuesta); en `ajax.php`,
  `$jaxon->callback()->error(function (QuizException $e) {...}, QuizException::class)` muestra su mensaje con un
  `alert`. Cualquier otra excepción llega al `catch (Throwable)` de `ajax.php`.
- **El servidor decide**: responder solo es posible si la partida está `abierta` y el número de pregunta que envía
  el navegador es el actual; las transiciones de la partida son `UPDATE ... WHERE estado = '...'` y se comprueba
  `rowCount()`. "Una sola vez" lo garantiza la base de datos: `UNIQUE (jugador_id, pregunta_id)` y
  `UNIQUE (partida_id, alias)` → error **1062** → `QuizException`. Con la colación `utf8mb4_unicode_ci`, `Uxía`,
  `uxia` y `UXIA` son el mismo alias.
- **Puntos**: 100 por acierto y, por rapidez, 50, 30 y 10 más para los tres primeros que aciertan cada pregunta.
  Mientras una pregunta está abierta, la clasificación no cuenta sus puntos (`LEFT JOIN ... AND r.pregunta_id <> ?`):
  así no se desvela quién ha acertado.
- **Escapar también lo que va por AJAX**: las vistas usan `e()` en todo lo que viene de la base de datos o del
  usuario (la pregunta 2 de "PHP: lo básico" tiene etiquetas `<b>` en el enunciado y en una opción: se ven como
  texto). En JavaScript se usa `textContent`, nunca `innerHTML` con datos.
- **Sondeo**: `setInterval(() => JaxonPantallaAlumno.estado(), 2000)`. `bloque()` solo añade `html()` si
  `Sesion::haCambiado($id, $html)`; al cargar una página se llama a `Sesion::olvidarFirmas()` (sus bloques están
  vacíos). Cuando la partida termina, el servidor llama a la función `detenerSondeo()` del navegador
  (`$respuesta->call('detenerSondeo')`). Limitación: las firmas son de la sesión, así que con dos pestañas del mismo
  navegador una se "come" los cambios de la otra (se arreglaría enviando desde el navegador la versión que tiene).
- **CSRF**: no hay token porque la cookie de la sesión es `SameSite=Lax` (el navegador no la envía en un POST que
  viene de otra web). En una aplicación real se puede añadir un token como cabecera o como argumento más.

## Cómo instalar y probar

1. Crea la base de datos con [`../quizaula.sql`](../quizaula.sql): `mysql -u root -p < quizaula.sql` o, en
   phpMyAdmin, *Importar*. Se puede volver a ejecutar para empezar de cero.
2. Desde esta carpeta, crea `vendor/` (Jaxon y el autoload):

   ```bash
   composer install
   ```

   Si añades una clase nueva, ejecuta `composer dump-autoload` (el autoload está optimizado).
3. Arranca el servidor con `public/` como raíz:

   ```bash
   php -S localhost:8000 -t public
   ```

   (O copia la carpeta a `htdocs` y abre `http://localhost/.../public/`.) Si tu MySQL / MariaDB no está en el
   puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `config.php`. La página necesita Internet para cargar
   `jaxon.core.js` (Jaxon 5 lo trae de un CDN, jsDelivr, junto con `chibi.js`).
4. Para jugar hacen falta **dos navegadores** (o una ventana normal y otra privada, que no comparten la cookie de
   la sesión): en uno, http://localhost:8000/profesor.php con `xian` / `Xian.2026`, *Empezar* un cuestionario y
   *Abrir la pregunta*; en el otro (o en el móvil, con la IP del ordenador), http://localhost:8000 con el código que
   se ve en el panel y un alias.

Profesorado de prueba:

| Usuario | Contraseña | Nombre | Cuestionarios |
|---|---|---|---|
| `xian` | `Xian.2026` | Xián Bouzas | PHP: lo básico (3 preguntas), Sesiones y seguridad (4) |
| `marta` | `Marta.2026` | Marta Iglesias | SQL: consultas (3) |

## Qué mirar con las herramientas del navegador (F12)

- **Red**: cada 2 segundos sale un POST a `ajax.php` con un único campo, `jxncall`:
  `{"type":"class","name":"PantallaAlumno","method":"estado","args":[]}`. Mira la respuesta: si no ha cambiado nada
  es casi vacía (`{"jxn":{"commands":[]}}`); cuando el profesor abre la pregunta, trae
  `{"name":"node.assign","args":{"id":"pregunta","attr":"innerHTML","value":"..."}}`. Al responder, los argumentos
  van con su tipo: `"args":[1,"b"]` (un número y un texto); al entrar, el formulario va como un objeto
  (`"args":[{"codigo":"123456","alias":"Uxía"}]`). Cuando termina la partida llega
  `{"name":"script.exec.call","args":{"func":"detenerSondeo",...}}`.
- **Consola**: con la sesión de un alumno, escribe `JaxonPanelProfesor.terminar()` o `JaxonPanelProfesor.abrir()`:
  el servidor responde "Tu sesión ha terminado o no tienes permiso" y no cambia nada. Prueba también
  `JaxonPantallaAlumno.responder(1, 'z')`, `JaxonPantallaAlumno.responder(true, 'b')` o
  `JaxonPantallaAlumno.responder(2, 'a')` con la pregunta 1 abierta. Cuando un método lanza una `QuizException`,
  Jaxon añade a la respuesta, además del `alert`, el mensaje como `script.debug` (sale en la consola); y en cada
  `alert` avisa de que no hay una librería de diálogos configurada (usa el `alert()` del navegador).

## Qué mirar con el depurador (Xdebug + VS Code)

- Un punto de ruptura en `PantallaAlumno::responder()`: mira qué llega en `$numero` y `$opcion` (texto, número,
  array...) y sigue con F11 hasta `Jugador::responder()` y el `catch` del 1062 (responde dos veces).
- En `Sesion::haCambiado()`: compara `$_SESSION['firmas']` entre dos sondeos seguidos.
- En `Partida::clasificacion()`: el valor de `$oculta` con la pregunta abierta y cerrada.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene el proyecto completo (sin `vendor/`)
tal como queda al terminar cada paso. En cada paso hay que ejecutar `composer install` antes de probarlo;
`composer.json` y `composer.lock` son iguales en todos.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase con sus métodos (firma y descripción), las páginas con el esqueleto HTML, las vistas y el JavaScript con sus TODO, sin código PHP. |
| paso2 | Jaxon y la sesión: `config.php`, `arranque.php` (autoload, sesión, `e()`, `campo()`, Jaxon con `core.request.uri`), `Conexion`, `Sesion`, `Profesor`, `ajax.php` (400 si la petición no es válida) y el acceso del profesorado con `JaxonPanelProfesor.entrar(jaxon.getFormValues('fLogin'))`, `redirect()` y `salir()`. |
| paso3 | El panel del profesor: `Cuestionario`, `Pregunta`, `Estado` (enum), `Partida` (código aleatorio con reintento si hay 1062, transiciones con `rowCount()`), `QuizException` (alert desde `ajax.php`), `Pantalla::panel()`, `fragmento()`/`bloque()`, la vista `panel-partida` y los métodos `estado`, `crearPartida`, `abrir`, `cerrar`, `siguiente` y `terminar`, cada uno comprobando la sesión. Un botón *Actualizar* hace de sondeo manual. |
| paso4 | El alumnado: `Jugador` (alias único con el 1062, `responder()` con las reglas y los puntos), `PantallaAlumno` (`entrar`, `estado`, `responder`, `salir`), la portada con `js/portada.js`, `alumno.php`, la vista `alumno-pregunta` y `js/alumno.js` (clic en las opciones creadas por el servidor). El panel muestra los jugadores. |
| paso5 | Resultados: `Partida::recuento()` (respuestas y % por opción, con `<progress>`) y `clasificacion()` (sin los puntos de la pregunta abierta), las vistas `panel-respuestas`, `clasificacion` y `alumno-marcador`. |
| **paso6 (último)** | **Solución completa.** Sondeo con `setInterval` (desaparecen los botones *Actualizar*), `Sesion::haCambiado()` / `olvidarFirmas()` para enviar solo los bloques que cambian y `detenerSondeo()` al terminar la partida. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso5" "SOLUCION PASO A PASO/paso6"
```

## Propuesta de uso en clase

1. Entregar el enunciado, `quizaula.sql` y el **paso1**, y pedir que se completen los TODO en orden, empezando por
   `composer install`.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, jugar una partida de verdad (el profesor proyecta su panel; el alumnado entra con el móvil) y
   revisar en clase:
   - paso2 → paso3: por qué cada método repite la comprobación de la sesión, y por qué el profesor no envía el id
     de la partida;
   - paso3 → paso4: el 1062 como forma de garantizar "una sola vez" y el número de pregunta en `responder()`;
   - paso5 → paso6: el sondeo en la pestaña Red, antes y después de `haCambiado()`; y probar desde la consola a
     llamar a los métodos del profesor con la sesión de un alumno.
