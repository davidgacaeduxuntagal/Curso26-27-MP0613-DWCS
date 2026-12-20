# TAREA-04 MEDIA: La colección de cómics de Carlos — SOLUCIÓN-01

**Enfoque**: una clase para los datos (`Comic`) y otra para **todo** el SQL (`ComicRepositorio`). Las páginas no
escriben SQL: piden objetos `Comic` al repositorio y se los entregan para guardarlos. Así cada página tiene
primero su lógica (entrada, validación, llamada al repositorio, redirección) y después su HTML.

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: datos de conexión (`DB_HOST` y `DB_PUERTO` se pueden cambiar con variables de entorno), los órdenes del listado y las reglas de validación. |
| `conexion.php` | `conectar()`: una sola conexión PDO (excepciones, `FETCH_ASSOC` y preparadas reales). `errorFatal()`: página de error clara, sin detalles técnicos (que van a `error_log`). |
| `Comic.php` | Clase `Comic` con propiedades públicas con tipo (promoción en el constructor, todas con valor por defecto) y los métodos `tituloCompleto()`, `precioFormateado()` y `estaLeido()`. |
| `ComicRepositorio.php` | `editoriales()`, `contar()`, `todos()`, `buscar()`, `crear()`, `actualizar()`, `borrar()` y `resumen()`. Los cómics se leen con `FETCH_CLASS \| FETCH_PROPS_LATE`. |
| `funciones.php` | Ayudas sin SQL: `e()`, `entrada()`, `enteroPositivo()`, paginación (`numeroPaginas()`, `enlacePagina()`), `redirigir()`, `mensaje()` y la validación (`validarComic()`). |
| `index.php` | Listado paginado (10 por página) con filtro por editorial y orden por título, año o precio. |
| `formulario.php` | Alta (sin `id`) y edición (`?id=N`) con el mismo formulario pegajoso. |
| `borrar.php` | Borrado solo por POST; no tiene HTML: borra y redirige. |

Ideas que conviene mirar con el depurador:

- **`FETCH_PROPS_LATE`** (`comoComics()` de `ComicRepositorio.php`): quítalo y verás todos los cómics con el título
  vacío y precio 0. Sin él, PDO copia las columnas en las propiedades y **después** llama al constructor, que vuelve
  a poner los valores por defecto.
- **Lista blanca del orden** (`todos()`): un marcador es un valor, no un nombre de columna, así que
  `ORDER BY :orden` no ordena nada. El trozo de SQL del `ORDER BY` sale de un `match` con tres opciones fijas: lo
  que llega por la URL (`?orden=precio;DROP TABLE comics`) nunca entra en el SQL.
- **`LIMIT :lim OFFSET :off`** con `bindValue(..., PDO::PARAM_INT)`; la página pedida se deja entre 1 y la última
  (`?pagina=99` muestra la última).
- **Cómic repetido**: la base de datos tiene `UNIQUE (titulo, numero, editorial)`. `formulario.php` captura la
  `PDOException` y mira `errorInfo[1]`: `1062` → "Ese cómic ya está en la colección" (el SQLSTATE, `23000`, es
  el mismo para todos los errores de integridad).
- **PRG** (*Post/Redirect/Get*): después de crear, editar o borrar se redirige a `index.php?msg=clave`; recargar
  no repite la operación, y el texto del mensaje sale de una lista fija (`MENSAJES`), nunca de la URL.
- **`rowCount()`**: en `borrar()` dice si existía el cómic (1 fila borrada o 0). En un `UPDATE` cuenta las filas
  **cambiadas** (0 si se guarda sin cambiar nada), por eso la edición comprueba antes que el cómic existe con
  `buscar()`.

## Cómo probarla

1. Crea la base de datos con [`../comics.sql`](../comics.sql): en phpMyAdmin, pestaña *Importar*, o en la
   terminal `mysql -u root -p < comics.sql`. Crea el usuario `gestor` (contraseña `secreto`) y 25 cómics de
   5 editoriales. Puedes volver a ejecutarlo para empezar de cero.
2. Copia esta carpeta a `htdocs` o, desde ella, ejecuta `php -S localhost:8000` y abre http://localhost:8000.
3. Si tu MySQL / MariaDB no está en el puerto 3306 (en algunos XAMPP es el 3307), cambia `DB_PUERTO` en
   `config.php` (o define la variable de entorno `DB_PUERTO`).

Prueba también lo que haría un usuario malintencionado: `index.php?orden=precio;DROP`, `index.php?pagina=99`,
`index.php?editorial=99`, `formulario.php?id=abc`, `borrar.php?id=1` (por GET no borra nada) o un título con
`<script>`.

## Construcción paso a paso

La carpeta [`SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (la clase `Comic` y el repositorio con la firma de cada método, las partes de cada página) y sin código PHP. |
| paso2 | `config.php`, `conectar()` y `errorFatal()`, `e()`, la clase `Comic` y el listado de **todos** los cómics con JOIN y `FETCH_CLASS \| FETCH_PROPS_LATE` (`todos()` provisional, sin páginas). |
| paso3 | Paginación con `contar()` y `LIMIT :lim OFFSET :off` (`bindValue` con `PARAM_INT`), filtro por editorial (`FETCH_KEY_PAIR`) y orden de una **lista blanca**; enlaces que conservan filtro y orden. |
| paso4 | Alta: `formulario.php` pegajoso con `validarComic()` (título, número, editorial, año, precio con coma o punto), `crear()` con INSERT preparado, cómic repetido (error **1062**) y PRG con mensajes de una lista fija. |
| paso5 | Edición: `formulario.php?id=N` comprueba el id y carga el cómic con `buscar()`, el formulario sale relleno y se guarda con `actualizar()` (UPDATE preparado); el enlace *Editar* de cada fila. |
| **paso6 (último)** | **Solución completa.** Borrado solo por POST (`borrar.php`, id en un campo oculto, `confirm()` y `rowCount()`) y resumen de la colección con `COUNT` y `SUM`. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso5" "SOLUCION PASO A PASO/paso6"
```

## Ampliación: borrar una editorial (error 1451)

No se pide, pero es el siguiente paso natural. La clave ajena de `comics` es `ON DELETE RESTRICT`: si se intenta
borrar una editorial que tiene cómics, MariaDB lo impide con el error **1451** (*Cannot delete or update a parent
row: a foreign key constraint fails*). Se capturaría igual que el 1062:

```php
try {
    $consulta = $pdo->prepare('DELETE FROM editoriales WHERE id = :id');
    $consulta->execute(['id' => $id]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1451) {
        $error = 'No se puede borrar la editorial: todavía tiene cómics en la colección';
    } else {
        throw $e;
    }
}
```

(Con `ON DELETE CASCADE` se borrarían también sus cómics, que no es lo que quiere Carlos.) El error **1452** es el
contrario: insertar un cómic con una editorial que no existe.

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `ComicRepositorio.php`: `todos()` provisional frente a la definitiva (lista blanca del
     `ORDER BY`, `bindValue` con `PARAM_INT`);
   - paso3 → paso4 en `formulario.php`: validación en el servidor y cómo se distingue el error 1062 del resto;
   - paso5 → paso6 en `borrar.php`: por qué se borra por POST y qué devuelve `rowCount()`.
