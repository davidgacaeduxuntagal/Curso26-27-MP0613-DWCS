# TAREA-06 (nivel MEDIO): QuizAula, cuestionarios en directo en clase

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

## Caso práctico

En el IES de Rodeira, **Xián Bouzas** repasa cada tema con un cuestionario en la pizarra digital: lee la pregunta,
el alumnado levanta la mano y él cuenta los aciertos. Quiere algo como los concursos de la tele: proyectar la
pregunta, que cada alumno responda desde su móvil y ver al momento cuántos han acertado y quién va primero. Las
aplicaciones que conoce piden registrarse y guardan los datos del alumnado fuera del centro, así que se lo encarga
a **BK Programación**.

**María** se lo pasa a **Carlos**: el profesor entra con usuario y contraseña, elige un cuestionario y va lanzando
las preguntas; el alumnado entra solo con un código y un alias, sin contraseña.

—Nada de recargar la página —dice **Juan**—: todo con **Jaxon**, y que las pantallas se pongan al día solas
preguntando al servidor cada pocos segundos. Y ojo, que esto lo van a usar adolescentes con el móvil en la mano:
cualquier método que publiques con Jaxon lo pueden llamar desde la consola del navegador. Que nadie pueda abrir o
cerrar preguntas sin ser el profesor, ni responder dos veces, ni responder cuando la pregunta ya está cerrada. Eso
lo decide **siempre el servidor**.

## Enunciado

Programa en PHP una aplicación que trabaje con la base de datos `t06_quiz`, que se crea con el script
[`quizaula.sql`](quizaula.sql):

- `profesores` (`id`, `usuario` único, `nombre`, `hash` con el resultado de `password_hash()`);
- `cuestionarios` (`id`, `profesor_id`, `titulo`) y `preguntas` (`id`, `cuestionario_id`, `numero` —el orden—,
  `enunciado`, `opcion_a` … `opcion_d` y `correcta`, que es `'a'`, `'b'`, `'c'` o `'d'`);
- `partidas` (`id`, `cuestionario_id`, `profesor_id`, `codigo` de 6 cifras **único**, `numero` —la pregunta
  actual— y `estado`: `'espera'`, `'abierta'`, `'cerrada'` o `'terminada'`);
- `jugadores` (`id`, `partida_id`, `alias`) con **`UNIQUE (partida_id, alias)`**;
- `respuestas` (`id`, `jugador_id`, `pregunta_id`, `opcion`, `puntos`, `respondida`) con
  **`UNIQUE (jugador_id, pregunta_id)`**.

El script crea el usuario de MySQL `gestor` (contraseña `secreto`) y tres cuestionarios. Profesorado de prueba:

| Usuario | Contraseña | Nombre | Cuestionarios |
|---|---|---|---|
| `xian` | `Xian.2026` | Xián Bouzas | PHP: lo básico (3 preguntas), Sesiones y seguridad (4) |
| `marta` | `Marta.2026` | Marta Iglesias | SQL: consultas (3) |

Restricciones:

- Proyecto **Composer**: `composer.json` con `"license": "GPL-3.0-or-later"`, `"require": {"php": ">=8.2",
  "jaxon-php/jaxon-core": "^5.0"}`, autoload **PSR-4** `QuizAula\` → `src/` y `"config": {"optimize-autoloader":
  true}`. Se entrega `composer.lock`, **nunca** `vendor/`.
- Las páginas están en `public/`; las clases, en `src/`; los trozos de HTML que se envían por AJAX, en `vistas/`.
- **Después de cargar una página, todo va por AJAX con Jaxon 5** (sin `fetch` a mano y sin recargar): todas las
  llamadas van a un único `public/ajax.php` (opción `core.request.uri`).
- Acceso a datos con **PDO** y consultas preparadas, dentro de las clases del modelo.
- Estilos en un `public/estilos.css` propio y JavaScript propio en `public/js/` (sin librerías ni CDN, salvo la
  librería JavaScript de Jaxon que añade `getJs()`).

Estructura que se propone:

```
composer.json  composer.lock  config.php  arranque.php
src/        Conexion.php  Sesion.php  Pantalla.php  QuizException.php
            Modelo/Profesor.php  Modelo/Cuestionario.php  Modelo/Pregunta.php  Modelo/Estado.php
            Modelo/Partida.php  Modelo/Jugador.php
            Ajax/PanelProfesor.php  Ajax/PantallaAlumno.php       (las dos clases que se registran en Jaxon)
vistas/     panel-partida.php  panel-respuestas.php  clasificacion.php  alumno-pregunta.php  alumno-marcador.php
public/     index.php  profesor.php  alumno.php  ajax.php  estilos.css  js/portada.js  js/profesor.js  js/alumno.js
```

### La base: Composer, sesión y Jaxon

- **R1. Arranque.** `config.php` define `DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO` y `DB_CLAVE`.
  `arranque.php` (lo incluyen todas las páginas y `ajax.php`) carga `config.php` y `vendor/autoload.php`, inicia la
  sesión, define `e()` (`htmlspecialchars` con `ENT_QUOTES`) y configura Jaxon: `core.request.uri = 'ajax.php'` y
  las dos clases que puede llamar el navegador, `PanelProfesor` y `PantallaAlumno`, registradas con
  `Jaxon::CALLABLE_CLASS`. Estas dos clases heredan de `Jaxon\App\FuncComponent`, van **sin namespace** (Jaxon no
  sabe llamar a una clase registrada con espacio de nombres) y se cargan con el `classmap` de Composer (`"classmap": ["src/Ajax/"]`); las demás, con su namespace `QuizAula\...`.
- **R2. Conexión y modelo.** `abstract class Conexion` guarda una única conexión PDO (`static`), con excepciones,
  `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false` y `charset=utf8mb4`. Las clases del modelo (`Profesor`,
  `Cuestionario`, `Pregunta`, `Partida`, `Jugador`) heredan de ella, tienen propiedades **`readonly`** y todo su
  SQL en métodos (`buscar...`, `crear`, `abrir`...). El estado de la partida es un **`enum Estado: string`**.
- **R3. Sesión.** La clase `Sesion` tiene métodos `static`: `iniciar()` (`session_start` con `cookie_httponly`,
  `cookie_samesite = Lax` y `use_strict_mode`), `entrar(string $rol, int $id)` (con `session_regenerate_id(true)`),
  `id(string $rol): ?int` (el id solo si la sesión es de **ese** rol) y `salir()` (vacía la sesión, borra la
  cookie y llama a `session_destroy()`). En la sesión **solo** se guardan el rol (`'profesor'` o `'alumno'`) y el
  id; todo lo demás está en la base de datos, porque lo comparten todos los navegadores de la clase.
- **R4. `ajax.php`.** Atiende todas las llamadas de Jaxon. Si no es una petición de Jaxon (alguien abre la URL),
  responde **400** con "Este script solo atiende peticiones de Jaxon.". Si la petición está mal formada (una clase o
  un método que no existen o que no se pueden llamar, unos argumentos que no son una lista), **400** y "Petición no
  válida.". Si un método lanza una `QuizException` (una regla del juego), un `alert` con su mensaje (Jaxon captura
  las excepciones de nuestros métodos: regístralo con `$jaxon->callback()->error(...)`). Cualquier otro error: `error_log()` y un
  `alert` con "No se ha podido completar la operación.", **sin** el mensaje técnico.
- **R5. Seguridad de los métodos de Jaxon.** Cualquiera puede llamar a un método registrado desde la consola del
  navegador o escribiendo la petición a mano. Por eso, en `PanelProfesor` y `PantallaAlumno`:
  - los métodos no devuelven nada (`void`): añaden sus órdenes a `$this->response`;
  - **cada** método comprueba la sesión y el rol (salvo `entrar`); sin la sesión adecuada no hace nada y responde
    con un aviso y una redirección (`profesor.php` o `index.php`);
  - los parámetros se declaran sin tipo (`mixed`) y **se validan** (tipo, `filter_var`, listas blancas...): llegan
    del cliente con su tipo JSON y pueden ser textos, números, `true`/`false`, arrays u objetos, o nada;
  - todo el HTML que se devuelve se escapa con `e()` (en las vistas);
  - las clases registradas tienen **solo** los métodos que puede llamar el navegador: lo auxiliar (dibujar el
    panel, los avisos) va en otra clase que no se registra (`QuizAula\Pantalla`), que recibe la respuesta
    (`$this->response`) como parámetro. Jaxon no deja llamar a los métodos privados ni a los heredados de
    `FuncComponent`, pero **cualquier método público** de la clase registrada se puede llamar a mano.

### El profesorado

- **R6. Acceso.** `profesor.php` sin sesión de profesor muestra un formulario (usuario y contraseña) que no se
  envía: `js/profesor.js` llama a `JaxonPanelProfesor.entrar(jaxon.getFormValues('fLogin'))`. Campos vacíos (o que
  no son texto): "Escribe el usuario y la contraseña.". Usuario inexistente o contraseña incorrecta
  (`password_verify`): "Usuario o contraseña incorrectos." (el mismo mensaje) y se borra la contraseña. Si es
  correcto: `Sesion::entrar('profesor', id)` y `redirect('profesor.php')`. Con sesión, la página muestra el nombre,
  el botón **Salir** (`JaxonPanelProfesor.salir()`) y tres bloques vacíos: `#partida`, `#respuestas` y
  `#clasificacion`, que rellena `JaxonPanelProfesor.estado()` al cargar.
- **R7. Cuestionarios y partida.** Sin partida en marcha, el bloque `#partida` muestra los cuestionarios **del
  profesor** con su número de preguntas y un botón **Empezar** (`data-cuestionario="id"`).
  `crearPartida($cuestionario)` comprueba que el cuestionario existe y es suyo ("Ese cuestionario no existe.") y
  que no tiene otra partida en marcha ("Ya tienes una partida en marcha: termínala antes de empezar otra."); crea
  la partida con un **código aleatorio de 6 cifras** (`random_int`; si ya existe, el `UNIQUE` da el error 1062 y se
  prueba otro) en la pregunta 1 y el estado `espera`.
- **R8. Llevar las preguntas.** Con una partida en marcha, `#partida` muestra el código (grande, para
  proyectarlo), "Pregunta *n* de *N*", el estado, el enunciado, las cuatro opciones (la correcta se marca solo
  cuando la pregunta está cerrada), los jugadores que han entrado ("Jugadores (3): Antía, Brais, Uxía") y **solo**
  los botones que sirven en ese estado:

  | Estado | Botón | Método | Si no se puede |
  |---|---|---|---|
  | `espera` | Abrir la pregunta | `abrir()` → `abierta` | "Solo se puede abrir una pregunta que está preparada." |
  | `abierta` | Cerrar la pregunta | `cerrar()` → `cerrada` | "Solo se puede cerrar una pregunta abierta." |
  | `cerrada` | Siguiente pregunta (en la última: Terminar y ver la clasificación final) | `siguiente()` → pregunta siguiente en `espera`, o `terminada` | "Cierra la pregunta antes de pasar a la siguiente." |
  | cualquiera | Terminar la partida (con `confirm()`) | `terminar()` → `terminada` | — |

  Los métodos no reciben el id de la partida: actúan sobre la partida en curso **del profesor de la sesión** (si
  no tiene: "No tienes ninguna partida en marcha."). Cada cambio se hace con `UPDATE ... WHERE id = ? AND estado =
  ?` y se comprueba con `rowCount()`. Al terminar, `#partida` vuelve a mostrar los cuestionarios y avisa de que la
  partida ha terminado.
- **R9. Respuestas y clasificación.** Con la pregunta abierta o cerrada, `#respuestas` muestra "Han respondido
  *x* de *y* jugadores." y, por cada opción, una barra (`<progress>`), su porcentaje sobre las respuestas recibidas
  y cuántas ("67 % (2)"). `#clasificacion` muestra el puesto, el alias y los puntos de cada jugador, de más a menos
  puntos (también la clasificación final de la última partida). **Mientras una pregunta está abierta, la
  clasificación no cuenta sus puntos** (si no, se sabría quién ha acertado).

### El alumnado

- **R10. Unirse.** La portada (`index.php`) tiene un formulario con el código (`pattern="[0-9]{6}"`) y el alias
  (`minlength="3" maxlength="15"`), ambos `required`; `js/portada.js` llama a `JaxonPantallaAlumno.entrar(...)`. El
  servidor lo comprueba todo otra vez, en este orden: código de 6 cifras ("El código de la partida tiene 6
  cifras."), alias de 3 a 15 letras, números o espacios después de `trim` ("El alias debe tener de 3 a 15 letras,
  números o espacios."), partida con ese código que no ha terminado ("No hay ninguna partida en marcha con ese
  código.") y alias libre en esa partida: se hace el `INSERT` y, si el `UNIQUE` da el error **1062**, "Ese alias
  ya está en uso en esta partida: elige otro." (con la colación de la tabla, `Uxía` y `UXIA` son el mismo). Si va
  bien: `Sesion::entrar('alumno', id)` y `redirect('alumno.php')`. Sin contraseña: el alias solo sirve en esa
  sesión.
- **R11. Pantalla del alumno.** `alumno.php` (sin sesión de alumno, a la portada) muestra el código, el alias, el
  botón **Salir** y dos bloques: `#pregunta` y `#marcador`, que rellena `JaxonPantallaAlumno.estado()`:

  | Estado de la partida | `#pregunta` |
  |---|---|
  | `espera` | "Pregunta *n* de *N*" y "Prepárate: la pregunta se abrirá enseguida." |
  | `abierta`, sin responder | El enunciado y un botón por opción (`data-opcion="a"`...) dentro de un `div` con `data-numero="n"` |
  | `abierta`, respondida | "Has respondido B. count(). Espera a que se cierre la pregunta." |
  | `cerrada` | "Respuesta correcta: B. count()" y "¡Acertaste! +150 puntos", "Fallaste: respondiste D. ..." o "No respondiste a esta pregunta." |
  | `terminada` | "La partida ha terminado" |

  `#marcador`: "Tienes 150 puntos · Vas 1.º de 3" y la clasificación de los cinco primeros, con su fila resaltada.
- **R12. Responder.** Al pulsar una opción, `js/alumno.js` desactiva los botones y llama a
  `JaxonPantallaAlumno.responder(numero, opcion)`. El servidor valida los argumentos (número entero y opción `a`-`d`:
  "Respuesta no válida.") y decide: solo se puede responder si la partida está `abierta` **y** `numero` es la
  pregunta actual ("Esa pregunta no está abierta: ya no se admiten respuestas."), y una sola vez: el `INSERT` en
  `respuestas` con el `UNIQUE` → 1062 → "Ya has respondido a esta pregunta.". **Puntos**: 100 por acierto y, por
  rapidez, 50, 30 y 10 más para el primero, el segundo y el tercero que aciertan esa pregunta (0 si falla).
- **R13. Salir.** `JaxonPantallaAlumno.salir()` cierra la sesión y vuelve a la portada.

### Las pantallas se actualizan solas

- **R14. Sondeo.** `js/profesor.js` y `js/alumno.js` llaman a `estado()` al cargar la página y después cada 2
  segundos con `setInterval`. El servidor **solo envía los bloques que han cambiado**: guarda en la sesión una
  firma (`md5`) del último HTML enviado de cada bloque y, si coincide, no lo envía (`Sesion::haCambiado()`); al
  cargar la página olvida las firmas (sus bloques están vacíos). Cuando la partida termina, el servidor manda al
  navegador del alumno que deje de preguntar: `$respuesta->call('detenerSondeo')`, una función de `alumno.js` que
  hace `clearInterval`.

### Pistas

- Mira cómo se carga la página en F12 > Red: el JavaScript de `getScript()` define `JaxonPanelProfesor = {
  abrir: (...args) => jx.rc(jx.c0, 'abrir', args), ... }`, y cada llamada envía a `ajax.php` un campo `jxncall` con
  `{"type":"class","name":"PanelProfesor","method":"abrir","args":[]}`. Cualquiera lo puede escribir en la consola.
- Los argumentos llegan con su tipo JSON: `JaxonPantallaAlumno.responder(1, 'b')` envía un número y un texto, y en
  PHP llegan un `int` y un `string`; pero alguien puede enviar `true`, `1.5` o `[1]`. Comprueba el tipo
  (`is_int()`, `is_string()`) antes de `filter_var()`: `filter_var(true, FILTER_VALIDATE_INT)` da `1`.
- `jaxon.getFormValues('fLogin')` envía el formulario como un objeto: en PHP llega como array. Pero puede llegar
  cualquier cosa: una función `campo(mixed $formulario, string $nombre): string` que devuelva `''` si no es texto
  ahorra muchos avisos.
- Un `header('Location: ...')` no sirve dentro de un método de Jaxon (lo recibiría Jaxon, no la ventana): usa
  `$this->response->redirect('alumno.php')`.
- Los botones que crea el servidor no existen al cargar la página: escucha el clic en `document` y mira
  `evento.target.closest('button[data-opcion]')` y su `dataset`.
- Para generar el HTML de un bloque, `ob_start()`, `require` de la vista y `ob_get_clean()`.
- `LEFT JOIN respuestas r ON r.jugador_id = j.id AND r.pregunta_id <> ?` con `COALESCE(SUM(r.puntos), 0)` y
  `GROUP BY` da los puntos de todos los jugadores (también los que no han respondido) sin los de una pregunta.
- Para probar con dos papeles a la vez, usa dos navegadores, o una ventana normal y otra privada: no comparten la
  cookie de la sesión.

### Ampliaciones opcionales

- Una cuenta atrás: la pregunta se cierra sola a los 20 segundos (guarda en la partida la hora de apertura y
  compruébalo en el servidor, no solo en JavaScript), y bonificación por rapidez según el tiempo.
- Hacer "a prueba de pulsaciones simultáneas" la bonificación de los tres primeros: transacción con
  `SELECT ... FOR UPDATE`, o un `INSERT ... SELECT` que solo inserte si la partida sigue abierta.
- Que el sondeo funcione bien con varias pestañas: el navegador envía la versión que tiene y el servidor responde
  solo si hay otra más nueva.
- Un editor de cuestionarios para el profesorado.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Proyecto Composer (Jaxon, PSR-4 y classmap), `arranque.php`, `Conexion` y modelo con `readonly`, `enum` y consultas preparadas (R1, R2). | 1,00 |
| 2. Clase `Sesion` (rol e id, `session_regenerate_id`, salir completo) y `ajax.php` con los códigos 400 y los avisos sin datos técnicos (R3, R4). | 1,00 |
| 3. Seguridad de los métodos de Jaxon: sesión y rol en **cada** llamada, argumentos validados, HTML escapado y solo métodos públicos en las clases registradas (R5). | 1,50 |
| 4. Acceso del profesorado con Jaxon, `password_verify` y `redirect` (R6). | 0,75 |
| 5. Cuestionarios, crear la partida (código único) y llevar las preguntas con las reglas de estado decididas en el servidor (R7, R8). | 1,50 |
| 6. Respuestas recibidas con porcentajes y clasificación sin desvelar la pregunta abierta (R9). | 1,00 |
| 7. Unirse con código y alias (validación y alias único con el 1062) y pantalla del alumno en cada estado (R10, R11, R13). | 1,00 |
| 8. Responder: número de pregunta, una sola vez (1062), solo con la pregunta abierta, puntos por acierto y rapidez (R12). | 1,00 |
| 9. Sondeo con `setInterval`, solo los bloques que cambian y `detenerSondeo` (R14). | 0,75 |
| 10. Sin avisos de PHP con ninguna entrada, JavaScript en ficheros propios, comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 6 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (Jaxon, la sesión y el acceso
del profesorado), `paso3` (el panel del profesor y las reglas de la partida), `paso4` (el alumnado: unirse y
responder), `paso5` (respuestas, porcentajes y clasificación) y `paso6` (el sondeo que solo envía lo que cambia =
solución completa). Abre una ventana normal como profesor y otra privada como alumno, y mira en F12 > Red cómo
cada 2 segundos sale una llamada a `ajax.php` y qué trae su respuesta.
