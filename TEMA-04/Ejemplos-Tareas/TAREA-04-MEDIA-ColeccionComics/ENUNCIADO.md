# TAREA-04 (nivel MEDIO): La colección de cómics de Carlos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

## Caso práctico

**Carlos** tiene ya más de veinte cómics y cada vez le cuesta más recordar cuáles ha leído, cuánto le costaron y
si un número ya lo tiene o no. En BK Programación, **María** le propone que lo convierta en práctica: una pequeña
aplicación web para dar de alta, consultar, corregir y borrar los cómics de su colección.

—Hazlo bien desde el principio —le dice **Juan**—: una clase para el cómic y otra que haga **todo** el SQL, que PDO
te dé directamente objetos `Comic`, y el listado paginado, que dentro de un año tendrás doscientos. Y que la base
de datos no te deje meter dos veces el mismo número: si lo intentas, captura el error y avisa.

## Enunciado

Programa una aplicación web en PHP que gestione los cómics de la base de datos `comics`, que se crea con el
script [`comics.sql`](comics.sql) (tablas `editoriales` y `comics`, el usuario `gestor` con contraseña `secreto` y
25 cómics de 5 editoriales).

Restricciones: el acceso a la base de datos se hace con **PDO**; todas las consultas que llevan datos del usuario
son **consultas preparadas**; todavía **no se usan sesiones** (`$_SESSION`): la información pasa de una página a
otra en la URL (GET) o en los formularios (POST). Los estilos, en un `estilos.css` propio (sin frameworks).

```
index.php (listado: ?pagina=N&orden=...&editorial=N) ──► formulario.php        (alta)
      ▲                                              ──► formulario.php?id=N   (edición)
      │                                              ──► borrar.php (POST)
      └──── index.php?msg=creado | editado | borrado | no-existe  (redirección después de cada operación)
```

### Parte 1: organización del código

- **R1. Conexión.** Los datos de conexión van en `config.php` (constantes). La función `conectar(): PDO` de
  `conexion.php` crea la conexión con `charset=utf8mb4`, `PDO::ERRMODE_EXCEPTION`, `fetch` asociativo por defecto y
  preparadas reales (`PDO::ATTR_EMULATE_PREPARES => false`), y devuelve siempre la misma conexión. Si no se puede
  conectar, la página muestra un mensaje claro **sin** el mensaje técnico de la excepción y no sigue.
- **R2. La clase `Comic`** (`Comic.php`): una propiedad pública con tipo por cada columna de `comics` (`id`,
  `titulo`, `numero`, `editorial`, `anio`, `precio`, `leido`) más `nombreEditorial` (el nombre, que viene de un
  JOIN). El constructor recibe todas con valor por defecto. Métodos: `tituloCompleto()` ("Sandman nº 3"),
  `precioFormateado()` ("16,00 €") y `estaLeido()`.
- **R3. El repositorio** (`ComicRepositorio.php`): recibe el objeto PDO en el constructor y es el **único** sitio
  con SQL. Métodos: `editoriales()`, `contar(?int $editorial)`, `todos(int $pagina, string $orden, ?int $editorial)`,
  `buscar(int $id): ?Comic`, `crear(Comic $comic): int`, `actualizar(Comic $comic)` y `borrar(int $id): bool`.
  Los métodos que devuelven cómics usan `PDO::FETCH_CLASS` para crear objetos `Comic`, con `PDO::FETCH_PROPS_LATE`
  (explica en un comentario por qué hace falta).

### Parte 2: el listado

- **R4. Listado** (`index.php`). Tabla con título, número, nombre de la editorial, año, precio (con `precioFormateado()`)
  y si está leído, **10 cómics por página**, con `LIMIT :lim OFFSET :off` y `bindValue(..., PDO::PARAM_INT)`. Encima,
  "*N* cómics · página *P* de *T*".
- **R5. Paginación.** Enlaces *« Anterior*, los números de página y *Siguiente »* (sin enlace en la página actual).
  `pagina` que no es un entero ≥ 1 → página 1; mayor que la última → la última.
- **R6. Filtro y orden.** Un formulario GET con un desplegable de editoriales (se rellena con la tabla; la opción
  *Todas* va vacía) y otro de orden: *Título* (`titulo`, por defecto), *Año* (`anio`) o *Precio* (`precio`), siempre
  de menor a mayor. Una editorial que no existe se trata como *Todas*. El orden se elige de una **lista blanca**: lo
  que llega por la URL nunca se escribe en el SQL (explica en un comentario por qué no se puede usar un marcador en
  `ORDER BY`). El formulario recuerda lo elegido y los enlaces de paginación **conservan** el filtro y el orden
  (`index.php?pagina=2&orden=anio&editorial=3`).

### Parte 3: alta y edición

- **R7. Formulario** (`formulario.php`): sin `id` es un alta y con `?id=N` una edición. Campos y validación en el
  servidor:

  | Campo | Regla |
  |---|---|
  | Título | Obligatorio (se quitan los espacios de los extremos), como máximo 120 caracteres. |
  | Número | Entero entre 1 y 9999. |
  | Editorial | Desplegable con las editoriales de la tabla (se ve el nombre, se envía el id); debe existir. |
  | Año | Entero entre 1900 y el año actual. |
  | Precio | Número entre 0 y 9999,99; se admite **coma o punto** decimal (`12,95` o `12.95`). |
  | Leído | Casilla de verificación. |

  Se muestran **todos** los errores a la vez, cada uno junto a su campo, y el formulario conserva lo escrito.
- **R8. Alta.** Si los datos son correctos, `crear()` hace un INSERT preparado.
- **R9. Cómic repetido.** La tabla tiene `UNIQUE (titulo, numero, editorial)`. Si se intenta guardar (al crear o al
  editar) un cómic que ya está, captura la `PDOException`, comprueba que `errorInfo[1]` es **1062** y muestra "Ese
  cómic ya está en la colección" sin perder lo escrito. Cualquier otro error de la base de datos se muestra como un
  mensaje general, sin detalles técnicos.
- **R10. Edición** (`formulario.php?id=N`). El id se comprueba (entero ≥ 1) y el cómic se carga con `buscar()`; si
  no es válido o no existe, se vuelve al listado con el mensaje "Ese cómic no existe". El formulario sale relleno
  (con la editorial seleccionada, el precio con coma y la casilla marcada si está leído) y se guarda con
  `actualizar()` (UPDATE preparado). En el listado, cada fila tiene un enlace *Editar*.

### Parte 4: borrado y mensajes

- **R11. Borrado** (`borrar.php`). Cada fila tiene un botón *Borrar* dentro de un formulario **POST** con el id en
  un campo oculto, que pide confirmación con `confirm()`. `borrar.php` solo borra por POST (si se abre con GET,
  vuelve al listado sin borrar nada), valida el id y usa `rowCount()` para saber si existía.
- **R12. PRG y mensajes.** Después de crear, editar o borrar se redirige a `index.php?msg=clave` (`creado`,
  `editado`, `borrado`, `no-existe`), que muestra "Cómic añadido a la colección", "Cambios guardados", "Cómic
  borrado de la colección" o "Ese cómic no existe…". Los textos salen de una **lista fija**: nunca se escribe en la
  página lo que llega por la URL.
- **R13. Resumen.** Encima del listado: "*N* cómics en la colección · *L* leídos · valor total *V* €" (una consulta
  con `COUNT` y `SUM`).

### Pistas

- **`FETCH_CLASS`** copia cada columna en la propiedad del mismo nombre: usa alias (`e.nombre AS nombreEditorial`).
  Si el constructor tiene parámetros con valores por defecto, sin `PDO::FETCH_PROPS_LATE` el constructor se ejecuta
  **después** de copiar las columnas y las vuelve a dejar con los valores por defecto. Pruébalo.
- Para `buscar()`: `fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Comic::class)` y quédate con el primero
  (`[0] ?? null`).
- `LIMIT` y `OFFSET` deben ser enteros: `bindValue(':lim', 10, PDO::PARAM_INT)`. El `OFFSET` de la página *p* es
  `(p - 1) * 10`. El número de páginas es `max(1, ceil(total / 10))`.
- Un marcador es un **valor**, no un nombre de columna: `ORDER BY :orden` ordenaría por un texto constante. Elige
  el trozo de SQL con un `match` sobre unas pocas opciones fijas.
- `http_build_query(['pagina' => 2, 'orden' => 'anio'])` construye la parte `?...` de un enlace; escríbelo en el
  `href` con `htmlspecialchars` (el `&` sale como `&amp;`).
- `filter_var($valor, FILTER_VALIDATE_FLOAT)` solo entiende el punto: cambia antes la coma con `str_replace`.
- Una casilla sin marcar **no se envía**: `isset($_POST['leido'])`.
- Con la intercalación `utf8mb4_unicode_ci`, "Blacksad" y "BLACKSAD" son iguales para el `UNIQUE`.
- Todos los errores de integridad tienen el SQLSTATE `23000` (`$e->getCode()`); el código de MySQL / MariaDB está
  en `$e->errorInfo[1]`.
- `header('Location: ...')` debe ejecutarse antes de escribir nada en la página, seguido de `exit`.
- Un `<form>` sin `action` se envía a la misma dirección, con su `?id=N`.

### Ampliaciones opcionales

- Gestión de editoriales: alta y borrado. Al borrar una editorial con cómics, la clave ajena
  `ON DELETE RESTRICT` lo impide con el error **1451**: captúralo y explícalo.
- Orden descendente (por ejemplo, los más caros primero) añadiendo opciones a la lista blanca.
- Búsqueda por título con `LIKE` (escapando `%` y `_`).
- Marcar un cómic como leído con un solo botón desde el listado (un UPDATE por POST).

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Conexión PDO bien configurada, reutilizada y con un mensaje de error claro (R1). | 0,75 |
| 2. Clase `Comic` con propiedades con tipo, constructor y métodos (R2). | 0,75 |
| 3. Repositorio con todo el SQL, consultas preparadas y `FETCH_CLASS` + `FETCH_PROPS_LATE` explicado (R3). | 1,25 |
| 4. Listado con JOIN y paginación con `LIMIT/OFFSET` y `bindValue` (R4, R5). | 1,25 |
| 5. Filtro por editorial y orden de una lista blanca; enlaces que conservan filtro y orden (R6). | 1,25 |
| 6. Formulario pegajoso y validación completa, con errores por campo (R7, R8). | 1,50 |
| 7. Cómic repetido: captura del error 1062 (R9). | 0,75 |
| 8. Edición con comprobación del id, `buscar()` y UPDATE (R10). | 1,00 |
| 9. Borrado solo por POST con `confirm()` y `rowCount()` (R11). | 0,75 |
| 10. PRG con mensajes de una lista fija y resumen con `COUNT`/`SUM` (R12, R13). | 0,50 |
| 11. Seguridad (`htmlspecialchars`, validar todo lo que llega, ningún aviso de PHP), comentarios y presentación. | 0,25 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y su construcción en seis
pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/). Pon un punto de ruptura en `comoComics()` de
`ComicRepositorio.php` y mira los objetos `Comic` que devuelve; después quita `PDO::FETCH_PROPS_LATE` y vuelve a
mirarlos.
