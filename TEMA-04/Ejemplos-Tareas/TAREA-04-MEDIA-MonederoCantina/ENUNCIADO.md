# TAREA-04 (nivel MEDIO): El monedero de la cantina

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

## Caso práctico

En la cantina del IES de Rodeira se acabaron las monedas: el alumnado carga dinero en un **monedero electrónico**
y paga con él el bocadillo del recreo. La cantinera, Rosa, apunta ahora las recargas y las compras en una hoja de
cálculo y cada semana hay algún descuadre. **Carlos**, de BK Programación, se ofrece a programarle una pequeña
aplicación web.

—Ojo con las compras —le advierte **Juan**—. Cuando alguien compra hay que restar el stock del producto, restar
el saldo del alumno y anotar el movimiento. O se hacen las tres cosas o ninguna: eso es una **transacción**. Y si
no hay saldo o no quedan bocadillos, lanza una **excepción** que lo diga claro y deshaz todo con `rollBack()`.

—Y piensa en el recreo —añade **María**—: dos alumnos pueden pedir el último zumo en el mismo segundo. Al leer el
stock tienes que **bloquear la fila** (`SELECT ... FOR UPDATE`) hasta terminar la compra.

## Enunciado

Programa una aplicación web en PHP que gestione el monedero de la base de datos `cantina`, que se crea con el
script [`cantina.sql`](cantina.sql): tablas `alumnos` (con su `saldo`, que nunca puede ser negativo), `productos`
(con su `precio` y su `stock`) y `movimientos` (recargas y compras), el usuario `gestor` con contraseña `secreto`
y datos de ejemplo.

Restricciones: el acceso a la base de datos se hace con **PDO**; todas las consultas que llevan datos del usuario
son **consultas preparadas**; todavía **no se usan sesiones** (`$_SESSION`): la información pasa de una página a
otra en la URL (GET) o en los formularios (POST). Estilos en un `estilos.css` propio (sin CDN).

```
index.php (alumnado y productos) ──► alumno.php?id=N  ──► POST Recargar ─┐
                                        ▲               ──► POST Comprar  ─┤
                                        └──── Location: alumno.php?id=N&ok=… (PRG) ◄┘
```

### Parte 1: conexión y organización del código

- **R1. Ficheros.** El código se reparte así:

  | Fichero | Contenido |
  |---|---|
  | `config.php` | Constantes de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`) y reglas del monedero (importe mínimo y máximo de una recarga, unidades máximas por compra, movimientos que se ven en la ficha). |
  | `conexion.php` | `conectar(): PDO` con `charset=utf8mb4`, `PDO::ERRMODE_EXCEPTION`, `fetch` asociativo por defecto y `PDO::ATTR_EMULATE_PREPARES => false`. Si no puede conectar, muestra un mensaje claro (sin el mensaje técnico) y termina. |
  | `excepciones.php` | Las clases de excepción propias (R9). |
  | `monedero.php` | **Todo el SQL**: funciones que reciben la conexión como primer parámetro (`alumnos(PDO $pdo)`, `movimientos(PDO $pdo, int $idAlumno)`...) y, sobre todo, `recargar(PDO $pdo, int $idAlumno, float $importe): void` y `comprar(PDO $pdo, int $idAlumno, int $idProducto, int $cantidad): void`. |
  | `funciones.php` | Ayudas sin SQL: `e()` (`htmlspecialchars`), formato de euros y fechas, validaciones... |
  | `index.php`, `alumno.php`, `estilos.css` | Las dos páginas y los estilos. |

### Parte 2: consultar

- **R2. Listado** (`index.php`). Tabla del alumnado ordenada por nombre, con el curso y el **saldo** en formato
  `12,50 €` (destacado si es 0). Cada nombre enlaza con su ficha (`alumno.php?id=N`). Debajo, tabla de productos
  con su precio y las unidades que quedan ("agotado" si no queda ninguna).
- **R3. Ficha del alumno** (`alumno.php?id=N`). Nombre, curso, saldo y los **10 últimos movimientos** (del más
  reciente al más antiguo) con la fecha (`dd/mm/aaaa hh:mm`), el concepto ("Recarga" o "2 × Napolitana de
  chocolate": el nombre del producto sale de un `JOIN`) y el importe (`+20,00 €` las recargas, `-2,60 €` las
  compras). Si no tiene ninguno: "Todavía no hay movimientos".
- **R4. Identificador.** Si `id` no llega, no es un entero ≥ 1 (`abc`, `-3`, `1.5`, `id[]=1`) o no existe ese
  alumno, se redirige a `index.php?error=alumno`, que muestra "Ese alumno no existe". `index.php` nunca escribe el
  texto que llega en `error`.

### Parte 3: recargar

- **R5. Formulario de recarga** en la ficha (POST a la misma página). Validación del importe:

  | Entrada | Resultado |
  |---|---|
  | vacío o no llega | "Escribe el importe de la recarga" |
  | `abc`, `1.000,50` | "El importe debe ser un número, por ejemplo 10 o 7,50" |
  | `3,456` | "El importe puede tener como máximo 2 decimales" |
  | `-5`, `0,99`, `50,01` | "El importe debe estar entre 1,00 € y 50,00 €" |
  | `7,50`, `7.5`, `50` | correcto (se admite la coma decimal) |

  El formulario conserva lo escrito y los errores salen junto al campo.
- **R6. Recarga en una transacción.** `recargar()` suma el importe al saldo (`UPDATE`) y anota el movimiento
  (`INSERT` de tipo `recarga`) dentro de una transacción. Si el `UPDATE` no cambia ninguna fila, lanza una
  `CantinaException` ("Ese alumno no existe").
- **R7. PRG y mensajes.** Después de una operación correcta, `header('Location: alumno.php?id=N&ok=recarga')`
  (u `ok=compra`) y `exit`. La ficha muestra entonces "Recarga anotada: tu saldo es ahora 7,50 €" (o "Compra
  anotada: ..."). El texto sale de una **lista fija** de claves: con `ok=<script>...</script>` no se muestra nada.

### Parte 4: comprar

- **R8. Formulario de compra**: un `select` con los productos ("Zumo de naranja (1,20 €, quedan 2)" o "(…,
  agotado)") y la cantidad, de 1 a 5. Si el producto no es uno de la lista ("Elige un producto de la lista") o la
  cantidad no es un entero entre 1 y 5 ("La cantidad debe ser un número entero entre 1 y 5"), no se intenta la
  compra.
- **R9. Excepciones propias** (`excepciones.php`):

  | Clase | Hereda de | Datos | Mensaje |
  |---|---|---|---|
  | `CantinaException` | `Exception` | — | el que se le pase ("Ese producto no existe") |
  | `SaldoInsuficienteException` | `CantinaException` | lo que falta | "Saldo insuficiente: te faltan 1,40 €" |
  | `SinStockException` | `CantinaException` | producto y unidades que quedan | "Solo quedan 2 unidades de Zumo de naranja", "Solo queda 1 unidad de ...", "No quedan unidades de ..." |

- **R10. Compra en una transacción.** `comprar()`, en **una sola** transacción:
  1. lee el saldo del alumno y el precio y el stock del producto con `SELECT ... FOR UPDATE`;
  2. si no quedan unidades suficientes, lanza `SinStockException`; si el total (precio × cantidad) es mayor que
     el saldo, lanza `SaldoInsuficienteException`;
  3. si todo va bien: `UPDATE productos SET stock = stock - ?`, `UPDATE alumnos SET saldo = saldo - ?`, `INSERT`
     del movimiento (tipo `compra`, importe, producto y cantidad) y `commit()`.

  Todo va dentro de `try { $pdo->beginTransaction(); ... $pdo->commit(); } catch (Throwable $e) { if
  ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }`: **ni el saldo ni el stock pueden cambiar** si la compra
  no se completa.
- **R11. Mensajes en la página.** `alumno.php` captura las excepciones con varios `catch`: las de la cantina
  muestran su mensaje junto al formulario; cualquier otra (`PDOException`...) muestra "No se ha podido hacer la
  compra. Inténtalo de nuevo." y el detalle va al registro de errores (`error_log`), nunca a la página. Si falta
  saldo, el campo de la recarga se rellena con lo que falta (como mínimo 1,00); si faltan unidades, la cantidad se
  cambia por las que quedan.

### Parte 5: resumen

- **R12. Resumen del monedero** en la ficha, con una consulta `SUM` / `COUNT` agrupada por tipo (`GROUP BY`):
  "Recargado: 40,00 € (3 recargas)", "Gastado: 15,00 € (11 compras)" y, si ha comprado algo, el producto del que
  ha comprado más unidades: "Lo que más compra: Café con leche (3 unidades)".

### Pistas

- Los `DECIMAL` llegan de la base de datos como cadenas (`"12.50"`): `number_format((float) $saldo, 2, ',', '.')`.
- Los `float` no son exactos (`0.1 + 0.2 != 0.3`): redondea el total a céntimos con `round(..., 2)` antes de
  compararlo con el saldo. Las restas de verdad las hace la base de datos (`saldo = saldo - ?`), que con `DECIMAL`
  es exacta.
- `$consulta->fetchColumn()` devuelve el valor de la primera columna, o `false` si no hay ninguna fila.
- `LIMIT :limite` necesita un entero: `$consulta->bindValue(':limite', 10, PDO::PARAM_INT)`.
- Con preparadas reales no se puede repetir un parámetro con nombre en la misma consulta: usa `?` o dos nombres.
- Para una excepción con datos, usa la promoción de propiedades del constructor:
  `public function __construct(public readonly float $faltan) { parent::__construct("..."); }`.
- En una lista de `catch`, PHP usa el **primero** que encaja: pon las excepciones hijas antes que la madre.
- `CHECK (saldo >= 0)` y `stock INT UNSIGNED` son la última defensa: si tu código se equivoca, la base de datos
  rechaza el `UPDATE` (error 4025 para el `CHECK`) y el `rollBack()` deshace lo anterior.
- `header('Location: ...')` debe ejecutarse **antes de escribir nada** en la página y debe ir seguido de `exit`.

### Ampliaciones opcionales

- Página de la cantina con las ventas del día por producto (`GROUP BY` y `DATE(fecha) = CURDATE()`).
- Paginación de los movimientos (`LIMIT` y `OFFSET`).
- Devolución de una compra (otra transacción: sumar el saldo y el stock y anotar el movimiento).
- Saldo máximo del monedero (por ejemplo, 100 €), comprobado dentro de la transacción de la recarga.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Organización en ficheros, conexión PDO bien configurada y error de conexión sin detalles técnicos (R1). | 1,00 |
| 2. Listado y ficha con `JOIN`, `LIMIT` y formato de euros y fechas (R2, R3). | 1,00 |
| 3. Comprobación del `id` y de los demás datos de la URL (R4, R7). | 0,75 |
| 4. Validación completa del importe, del producto y de la cantidad, con formularios pegajosos (R5, R8). | 1,25 |
| 5. Recarga en una transacción y PRG con mensajes de una lista fija (R6, R7). | 1,25 |
| 6. Clases de excepción propias con sus datos y su jerarquía (R9). | 1,00 |
| 7. Compra en una transacción con `FOR UPDATE`, excepciones y `rollBack()`: nada cambia si falla (R10). | 2,00 |
| 8. Varios `catch` en la página y mensajes claros, sin mostrar errores técnicos (R11). | 0,75 |
| 9. Resumen con `SUM`, `COUNT` y `GROUP BY` (R12). | 0,50 |
| 10. Seguridad (preparadas, `htmlspecialchars`, ningún aviso de PHP), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)), con su construcción en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): del paso 1 (solo los TODO) al paso 6 (la solución
completa). Pon un punto de ruptura en `comprar()` de `monedero.php`, compra algo que no puedes pagar y sigue la
excepción desde el `throw` hasta el `rollBack()` y el `catch` de `alumno.php`.
