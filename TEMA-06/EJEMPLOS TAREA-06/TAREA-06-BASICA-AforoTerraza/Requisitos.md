# Requisitos — TAREA-06 (BÁSICA): Aforo de la terraza del Bar Baio

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los criterios de aceptación se
encadenan: cada uno parte del estado en que lo deja el anterior, empezando sin el fichero `datos/terraza.json`.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Ocupación | Personas que hay ahora en la terraza (de 0 a `AFORO`). |
| Movimiento | Una entrada o salida de un grupo: hora, camarero, tipo (`entra` / `sale`), personas y ocupación después. |
| Semáforo | Clase del panel: `verde` (< 70 %), `ambar` (70 %–89 %), `rojo` (≥ 90 %). |
| Función de Jaxon | Función de PHP registrada con `Jaxon::CALLABLE_FUNCTION`; en JavaScript se llama `jaxon_nombre(...)`. |
| Respuesta de Jaxon | Lista de órdenes (`assign`, `html`, `prepend`, `clear`, `alert`, `call`...) que la función añade a `jaxon()->getResponse()` y que el JavaScript de Jaxon ejecuta en la página. |
| Bloqueo | `flock()`: `LOCK_SH` (compartido, para leer) o `LOCK_EX` (exclusivo, para escribir). |

---

## 1. Requisitos funcionales

### RF-01. Ver el estado sin AJAX
| | |
|---|---|
| **Origen** | R1, R2, R3 |
| **Descripción** | `public/index.php` dibuja con PHP el panel, el formulario y los últimos movimientos a partir del fichero. Funciona aunque JavaScript no se ejecute. |
| **Criterios de aceptación** | Sin fichero: panel con clase `panel verde`, `0 / 40`, `40` plazas libres, `0 % ocupado`; la lista de camareros tiene Uxía, Brais, Antía y Xoán; el campo de personas tiene `max="12"`; el historial está vacío y se lee «Todavía no hay movimientos.». Añadir a la URL `?ocupacion=30&camarero[]=x` o mandar un POST normal (sin `jxncall`) no cambia nada ni da avisos. |

### RF-02. Jaxon en la página
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Las funciones se registran y las peticiones de Jaxon se atienden antes de escribir nada; la página incluye el JavaScript de Jaxon y `aforo.js`. |
| **Criterios de aceptación** | El código fuente de la página contiene `jaxon.core.js`, `jaxon_actualizar = `, `jaxon_reiniciar = `, `jaxon_entrarGrupo = ` y `jaxon_salirGrupo = `. Una petición con `jxncall` que llama a la función `pintarEstado`, `guardarEstado`, `noExiste` o `phpinfo`, a una clase, o con unos `args` que no son una lista (`"args":"x"`) responde **400** «Petición no válida.» sin `Fatal error` ni trazas. Un `jxncall` que no es JSON (o un `jxncall[]`) es una visita normal: la página, sin avisos. |

### RF-03. Reiniciar y actualizar
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | `reiniciar()` guarda el estado inicial y vacía el historial; `actualizar()` repinta el panel y el historial entero desde el fichero. |
| **Criterios de aceptación** | `reiniciar()` responde con `assign` de `ocupacion` = `0`, `libres` = `40`, `porcentaje` = `0`, la clase del panel (`className`) = `panel verde` y la hora, y `clear` del historial. `actualizar()` responde lo mismo, pero con el historial vacío por `html` (con argumentos de más, también). |

### RF-04. Entrar grupos
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `entrarGrupo($camarero, $personas)` suma las personas si caben, guarda el movimiento y responde con el panel, el movimiento al principio (`prepend`) y `call('recortarHistorial', 10)`. |
| **Criterios de aceptación** | Uxía, `'4'` → `4 / 40`, `36` libres, `10 %`, verde, y la lista empieza por «Uxía: entra un grupo de 4 → 4/40». Brais, `12` (número) → 16. Antía, `'12'` → 28, `70 %`, **ámbar**. Xoán, `'8'` → 36, **rojo**. Brais, `'5'` → «No hay sitio para un grupo de 5: quedan 4 plazas libres.» (sigue en 36, sin `prepend`). Antía, `'4'` → `40 / 40`, `0` libres, `100 %`. Xoán, `'1'` → «No hay sitio para un grupo de 1: quedan 0 plazas libres.». |

### RF-05. Validar los argumentos
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Todo lo que llega a las funciones se valida en el servidor; si algo no vale, solo se responde con un `alert` y el fichero no cambia. |
| **Criterios de aceptación** | Personas `'0'`, `'13'`, `'abc'`, `'4.5'`, `''`, `'-1'`, `-2`, `2.5`, `4.0` (en el JSON), `99`, `true`, `null`, `['4']`, `{personas: 4}` o sin ese argumento → «El grupo tiene que ser de 1 a 12 personas.». Camarero `'Pepe'`, `'uxía'`, `''`, `'<script>alert(1)</script>'`, `1`, `['Uxía']`, `{nombre: 'Uxía'}`, `null`, `true` o sin argumentos → «Elige quién eres en la lista de camareros.» (el `<script>` no aparece en ninguna respuesta). Después, la página sigue en `40 / 40` y sin esos movimientos. |

### RF-06. Salir grupos
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `salirGrupo($camarero, $personas)` resta las personas si las hay, con las mismas validaciones y respuesta. |
| **Criterios de aceptación** | Brais, `'12'` → 28, ámbar, y la lista empieza por un `<li class="sale">` «Brais: sale un grupo de 12 → 28/40». Antía, `12` → 16. Xoán, `'12'` → 4. Uxía, `'5'` → «No pueden salir 5 personas: en la terraza hay 4.». |

### RF-07. Solo los 10 últimos movimientos
| | |
|---|---|
| **Origen** | R2, R7 |
| **Descripción** | El fichero guarda como mucho 10 movimientos (los más recientes primero); la página, también. |
| **Criterios de aceptación** | Con los 8 movimientos anteriores, Xoán `'1'` (5) y Xoán `'2'` (7): el último de la lista es todavía «Uxía: entra un grupo de 4». Brais `'3'` (10): la lista empieza por «Brais: entra un grupo de 3 → 10/40», termina en «Brais: entra un grupo de 12 → 16/40» y ya no está el de Uxía; `actualizar()` devuelve ese mismo historial con `html`. Al terminar, `reiniciar()` deja otra vez `0 / 40` y la lista vacía. |

### RF-08. Los botones (JavaScript)
| | |
|---|---|
| **Origen** | R6, R9 |
| **Descripción** | `aforo.js` llama a las funciones de Jaxon desde los botones. |
| **Criterios de aceptación** | «Entra» sin elegir camarero no llama al servidor (el navegador marca el campo). Al escribir 6 en personas, los botones dicen «Entra un grupo de 6» y «Sale un grupo de 6». «Reiniciar» pregunta antes. Después de 12 movimientos seguidos la página muestra 10. Con la lista vacía se ve «Todavía no hay movimientos.»; con movimientos, no. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y **Jaxon 5** (`jaxon-php/jaxon-core` ^5.0) con Composer; funciona con `php -S localhost:8000 -t public` o en XAMPP. Sin base de datos y sin sesiones. | Enunciado |
| RNF-02 | El estado compartido está en `datos/terraza.json`, **fuera de `public/`**; la aplicación lo crea si no existe. | R2 |
| RNF-03 | Solo se usan funciones registradas con `Jaxon::CALLABLE_FUNCTION`; `processRequest()` va antes de cualquier salida. | R4 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Aforo, tamaño de grupo, movimientos, umbrales y camareros son constantes de `src/config.php`. | R1 |
| RNF-05 | Funciones del estado en `src/estado.php`, funciones AJAX en `src/ajax.php`, la página en `public/index.php` y el JavaScript en `public/aforo.js`. El HTML de un movimiento lo genera una sola función, que usan la página y las respuestas. | Organización |
| RNF-06 | Las funciones auxiliares (`pintarEstado()`, validaciones...) **no** se registran: no se pueden llamar desde el navegador. | Seguridad |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | Todo texto que se escribe en la página o en el HTML de una respuesta de Jaxon pasa por `htmlspecialchars()` (función `e()`). | Seguridad |
| RNF-08 | Se valida en el servidor el tipo y el valor de cada argumento de las funciones de Jaxon; los límites del formulario no bastan. | R7 |
| RNF-09 | Leer-comprobar-guardar se hace con el fichero bloqueado en exclusiva todo el tiempo; leer, con `LOCK_SH`. | R2, R8 |
| RNF-10 | Ningún aviso ni error de PHP con ninguna entrada; las peticiones manipuladas responden 400 sin mensajes técnicos. | R4 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-11 | Diseño para el móvil (`viewport`, una columna, botones grandes) en un `estilos.css` propio, sin CDN; colores del semáforo en el panel. | R3 |
| RNF-12 | La página no se recarga al pulsar los botones; sin JavaScript, muestra el estado y un aviso `<noscript>`. | R3, R9 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-13 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad, con `composer.json` y `composer.lock` y **sin** `vendor/` ni `datos/terraza.json`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Actualización automática cada 30 segundos (`setInterval`).
- Recordar el camarero en el navegador (`localStorage`).
- Botones rápidos para los grupos habituales.
- Un `ajax.php` aparte con `core.request.uri`.
- Histórico completo del día y máximo de ocupación de la noche.
- Identificar a los camareros con usuario y contraseña (sesiones).
