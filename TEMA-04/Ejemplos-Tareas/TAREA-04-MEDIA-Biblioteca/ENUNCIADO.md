# TAREA-04 (nivel MEDIO): La biblioteca del instituto

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4 (Bases de datos con PHP)**

## Caso práctico

La biblioteca del IES de Rodeira lleva el control de los libros y de los préstamos en una libreta. **María** le
propone a **Carlos** que, como práctica de lo que acaba de aprender sobre PDO, programe una pequeña aplicación web
para la bibliotecaria: dar de alta los libros, buscarlos, ver cuántos ejemplares quedan en la estantería y anotar
quién se lleva cada uno.

—Lo delicado son los préstamos —le avisa **Juan**—. Cuando alguien se lleva un libro tienes que apuntar el préstamo
**y** restar un ejemplar disponible. Si se hace una cosa y la otra no, los números dejan de cuadrar. Eso es una
**transacción**.

## Enunciado

Programa una aplicación web en PHP que gestione los libros y los préstamos de la base de datos `biblioteca`, que
se crea con el script [`biblioteca.sql`](biblioteca.sql) (tablas `generos`, `libros` y `prestamos`, el usuario
`bibliotecario` con contraseña `secreto` y datos de ejemplo).

Restricciones: el acceso a la base de datos se hace con **PDO**; todas las consultas que llevan datos del usuario
son **consultas preparadas**; todavía **no se usan sesiones** (`$_SESSION`): la información pasa de una página a
otra en la URL (GET) o en los formularios (POST). Se recomienda usar Bootstrap para los estilos.

```
listado (index.php) ──► detalle.php?id=N ──► (préstamos: prestar / devolver)
      │                      │
      ├──► crear.php         └──► editar.php?id=N
      └──► borrar.php (POST) ──► mensaje + Volver
```

### Parte 1: conexión y organización del código

- **R1. Conexión.** Los datos de conexión van en `config.php` (constantes). La función `conectar(): PDO` de
  `bd.php` crea la conexión con `charset=utf8mb4`, el modo de errores `PDO::ERRMODE_EXCEPTION`, `fetch` asociativo
  por defecto y consultas preparadas reales (`PDO::ATTR_EMULATE_PREPARES => false`). Devuelve siempre la misma
  conexión aunque se llame varias veces. Si no se puede conectar, la página muestra un mensaje de error claro (sin
  mostrar la contraseña) y no sigue.
- **R2. Las consultas, en un solo sitio.** Todo el SQL está en funciones de `bd.php` (`generos()`, `buscarLibros()`,
  `libro()`, `insertarLibro()`...). Las páginas solo llaman a esas funciones y muestran los resultados.

### Parte 2: listado, búsqueda y detalle

- **R3. Listado** (`index.php`). Tabla con el título, el autor, el **nombre** del género (JOIN) y los ejemplares
  disponibles / totales, ordenada por título. En cada fila: botones *Detalle*, *Editar* y *Borrar* (este último en
  un formulario POST que pide confirmación). Encima, un botón *Nuevo libro*.
- **R4. Búsqueda.** Un formulario GET con un texto (busca en el título **o** en el autor, sin distinguir mayúsculas)
  y un desplegable de géneros con la opción *Todos*. Los dos filtros se combinan, el formulario recuerda lo buscado
  y se muestra cuántos libros se han encontrado (o "No hay libros que cumplan la búsqueda").
- **R5. Detalle** (`detalle.php?id=N`). Muestra todos los datos del libro. Si `id` no llega, no es un número entero
  positivo o el libro no existe, redirige a `index.php` con `header('Location: index.php')`.

### Parte 3: alta, modificación y borrado

- **R6. Alta** (`crear.php`). Formulario con todos los campos del libro salvo `id` y `disponibles` (al darlo de
  alta, todos los ejemplares están disponibles). El género se elige en un `select` que se rellena con la tabla
  `generos`: se ve el nombre y se envía el código. Validación en el servidor:

  | Campo | Regla |
  |---|---|
  | ISBN | Obligatorio. Se admiten guiones y espacios, que se quitan. Deben quedar 13 dígitos y el **dígito de control** debe ser correcto (ver Pistas). |
  | Título | Obligatorio, como máximo 150 caracteres. |
  | Autor | Obligatorio, como máximo 100 caracteres. |
  | Género | Debe ser uno de los de la tabla `generos`. |
  | Año | Opcional; si se escribe, un entero entre 1450 y el año actual. |
  | Ejemplares | Entero entre 1 y 20. |

  Se muestran **todos** los errores a la vez, cada uno junto a su campo, y el formulario conserva lo escrito.
- **R7. ISBN repetido.** Si ya existe un libro con ese ISBN, la base de datos lo rechaza (columna `UNIQUE`): captura
  la `PDOException`, comprueba que es el error 1062 y muestra "Ya hay un libro con ese ISBN" en el campo. Cualquier
  otro error de la base de datos se muestra como error general.
- **R8. Después de guardar**, redirige al detalle del libro (`detalle.php?id=N&msg=creado`), que muestra el mensaje
  "Libro dado de alta". Así, al recargar la página no se vuelve a enviar el formulario. Los mensajes salen de una
  lista fija (`creado`, `modificado`, `prestado`, `devuelto`...): nunca se escribe en la página el texto que llega
  por la URL.
- **R9. Modificación** (`editar.php?id=N`). El mismo formulario (un único fichero `formulario.php` que usan las dos
  páginas), relleno con los datos del libro y con su género seleccionado, y la misma validación. Si cambian los
  ejemplares, los disponibles cambian en la misma cantidad; los ejemplares no pueden ser menos que los que están
  prestados ("Hay 2 ejemplares prestados: no puede tener menos de 2"). `id` se comprueba como en R5.
- **R10. Borrado** (`borrar.php`). Solo admite POST (si se abre con GET, redirige al listado). Borra el libro si no
  tiene préstamos sin devolver; si los tiene, no lo borra y lo explica. Muestra un mensaje con el resultado y un
  botón *Volver* al listado.

### Parte 4: préstamos

- **R11. En el detalle**, una tabla con los préstamos **sin devolver** del libro (lector, fecha y días que lleva
  prestado, en rojo si son más de 15) con un botón *Devolver* en cada uno, y, si quedan ejemplares disponibles, un
  formulario para prestarlo (nombre del lector: de 3 a 80 letras, espacios, apóstrofos o guiones).
- **R12. Transacciones.** Prestar y devolver modifican dos tablas, así que cada operación se hace en una
  **transacción** (`beginTransaction`, `commit`, `rollBack`):
  - **prestar**: restar un ejemplar disponible **solo si queda alguno**
    (`UPDATE ... SET disponibles = disponibles - 1 WHERE id = ? AND disponibles > 0`) e insertar el préstamo con la
    fecha de hoy. Si el `UPDATE` no ha cambiado ninguna fila (`rowCount()`), se deshace y se avisa: "No quedan
    ejemplares disponibles";
  - **devolver**: poner la fecha de devolución al préstamo **solo si aún no estaba devuelto** y sumar un ejemplar
    disponible. Si el préstamo no existe o ya estaba devuelto, se deshace y se avisa.

  Si se produce cualquier excepción dentro de la transacción, se hace `rollBack()` y se muestra el error.

### Pistas

- **Dígito de control del ISBN-13**: se multiplican los 12 primeros dígitos, alternativamente, por 1 y por 3, y se
  suman; el dígito de control es `(10 - suma % 10) % 10`. Por ejemplo, `978-84-9759-312-0` es correcto y
  `978-84-9759-312-1` no.
- Con `ATTR_EMULATE_PREPARES` en `false`, **no se puede repetir un parámetro con nombre** en la misma consulta
  (`... titulo LIKE :texto OR autor LIKE :texto` da el error `SQLSTATE[HY093]: Invalid parameter number`): usa dos
  nombres (`:texto1`, `:texto2`).
- En `LIKE`, `%` y `_` son comodines: si el usuario los escribe, escápalos con `addcslashes($texto, '%_\\')`
  para buscarlos como caracteres normales.
- Una consulta con filtros opcionales se construye añadiendo condiciones a un array (`$condiciones[] = 'genero = :genero'`)
  y sus valores a otro (`$parametros['genero'] = $genero`), y al final `implode(' AND ', $condiciones)`.
- Todos los errores de integridad tienen el código SQLSTATE `23000` (`$e->getCode()`); el código propio de MySQL /
  MariaDB está en `$e->errorInfo[1]`: `1062` = clave duplicada.
- `$pdo->lastInsertId()` devuelve el `id` del libro que se acaba de insertar.
- `header('Location: ...')` debe ejecutarse **antes de escribir nada** en la página y debe ir seguido de `exit`.
- `filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])` devuelve el entero o
  `false`.
- Para comprobar la transacción, presta el último ejemplar de un libro en dos pestañas a la vez: la segunda debe
  decir que no quedan ejemplares, y `disponibles` nunca debe quedar negativo.

### Ampliaciones opcionales

- Historial de los últimos préstamos devueltos en el detalle.
- Paginación del listado (10 libros por página) con `LIMIT` y `OFFSET` (`bindValue(..., PDO::PARAM_INT)`).
- Página con todos los préstamos retrasados (más de 15 días) de todos los libros.
- Exportar el listado filtrado a CSV.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Conexión PDO bien configurada, reutilizada y con control de errores (R1). | 1,00 |
| 2. Todo el SQL en `bd.php` y siempre con consultas preparadas cuando hay datos del usuario (R2). | 1,00 |
| 3. Listado con JOIN y botones (R3). | 0,75 |
| 4. Búsqueda combinada por texto y género, formulario pegajoso y número de resultados (R4). | 1,00 |
| 5. Detalle y comprobación de `id` con redirección (R5). | 0,50 |
| 6. Alta: `select` desde la base de datos, validación completa con el dígito de control, errores por campo (R6). | 1,50 |
| 7. ISBN repetido, redirección después de guardar y mensajes de una lista fija (R7, R8). | 1,00 |
| 8. Modificación con el formulario compartido y los ejemplares coherentes con los préstamos (R9). | 1,00 |
| 9. Borrado solo por POST y solo sin préstamos pendientes (R10). | 0,50 |
| 10. Préstamos y devoluciones con transacciones y `rowCount()` (R11, R12). | 1,50 |
| 11. Seguridad (`htmlspecialchars`, nada de SQL con datos concatenados), comentarios y presentación. | 0,25 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/), con su construcción en [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/)
(explicada en su [README](SOLUCION-01/README.md)). Pon un punto de ruptura en `prestar()` de `bd.php` y mira en
phpMyAdmin la tabla `libros` antes y después del `commit()`.
