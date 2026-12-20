# TAREA-04 (nivel BÁSICO): La carta del Bar Baio

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

## Caso práctico

El **Bar Baio**, en la Rúa do Porto, cambia la carta según la temporada: cuando se acaban los grelos, el lacón con
grelos desaparece, y la lamprea solo sale de enero a abril. Hasta ahora imprimían la carta cada vez. Le han pedido a
**BK Programación** que la carta esté en la web y que se lea de una base de datos, para que el dueño solo tenga que
marcar un plato como disponible o no disponible.

**Carlos** se encarga de la página. —Es solo lectura —le dice **María**—, pero los clientes querrán filtrar: los
postres, solo lo vegetariano, lo que cueste menos de diez euros... **Juan** le recuerda lo más importante: —Todo lo
que llega del formulario va a la consulta, así que **consulta preparada**, aunque sea una carta.

## Enunciado

Programa una página web en PHP que muestre la carta del bar leyendo la base de datos `barbaio`, que se crea con el
script [`barbaio.sql`](barbaio.sql): tablas `categorias` (`id`, `nombre`, `orden`) y `platos` (`id`, `nombre`,
`descripcion`, `precio`, `categoria`, `vegetariano`, `disponible`), con datos de ejemplo, y el usuario `gestor`
(contraseña `secreto`), que solo tiene permiso para **leer** (`SELECT`).

Restricciones: una **única página** `index.php` que se envía a sí misma por **GET**; el acceso a la base de datos
se hace con **PDO**; la aplicación no modifica la base de datos.

### Parte 1: conexión

- **R1. Datos de conexión.** En `config.php`, como constantes: host, puerto, nombre de la base de datos, usuario y
  contraseña.
- **R2. Conexión.** La función `conectar(): PDO` de `conexion.php` crea la conexión con `charset=utf8mb4` y las
  opciones `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`, `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` y
  `PDO::ATTR_EMULATE_PREPARES => false`.
- **R3. Errores de la base de datos.** El acceso a la base de datos va dentro de un `try` / `catch (PDOException $e)`.
  Si falla (servidor parado, contraseña incorrecta...), la página muestra solo el mensaje
  "La carta no está disponible en este momento", **sin ningún detalle técnico** (ni el mensaje de la excepción ni
  la contraseña).

### Parte 2: la carta

- **R4. Solo lo disponible.** Se muestran los platos con `disponible = 1`: nombre, descripción, una marca si es
  vegetariano y el precio con el formato `14,50 €` (dos decimales, coma decimal).
- **R5. Agrupada por categoría.** Cada categoría con platos que mostrar sale con su título y debajo sus platos. Las
  categorías salen en el orden que indica la columna `categorias.orden` (no en el del `id`); dentro de cada una, los
  platos del más barato al más caro y, si cuestan lo mismo, por orden alfabético. Una categoría sin platos que
  mostrar no aparece.
- **R6. Resumen.** Al pie de la carta: el número de platos que se muestran y su precio medio
  ("18 platos · precio medio: 9,36 €"; "1 plato" en singular).

### Parte 3: filtros

- **R7. Formulario de filtros** (GET), encima de la carta:

  | Campo | Nombre | Qué hace |
  |---|---|---|
  | Categoría | `categoria` | `select` que se rellena con la tabla `categorias` (en su orden), con una primera opción *Todas* (valor vacío). Se ve el nombre y se envía el `id`. |
  | Solo vegetarianos | `vegetariano` | `checkbox`: si está marcado, solo los platos vegetarianos. |
  | Precio máximo | `precio_max` | Número: solo los platos que cuestan **como mucho** ese precio (el límite se incluye). |

  Los filtros se combinan (todos a la vez) y el formulario es **pegajoso**: después de filtrar conserva la categoría
  elegida, la casilla marcada y el precio escrito. Un enlace *Quitar filtros* vuelve a la carta completa.
- **R8. Consulta preparada.** Los platos se leen con **una** consulta preparada con **parámetros con nombre**. El
  `WHERE` se construye añadiendo una condición por cada filtro que llega, cada una con su marcador
  (`p.categoria = :categoria`), y su valor en el array que se pasa a `execute()`. Nunca se concatena en el SQL un
  valor que venga del usuario.
- **R9. Validación.**
  - La categoría debe ser un número entero que corresponda a una categoría de la tabla. Si no lo es (`abc`, `0`,
    `99`, `1.5`...), se muestra el error "Categoría no válida" y la carta se muestra **sin filtrar por categoría**.
  - El precio máximo, si se escribe, debe ser un número mayor o igual que 0 (se admite la coma decimal: `9,5`). Si
    no lo es (`abc`, `-3`...), se muestra un error claro ("El precio máximo debe ser un número mayor o igual que 0")
    y no se filtra por precio.
  - Los demás filtros válidos se siguen aplicando.
- **R10. Sin resultados.** Si ningún plato cumple los filtros, se muestra "No hay platos con esos filtros" (y no se
  muestra el resumen).

### Pistas

- Un `checkbox` sin marcar **no se envía**: `isset($_GET['vegetariano'])`.
- Lee siempre los campos con `?? ''` y comprueba que son texto: con `?categoria[]=1` llega un **array**.
- `filter_var($texto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])` y
  `filter_var($texto, FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]])` devuelven el número o `false`.
  Para admitir la coma decimal: `str_replace(',', '.', $texto)`.
- `$pdo->query('SELECT id, nombre FROM categorias ORDER BY orden')->fetchAll(PDO::FETCH_KEY_PAIR)` devuelve
  `[2 => 'Entrantes', 4 => 'Raciones', ...]`: sirve para el `select` y para validar (`isset($categorias[$id])`).
- Consulta con filtros opcionales:

  ```php
  $condiciones = ['p.disponible = 1'];
  $parametros = [];
  if ($categoria !== null) {
      $condiciones[] = 'p.categoria = :categoria';
      $parametros['categoria'] = $categoria;
  }
  // ... los demás filtros ...
  $sql = 'SELECT ... WHERE ' . implode(' AND ', $condiciones) . ' ORDER BY ...';
  $consulta = $pdo->prepare($sql);
  $consulta->execute($parametros);
  ```

- Con `PDO::ATTR_EMULATE_PREPARES => false`, las columnas `DECIMAL` llegan a PHP como **texto** (`"14.50"`).
  `number_format((float) $precio, 2, ',', '.')` les da el formato de la carta.
- Para agrupar, recorre los platos (ya ordenados por `categorias.orden`) y guárdalos en un array cuya clave sea el
  nombre de la categoría: `$carta[$plato['categoria']][] = $plato;`. En la vista, un `foreach` dentro de otro.
- El resumen se puede calcular con una segunda consulta preparada (`SELECT COUNT(*), AVG(precio)` con el mismo
  `WHERE`) o en PHP con los platos que ya tienes (`count()`, `array_column()`, `array_sum()`). Elige una opción y
  explica en un comentario por qué.
- Escribe todo dato en la página con `htmlspecialchars()` (una función `e()`), también lo que escribió el usuario en
  el formulario.
- Para comprobar el mensaje de error de conexión, cambia el puerto en `config.php` por uno en el que no haya nada.

### Ampliaciones opcionales

- Mostrar cuántos platos hay en cada categoría junto a su título (`GROUP BY` o `count()` de cada grupo).
- Añadir un filtro de texto que busque en el nombre o en la descripción (`LIKE`, con dos marcadores distintos).
- Una casilla "Ver también lo no disponible" que muestre esos platos tachados.
- Ordenar la carta por precio o por nombre a elección del cliente (con una lista fija de órdenes permitidos: el
  `ORDER BY` no admite marcadores).

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Datos de conexión en `config.php` y `conectar()` con el DSN y las tres opciones (R1, R2). | 1,00 |
| 2. `try` / `catch` de `PDOException` con un mensaje amable y sin detalles técnicos (R3). | 1,00 |
| 3. Solo platos disponibles, con descripción, marca de vegetariano y precio con formato `14,50 €` (R4). | 1,00 |
| 4. Carta agrupada por categoría en el orden de `categorias.orden` y platos ordenados por precio (R5). | 1,50 |
| 5. Resumen: número de platos y precio medio, con la decisión explicada (R6). | 1,00 |
| 6. Formulario GET pegajoso con el `select` relleno desde la base de datos (R7). | 1,00 |
| 7. Consulta preparada con parámetros con nombre y `WHERE` construido con condiciones (R8). | 1,50 |
| 8. Validación de la categoría y del precio máximo, con sus mensajes; "No hay platos con esos filtros" (R9, R10). | 1,50 |
| 9. Seguridad (`htmlspecialchars`, ningún aviso de PHP con ninguna entrada), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)), con su construcción en cuatro
pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/). Pon un punto de ruptura en `buscarPlatos()` de
`consultas.php`, justo antes del `prepare()`, y mira cómo quedan `$sql` y `$parametros` con distintos filtros.
