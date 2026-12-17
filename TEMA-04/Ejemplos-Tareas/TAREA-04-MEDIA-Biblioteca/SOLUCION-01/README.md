# TAREA-04 MEDIA: La biblioteca del instituto — SOLUCIÓN-01

**Enfoque**: varias páginas pequeñas (como pide la tarea oficial) que comparten tres ficheros de apoyo, para que
cada página tenga primero su lógica y después su HTML:

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: datos de conexión y reglas de validación. |
| `bd.php` | **Todo el SQL**: `conectar()` (una sola conexión PDO, con excepciones y preparadas reales) y una función por consulta (`buscarLibros`, `libro`, `insertarLibro`, `actualizarLibro`, `borrarLibro`, `prestar`, `devolver`...). |
| `funciones.php` | Ayudas sin base de datos ni HTML: `e()`, `entrada()`, `idValido()`, `redirigir()`, `validarLibro()` (con el dígito de control del ISBN), `mensaje()`... |
| `plantilla.php` | HTML común: `cabecera()`, `pie()`, `alerta()`, `errorFatal()` y las ayudas de los campos con error. |
| `index.php` | Listado con búsqueda por texto y género. |
| `detalle.php` | Datos del libro y préstamos (prestar y devolver, con transacciones). |
| `crear.php`, `editar.php` | Alta y modificación; las dos incluyen `formulario.php`. |
| `borrar.php` | Borrado por POST. |

Después de guardar, prestar o devolver se **redirige** (`Location`) al detalle con `?msg=clave`: así recargar la
página no repite la operación, y el texto del mensaje sale de una lista fija, nunca de la URL.

## Cómo probarla

1. Crea la base de datos con [`../biblioteca.sql`](../biblioteca.sql) (phpMyAdmin → SQL, o
   `mysql -u root -p < biblioteca.sql`). Puedes volver a ejecutarlo para empezar de cero.
2. Copia esta carpeta a `htdocs` o, desde ella, ejecuta `php -S localhost:8000` y abre http://localhost:8000.
3. Si tu MySQL no está en el puerto 3306, cambia `DB_PUERTO` en `config.php` (o define la variable de entorno
   `DB_PUERTO`).

Pon puntos de ruptura en `prestar()` y `actualizarLibro()` de `bd.php` y mira en phpMyAdmin las tablas `libros` y
`prestamos` antes y después del `commit()`.

## Construcción paso a paso

La carpeta [`PASO A PASO`](PASO%20A%20PASO/) tiene la aplicación completa (todos los ficheros) tal como queda al
terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no aparece o tiene un valor
provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de cada página) y sin código PHP. |
| paso2 | Conexión PDO (`conectar()`), listado de todos los libros con su género (JOIN), detalle con la comprobación del `id` y la redirección, plantilla común y `errorFatal()`. |
| paso3 | Alta: `formulario.php` con el `select` de géneros desde la base de datos, `validarLibro()` con el dígito de control del ISBN, INSERT preparado, ISBN repetido (error 1062), PRG y mensajes de una lista fija. |
| paso4 | Modificación: el mismo formulario relleno, `guardarLibro()` (UPDATE preparado) y los disponibles coherentes con los ejemplares prestados (todavía sin transacción). |
| paso5 | Búsqueda por texto y género con condiciones opcionales (dos parámetros para el `LIKE` y comodines escapados) y borrado solo por POST y solo sin préstamos. |
| **paso6 (último)** | **Solución completa.** Préstamos: lista de préstamos sin devolver (retrasados en rojo), `prestar()` y `devolver()` con **transacciones** y `rowCount()`, y `actualizarLibro()` pasa a hacerse en una transacción con `SELECT ... FOR UPDATE`. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde esta carpeta (las comillas son necesarias por los espacios):

```bash
git diff --no-index "PASO A PASO/paso1" "PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "PASO A PASO/paso5" "PASO A PASO/paso6"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3: cómo se valida en el servidor y cómo se distingue el error 1062 del resto;
   - paso5 → paso6 en `bd.php`: `actualizarLibro()` sin y con transacción (¿qué pasa si alguien presta un
     ejemplar entre la lectura y el UPDATE?) y el `WHERE ... disponibles > 0` + `rowCount()` de `prestar()`.
