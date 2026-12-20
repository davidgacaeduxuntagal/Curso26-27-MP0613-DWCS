# TAREA-05 (nivel MEDIO): Inscripción en la carrera solidaria "Rodeira Corre"

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5, parte 1 (Sesiones y cookies)**

## Caso práctico

El IES de Rodeira organiza el 22 de noviembre de 2026 la carrera solidaria **Rodeira Corre**, con tres
distancias según la edad. El año pasado las inscripciones se hicieron con un formulario enorme en una sola página,
y muchas familias se equivocaban de distancia o tenían que volver a escribirlo todo para apuntar a un segundo hijo.

**Carlos** propone un **asistente** de tres etapas: primero los datos personales, después la carrera y al final
un resumen con el precio. —Pero entre una página y otra el servidor se olvida de todo —duda **María**. —Para eso
está la **sesión** —responde **Juan**—. Y si el corredor quiere, una **cookie** puede recordar su nombre para la
próxima vez.

## Enunciado

Programa una aplicación web en PHP con un asistente de inscripción repartido en **varias páginas**. Lo que el
usuario va rellenando se guarda en la **sesión** (`$_SESSION`); no se usan campos ocultos para pasar el estado ni
base de datos. Se valorará el uso de **Bootstrap** y **Font Awesome**.

```
index.php (etapa 1: datos) ──► carrera.php (etapa 2: carrera) ──► resumen.php (etapa 3: resumen)
     ▲            ◄── Atrás ──            ◄── Atrás ──                 │ Confirmar
     └──────────────────── mensaje "¡Inscripción confirmada!" ◄────────┘
cancelar.php (POST): cancelar el asistente, olvidar la cookie o cerrar la sesión ──► index.php
```

### Parte 1: la sesión y las funciones comunes

- **R1. Fichero común.** `comun.php` inicia la sesión con `session_start()` y contiene las constantes y las
  funciones que usan todas las páginas. Todas las páginas lo incluyen **antes de escribir nada**.
- **R2. Datos de la carrera** (constantes):

  | Clave | Distancia | Precio | Edad el día de la carrera |
  |---|---|---:|---|
  | `1k` | Carrera infantil (1 km) | gratis | de 6 a 13 años |
  | `5k` | Carrera popular (5 km) | 8,00 € | de 14 a 99 años |
  | `10k` | Carrera absoluta (10 km) | 12,00 € | de 16 a 99 años |

  Tallas de camiseta: XS, S, M, L y XL. El **dorsal solidario** añade 3,00 € al precio.
- **R3. Mensajes *flash*.** Una página puede dejar un mensaje en la sesión (`guardarMensaje($tipo, $texto)`) para
  que la siguiente lo muestre **una sola vez** (`sacarMensaje()` lo devuelve y lo borra). El tipo es la clase de
  alerta de Bootstrap (`success`, `warning`, `info`...).

### Parte 2: el asistente

- **R4. Etapa 1: tus datos** (`index.php`). Nombre (2-40 letras), apellidos (2-60 letras), correo electrónico y
  fecha de nacimiento (`<input type="date">`). Los errores salen debajo de cada campo y el formulario es
  pegajoso. La edad **el día de la carrera** debe estar entre 6 y 99 años. Si todo es correcto, los datos se
  guardan en `$_SESSION['inscripcion']['datos']` y se redirige a `carrera.php`.
- **R5. Etapa 2: tu carrera** (`carrera.php`). Muestra el nombre y la edad que tendrá el corredor, y las tres
  distancias como botones de opción: las que no puede correr por su edad salen **desactivadas** con el texto
  "no disponible para tu edad". También la talla (`select`) y el dorsal solidario (`checkbox`). En el servidor se
  comprueba que la distancia existe **y está permitida para su edad** (un radio desactivado se puede activar con
  las herramientas del navegador) y que la talla es de la lista. Se guarda en `$_SESSION['inscripcion']['carrera']`
  y se pasa a `resumen.php`.
- **R6. Etapa 3: resumen** (`resumen.php`). Tabla con todos los datos, la edad, la distancia, la talla, el dorsal
  solidario y el **precio** (con formato `12,00 €`). Botones *Atrás*, *Confirmar inscripción* y *Cancelar la
  inscripción*.
- **R7. Control de acceso al asistente.** No se puede saltar etapas: si se entra en `carrera.php` sin la etapa 1,
  se redirige a `index.php` con el aviso "Primero tienes que rellenar tus datos."; si se entra en `resumen.php`
  sin la etapa 2, a `carrera.php` con "Primero tienes que elegir tu carrera.".
- **R8. Volver atrás.** Con *Atrás* se vuelve a la etapa anterior con lo que ya se había escrito o elegido (sale
  de la sesión).
- **R9. Confirmar.** Se genera un código de inscripción `RC-` seguido de 6 caracteres hexadecimales al azar, se
  borra el asistente de la sesión (así no se puede confirmar dos veces) y se vuelve a `index.php` con el mensaje
  "¡Inscripción confirmada! Tu código es RC-…".
- **R10. Cancelar** (`cancelar.php`, solo por POST). Borra el asistente de la sesión y vuelve a `index.php` con
  "Inscripción cancelada…". Las acciones que cambian datos **no** se hacen con enlaces (GET).

### Parte 3: cookies y fin de la sesión

- **R11. Recordar al corredor.** En el resumen hay una casilla "Recordar mi nombre y mi correo en este navegador
  durante 30 días". **Solo si se marca**, al confirmar se guarda la cookie `corredor` (con `json_encode`,
  `httponly` y `samesite=Lax`). Cuando hay cookie y el asistente está vacío, `index.php` saluda ("Hola de nuevo,
  Ana.") y rellena nombre, apellidos y correo. La cookie es una entrada más del usuario: si su contenido no es
  válido, se ignora.
- **R12. Olvidar.** Junto al saludo, un botón "No soy Ana: olvidar mis datos" borra la cookie (`cancelar.php`).
- **R13. Varias inscripciones.** Cada inscripción confirmada se añade a `$_SESSION['confirmadas']`. `index.php`
  muestra la tabla de inscripciones de la sesión (código, corredor, distancia, precio) con el **total** a pagar,
  para poder apuntar a toda la familia.
- **R14. Cerrar la sesión.** Un botón "Terminar y cerrar la sesión" vacía la sesión, cambia su identificador
  (`session_regenerate_id(true)`) y vuelve a `index.php` con un mensaje de despedida.

### Pistas

- `session_start()`, `header()` y `setcookie()` envían cabeceras: tienen que ir **antes de cualquier salida**
  (un espacio o una línea en blanco antes de `<?php` basta para que fallen).
- Después de procesar un POST, redirige (`header('Location: ...'); exit;`): recargar la página no repetirá la
  acción (patrón PRG).
- Edad el día de la carrera: `(new DateTime($nacimiento))->diff(new DateTime('2026-11-22'))->y`.
- Para comprobar una fecha `AAAA-MM-DD`: `DateTime::createFromFormat('!Y-m-d', $texto)` y compara su `format()`
  con el texto (así `2026-02-30` no vale).
- Un `checkbox` sin marcar **no se envía**: usa `isset()`. Un campo `nombre[]=x` llega como array: comprueba con
  `is_string()`.
- Para ver la sesión y la cookie: herramientas del navegador → *Aplicación* → *Cookies* (`PHPSESSID` y
  `corredor`) y, en el servidor, `var_dump($_SESSION)` o el depurador.

### Ampliaciones opcionales

- Plazas limitadas por distancia (contando las inscripciones de la sesión no basta: ¿qué haría falta?).
- Un descuento del 50 % a partir de la tercera inscripción de la misma sesión.
- Que la cookie recuerde también la última talla elegida.
- Caducar el asistente si pasan más de 15 minutos sin terminarlo (guarda la hora en la sesión).

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Sesión iniciada correctamente en todas las páginas, `comun.php` con constantes y funciones (R1, R2) | 1,00 |
| 2. Mensajes *flash* que se muestran una sola vez (R3) | 0,75 |
| 3. Etapa 1: validación completa, errores por campo, formulario pegajoso y edad el día de la carrera (R4) | 1,50 |
| 4. Etapa 2: distancias según la edad, validación en el servidor (también de lo manipulado) (R5) | 1,50 |
| 5. Etapa 3: resumen y precio correctos (R6) | 1,00 |
| 6. Control de acceso a las etapas y *Atrás* con los datos de la sesión (R7, R8) | 1,00 |
| 7. Confirmar y cancelar por POST con PRG; el asistente se borra de la sesión (R9, R10) | 1,00 |
| 8. Cookie con consentimiento, saludo, datos rellenados, validación de la cookie y olvidar (R11, R12) | 1,25 |
| 9. Lista de inscripciones con total y cierre de sesión (R13, R14) | 0,50 |
| 10. Bootstrap y Font Awesome, `htmlspecialchars` en toda salida, código comentado y sin avisos | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/): `comun.php` con la sesión, las constantes y las funciones auxiliares, una página
por etapa y `cancelar.php` para las acciones. Con el depurador, pon un punto de ruptura después de `session_start()`
y observa cómo cambia `$_SESSION` de una etapa a otra, y la cabecera `Set-Cookie` de la respuesta de *Confirmar*
(pestaña *Red* del navegador). Construcción paso a paso en
[`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
