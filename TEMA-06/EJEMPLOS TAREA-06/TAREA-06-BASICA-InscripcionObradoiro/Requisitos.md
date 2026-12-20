# Requisitos — TAREA-06 (BÁSICA): Inscripción en el obradoiro de robótica

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R10) del que procede cada uno. Los criterios de aceptación se
encadenan: cada uno parte de los datos como los deja el anterior, empezando con las inscripciones de ejemplo
(borra `datos/inscripciones.json` para volver a ellas): **lunes** 2 de 4 (Uxía Rial Otero, Brais Lorenzo Pazos),
**miércoles** 4 de 4 (completo) y **jueves** 1 de 3 (Sabela Domínguez Rey).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Obradoiro | Taller práctico (en gallego). Aquí, el taller de robótica con tres turnos. |
| Turno | Cada sesión del obradoiro, con un número de plazas y los cursos que pueden elegirla. |
| Reglas | Cursos, turnos, plazas y longitudes de `config.php`: las usan el formulario, el servidor y JavaScript. |
| Validación en el servidor | La que hace PHP al recibir el formulario. Es la que manda: el navegador se puede saltar. |
| Validación en el cliente | La que hace el navegador (atributos HTML5 y `setCustomValidity()`). Solo ayuda a rellenar. |
| AJAX | Petición que hace JavaScript (`fetch()`) sin recargar la página; aquí, a `comprobar.php`. |
| JSON | Formato de datos que devuelve `comprobar.php` (`Content-Type: application/json`). |
| PRG | *Post/Redirect/Get*: después de guardar se redirige, para que recargar no repita la inscripción. |
| Mensaje flash | Mensaje que se guarda en la sesión antes de redirigir y se borra en cuanto se enseña. |

---

## 1. Requisitos funcionales

### RF-01. Formulario a partir de las reglas
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | `index.php` muestra el formulario POST con las opciones de cursos y turnos de `config.php` y los atributos HTML5 sacados de las constantes. |
| **Criterios de aceptación** | Salen las opciones *3.º ESO*, *4.º ESO*, *1.º Bachillerato*, *2.º Bachillerato* y los tres turnos (el del jueves escrito `Arduino &amp; sensores` en el HTML). El nombre tiene `minlength="3"` y `maxlength="60"`; el correo, `type="email"`, `maxlength="100"` y `pattern="[^@\s]+@[^@\s]+\.[^@\s]+"`. |

### RF-02. Validar en el servidor
| | |
|---|---|
| **Origen** | R2, R3 |
| **Descripción** | Reglas de la tabla de R3; con un error, el formulario vuelve con lo escrito y el error debajo de cada campo. |
| **Criterios de aceptación** | Todo vacío, un POST sin campos o `nombre[]`, `correo[]`, `curso[]`, `turno[]` → los cuatro mensajes, sin avisos de PHP. Nombre `<script>alert(1)</script>` con correo `ana@rodeira` → solo el error del correo, el nombre vuelve escrito como `&lt;script&gt;...` y el curso y el turno siguen elegidos (`selected`). Nombre `   Al   `, un correo de 101 caracteres, curso `5ESO` y turno `sabado` → los cuatro errores. Nombre de 61 letras → error del nombre. 3.º ESO en el turno del jueves → "El turno «Jueves, 16:30-18:30 (avanzado: Arduino & sensores)» es solo para: 1.º Bachillerato, 2.º Bachillerato.". Un cuerpo con bytes que no son UTF-8 (`nombre=%FF%FE&correo=%FF%40example.com`) → errores del nombre y del correo, sin avisos. |

### RF-03. Lista de inscritos de un turno
| | |
|---|---|
| **Origen** | R4, R6 |
| **Descripción** | Cada turno con sus plazas ocupadas y un enlace; con `?turno=clave`, la tabla de inscritos de ese turno. |
| **Criterios de aceptación** | `index.php?turno=lunes` → "Inscritos en «Lunes, 16:30-18:00 (iniciación)»" con *Uxía Rial Otero* y *Brais Lorenzo Pazos* (3.º ESO, 4.º ESO), sin *Antía Costas Vidal* (es del miércoles) y sin ningún correo; "2 de 4 plazas ocupadas", "4 de 4 plazas ocupadas", "1 de 3 plazas ocupadas"; en el `<select>`, "— quedan 2 plazas" y "— completo". `?turno=sabado`, `?turno[]=lunes` o `?turno=<script>...` → "Pulsa en un turno para ver quién está inscrito.", sin avisos y sin el `<script>`. |

### RF-04. Inscribirse (PRG y mensaje flash)
| | |
|---|---|
| **Origen** | R4, R6 |
| **Descripción** | Con datos válidos y disponibles, se guarda en el fichero, se deja el mensaje en la sesión y se redirige a la lista del turno. |
| **Criterios de aceptación** | `  Lois   Pereira Souto ` / `Lois.Pereira@Example.com` / 1.º Bachillerato / jueves → "Inscripción hecha: Lois Pereira Souto, en el turno «Jueves, 16:30-18:30 (avanzado: Arduino & sensores)».", la lista del jueves con *Sabela Domínguez Rey* y *Lois Pereira Souto*, "2 de 3 plazas ocupadas" y "— queda 1 plaza". En el fichero, el correo está en minúsculas. Volver a pedir la página ya no muestra el mensaje. |

### RF-05. Plazas y correo repetido en el servidor
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Antes de guardar se comprueba otra vez con el fichero: un correo, un turno; y que el turno tenga plazas. |
| **Criterios de aceptación** | `LOIS.PEREIRA@example.com` en el jueves → "Ese correo ya está inscrito en el obradoiro: solo se puede elegir un turno." (no se guarda: sigue "2 de 3"). Martiño Vázquez Gil, 4.º ESO, miércoles → "No quedan plazas en el turno «Miércoles, 16:30-18:00 (iniciación)».". `uxia.rial@example.com` en el miércoles → los dos errores. Carme Outeiro Blanco, 2.º Bachillerato, jueves → se inscribe ("3 de 3 plazas ocupadas") y después Martiño en el jueves (1.º Bachillerato) → "No quedan plazas en el turno «Jueves...»". `<b>Pepe</b> O'Neill` en el lunes → se inscribe y en el mensaje y en la tabla sale `&lt;b&gt;Pepe&lt;/b&gt; O&#039;Neill` ("3 de 4 plazas ocupadas"). |

### RF-06. Consulta en JSON
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `comprobar.php` responde JSON con `Content-Type: application/json; charset=utf-8`; con algo que no es válido, código 400 y `{"error": ...}`. Solo consulta. |
| **Criterios de aceptación** | Con los datos de RF-05: `?turno=lunes` → `{"turno":"lunes","plazas":4,"libres":1}`; `?turno=jueves` → `"libres":0`; `?correo=Lois.Pereira%40Example.com` → `{"inscrito":true}`; `?correo=nadie%40example.com` → `{"inscrito":false}`; `?turno=miercoles&correo=uxia.rial%40example.com` → `{"turno":"miercoles","plazas":4,"libres":0,"inscrito":true}`. Código 400: sin parámetros o un POST con `turno=lunes` en el cuerpo → `{"error":"Indica un turno o un correo."}`; `?turno=sabado`, `?turno=`, `?turno[]=lunes`, `?turno=constructor` → `{"error":"Ese turno no existe."}`; `?correo=<script>...`, `?correo[]=...`, `?correo=`, un correo de 101 caracteres o con bytes no UTF-8 → `{"error":"El correo no es válido."}` (sin el `<script>` en la respuesta). Después, la lista del jueves sigue con "3 de 3": `comprobar.php` no ha cambiado nada. |

### RF-07. Reglas para JavaScript
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Las constantes de `config.php` llegan a la página en `const REGLAS = ...` con `json_encode` y los indicadores `JSON_HEX_*`; la URL de `comprobar.php`, en `data-comprobar`. |
| **Criterios de aceptación** | El HTML contiene `<script>const REGLAS = {"nombreMin":3,"nombreMax":60,"cursos":{"3ESO":"3.\u00ba ESO"`, el turno del jueves con `Arduino \u0026 sensores` (el `&` escapado por `JSON_HEX_AMP`), `data-comprobar="comprobar.php"` y `<script src="inscripcion.js"></script>`. |

### RF-08. Validación en el navegador y comprobación AJAX
| | |
|---|---|
| **Origen** | R9, R10 |
| **Descripción** | `inscripcion.js` pone los mensajes con `setCustomValidity()` y pregunta a `comprobar.php` al cambiar el correo o el turno. |
| **Criterios de aceptación** | (Se comprueba a mano en el navegador.) Nombre `  Al  ` → no deja enviar, con el mensaje del servidor. 3.º ESO + jueves → "El turno «...» es solo para: ...". Elegir el miércoles → "Este turno está completo." y no deja enviar. Escribir `UXIA.rial@example.com` y salir del campo → "Ese correo ya está inscrito." y no deja enviar; al volver a escribir, el aviso desaparece. Elegir el lunes → "Quedan 2 de 4 plazas.". En la pestaña Red se ve cada petición a `comprobar.php`. Con JavaScript desactivado, los mismos casos los rechaza el servidor (RF-02 y RF-05). |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2; funciona en XAMPP o con `php -S`. Sin base de datos y sin Composer. | Enunciado |
| RNF-02 | La aplicación funciona entera sin JavaScript; JavaScript propio en `inscripcion.js`, sin librerías, con `fetch()` y `async` / `await`. | Enunciado |
| RNF-03 | Las inscripciones se guardan en un fichero JSON que se escribe con `LOCK_EX` y se crea solo desde `datos/inscripciones-iniciales.json`. | R4 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Las reglas están **una sola vez**, en `config.php`; el formulario, el servidor y JavaScript las toman de ahí (no hay números de plazas ni listas de cursos repetidos en el HTML ni en el `.js`). | R1, R8 |
| RNF-05 | Las funciones auxiliares (`e()`, validación, leer y guardar, plazas libres, correo inscrito) están en `funciones.php`, no escriben nada y las usan `index.php` y `comprobar.php`. | Organización |
| RNF-06 | En `index.php`, primero la lógica (y la redirección) y después el HTML. | PRG |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`); en JavaScript los datos se escriben con `textContent`, nunca con `innerHTML`. | Seguridad |
| RNF-08 | El servidor valida todo lo que llega (campos del formulario y parámetros de `comprobar.php`), aunque el navegador ya lo haya comprobado, y vuelve a comprobar plazas y correo repetido antes de guardar. | R3, R5, R7 |
| RNF-09 | Los datos que pasan de PHP a un `<script>` se escriben con `json_encode` y `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT`. | R8 |
| RNF-10 | Ningún aviso de PHP con ninguna entrada (arrays, campos que faltan, bytes que no son UTF-8); ningún mensaje técnico al usuario (tampoco si el fichero de datos está roto). `header('Location: ...')` siempre seguido de `exit`. | Calidad |
| RNF-11 | La lista pública de inscritos no muestra los correos. | Protección de datos |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Estilos en un `estilos.css` propio; errores en rojo debajo de su campo y mensaje de éxito destacado. | R2, R6 |
| RNF-13 | Los mensajes del navegador son los mismos que los del servidor; los avisos de la comprobación AJAX se leen en los lectores de pantalla (`aria-live`). | R9, R10 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad (sin `datos/inscripciones.json`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Bloquear con `flock()` toda la operación leer-comprobar-guardar.
- Lista de espera para los turnos completos.
- Anular una inscripción con un código.
- Comprobar el correo mientras se escribe, esperando a que se deje de teclear.
- Guardar las inscripciones en una base de datos.
