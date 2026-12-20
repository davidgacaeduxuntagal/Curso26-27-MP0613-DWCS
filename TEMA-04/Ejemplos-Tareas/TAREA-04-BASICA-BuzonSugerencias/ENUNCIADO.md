# TAREA-04 (nivel BÁSICO): Buzón de sugerencias del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

## Caso práctico

La comisión de convivencia del IES de Rodeira tiene una caja de cartón en conserjería para que el alumnado deje
sugerencias: más microondas en la cafetería, ampliar el horario de la biblioteca, cambiar los discos de los
ordenadores... El problema es que los papeles se pierden y nadie sabe cuáles son las peticiones más apoyadas.

**María** le encarga a **Carlos**, de BK Programación, un buzón web muy sencillo: un formulario para dejar la
sugerencia y, debajo, las últimas que se han enviado, con un botón **+1** para apoyarlas.

—Lo importante aquí es **guardar bien** —le dice **Juan**—: consulta preparada, cada dato con su tipo, el autor a
`NULL` si es anónima y, después de guardar, una **redirección**, que si no, cada vez que alguien pulse F5 se
duplica la sugerencia.

## Enunciado

Programa una aplicación web en PHP que trabaje con la base de datos `buzon`, que se crea con el script
[`buzon.sql`](buzon.sql): tablas `departamentos` (`codigo`, `nombre`) y `sugerencias` (`id`, `departamento`,
`autor`, `texto`, `valoracion`, `fecha`, `votos`), el usuario `gestor` con contraseña `secreto` y 8 sugerencias de
ejemplo.

Restricciones:

- **Una sola página**, `index.php`, que se envía a sí misma por **POST** (el formulario y los botones +1).
- El acceso a la base de datos se hace con **PDO**, y todas las sentencias que llevan datos del usuario son
  **consultas preparadas**: nunca se concatena un dato en el SQL.
- Todavía **no se usan sesiones** ni cookies.
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | Constantes con los datos de conexión y las reglas de validación. |
| `conexion.php` | `conectar(): PDO` y una función por consulta. |
| `funciones.php` | `e()`, la validación y otras ayudas que no usan la base de datos. |
| `index.php` | La página: primero la lógica (botón pulsado, validar, guardar, consultar) y después el HTML. |
| `estilos.css` | Los estilos. |

### Parte 1: conexión y listado

- **R1. Conexión.** Los datos de conexión van en `config.php`. `conectar()` crea la conexión PDO con un DSN que
  incluye el puerto y `charset=utf8mb4`, y con las opciones `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`,
  `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` y `PDO::ATTR_EMULATE_PREPARES => false`. Si no se puede
  conectar, la página muestra un mensaje claro ("No se puede conectar con la base de datos del buzón"), **sin**
  el mensaje técnico de la excepción, y no sigue. Lo mismo si falla cualquiera de las lecturas (listado,
  departamentos, total): `try` / `catch (PDOException $e)`, el detalle con `error_log()` y un mensaje claro.
- **R2. Las últimas sugerencias.** Debajo del formulario se listan las **10 últimas** sugerencias, de la más
  reciente a la más antigua. De cada una se muestra:
  - el **nombre** del departamento (no el código: hace falta un `JOIN`);
  - la valoración como estrellas: 3 → `★★★☆☆`;
  - el texto (respetando los saltos de línea);
  - el autor o, si es `NULL`, *Anónimo*;
  - la fecha con el formato `d/m/Y H:i` (`25/11/2026 10:50`);
  - los votos ("1 voto", "12 votos").

  El número 10 está en una constante y se pasa al `LIMIT` con `bindValue(..., PDO::PARAM_INT)`. Si no hay
  ninguna sugerencia, se dice.

### Parte 2: enviar una sugerencia

- **R3. Formulario.** Formulario POST con:

  | Campo | Control | Regla |
  |---|---|---|
  | Departamento | `select` con los departamentos de la base de datos, ordenados por nombre (se ve el nombre, se envía el código), y una primera opción "Elige un departamento" | Obligatorio. **Debe existir en la tabla `departamentos`**: el `select` se puede manipular. |
  | Tu nombre | `input` | Opcional, como máximo 60 caracteres. Si se deja en blanco, la sugerencia es **anónima**. |
  | Sugerencia | `textarea` | Obligatoria, de **10 a 500 caracteres** (cuentan las letras, no los bytes: `mb_strlen`). |
  | Importancia | 5 botones de radio (1 a 5 estrellas) | Obligatoria, un entero de 1 a 5. |

- **R4. Validación.** Se validan **todos** los campos en el servidor y se muestran todos los errores a la vez,
  cada uno debajo de su campo: "Elige un departamento", "Ese departamento no existe", "La sugerencia debe tener al
  menos 10 caracteres (tiene 5)", "Elige una valoración de 1 a 5 estrellas"... El formulario es **pegajoso**:
  conserva lo escrito, el departamento seleccionado y la valoración marcada. Ningún dato manipulado (un campo que
  no llega, `texto[]=x`...) produce avisos de PHP.
- **R5. Guardar.** Si todo es correcto, se inserta con un `INSERT` preparado con **parámetros con nombre**
  (`:departamento`, `:autor`, `:texto`, `:valoracion`) y **`bindValue` con el tipo de cada dato**:
  `PDO::PARAM_STR` para los textos, `PDO::PARAM_INT` para la valoración y **`PDO::PARAM_NULL`** para el autor
  cuando está vacío (se guarda `NULL`, no una cadena vacía). La fecha y los votos no se envían: los pone la base
  de datos (`DEFAULT CURRENT_TIMESTAMP` y `DEFAULT 0`). Si el `INSERT` falla, se muestra un mensaje general, sin
  detalles técnicos.
- **R6. Redirección (PRG).** Después de guardar se redirige con `header('Location: index.php?nueva=X')`, siendo
  `X` el id que devuelve `lastInsertId()`. La página muestra entonces "Sugerencia nº X registrada". Así, pulsar
  F5 repite el GET, **no** el `INSERT`.

### Parte 3: votos y remate

- **R7. Botón +1.** Cada sugerencia del listado tiene un botón **+1**: un pequeño formulario POST con el `id` en un
  campo oculto. Al pulsarlo se ejecuta `UPDATE sugerencias SET votos = votos + 1 WHERE id = ?` y se comprueba
  `rowCount()`: si es 0 (id inexistente o manipulado), se muestra "La sugerencia no existe". El `id` se valida
  antes como entero positivo (`abc`, `-1`, `2.5` o `id[]=1` también dan "La sugerencia no existe"). Si se ha
  votado, se redirige a `index.php` para que F5 no vuelva a votar.
- **R8. Resaltar la nueva.** El parámetro `nueva` de la URL se valida como entero; la sugerencia con ese id se
  resalta en el listado. El mensaje de R6 y el resaltado solo aparecen si `nueva` es una sugerencia que está en el
  listado: `?nueva=999`, `?nueva=abc` o `?nueva=<script>` no muestran nada.
- **R9. Total.** Encima del listado, el número total de sugerencias del buzón ("Hay 12 sugerencias en el buzón;
  aquí tienes las 10 más recientes"), con `SELECT COUNT(*)` y `fetchColumn()`.

### Pistas

- El `LIMIT` de una consulta preparada debe recibir un **entero**: `bindValue(':limite', $limite, PDO::PARAM_INT)`.
  `execute([$limite])` envía todos los valores como texto: con las preparadas emuladas (el valor por defecto de
  PDO con MySQL) la consulta queda `LIMIT '10'` y da un error de sintaxis. Con `bindValue` y el tipo funciona
  siempre.
- `bindValue(':autor', null, PDO::PARAM_NULL)` guarda `NULL`. Compruébalo en phpMyAdmin: la columna `autor` debe
  verse como *NULL*, no vacía.
- `$pdo->lastInsertId()` devuelve el id como **texto**: conviértelo con `(int)`.
- `fetchAll(PDO::FETCH_KEY_PAIR)` con `SELECT codigo, nombre` devuelve `['BIB' => 'Biblioteca', ...]`: sirve para
  dibujar el `select` y para validar con `isset($departamentos[$codigo])`.
- `filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]])` devuelve el
  entero o `false`; con un array también devuelve `false`.
- `header('Location: ...')` debe ejecutarse **antes de escribir nada** y debe ir seguido de `exit`.
- `nl2br(e($texto))`: primero se escapa y después se cambian los saltos de línea por `<br>`.
- `DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $fecha)->format('d/m/Y H:i')` cambia el formato de la
  fecha que devuelve MySQL.
- Para comprobar R7, cambia con las herramientas del navegador (F12) el `value` del campo oculto de un botón +1.

### Ampliaciones opcionales

- Ordenar el listado por votos ("Las más apoyadas") con un enlace que cambie el `ORDER BY` (de una lista fija de
  órdenes permitidos, nunca con el texto de la URL).
- Filtrar el listado por departamento con un `select` y un `WHERE departamento = :departamento`.
- Paginación del listado con `LIMIT` y `OFFSET`.
- Contador de caracteres del texto en el navegador.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Conexión PDO bien configurada y error de conexión sin datos técnicos (R1). | 1,00 |
| 2. Listado de las 10 últimas con JOIN, `LIMIT` con `bindValue`, estrellas, *Anónimo* y fecha formateada (R2). | 1,50 |
| 3. Formulario con el `select` de departamentos desde la base de datos (R3). | 0,75 |
| 4. Validación completa, errores por campo, formulario pegajoso y departamento comprobado contra la base de datos (R4). | 2,00 |
| 5. `INSERT` preparado con parámetros con nombre y `bindValue` con tipo, `PARAM_NULL` para el autor vacío (R5). | 1,75 |
| 6. `lastInsertId()` y redirección PRG con el mensaje (R6). | 1,00 |
| 7. Botón +1 con `UPDATE` preparado y `rowCount()` (R7). | 1,00 |
| 8. Resaltado de la nueva con `nueva` validado, y total con `COUNT(*)` (R8, R9). | 0,50 |
| 9. Seguridad (`htmlspecialchars` en toda salida, nada de SQL con datos concatenados, sin avisos), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (conexión y listado),
`paso3` (formulario, validación, `INSERT` y PRG) y `paso4` (votos y remate = solución completa). Pon un punto de
ruptura en `insertarSugerencia()` de `conexion.php` y mira la tabla `sugerencias` en phpMyAdmin antes y después
del `execute()`.
