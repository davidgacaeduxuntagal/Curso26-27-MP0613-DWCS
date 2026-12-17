# TAREA-05 (nivel BÁSICO): Preferencias de la carta del Bar Baio

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

## Caso práctico

El **Bar Baio**, en la Rúa do Porto, tiene un código QR en cada mesa que abre su carta web. En verano la mitad de
la clientela es de fuera y pide la carta en castellano o en inglés; la gente mayor se queja de que la letra es
muy pequeña, y a la terraza, a pleno sol, le iría mejor un tema de alto contraste. Además, Sabela, la dueña,
quiere que los alérgenos se vean siempre que el cliente no diga lo contrario.

**María** le encarga a **Carlos**, de BK Programación, que cada cliente pueda elegir cómo quiere ver la carta y
que el móvil **lo recuerde** la próxima vez que se siente en la terraza.

—No hace falta registrarse ni base de datos —le explica **Juan**—: con **cookies** basta. Pero recuerda dos cosas:
una cookie la puede cambiar cualquiera, así que **nada de fiarse** de lo que traiga; y lo que guardas con
`setcookie()` no aparece en `$_COOKIE` hasta la petición siguiente, así que **guarda y redirige**.

## Enunciado

Programa una pequeña aplicación web en PHP con dos páginas: la **carta** (`index.php`) y las **preferencias**
(`preferencias.php`).

Restricciones:

- Las preferencias se guardan **solo en cookies** del navegador: sin `$_SESSION`, sin base de datos y sin
  Composer.
- Toda cookie se escribe con **`setcookie()` y el array de opciones** (`expires`, `path`, `httponly`,
  `samesite`).
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | La carta, los textos de la interfaz en tres idiomas, las listas blancas de las preferencias y las constantes. |
| `funciones.php` | `e()`, `t()` (traducir) y las funciones de las cookies: `preferencia()`, `guardarPreferencia()`, `borrarPreferencias()`... |
| `index.php` | La carta. |
| `preferencias.php` | El formulario de preferencias. |
| `estilos.css` | Los estilos, con una clase por tema y por tamaño de letra. |

### Bloque 1: la carta y el formulario

- **R1. Datos.** En `config.php`:
  - la **carta**: un array de platos; cada plato tiene su nombre en gallego, castellano e inglés
    (`['gl' => 'Polbo á feira', 'es' => 'Pulpo a la gallega', 'en' => 'Galician-style octopus']`), el precio, la
    categoría (tapas, raciones, postres o bebidas) y la lista de sus alérgenos (claves como `gluten`, `huevo`,
    `moluscos`), con al menos 10 platos;
  - los nombres de las **categorías** y de los **alérgenos** en los tres idiomas;
  - los **textos de la interfaz** en los tres idiomas (`TEXTOS['gl']['titulo'] = 'A carta do Bar Baio'`...);
  - las **preferencias**, con sus valores permitidos (**lista blanca**) y su valor por defecto:

    | Preferencia | Valores permitidos | Por defecto |
    |---|---|---|
    | `idioma` | `gl`, `es`, `en` | `gl` |
    | `tema` | `claro`, `oscuro`, `contraste` | `claro` |
    | `letra` | `pequena`, `normal`, `grande` | `normal` |
    | `alergenos` | `si`, `no` | `si` |

- **R2. La carta.** `index.php` muestra los platos agrupados por categorías, en el orden de las categorías, con
  el nombre en el idioma elegido y el precio con dos decimales y coma (`14,50 €`). Si se quieren ver los
  alérgenos, debajo de cada plato aparecen sus nombres en ese idioma ("Alérxenos: glute, lácteos, ovo") o
  "ningún" si no tiene. Tiene un enlace a las preferencias.
- **R3. Aplicar las preferencias.** El `<html>` lleva el atributo `lang` del idioma (`<html lang="es">`) y el
  `<body>`, una clase por el tema y otra por el tamaño de letra (`<body class="tema-oscuro letra-grande">`).
  `estilos.css` define los colores de los tres temas y los tres tamaños. **Todos** los textos de las dos páginas
  (títulos, enlaces, botones, mensajes) salen en el idioma elegido, con una función `t(string $clave): string`.
- **R4. Formulario pegajoso.** `preferencias.php` tiene un formulario POST con un grupo de botones de radio por
  preferencia, marcado con su valor actual, y un botón **Gardar** (en el idioma elegido). Al pulsarlo se
  comprueba **en el servidor** que cada valor recibido está en su lista blanca: si alguno no lo está (porque se
  ha manipulado el formulario: `idioma=fr`, `tema[]=x`, un campo que falta), no se guarda nada y se muestra el
  error debajo de su grupo ("Escolle unha opción válida en «Idioma»."), conservando lo que sí era correcto.
  Ningún valor manipulado produce avisos de PHP.

### Bloque 2: guardar y leer las cookies

- **R5. Guardar.** Si todo es correcto, cada preferencia se guarda en su cookie (`idioma`, `tema`, `letra`,
  `alergenos`) con `setcookie()` y el array de opciones: `expires` a **30 días** (en una constante), `path` `'/'`,
  `httponly` `true` y `samesite` `'Lax'`. Después se redirige con
  `header('Location: index.php?guardado=1')` y `exit` (PRG), y la carta muestra "Preferencias gardadas." en el
  idioma nuevo. El aviso solo sale si `guardado` vale exactamente `1`.
- **R6. Leer con lista blanca.** Una función `preferencia(string $nombre): string` devuelve el valor de la cookie
  **solo si está en la lista blanca** de esa preferencia; si la cookie no existe, no es una cadena o tiene otro
  valor (`idioma=fr`, `tema=<script>`, `letra[]=x`, `idioma=ES`), devuelve el valor por defecto, sin avisos y sin
  escribir nunca en la página el valor de la cookie.

### Bloque 3: restablecer, recordar y visitas

- **R7. Restablecer.** Un segundo botón, **Restablecer**, borra **todas** las cookies de la carta (las cuatro
  preferencias, `recordar`, `visitas` y `ultima_visita`) enviándolas con `expires` en el pasado y el mismo
  `path`, y redirige a `index.php?restablecido=1`, que muestra "Preferencias restablecidas: borráronse as cookies
  da carta." (con todo ya por defecto). Es un botón del formulario POST, no un enlace.
- **R8. Recordar o no.** El formulario tiene una casilla **"Recordar neste navegador durante 30 días"**. Si se
  marca, las cookies caducan a los 30 días; si no, son **cookies de sesión del navegador** (`expires` 0: se borran
  al cerrarlo). Como el navegador no devuelve la caducidad de las cookies, se guarda también una cookie
  `recordar` (`si` o `no`, con la misma caducidad) para que la casilla salga marcada si ya se recuerdan.
- **R9. Visitas.** La carta cuenta las visitas de este navegador con una cookie `visitas` (un año): la primera
  vez dice "Benvida ou benvido ao Bar Baio! É a túa primeira visita."; las siguientes, "Esta é a túa visita
  número 5." y "A túa visita anterior foi o 15 de decembro de 2025, 13:00.", con la fecha de la cookie
  `ultima_visita` (una marca de tiempo) escrita en el idioma elegido. `visitas` se valida con `filter_var` como
  entero no negativo y `ultima_visita` como marca de tiempo que no sea del futuro: si no son válidas, se cuenta
  como primera visita o no se muestra la fecha. **Sin `strftime()`** (obsoleta desde PHP 8.1).

### Pistas

- Los datos de `config.php` (carta y traducciones) son largos pero no son lo importante: si quieres, cópialos de
  la solución (paso 2) y céntrate en las cookies.
- `setcookie()` envía una **cabecera**: hay que llamarla antes de escribir nada (ni un espacio antes de `<?php`).
  Igual que `header()`, que además debe ir seguido de `exit`.
- `setcookie('idioma', 'es', ['expires' => time() + 30 * 24 * 60 * 60, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'])`.
  Con `'expires' => 0` (o sin `expires`) la cookie es de sesión.
- `$_COOKIE['idioma'] ?? ''` puede ser un **array** si la cookie se llama `idioma[]`: comprueba `is_string()`
  antes de compararla, y compara con `in_array($valor, $permitidos, true)` (el `true` compara también el
  tipo, sin conversiones: `in_array('1e1', ['10'])` es `true`, pero con `true` es `false`).
- Para borrar una cookie hay que enviarla con el **mismo `path`** con el que se creó; si no, el navegador la
  trata como otra cookie distinta y no borra la original.
- Una casilla (`checkbox`) sin marcar **no se envía**: `isset($_POST['recordar'])`.
- `filter_var($_COOKIE['visitas'] ?? '0', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]])` devuelve el
  entero o `false` (también si es un array).
- Fecha en el idioma elegido: `new IntlDateFormatter('gl_ES', IntlDateFormatter::NONE, IntlDateFormatter::NONE, null, null, "d 'de' MMMM 'de' y, HH:mm")`
  y `->format($fecha)`. Es de la extensión `intl` (`extension=intl` en `php.ini`; en XAMPP suele estar
  activa); comprueba con `class_exists(IntlDateFormatter::class)` y, si no está, usa `$fecha->format('d/m/Y H:i')`.
- Para ver y cambiar las cookies: F12 → *Aplicación* (*Almacenamiento* en Firefox) → *Cookies*. Desde la
  terminal: `curl -i -b "idioma=fr; visitas=abc" http://localhost:8000/`.

### Ampliaciones opcionales

- Preferencia de **orden** de la carta (por categoría o por precio), también con lista blanca.
- Elegir **qué alérgenos** evita el cliente y marcar en rojo los platos que los llevan (cookie con varios valores
  separados por comas, validando cada uno).
- **Cookie firmada** con `hash_hmac('sha256', $valor, CLAVE_SECRETA)` y `hash_equals()` para detectar que alguien
  la ha cambiado.
- Leer el idioma por defecto de la cabecera `Accept-Language` del navegador la primera vez.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Datos en `config.php`: carta en tres idiomas, textos, listas blancas y valores por defecto (R1). | 1,00 |
| 2. Carta por categorías con nombre, precio y alérgenos en el idioma elegido (R2). | 1,00 |
| 3. Preferencias aplicadas: `lang`, clases de tema y letra, `t()` en todos los textos, `estilos.css` (R3). | 1,25 |
| 4. Formulario pegajoso validado contra la lista blanca, errores por grupo y sin avisos (R4). | 1,50 |
| 5. `setcookie()` con el array de opciones y redirección PRG con el aviso (R5). | 1,50 |
| 6. `preferencia()`: lectura de las cookies con lista blanca y valor por defecto (R6). | 1,25 |
| 7. Restablecer: borrado de todas las cookies con `expires` en el pasado y el mismo `path`, por POST (R7). | 0,75 |
| 8. Recordar 30 días o cookies de sesión, y casilla pegajosa con la cookie `recordar` (R8). | 0,75 |
| 9. Contador de visitas y fecha de la anterior validados con `filter_var` y fecha sin `strftime` (R9). | 0,50 |
| 10. Seguridad (`htmlspecialchars` en toda salida, nada de la cookie o de la URL escrito sin validar), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (datos, traducciones, carta
con los valores por defecto y formulario pegajoso sin guardar), `paso3` (guardar y leer las cookies con lista
blanca y PRG) y `paso4` (restablecer, recordar y visitas = solución completa). Pon un punto de ruptura en
`preferencia()` de `funciones.php` y mira `$_COOKIE` antes y después de guardar: el valor nuevo no aparece hasta
la petición que sigue a la redirección.
