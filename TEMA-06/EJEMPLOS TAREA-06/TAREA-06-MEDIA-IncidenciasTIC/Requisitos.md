# Requisitos — TAREA-06 (MEDIA): Tablón de incidencias TIC del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R10) del que procede cada uno. Los criterios de aceptación usan los
datos de [`incidencias.sql`](incidencias.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Incidencia | Avería apuntada en el tablón: aula, equipo, descripción, estado, comentario de resolución y quién la creó. |
| Estado | `abierta` → `en_curso` → `resuelta`. Solo se avanza al siguiente. |
| Coordinación TIC | Rol `coordinacion` (Xoán): cambia estados y puede borrar cualquier incidencia. |
| Jaxon | Librería PHP (versión 5) que publica una clase en JavaScript (`JaxonTablon.crear(...)`) y responde con una lista de órdenes (`html`, `assign`, `prepend`, `remove`, `alert`, `call`, `redirect`) que el navegador aplica sin recargar. |
| Llamada a mano | Petición POST con el campo `jxncall` (un JSON con la clase, el método y los argumentos: `{"type":"class","name":"Tablon","method":"borrar","args":[4]}`) hecha desde la consola, la pestaña Red o `curl`, con cualquier valor y de cualquier tipo. |
| Lista blanca | Comprobar que un valor está entre los permitidos (los casos del `enum Estado`, las aulas de la tabla) en vez de buscar lo prohibido. |

---

## 1. Requisitos funcionales

### RF-01. Entrar y salir
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | `login.php` (formulario POST) comprueba el usuario con `password_verify()`; si es correcto, `session_regenerate_id(true)`, guarda el id en la sesión y va al tablón. `logout.php` cierra la sesión solo por POST. |
| **Criterios de aceptación** | Sin sesión, `index.php` lleva al login. `antia` / `mala` → "Usuario o contraseña incorrectos." con `antia` en el campo usuario. `nadie` / `Antia.2026`, los campos vacíos o `usuario[]=antia` → el mismo mensaje, sin avisos. Usuario `<script>alert(1)</script>` → se ve escapado. `antia` / `Antia.2026` → tablón con "Antía Lorenzo Pazos (profesorado)" y Salir; abrir `login.php` lleva al tablón. Un GET a `logout.php` no cierra la sesión; el botón Salir (POST) lleva al login con "Has cerrado la sesión. ¡Hasta pronto!" y el tablón vuelve a pedir el login. |

### RF-02. Tablón y contadores
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Página protegida con el usuario, los contadores por estado y la tabla de incidencias (más recientes primero), dibujada con `filaIncidencia()`. |
| **Criterios de aceptación** | Con los datos iniciales: Abierta 3, En curso 2, Resuelta 2 (`id="cont-abierta">3<`...). La primera fila es la n.º 4 (`<tr id="inc-4" class="estado-abierta">`, PC-15, Aula 203 (informática), Brais Otero Castro). La n.º 3 muestra "Resolución: Rodillo limpio y bandeja ajustada...". Como `antia` no hay botones Empezar ni Resolver. |

### RF-03. Sesión en las llamadas de Jaxon
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Cada método de `Tablon` comprueba la sesión antes de hacer nada. |
| **Criterios de aceptación** | Sin sesión, `filtrar`, `crear`, `cambiarEstado` y `borrar` responden `alert` "Tu sesión ha terminado. Vuelve a entrar." y `redirect` a `login.php`, sin devolver filas ni cambiar la base de datos (después, los contadores siguen igual). |

### RF-04. Llamadas no permitidas
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | Solo se pueden llamar los métodos públicos propios de la clase registrada (Jaxon 5 rechaza los privados, los protegidos y los heredados de `FuncComponent`). Las ayudas van en una clase que no se registra. Una petición fabricada a mano no provoca errores de PHP. |
| **Criterios de aceptación** | En `Tablon`, los métodos `noExiste`, `usuario`, `texto`, `id`, `contadores`, `__construct` o los heredados `paginator`, `response`, `stash` e `initComponent`; las clases `AyudasTablon`, `Incidencias`, `Tic.Modelo.Incidencias`, `Tic\Modelo\Incidencias` o `<script>`; una función (`{"type":"func","name":"phpinfo"}`) o unos `args` que no son una lista → código **400** y "Petición no válida.", sin "Fatal", rutas ni el nombre de la excepción, y sin cambiar nada. Un `jxncall` con JSON mal formado o de otro tipo → la página normal del tablón, sin avisos. |

### RF-05. Filtrar
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `JaxonTablon.filtrar(jaxon.getFormValues('fFiltro'))` con aula, estado y texto; la respuesta cambia `tbody#cuerpo` (`html`). |
| **Criterios de aceptación** | Aula 203 → n.º 4 y 7. Estado "En curso" → n.º 6 y 2. Texto ` pc ` → n.º 4, 1 y 7 (no la 5 ni la 2). Texto `LAPIZ` → n.º 5 ("lápiz"). Aula 101 + abierta + "pantalla" → n.º 1. Laboratorio de Física + resuelta, texto `%` o texto `<script>alert(1)</script>` → "No hay incidencias con ese filtro." (y el `<script>` no aparece). Aula `99`, `abc`, `0`, `["1"]` o de otro tipo (`3`, `true`, `null`), estado `cerrada`, `<script>...`, `["abierta"]` o `false`, texto de 51 caracteres o un número → `alert` "El filtro no es válido." y la tabla no cambia. Un argumento que no es un formulario (`'hola'`, `3`, `true`, `null`, `["3"]`) o ninguno → todas. |

### RF-06. Dar de alta
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | `JaxonTablon.crear(jaxon.getFormValues('fNueva'))`: validación en el servidor con el mensaje de cada campo en su `<span>` (`assign`); si es correcta, `INSERT`, `prepend` de la fila, formulario vacío, mensaje y contadores. |
| **Criterios de aceptación** | `{}`, `'hola'`, sin argumentos, `{"aula": "99", "equipo": "P", "descripcion": "corta"}`, campos que son arrays, números, `true` o `null`, un argumento que no es un formulario (`3`, `true`, `null`, una lista), equipo de 41 caracteres o descripción de 501 → los tres mensajes de la tabla de R8 y nada se inserta. Solo la descripción mal → su mensaje y los `<span>` de aula y equipo vaciados. Como `antia`, aula 3, equipo `  PC-21  ` y descripción `El monitor parpadea <b>mucho</b> al arrancar.` → `prepend` de `<tr id="inc-8"` con `<td>PC-21</td>` y `&lt;b&gt;mucho`, "Incidencia n.º 8 registrada.", los campos `nueva-equipo` y `nueva-descripcion` vaciados y contadores Abierta 4, En curso 2, Resuelta 2. Recargando, la n.º 8 está la primera. Un equipo `<script>alert(1)</script>` se guarda y se ve escapado. La coordinación también puede dar de alta (n.º 10, "Xoán Vidal Rial"). |

### RF-07. Cambiar el estado
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `JaxonTablon.cambiarEstado(id, estado, comentario)`, solo para la coordinación y solo al estado siguiente; para resolver hace falta el comentario. |
| **Criterios de aceptación** | Como `antia` o `brais`, cualquier llamada → "Solo la coordinación TIC puede cambiar el estado de una incidencia." y la fila n.º 1 sigue abierta (y la 2 en curso). Como `xoan`: los botones Empezar (n.º 1, 4, 5...) y Resolver (n.º 2, 6) aparecen solo donde corresponde (ninguno en las resueltas). Id `999`, `abc`, `0`, `-4`, `'1.5'`, `1.5`, `true`, `null`, `''`, `[1]`, `{"id":1}` o ninguno → "Esa incidencia no existe." (el texto `'1'` vale como id 1). N.º 1 a `resuelta`, `abierta`, `cerrada`, `<script>...`, `["en_curso"]`, `1`, `true`, `null` o vacío → "Una incidencia «Abierta» solo puede pasar a «En curso».". N.º 1 a `en_curso` → la fila pasa a `estado-en_curso` con el botón Resolver, "Incidencia n.º 1: En curso." y contadores (abiertas −1, en curso +1). N.º 1 a `resuelta` con comentario vacío, `   ok   `, un array, un número, `true`, `null` o de 301 caracteres → "Explica cómo se ha resuelto (de 5 a 300 caracteres)." y la ventana no se cierra. Con `Cambiada la fuente de alimentación por una <i>nueva</i>.` → `estado-resuelta`, `call` a `cerrarResolver`, "Resolución: ..." escapada y contadores. Otra vez → "Esa incidencia ya está resuelta.". |

### RF-08. Borrar
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `JaxonTablon.borrar(id)` tras `confirm()`: quien la creó mientras está abierta, o la coordinación. |
| **Criterios de aceptación** | Como `antia`: botón Borrar en sus abiertas (n.º 5, 8, 9) y en ninguna otra. Borrar la n.º 4 (de Brais), la 6 (suya, en curso), la 1 o la 3 (suyas, resueltas) o la 10 (de la coordinación) → "Solo puedes borrar las incidencias que has creado tú y mientras están abiertas." y siguen en la tabla. Id `abc`, `999`, `0`, `5.5`, `true`, `null`, `[5]`, `{"id":5}` o ninguno → "Esa incidencia no existe.". La n.º 5 → `remove` de `inc-5`, "Incidencia n.º 5 borrada." y contadores; repetirlo → "Esa incidencia no existe.". Como `brais`, la n.º 8 (de Antía) → no permitido. Como `xoan`: botón Borrar en todas; borra la n.º 3 (resuelta), la 2 (en curso) y la 10. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MariaDB / MySQL; funciona con `php -S localhost:8000 -t public` o en XAMPP. | Módulo |
| RNF-02 | Proyecto Composer con `jaxon-php/jaxon-core` ^5.0; autoload PSR-4 para el modelo, `classmap` para la clase de Jaxon (sin espacio de nombres: Jaxon 5 no atiende las llamadas a una clase con namespace registrada con `CALLABLE_CLASS`) y `files` para las funciones. Se entregan `composer.json` y `composer.lock`, no `vendor/`. | R1, R5 |
| RNF-03 | PDO con `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`, DSN con puerto y `utf8mb4`; una sola conexión por petición. | R2 |
| RNF-04 | Una clase registrada con `Jaxon::CALLABLE_CLASS` que hereda de `Jaxon\App\FuncComponent`, con métodos `void` que escriben en `$this->response`; `canProcessRequest()` / `processRequest()` antes de cualquier salida; `getJs()` y `getScript()` al final de la página. | R5 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Todo el SQL en las clases del modelo; `Tablon` no tiene SQL ni escribe HTML a mano: usa el modelo y `filaIncidencia()` / `celdasIncidencia()`. | R2, R4 |
| RNF-06 | El HTML de una fila se genera en una sola función, que usan la página y las respuestas AJAX. | R4 |
| RNF-07 | `declare(strict_types=1)`, tipos en parámetros, propiedades y retornos; los parámetros de los métodos de Jaxon son `mixed` (llegan del navegador con su tipo de JSON, que puede ser cualquiera). | R2, R6 |
| RNF-08 | `tablon.js` solo recoge datos y llama a `JaxonTablon`; usa `addEventListener`, `preventDefault`, delegación de eventos con `data-*` y `<dialog>`. | R7-R10 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Contraseñas con `password_hash()` / `password_verify()`; el mismo mensaje si falla el usuario o la contraseña; `session_regenerate_id(true)` al entrar; logout solo por POST; cookie `httponly` y `SameSite=Lax`. | R3 |
| RNF-10 | Cada método de Jaxon comprueba la sesión, el rol y todos los argumentos (ids con el tipo comprobado y `filter_var`, estados con el `enum`, textos por tipo y longitud); sin permiso: `alert` y nada cambia. | R6 |
| RNF-11 | La clase registrada solo contiene los métodos que puede llamar el navegador: Jaxon 5 rechaza los privados y los protegidos, pero cualquier método público se puede pedir a mano. | R5 |
| RNF-12 | Consultas preparadas siempre; `LIKE` con `%` y `_` escapados; las reglas de permisos repetidas en el `WHERE` de `UPDATE` y `DELETE`. | R7, R9, R10 |
| RNF-13 | `htmlspecialchars` (función `e()`) en toda salida, también en el HTML de las respuestas AJAX; ningún aviso de PHP con ninguna entrada; ningún mensaje técnico al usuario (400 / 500 con texto genérico y el detalle con `error_log()`). | R1, R6 |
| RNF-14 | `header('Location: ...')` siempre seguido de `exit`; en las llamadas de Jaxon, `$respuesta->redirect()`. | R3, R6 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-15 | Los errores del alta aparecen junto a su campo; el formulario se vacía al registrar; colores por estado; `confirm()` antes de borrar. | R8-R10 |
| RNF-16 | Validación también en el navegador (`required`, `maxlength`), siempre repetida en el servidor. | R8, R9 |
| RNF-17 | Estilos propios en `public/estilos.css`, sin CDN. | Enunciado |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-18 | El trabajo se entrega en el repositorio privado de GitHub del alumno, sin `vendor/`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Recordar el filtro en la sesión.
- Token CSRF en las llamadas de Jaxon.
- Reabrir incidencias e historial de cambios.
- Refresco periódico del tablón.
