# TAREA-04 BÁSICA: Notas de los módulos del ciclo DAW — SOLUCIÓN-01

**Enfoque**: una sola página (`index.php`) con un formulario GET que se envía a sí misma, y tres ficheros de apoyo
para que en `index.php` no haya ni SQL ni detalles de la conexión. El acceso a la base de datos se hace con la
extensión **mysqli** (interfaz orientada a objetos).

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: datos de conexión (`DB_HOST`, `DB_PUERTO`…), las evaluaciones que se pueden elegir y la nota para aprobar. |
| `conexion.php` | `conectar(): mysqli` — `mysqli_report()` para que los errores sean excepciones, `new mysqli(...)` y `set_charset('utf8mb4')`. |
| `consultas.php` | **Todo el SQL**: `modulos()` (`query` + `fetch_assoc`), `notas()` (`prepare` + `bind_param` + `get_result` + `fetch_all`) y `estadisticas()` (`bind_result` + `fetch`). |
| `funciones.php` | Ayudas sin base de datos: `e()`, `parametro()`, `formatearNota()` y `calificacion()`. |
| `index.php` | Entrada y validación, `try`/`catch (mysqli_sql_exception)` y el HTML: formulario, tabla de notas y estadísticas. |
| `estilos.css` | Estilos propios (sin CDN). |

Ideas que conviene observar:

- El módulo se valida contra la lista que se acaba de leer de la base de datos (`isset($modulos[$codigo])`) y la
  evaluación contra la constante `EVALUACIONES`; un valor manipulado (`?modulo=MP9999`, `?modulo[]=x`,
  `?evaluacion=4`) solo produce un mensaje de error.
- Las dos formas de leer el resultado de una consulta preparada: `get_result()` (un `mysqli_result` con
  `fetch_assoc` / `fetch_all`) en `notas()`, y `bind_result()` + `fetch()` en `estadisticas()`.
- `AVG`, `MAX`, `MIN` y `SUM` ignoran los `NULL` (los "no presentados"): la media es la de los presentados, y la
  nota final de quien tiene `6,00 · NP · 8,00` es `7,00`. Sin filas, `COUNT` da 0 y las demás dan `NULL`.
- La nota final se calcula en la base de datos con `ROUND(AVG(nota), 2) ... GROUP BY`, y sus estadísticas, con las
  mismas funciones agregadas sobre esa consulta usada como subconsulta.
- Si la base de datos falla, el usuario ve un mensaje amable; el mensaje técnico va al registro de errores de PHP
  (`error_log`).

## Cómo probarla

1. Crea la base de datos con [`../notas.sql`](../notas.sql): `mysql -u root -p < notas.sql`, o en phpMyAdmin,
   *Importar* (o pega el script en la pestaña *SQL*). Puedes volver a ejecutarlo para empezar de cero.
2. Copia esta carpeta a `htdocs` o, desde ella, ejecuta `php -S localhost:8000` y abre http://localhost:8000.
3. Si tu MySQL / MariaDB no está en el puerto 3306 (en algunos XAMPP es el 3307), cambia `DB_PUERTO` en
   `config.php` (o define la variable de entorno `DB_PUERTO`).
4. Prueba también: `MP0613` con la *Final* (Breixo tiene 4,95 y suspende), `MP0612` con la *Final* (Anxo no se
   presentó a nada: NP), `MP0614` con la *3.ª evaluación* (todavía no hay notas), `?modulo=MP9999`,
   `?modulo=MP0613&evaluacion=7` y, para ver el mensaje de error de la base de datos, pon un puerto o una contraseña incorrectos en
   `config.php`.

Pon un punto de ruptura en `estadisticas()` de `consultas.php`, justo después de `$sentencia->fetch()`, y mira
qué valor tiene cada variable de `bind_result()` (y su tipo: `int`, `string` o `null`).

## Construcción paso a paso

La carpeta [`SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de la página) y el esqueleto HTML, sin código PHP. |
| paso2 | `config.php`, `conectar()` con mysqli, `e()` y `parametro()`, `modulos()` con `query` + `fetch_assoc`, los dos `select` rellenos y pegajosos, la validación del módulo y la evaluación, el `try`/`catch` y la cabecera del módulo elegido. |
| paso3 | `notas()` con consulta preparada (`prepare` + `bind_param('si', ...)` + `execute` + `get_result` + `fetch_all`), la nota final con `AVG ... GROUP BY`, y la tabla con *NP* y aprobado / suspenso. |
| **paso4 (último)** | **Solución completa.** `estadisticas()` con funciones agregadas (`COUNT`, `AVG`, `MAX`, `MIN`, `SUM(nota >= ?)`) leídas con `bind_result` + `fetch`, el bloque de estadísticas y los comentarios sobre `execute_query()` y `stmt_init()`. |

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
   - paso2 → paso3 en `consultas.php`: `query()` frente a `prepare()` + `bind_param()` (¿por qué `bind_param` no
     admite `(int) $evaluacion` y hace falta la variable `$numero`?);
   - paso3 → paso4: `get_result()` frente a `bind_result()`, y qué devuelven `AVG` y `SUM` cuando todos son NP o no
     hay ninguna fila (`MP0614`, 3.ª evaluación).
