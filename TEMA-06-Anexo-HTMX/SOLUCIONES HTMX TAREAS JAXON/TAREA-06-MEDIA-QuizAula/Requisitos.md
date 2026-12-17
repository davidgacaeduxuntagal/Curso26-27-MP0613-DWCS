# Requisitos — TAREA-06 (MEDIA): QuizAula, cuestionarios en directo en clase

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R14) del que procede cada uno. Los criterios de aceptación usan
los datos de [`quizaula.sql`](quizaula.sql) recién cargado y el cuestionario "PHP: lo básico" (respuestas
correctas: B, A y C). "Llamar a `X.m(...)`" significa hacer la llamada de Jaxon, desde la página o a mano (consola
del navegador o un POST a `ajax.php`).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Partida | Una vez que se juega un cuestionario en clase. Tiene un código de 6 cifras, una pregunta actual y un estado. |
| Estado | `espera` (pregunta preparada, no se puede responder), `abierta` (se admiten respuestas), `cerrada` (se ve la correcta y la clasificación) y `terminada`. |
| Jugador | Un alumno dentro de una partida, identificado solo por su alias (único en la partida) y por su sesión. |
| Bloque | Parte de una página con un `id` (`#partida`, `#respuestas`, `#clasificacion`, `#pregunta`, `#marcador`) cuyo HTML envía el servidor por AJAX. |
| Llamada de Jaxon | Petición POST a `ajax.php` con un único campo, `jxncall`, que lleva un JSON con la clase, el método y la lista de argumentos (con su tipo JSON): `{"type":"class","name":"PanelProfesor","method":"abrir","args":[]}`. La respuesta es JSON con órdenes para el navegador (`node.assign`, `dialog.alert.show`, `script.redirect`, `script.exec.call`...). |
| Sondeo (*polling*) | El navegador pregunta al servidor cada pocos segundos (`setInterval`) si ha cambiado algo. |
| Firma | `md5` del último HTML de un bloque que se envió a un navegador; se guarda en su sesión. |
| 1062 | Código de error de MySQL / MariaDB de clave duplicada (lo provocan los `UNIQUE`). |

---

## 1. Requisitos funcionales

### RF-01. Acceso del profesorado
| | |
|---|---|
| **Origen** | R3, R6 |
| **Descripción** | `profesor.php` sin sesión de profesor muestra el formulario de acceso, que se envía con `JaxonPanelProfesor.entrar(jaxon.getFormValues('fLogin'))`. |
| **Reglas** | Usuario sin espacios alrededor (`trim`); `password_verify` contra el hash; el mismo mensaje si falla el usuario o la contraseña; `session_regenerate_id(true)` al entrar. |
| **Salida** | Error en `#error` (y la contraseña borrada) o `redirect('profesor.php')`. |
| **Criterios de aceptación** | `{}`, sin argumentos, el texto `"xian"`, `{"usuario": ["xian"], ...}` o una contraseña que no es texto (`2026`, `true`) → "Escribe el usuario y la contraseña.". `xian` / `mala` y `nadie` / `Xian.2026` → "Usuario o contraseña incorrectos." y se vacía `#clave`. Un usuario `<script>alert(1)</script>` no aparece sin escapar. `" xian "` / `Xian.2026` → redirección a `profesor.php`, que muestra "Xián Bouzas", el botón Salir y el panel (no el formulario). `JaxonPanelProfesor.salir()` → redirección y `profesor.php` vuelve a mostrar el formulario. |

### RF-02. Peticiones de Jaxon no válidas
| | |
|---|---|
| **Origen** | R4, R5 |
| **Descripción** | `ajax.php` solo atiende peticiones de Jaxon bien formadas a las clases registradas. |
| **Criterios de aceptación** | Un GET a `ajax.php` → código **400** y "Este script solo atiende peticiones de Jaxon.". Un método que no existe (`PanelProfesor.noExiste`), un método auxiliar (`PanelProfesor.dibujar`), un método heredado de `FuncComponent` (`PanelProfesor.paginator`, `PanelProfesor.initComponent`), una clase no registrada (`QuizAula\Pantalla.panel`, `QuizAula\Modelo\Partida.enCursoDe`, `QuizAula\Modelo\Profesor.buscarPorUsuario`), una función no registrada (`{"type":"func","name":"phpinfo"}`) o unos argumentos que no son una lista (`"args":"xian"`) → código **400** y "Petición no válida.", sin avisos de PHP ni rutas de ficheros en la respuesta. Un `jxncall` que no es un JSON válido → **400** y "Este script solo atiende peticiones de Jaxon.". |

### RF-03. Control de acceso a los métodos de Jaxon
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Todos los métodos de `PanelProfesor` (salvo `entrar`) exigen la sesión de un profesor; todos los de `PantallaAlumno` (salvo `entrar`), la de un alumno cuyo jugador existe. |
| **Criterios de aceptación** | Sin sesión, `JaxonPanelProfesor.estado()`, `crearPartida(1)`, `abrir()` y `terminar()` → alert "Tu sesión ha terminado o no tienes permiso: vuelve a entrar." y redirección a `profesor.php`, sin mostrar nada del panel. **Con la sesión de una alumna**, `estado()`, `abrir()`, `cerrar()`, `siguiente()`, `terminar()` y `crearPartida(1)` de `JaxonPanelProfesor` → el mismo aviso, y la partida no cambia. Sin sesión de alumno, `JaxonPantallaAlumno.estado()` y `responder(1, 'b')` → "No estás en ninguna partida: escribe su código y tu alias." y redirección a `index.php`; `alumno.php` redirige a la portada. |

### RF-04. Cuestionarios y crear la partida
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Sin partida en marcha, `#partida` lista los cuestionarios del profesor con su número de preguntas y el botón Empezar. `crearPartida($cuestionario)` crea la partida con un código aleatorio único de 6 cifras. |
| **Criterios de aceptación** | Xián ve "PHP: lo básico (3 preguntas)" y "Sesiones y seguridad (4 preguntas)", pero no "SQL: consultas" (de Marta). `crearPartida` con `3` (de Marta), `"abc"`, `["1"]`, `99`, `0`, `{"id": 1}`, `"1 OR 1=1"`, `""` o sin argumento → "Ese cuestionario no existe.". `crearPartida(1)` → "Código de la partida: *nnnnnn*", "Pregunta 1 de 3", estado preparada y el botón "Abrir la pregunta" (ninguna opción marcada como correcta). Otra vez `crearPartida(2)` → "Ya tienes una partida en marcha: termínala antes de empezar otra.". Marta no ve la partida de Xián, no puede usar su cuestionario y, si llama a `cerrar()` o `terminar()`, "No tienes ninguna partida en marcha.". |

### RF-05. Llevar las preguntas
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | `abrir()`, `cerrar()`, `siguiente()` y `terminar()` actúan sobre la partida en curso del profesor de la sesión, solo desde el estado que corresponde. |
| **Criterios de aceptación** | Sin partida, `abrir()` → "No tienes ninguna partida en marcha.". Con la pregunta preparada: `cerrar()` → "Solo se puede cerrar una pregunta abierta." y `siguiente()` → "Cierra la pregunta antes de pasar a la siguiente."; `abrir()` → estado abierta y botón "Cerrar la pregunta"; otra vez `abrir()` → "Solo se puede abrir una pregunta que está preparada.". `cerrar()` → estado cerrada, la opción B marcada como correcta y el botón "Siguiente pregunta". `siguiente()` → "Pregunta 2 de 3", preparada. El enunciado de la pregunta 2 contiene `<b>Hola</b>` y se ve como texto (`&lt;b&gt;`). `terminar()` → `#partida` avisa de que la partida ha terminado y vuelve a listar los cuestionarios; después `abrir()` → "No tienes ninguna partida en marcha." y `crearPartida(2)` → "Pregunta 1 de 4". |

### RF-06. Respuestas y clasificación en el panel
| | |
|---|---|
| **Origen** | R8, R9 |
| **Descripción** | `#partida` lista los jugadores; `#respuestas`, el recuento por opción; `#clasificacion`, los puntos de cada jugador. |
| **Criterios de aceptación** | Con Uxía (B), Brais (B) y Antía (D) y la pregunta 1 abierta: "Jugadores (3): Antía, Brais, Uxía", "Han respondido 3 de 3 jugadores.", B "67 % (2)" con `<progress max="100" value="67">`, D "33 % (1)", A y C "0 % (0)"; en la clasificación todos tienen 0 puntos (no se ven 150 ni 130). Al cerrar: Uxía 150 y Brais 130. Al terminar la partida con la pregunta 2 abierta (Uxía y Brais respondieron A, Antía C), la clasificación final es Uxía 300, Brais 260, y `#respuestas` dice "Las respuestas aparecerán aquí cuando abras la pregunta.". |

### RF-07. Unirse a una partida
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `JaxonPantallaAlumno.entrar({codigo, alias})` valida en el servidor y crea el jugador. |
| **Criterios de aceptación** | Código `12345`, `12345a`, `["..."]`, un número (`123456`) o un texto en lugar del formulario → "El código de la partida tiene 6 cifras.". Alias `Ux`, `Uxía Rodríguez Pazos` (más de 15), `<b>Uxía</b>` o `["Uxía"]` → "El alias debe tener de 3 a 15 letras, números o espacios." (sin que aparezca la etiqueta). Código `000000` → "No hay ninguna partida en marcha con ese código.". Con el código correcto y `"  Uxía  "` → redirección a `alumno.php`, que muestra "Partida *código*" y "Uxía". Otro navegador con `UXIA` o `uxia` → "Ese alias ya está en uso en esta partida: elige otro.". Con la partida terminada → "No hay ninguna partida en marcha con ese código.". |

### RF-08. Pantalla del alumno
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | `JaxonPantallaAlumno.estado()` rellena `#pregunta` y `#marcador` según el estado de la partida y la respuesta del jugador. |
| **Criterios de aceptación** | Pregunta 1 abierta y sin responder: "Pregunta 1 de 3", el enunciado, `data-numero="1"` y cuatro botones `data-opcion="a"` … `"d"` ("B. count()"). Tras cerrar: "Respuesta correcta: B. count()" y "¡Acertaste! +150 puntos" (Uxía), "+130" (Brais), "Fallaste: respondiste D. array_size()" (Antía), "No respondiste a esta pregunta." (Iago, que entró después); marcador "Tienes 150 puntos · Vas 1.º de 3" (Uxía) y "Vas 2.º de 3" (Brais), con la fila propia resaltada. Pregunta 2 preparada: "Prepárate" y ningún botón. Partida terminada: "La partida ha terminado" y "Tienes 300 puntos · Vas 1.º de 4". |

### RF-09. Responder
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | `JaxonPantallaAlumno.responder(numero, opcion)`: validar, comprobar el estado en el servidor y guardar una sola respuesta. |
| **Criterios de aceptación** | `(1, 'e')`, `(1, ['b'])`, `('abc', 'b')`, `(1, '<script>')`, `(0, 'b')`, `(1, 'B')`, `(1, {"b": 1})`, `(true, 'b')`, `(1.0, 'b')`, `([1], 'b')`, `(null, 'b')`, `(1, null)`, `(1, true)` o sin argumentos → "Respuesta no válida." Con la pregunta 1 abierta: `(2, 'b')` → "Esa pregunta no está abierta: ya no se admiten respuestas."; `(1, 'b')` → "Has respondido B. count()" y sin botones; otra vez `(1, 'c')` → "Ya has respondido a esta pregunta.". Con la pregunta cerrada (o preparada, o la partida terminada) → "Esa pregunta no está abierta...". Con la pregunta 2 abierta, `(1, 'b')` → "Esa pregunta no está abierta...". Puntos: el primero que acierta 150, el segundo 130, el tercero 110, los demás 100; fallar, 0. |

### RF-10. Salir (alumno)
| | |
|---|---|
| **Origen** | R13 |
| **Criterios de aceptación** | `JaxonPantallaAlumno.salir()` → redirección a `index.php`; después `alumno.php` lleva a la portada y `estado()` responde "No estás en ninguna partida...". |

### RF-11. Sondeo: solo lo que cambia
| | |
|---|---|
| **Origen** | R14 |
| **Descripción** | `estado()` cada 2 s con `setInterval`; solo se envían los bloques cuyo HTML ha cambiado desde el último envío a ese navegador. |
| **Criterios de aceptación** | Tras cargar `profesor.php`, `estado()` envía `#partida`, `#respuestas` y `#clasificacion`; un segundo `estado()` seguido no envía ninguno. Si Antía responde, el siguiente `estado()` del profesor envía solo `#respuestas` ("Han respondido 3 de 4"), no `#partida` ni `#clasificacion`. Lo mismo en `alumno.php` con `#pregunta` y `#marcador`. Con la partida terminada, la respuesta de `estado()` del alumno incluye la llamada a `detenerSondeo`. `js/alumno.js` y `js/profesor.js` contienen el `setInterval(..., 2000)`. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 (XAMPP del aula) sin avisos en PHP 8.4; funciona con `php -S localhost:8000 -t public`. | Normas del módulo |
| RNF-02 | Composer con `jaxon-php/jaxon-core` ^5.0, autoload PSR-4 `QuizAula\` → `src/` y `classmap` de `src/Ajax/`; se entrega `composer.lock` y no `vendor/`. | R1 |
| RNF-03 | MariaDB / MySQL con PDO (excepciones, preparadas reales, `utf8mb4`); una sola conexión por petición. | R2 |
| RNF-04 | Jaxon 5: `canProcessRequest()` / `processRequest()` en `ajax.php` antes de cualquier salida (dentro de un `try`/`catch`); `core.request.uri`; clases registradas con `Jaxon::CALLABLE_CLASS` que heredan de `Jaxon\App\FuncComponent`, con métodos `void` que usan `$this->response`: `html`, `assign`, `alert`, `redirect` y `call`. | R1, R4 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Páginas en `public/`, clases en `src/` (una por fichero, `declare(strict_types=1)`, tipos en parámetros y retornos), HTML de los bloques en `vistas/`, JavaScript en `public/js/`. | R1 |
| RNF-06 | Las clases registradas en Jaxon solo contienen los métodos que puede llamar el navegador; el SQL está en el modelo y el HTML en las vistas. | R2, R5 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | Cada método de Jaxon comprueba la sesión y el rol; valida todos sus argumentos; nunca recibe del navegador el id de la partida ni del jugador. | R5, R8, R12 |
| RNF-08 | Todo el HTML que se devuelve por AJAX se escapa con `htmlspecialchars` (`e()`); en JavaScript, `textContent` en lugar de `innerHTML` con datos. | R5 |
| RNF-09 | Contraseñas con `password_hash` / `password_verify`; `session_regenerate_id(true)` al entrar; cookie de sesión `HttpOnly` y `SameSite=Lax`; en la sesión, solo el rol y el id. | R3, R6 |
| RNF-10 | Las reglas "una sola vez" las garantiza la base de datos (`UNIQUE` y error 1062); las transiciones de estado, un `UPDATE ... WHERE estado = ?`. | R7, R8, R10, R12 |
| RNF-11 | Ningún aviso de PHP ni mensaje técnico con ninguna entrada; los errores inesperados van a `error_log()`. | R4 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Validación en el cliente con atributos HTML5 (`required`, `pattern`, `minlength`, `maxlength`), siempre repetida en el servidor. | R10 |
| RNF-13 | `estilos.css` propio: código grande para proyectarlo, botones de respuesta grandes y de colores, fila propia resaltada en el marcador. | R8, R11 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de la unidad, sin `vendor/`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Cierre automático de la pregunta por tiempo y puntos según los segundos que se tarda.
- Bonificación de rapidez a prueba de respuestas simultáneas (transacción con `SELECT ... FOR UPDATE`).
- Sondeo correcto con varias pestañas del mismo navegador (versión enviada por el cliente).
- Editor de cuestionarios; token CSRF además de `SameSite`.
