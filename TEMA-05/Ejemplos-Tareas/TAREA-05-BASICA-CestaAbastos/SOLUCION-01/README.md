# TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos — SOLUCIÓN-01

**Enfoque**: dos páginas (`index.php` y `cesta.php`) que comparten la **sesión**. La cesta vive en el servidor, en
`$_SESSION['cesta']`, como un array `id del producto => cantidad` (por ejemplo `[1 => 2.0, 2 => 0.75]`); el
navegador solo guarda la cookie con el identificador de sesión. Toda acción que cambia la cesta llega por **POST**,
deja un **mensaje flash** en la sesión y termina con `header('Location: ...')` + `exit` (**PRG**).

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: el catálogo `PRODUCTOS` (nombre, precio con IVA, unidad de venta y máximo), `PASOS` (0,25 para `kg`, 1 para `unidad` y `docena`), `IVA` (0,04) y `OPCIONES_SESION` (cookie `httponly` y `samesite=Lax`). |
| `funciones.php` | `e()`, `redirigir()`, `flash()` / `leerFlash()`, `formatoEuros()`, `formatoCantidad()`, `idProducto()`, `cantidadValida()`, `subtotal()`, `totalCesta()` y `cuotaIva()`. No escribe nada. |
| `cabecera.php` | Trozo común de las dos páginas: nombre del puesto, menú, resumen de la cesta ("Tu cesta: 3 productos, 17,70 €") y mensajes flash. Si se pide directamente, responde 404. |
| `index.php` | Catálogo en una tabla, con un formulario POST por producto (id oculto, cantidad y botón **Añadir**). Valida, suma a la cesta y redirige. |
| `cesta.php` | Resumen (cantidad, precio, subtotal), total con el IVA incluido desglosado y las acciones **Cambiar**, **Quitar**, **Vaciar la cesta** y **Confirmar pedido** (campo `accion`). |
| `estilos.css` | Estilos propios, sin CDN. |

Puntos clave:

- `session_start(OPCIONES_SESION)` va al principio de **cada** página, antes de escribir nada; `cabecera.php` se
  incluye después, cuando la sesión ya está abierta.
- **Mensajes flash**: `flash()` añade el mensaje a `$_SESSION['flash']`; `leerFlash()` los devuelve **y los
  borra**. Por eso "Añadido a la cesta: ..." se ve después de la redirección y desaparece al recargar.
- **PRG**: después de cualquier POST se redirige (`redirigir()` = `header('Location: ...')` + `exit`). Pulsar F5
  repite el GET, no la acción: el producto no se añade dos veces ni se confirma otro pedido.
- **Validación en el servidor**, aunque el `input type="number"` ya tenga `min`, `step` y `max` (se pueden quitar
  con F12):
  - `idProducto()`: `filter_var(..., FILTER_VALIDATE_INT)` y `isset(PRODUCTOS[$id])`; `abc`, `2.5`, `99` o
    `id[]=1` dan "Ese producto no está en el catálogo".
  - `cantidadValida()`: número (se acepta la coma con `str_replace(',', '.', ...)`), mayor que 0, **múltiplo del
    paso** (`$cantidad / $paso` debe ser entero, comparando con un margen porque los `float` no son exactos) y,
    sumada a lo que ya hay en la cesta, sin pasar del máximo. Devuelve `[cantidad, '']` o `[null, 'mensaje']`.
- Los importes se redondean a céntimos en cada línea (`subtotal()`), el total es la suma de los subtotales y el IVA
  **incluido** es `total - total / (1 + IVA)`: 17,70 € = 17,02 € de base + 0,68 € de IVA.
- El número de pedido es un contador de la sesión (`$_SESSION['pedidos']`): el primero es el 1, el segundo el 2...
  (en otro navegador, otra sesión, vuelve a empezar: en una tienda real saldría de la base de datos).

## Cómo probarla

Desde esta carpeta, `php -S localhost:8000` y abre http://localhost:8000 (o copia la carpeta a `htdocs` de XAMPP).
No necesita base de datos ni Composer.

Prueba con F12 a borrar el `min` o el `step` de un campo de cantidad, o a cambiar el `value` del campo oculto `id`,
y comprueba que el servidor lo rechaza. En la pestaña *Aplicación* (*Almacenamiento* en Firefox) verás la cookie
`PHPSESSID`: si la borras, la cesta "desaparece" (el servidor ya no sabe cuál es tu sesión).

**Con el depurador** (Xdebug 3 + Visual Studio Code, configuración *Listen for Xdebug*): pon un punto de ruptura
en la línea `$_SESSION['cesta'][$id] = $enCesta + $cantidad;` de `index.php` y mira en el panel de variables la
superglobal `$_SESSION` antes y después; pon otro en `leerFlash()` para ver cómo el mensaje está en la sesión justo
después de la redirección y ya no está en la petición siguiente.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de cada página) y el esqueleto HTML, sin código PHP. |
| paso2 | `config.php` (catálogo, pasos, opciones de la sesión), `e()`, `redirigir()`, `flash()` / `leerFlash()`, los formatos de euros y cantidades, `session_start()` en cada página, la cabecera común con los mensajes flash y el catálogo con su formulario por producto. "Añadir" todavía solo deja un aviso flash y redirige (PRG provisional). |
| paso3 | Añadir de verdad: `idProducto()` y `cantidadValida()` (número, coma decimal, mayor que 0, múltiplo del paso, máximo acumulado), suma en `$_SESSION['cesta']`, resumen en la cabecera ("Tu cesta: 3 productos, 17,70 €") y tabla de `cesta.php` con subtotales, total e IVA incluido desglosado. |
| **paso4 (último)** | **Solución completa.** Acciones de `cesta.php` por POST con PRG: cambiar la cantidad, quitar una línea (comprobando que el producto está en la cesta), vaciar y confirmar el pedido con su número (contador en la sesión). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso3" "SOLUCION PASO A PASO/paso4"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2 en `funciones.php` y `cabecera.php`: `flash()` / `leerFlash()` y por qué el mensaje se ve una
     sola vez; quitar el `exit` de `redirigir()` y pensar qué pasaría;
   - paso2 → paso3 en `index.php` y `funciones.php`: el aviso provisional sustituido por la validación de verdad,
     `cantidadValida()` (¿por qué `0,3 kg` no vale y `0,75 kg` sí?) y el máximo acumulado;
   - paso3 → paso4 en `cesta.php`: un solo formulario con dos botones (`name="accion"` con `value` distinto) y la
     comprobación de que el id oculto está en la cesta antes de cambiar o quitar.
