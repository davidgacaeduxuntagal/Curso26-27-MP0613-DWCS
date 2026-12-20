# TAREA-04 (nivel BÁSICO): Notas de los módulos del ciclo DAW

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

## Caso práctico

La jefatura de estudios del IES de Rodeira guarda las calificaciones del ciclo de Desarrollo de Aplicaciones Web
en una base de datos MariaDB, pero cada vez que el profesorado quiere saber cómo va un módulo tiene que pedirle a
alguien que haga la consulta en phpMyAdmin. **María** le encarga a **Carlos** una página muy sencilla: eliges un
módulo y una evaluación y ves la nota de cada alumno y un pequeño resumen del grupo.

—Hazla con **mysqli** —le dice **Juan**—. En BK Programación casi todo va con PDO, pero en muchos proyectos
antiguos te vas a encontrar mysqli y tienes que saber leerlo. Y ojo con los no presentados: en la base de datos son
`NULL`, y las funciones como `AVG` no los tratan como un cero.

## Enunciado

Programa una página web en PHP que consulte las notas de la base de datos `notas`, que se crea con el script
[`notas.sql`](notas.sql) (tablas `modulos`, `alumnos` y `notas`, el usuario `gestor` con contraseña `secreto` y
datos de ejemplo de seis módulos y doce alumnos).

| Tabla | Columnas |
|---|---|
| `modulos` | `codigo` (`'MP0613'`, clave primaria), `nombre`, `curso` (1 o 2), `horas` |
| `alumnos` | `id`, `nombre`, `apellidos`, `email` (único) |
| `notas` | `alumno` (→ `alumnos.id`), `modulo` (→ `modulos.codigo`), `evaluacion` (1, 2 o 3), `nota` (`DECIMAL(4,2)`; `NULL` = no presentado). Clave primaria: (`alumno`, `modulo`, `evaluacion`) |

Restricciones: el acceso a la base de datos se hace con la extensión **mysqli, con su interfaz orientada a
objetos** (`$bd->prepare(...)`, no `mysqli_prepare($bd, ...)`) y **no con PDO**; todas las consultas que llevan
datos que elige el usuario son **consultas preparadas**; es una única página (`index.php`) con un formulario que se
envía a sí misma por **GET**; no se usan sesiones.

### Parte 1: conexión, errores y organización del código

- **R1. Conexión.** Los datos de conexión van en `config.php` (constantes `DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`,
  `DB_USUARIO` y `DB_CLAVE`). La función `conectar(): mysqli` de `conexion.php`:
  - activa las excepciones con `mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)`;
  - crea la conexión con `new mysqli(servidor, usuario, clave, base de datos, puerto)`;
  - fija el juego de caracteres con `set_charset('utf8mb4')`.
- **R2. Errores de la base de datos.** `index.php` hace todo el trabajo con la base de datos dentro de un
  `try` / `catch (mysqli_sql_exception $e)`. Si algo falla (servidor parado, contraseña incorrecta, tabla que no
  existe...), la página muestra un mensaje amable ("Ahora mismo no se pueden consultar las notas...") **sin ningún
  detalle técnico** y no muestra el formulario. El mensaje técnico se puede guardar con `error_log()`.
- **R3. El SQL, en un solo sitio.** Todo el SQL está en funciones de `consultas.php` que reciben la conexión y
  devuelven arrays: `modulos()`, `notas()` y `estadisticas()`. Las funciones de ayuda que no usan la base de datos
  (`e()` para escapar el HTML, formatear una nota...) van en `funciones.php`.

### Parte 2: el formulario

- **R4. Formulario GET** con dos `select`:
  - **Módulo**: una primera opción "Elige un módulo" (valor vacío) y una opción por módulo **leída de la base de
    datos** (`query()` + `fetch_assoc()`), ordenados por curso y código, con el texto
    `MP0613 · Desarrollo web en entorno servidor (2.º)` y el código como valor.
  - **Evaluación**: `1.ª evaluación`, `2.ª evaluación`, `3.ª evaluación` y `Final (media de las tres)`, con los
    valores `1`, `2`, `3` y `final`.

  El formulario es **pegajoso**: después de enviarlo quedan seleccionados el módulo y la evaluación elegidos.
- **R5. Validación.** La primera vez que se abre la página no se valida nada. Cuando llega el formulario:
  - el módulo debe ser uno de los que hay en la base de datos; si no, "Elige un módulo de la lista.";
  - la evaluación debe ser `1`, `2`, `3` o `final`; si no, "Elige una evaluación de la lista (1.ª, 2.ª, 3.ª o
    final).".

  Se muestran los dos errores a la vez si los hay, y en ese caso no se consulta nada más. Cualquier valor
  manipulado en la URL (`?modulo=MP9999`, `?modulo[]=MP0613`, `?evaluacion=4`, `?modulo=<script>...`) solo
  produce el mensaje de error: **ningún aviso de PHP** y nada del texto recibido escrito en la página.

### Parte 3: las notas

- **R6. Cabecera.** Encima de las notas, el código y el nombre del módulo, su curso, sus horas y la evaluación
  elegida: *MP0613 · Desarrollo web en entorno servidor* — *2.º curso · 175 horas · 1.ª evaluación*.
- **R7. Tabla de notas de una evaluación.** Una fila por alumno con "Apellidos, Nombre", la nota con dos
  decimales y coma (`8,50`) y el resultado: **Aprobado** (nota ≥ 5), **Suspenso** o, si la nota es `NULL`,
  **NP** en la nota y **No presentado** en el resultado, cada uno con un color distinto. Ordenada por apellidos y
  nombre, y con el número de alumnos encima. Se obtiene con una consulta preparada:
  `prepare()` + `bind_param('si', $modulo, $evaluacion)` + `execute()` + `get_result()` + `fetch_all(MYSQLI_ASSOC)`.
- **R8. Nota final.** Si se elige *Final*, la nota de cada alumno es la **media de sus notas** del módulo,
  calculada en la base de datos con `AVG(nota)` y `GROUP BY` y redondeada a dos decimales con `ROUND(..., 2)`
  (así la nota que se ve es la misma que se compara con el 5). `AVG` ignora los `NULL`: la media es la de las
  evaluaciones a las que se presentó (`6,00 · NP · 8,00` → `7,00`), y quien no se presentó a ninguna tiene `NULL`
  (NP).
- **R9. Sin notas.** Si el módulo no tiene notas de esa evaluación, en lugar de la tabla aparece "Todavía no hay
  notas de esta evaluación en este módulo." (en los datos de ejemplo, la 3.ª evaluación de `MP0614`).

### Parte 4: estadísticas del módulo

- **R10. Estadísticas con SQL.** Debajo de la tabla (solo si hay notas), un resumen calculado **en la base de
  datos con una sola consulta** de funciones agregadas:

  | Dato | Cómo |
  |---|---|
  | Alumnos | `COUNT(*)` |
  | Presentados | `COUNT(nota)` (no cuenta los `NULL`) |
  | No presentados | `SUM(nota IS NULL)` |
  | Aprobados | `SUM(nota >= 5)` (o `COUNT(CASE WHEN nota >= 5 THEN 1 END)`) |
  | Suspensos | presentados − aprobados |
  | Media, nota máxima y nota mínima | `AVG(nota)`, `MAX(nota)`, `MIN(nota)`, con dos decimales y coma |

  Esta consulta se lee con **`bind_result()` + `fetch()`** (la otra forma de leer una consulta preparada en
  mysqli), y debajo se aclara que la media, la máxima y la mínima son las de los presentados. Con *Final*, las
  estadísticas se calculan sobre las notas finales (una fila por alumno).

### Pistas

- **`bind_param`**: una letra por cada `?`, en el mismo orden: `s` (string), `i` (entero), `d` (decimal), `b`
  (binario). Recibe las variables **por referencia**, así que no admite expresiones ni constantes:
  `bind_param('si', $modulo, (int) $evaluacion)` da error; guarda antes el valor en una variable.
- **`get_result()` o `bind_result()`**: `get_result()` devuelve un `mysqli_result` (el mismo tipo de objeto que
  `query()`), del que se leen arrays con `fetch_assoc()` o `fetch_all(MYSQLI_ASSOC)`. `bind_result($a, $b...)`
  asocia cada columna a una variable y cada `fetch()` copia en ellas la fila siguiente.
- mysqli devuelve las columnas `DECIMAL` (y lo que calculan `AVG` o `SUM`) como **texto** (`"8.50"`) y los `NULL`
  como `null`: `number_format((float) $nota, 2, ',', '.')` escribe `8,50`.
- Las funciones agregadas **ignoran los `NULL`**, salvo `COUNT(*)`, que cuenta filas. Sin ninguna fila, `COUNT`
  da 0, pero `AVG`, `MAX`, `MIN` y `SUM` dan `NULL`.
- `nota >= 5` vale `1`, `0` o `NULL` (si la nota es `NULL`): por eso `SUM(nota >= 5)` cuenta los aprobados.
- Las estadísticas de la *Final* se pueden hacer con la consulta de las notas finales como **subconsulta en el
  `FROM`**: `SELECT COUNT(*), AVG(nota)... FROM (SELECT alumno, ROUND(AVG(nota), 2) AS nota FROM notas WHERE
  modulo = ? GROUP BY alumno) AS finales`.
- `isset($modulos[$codigo])` comprueba si el código está entre los módulos leídos de la base de datos. Pero si
  `$codigo` fuera un array (`?modulo[]=x`), PHP lanzaría un `TypeError`: comprueba antes con `is_string()` que lo
  que llega por `$_GET` es un texto.
- La base de datos usa la intercalación `utf8mb4_unicode_ci`: al ordenar, *Álvarez* va antes que *Castro* (con
  una intercalación binaria iría al final).
- **Para saber más**: desde PHP 8.2, `$bd->execute_query($sql, [$modulo, $evaluacion])` hace en una sola llamada
  `prepare` + `bind_param` + `execute` y devuelve el resultado. En cambio, `$bd->stmt_init()` seguido de
  `$sentencia->prepare($sql)` está **obsoleto en PHP 8.6**: usa siempre `$bd->prepare($sql)`.

### Ampliaciones opcionales

- Una casilla "Contar los NP como 0" que calcule la media con `AVG(COALESCE(nota, 0))` y compare las dos medias.
- Mostrar el porcentaje de aprobados sobre los presentados (¡cuidado con dividir entre 0!).
- Una segunda página con el **boletín de un alumno**: sus notas de todos los módulos de su curso (otro `JOIN`).
- Una tabla con la media de cada módulo en la evaluación elegida (`GROUP BY modulo`), ordenada de mayor a menor.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Conexión mysqli bien configurada: `config.php`, `mysqli_report`, puerto y `set_charset` (R1). | 1,00 |
| 2. Errores de la base de datos con `try` / `catch (mysqli_sql_exception)` y mensaje amable sin detalles (R2). | 1,00 |
| 3. Todo el SQL en `consultas.php`, en funciones que devuelven arrays (R3). | 0,75 |
| 4. Formulario GET con el `select` de módulos leído de la base de datos y el de evaluaciones, pegajoso (R4). | 1,25 |
| 5. Validación del módulo y de la evaluación, sin avisos con valores manipulados (R5). | 1,25 |
| 6. Cabecera y tabla de notas con consulta preparada (`bind_param` + `get_result`), orden, NP y aprobado / suspenso (R6, R7, R9). | 1,75 |
| 7. Nota final con `AVG` y `GROUP BY`, redondeada en la base de datos (R8). | 1,00 |
| 8. Estadísticas con funciones agregadas en una sola consulta leída con `bind_result` + `fetch` (R10). | 1,50 |
| 9. Seguridad (`htmlspecialchars`, nada de datos concatenados en el SQL), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)), con su construcción en cuatro
pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/). Pon un punto de ruptura en `estadisticas()` de
`consultas.php`, después de `$sentencia->fetch()`, y mira el valor y el tipo de cada variable de `bind_result()`
con `MP0613` y la 1.ª evaluación (`COUNT` llega como `int`; `AVG` y `SUM`, como `string`). Después ejecuta la misma
consulta en phpMyAdmin para `MP0614` y la 3.ª evaluación: sin filas, todo es `NULL` salvo los `COUNT`.
