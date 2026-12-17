# TAREA-05 (nivel BÁSICO): Cesta de la compra de la Praza de Abastos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

## Caso práctico

Rosa tiene la **Froitería Rosa** en la Praza de Abastos de Cangas: manzanas reinetas del Morrazo, pimientos de
Padrón, patatas, huevos camperos, lechugas, pan de Cea y queso de tetilla. Muchos clientes le encargan la compra
por WhatsApp y después pasan a recogerla, pero los mensajes se mezclan y siempre hay líos con los kilos ("¿eran
dos kilos o dos manzanas?").

**María**, de BK Programación, le propone una web muy sencilla para preparar el encargo: un catálogo para ir
añadiendo productos a una **cesta**, una página con el resumen y el total, y un botón para confirmar el pedido.
**Carlos** se encarga de programarla.

—La cesta tiene que acompañar al cliente de una página a otra —le explica **Juan**—, así que va en la **sesión**.
Y cuidado con recargar: después de cada POST, una **redirección**, que si no, cada F5 te mete otro kilo de
pimientos en la cesta. Los avisos ("Añadido a la cesta...") los guardas en la sesión y los borras en cuanto se
enseñan: son **mensajes flash**.

## Enunciado

Programa una pequeña tienda web en PHP con dos páginas, `index.php` (catálogo) y `cesta.php` (resumen de la cesta),
que guardan su estado en la **sesión**.

Restricciones:

- **Sin base de datos** y **sin Composer**: el catálogo es una constante de `config.php`.
- La cesta se guarda en `$_SESSION` (nada de campos ocultos con la cesta ni de cookies propias).
- **Toda acción que cambia la cesta va por POST** y termina con `header('Location: ...')` seguido de `exit`
  (patrón **PRG**, *Post/Redirect/Get*). Ningún enlace GET cambia datos.
- `session_start()` al principio de cada página, antes de escribir nada.
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | Constantes: catálogo, paso mínimo de cada unidad de venta, IVA y opciones de la sesión. |
| `funciones.php` | `e()`, `redirigir()`, `flash()`, `leerFlash()`, `formatoEuros()`, `formatoCantidad()`, `idProducto()`, `cantidadValida()`, `totalCesta()`... |
| `cabecera.php` | Trozo de página común: nombre del puesto, menú, resumen de la cesta y mensajes flash. |
| `index.php` | Catálogo y acción "Añadir". |
| `cesta.php` | Resumen de la cesta y acciones "Cambiar", "Quitar", "Vaciar la cesta" y "Confirmar pedido". |
| `estilos.css` | Los estilos. |

### Bloque 1: catálogo, sesión y mensajes flash

- **R1. Catálogo.** En `config.php`, una constante con los productos (el id es la clave del array):

  | Id | Producto | Precio (IVA incluido) | Unidad | Máximo |
  |---:|---|---:|---|---:|
  | 1 | Manzana reineta del Morrazo | 2,40 € | kg | 10 |
  | 2 | Pimientos de Padrón | 6,80 € | kg | 3 |
  | 3 | Patata gallega | 1,20 € | kg | 25 |
  | 4 | Huevos camperos | 3,90 € | docena | 5 |
  | 5 | Lechuga de Cangas | 1,10 € | unidad | 6 |
  | 6 | Pan de Cea | 3,50 € | unidad | 4 |
  | 7 | Queso de tetilla | 9,60 € | unidad | 3 |

  Lo que se vende por **kg** se pide de **0,25 en 0,25 kg**; lo que se vende por **unidad** o por **docena**, de
  1 en 1 (otra constante con el paso de cada unidad). El **máximo** es lo más que se puede llevar de ese producto en
  un pedido.
- **R2. Página del catálogo.** `index.php` muestra los productos en una tabla: nombre, precio por unidad de venta
  (`2,40 € / kg`), máximo (`10,00 kg`, `5 docenas`, `6 unidades`) y un **formulario POST por producto** con el id en
  un campo oculto, un `<input type="number" name="cantidad">` con `min`, `step` y `max` según el producto y un botón
  **Añadir**.
- **R3. Sesión y cabecera común.** Las dos páginas llaman a `session_start()` antes de escribir nada (con la cookie
  de sesión `httponly` y `samesite` `Lax`, por ejemplo) e incluyen una cabecera común con el nombre del puesto, los
  enlaces *Productos* y *Ver la cesta* y el resumen de la cesta: `Tu cesta: vacía` o
  `Tu cesta: 3 productos, 17,70 €` (número de líneas y total).
- **R4. Mensajes flash.** `flash($tipo, $texto)` guarda un mensaje en la sesión; `leerFlash()` devuelve los
  mensajes guardados **y los borra**. La cabecera común los muestra (con un estilo distinto para éxito, error y
  aviso). Cada mensaje se ve **una sola vez**: al recargar la página ya no está.

### Bloque 2: añadir a la cesta

- **R5. Añadir.** Al pulsar **Añadir** se valida en el servidor (aunque el navegador ya ponga límites, se pueden
  saltar):
  - el **id**: un entero que existe en el catálogo. `abc`, `2.5`, `0`, `99`, `id[]=1` o un POST sin id dan
    "Ese producto no está en el catálogo.";
  - la **cantidad**:

    | Caso | Mensaje |
    |---|---|
    | No es un número (`abc`, vacío, `cantidad[]=1`...). Se acepta la **coma decimal**: `1,5` = `1.5` | Escribe la cantidad con un número (por ejemplo, 1,5). |
    | `0` o negativa | La cantidad debe ser mayor que 0. |
    | No es múltiplo del paso (`0,3` kg; `1.5` docenas) | La cantidad de Patata gallega debe ser múltiplo de 0,25 kg. |
    | Lo que ya hay en la cesta más lo nuevo supera el máximo | Como máximo se pueden pedir 3,00 kg de Pimientos de Padrón (ya tienes 0,75 kg en la cesta). |

  Si todo es correcto, la cantidad se **suma** a la que ya hubiera de ese producto en `$_SESSION['cesta']` (un
  array `id => cantidad`) y se deja el mensaje "Añadido a la cesta: 1,50 kg de Manzana reineta del Morrazo.". Si
  hay un error, se deja el mensaje de error y la cesta no cambia. En los dos casos se termina con una redirección
  a `index.php` (PRG): **pulsar F5 después de añadir no vuelve a añadir**.
- **R6. Formatos.** Importes con `number_format($x, 2, ',', '.')` y ` €` (`1.234,50 €`); cantidades por kg con 2
  decimales y coma (`0,75 kg`); el resto sin decimales y con la unidad en singular o plural (`1 docena`,
  `3 unidades`).

### Bloque 3: la cesta y el pedido

- **R7. Resumen de la cesta.** `cesta.php` muestra una tabla con cada línea: producto, cantidad con su unidad,
  precio por unidad de venta y **subtotal** (precio × cantidad, redondeado a céntimos). Debajo, el **total** (suma
  de los subtotales) con el **IVA incluido desglosado**: base imponible e IVA del 4 % (tipo superreducido de los
  alimentos básicos, en una constante). Con la cesta vacía: "La cesta está vacía.".
- **R8. Cambiar y quitar.** Cada línea tiene un formulario POST con el id oculto, un campo con la nueva cantidad y
  dos botones: **Cambiar** (la cantidad se valida igual que en R5, pero **sustituye** a la anterior) y **Quitar**
  (borra la línea). Si el id no es de un producto que esté en la cesta: "Ese producto no está en la cesta.".
- **R9. Vaciar y confirmar.** Botones POST **Vaciar la cesta** ("Has vaciado la cesta.") y **Confirmar pedido**:
  muestra "Pedido nº N confirmado: 13,30 €. Pasa a recogerlo por el puesto." y vacía la cesta. El número de pedido
  es un contador guardado en la sesión que empieza en 1. Confirmar con la cesta vacía da un error y no gasta
  número. Una acción desconocida da "Acción no válida.". Todas terminan con una redirección a `cesta.php`.

### Pistas

- `$_SESSION['cesta'][$id] = ($_SESSION['cesta'][$id] ?? 0.0) + $cantidad;` suma o crea la línea; `unset()` la
  quita; `count()` da el número de líneas.
- `filter_var($valor, FILTER_VALIDATE_INT)` y `FILTER_VALIDATE_FLOAT` devuelven `false` si el valor no es válido,
  **también si es un array** (`id[]=1`). `FILTER_VALIDATE_FLOAT` no acepta la coma: `str_replace(',', '.', $valor)`
  antes (solo si `$valor` es una cadena: `is_string()`).
- ¿Múltiplo de 0,25? `$veces = $cantidad / 0.25` debe ser un entero. Los `float` no son exactos: compara
  `abs($veces - round($veces)) < 1e-9` en lugar de usar `%` (que trabaja con enteros) o `fmod()`.
- `<input type="number">` envía el valor con **punto** (`0.75`), aunque el navegador lo enseñe con coma. Para
  probar la validación del servidor, quita con F12 los atributos `min`, `step` o `max`, o cambia el `value` del
  campo oculto `id`.
- Un formulario con dos botones `<button name="accion" value="cambiar">` y `<button name="accion" value="quitar">`
  envía en `accion` el `value` del botón pulsado.
- `header('Location: ...')` no termina el script: escribe siempre `exit` después (por ejemplo, en una función
  `redirigir(string $pagina): never`).
- Mira la cookie `PHPSESSID` en las herramientas del navegador: bórrala y la cesta desaparece.

### Ampliaciones opcionales

- Token CSRF en todos los formularios POST (`random_bytes()` y `hash_equals()`).
- Guardar en la sesión el detalle de los pedidos confirmados y mostrar "Tus pedidos de hoy".
- Caducidad de la cesta por inactividad (guardando en la sesión la hora del último acceso).
- Productos con IVA distinto (por ejemplo, 10 % para el pescado) y desglose por tipo de IVA.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Catálogo y pasos en constantes de `config.php`; tabla del catálogo con un formulario POST por producto (R1, R2). | 1,00 |
| 2. `session_start()` en cada página y cabecera común con el resumen de la cesta (R3). | 1,00 |
| 3. Mensajes flash que se muestran una sola vez (R4). | 1,00 |
| 4. Validación del id contra el catálogo, sin avisos con entradas manipuladas (R5). | 1,00 |
| 5. Validación de la cantidad: número con coma, mayor que 0, múltiplo del paso y máximo acumulado (R5). | 1,75 |
| 6. Añadir sumando en la sesión y PRG: F5 no repite la acción (R5). | 1,00 |
| 7. Resumen de la cesta con subtotales, total e IVA incluido desglosado, con los formatos pedidos (R6, R7). | 1,25 |
| 8. Cambiar y quitar con el id comprobado contra la cesta (R8). | 1,00 |
| 9. Vaciar y confirmar con número de pedido de la sesión, todo por POST con redirección (R9). | 0,50 |
| 10. Seguridad (`htmlspecialchars` en toda salida, nada de avisos de PHP), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (catálogo, sesión, mensajes
flash y cabecera común), `paso3` (añadir con validación y PRG, resumen de la cesta con total e IVA) y `paso4`
(cambiar, quitar, vaciar y confirmar = solución completa). Pon un punto de ruptura en la línea que suma la cantidad
a `$_SESSION['cesta']` en `index.php` y mira cómo cambia `$_SESSION` en el panel de variables del depurador.
