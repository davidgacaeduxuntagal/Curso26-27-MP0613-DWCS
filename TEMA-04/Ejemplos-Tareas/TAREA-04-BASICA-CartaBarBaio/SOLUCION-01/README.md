# TAREA-04 BÁSICA: La carta del Bar Baio — SOLUCIÓN-01

**Enfoque**: una única página (`index.php`) que se envía a sí misma por GET. Primero va toda la lógica (leer los
filtros, validarlos y consultar la base de datos) y después el HTML. La base de datos solo se **lee**.

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes con los datos de conexión (host, puerto, base de datos, usuario y contraseña). |
| `conexion.php` | `conectar(): PDO`: DSN con `charset=utf8mb4` y las tres opciones (excepciones, `FETCH_ASSOC`, preparadas reales). |
| `consultas.php` | El SQL: `categorias()` (con `query()` y `FETCH_KEY_PAIR`) y `buscarPlatos()` (consulta **preparada** cuyo `WHERE` se construye añadiendo condiciones con marcadores con nombre). |
| `funciones.php` | Ayudas sin base de datos: `e()`, `euros()`, `campoGet()`, `agruparPorCategoria()` y `precioMedio()`. |
| `index.php` | Controlador y vista: filtros, validación, `try`/`catch` de `PDOException`, carta agrupada y resumen. |
| `estilos.css` | Estilos propios, sin librerías externas. |

Decisiones que conviene comentar en clase:

- **Un `WHERE` que se construye por partes.** `buscarPlatos()` empieza con `['p.disponible = 1']` y cada filtro
  que llega añade su condición con un marcador (`p.categoria = :categoria`, `p.precio <= :precio_max`) y su valor en
  `$parametros`. Al final, `implode(' AND ', $condiciones)`, `prepare()` y `execute($parametros)`. Ningún dato del
  usuario se concatena en el SQL.
- **La categoría se valida contra la base de datos.** `categorias()` devuelve `[id => nombre]`: sirve para pintar
  el `select` y para comprobar con `isset($categorias[$id])` que la categoría que llega existe.
- **Agrupar con un `foreach`.** La consulta viene ordenada por `categorias.orden`; `agruparPorCategoria()` hace
  `$carta[$plato['categoria']][] = $plato`, y la vista tiene un `foreach` (categorías) dentro de otro (platos).
- **El resumen se calcula en PHP** (`count()` y `precioMedio()`) con los platos que ya se han leído: no hace falta
  otra consulta y el resumen coincide siempre con lo que se ve. La alternativa, una segunda consulta preparada
  `SELECT COUNT(*), AVG(precio)` con el mismo `WHERE` y los mismos parámetros, sería la buena si la carta se
  mostrase por páginas (con `LIMIT`), porque entonces no tendríamos todas las filas.
- **Errores de la base de datos.** `conectar()` no captura nada: todo el acceso a la base de datos de `index.php`
  está dentro de un `try` y el `catch (PDOException $e)` guarda el detalle con `error_log()` y muestra solo
  "La carta no está disponible en este momento".

## Cómo probarla

1. Crea la base de datos con [`../barbaio.sql`](../barbaio.sql): phpMyAdmin → *Importar*, o
   `mysql -u root -p < barbaio.sql`. Crea el usuario `gestor` (contraseña `secreto`) con permiso **solo de lectura**
   (`SELECT`) sobre `barbaio`. Se puede volver a ejecutar para empezar de cero.
2. Copia esta carpeta a `htdocs` o, desde ella, ejecuta `php -S localhost:8000` y abre http://localhost:8000.
3. Si tu MySQL / MariaDB no está en el puerto 3306 (en algunos XAMPP es el 3307), cambia `DB_PUERTO` en
   `config.php`.
4. Prueba los filtros y también la URL a mano: `?categoria=99`, `?categoria=abc`, `?precio_max=-3`,
   `?precio_max=9,5`, `?categoria[]=1`. Para ver el mensaje de error de conexión, pon un puerto equivocado en
   `config.php`.

Pon un punto de ruptura en `buscarPlatos()` (en `consultas.php`) justo antes del `prepare()` y mira cómo quedan
`$sql` y `$parametros` con distintas combinaciones de filtros.

## Construcción paso a paso

La carpeta [`SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de la página) y sin código PHP. |
| paso2 | `config.php`, `conectar()` con sus opciones, `try`/`catch` de `PDOException` con el mensaje amable, `e()` y `euros()`, y la carta completa (solo platos disponibles) en una tabla con `query()` + `fetchAll()`. |
| paso3 | Filtros: `categorias()` con `FETCH_KEY_PAIR`, formulario GET pegajoso, validación de la categoría y del precio máximo, `buscarPlatos()` con el `WHERE` construido con marcadores y `prepare()` + `execute()`, y "No hay platos con esos filtros". |
| **paso4 (último)** | **Solución completa.** La carta agrupada por categoría (`agruparPorCategoria()` y un `foreach` dentro de otro) y el resumen al pie: número de platos y precio medio. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso2" "SOLUCION PASO A PASO/paso3"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `consultas.php`: `buscarPlatos()` pasa de `query()` a una consulta preparada con un `WHERE`
     que se construye por partes (¿por qué `p.vegetariano = 1` no necesita marcador?);
   - paso3 → paso4: de una tabla plana a la carta agrupada, y por qué el resumen se calcula en PHP.
