# TAREA-04 BÁSICA: Buzón de sugerencias del IES de Rodeira — SOLUCIÓN-01

**Enfoque**: una sola página (`index.php`) que se envía a sí misma por POST, apoyada en tres ficheros pequeños:

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: datos de conexión (`DB_HOST`, `DB_PUERTO`...), cuántas sugerencias se listan y las reglas de validación. |
| `conexion.php` | **Todo el SQL**: `conectar()` (PDO con excepciones, `fetch` asociativo y preparadas reales) y una función por consulta: `ultimasSugerencias()`, `departamentos()`, `insertarSugerencia()`, `votar()` y `totalSugerencias()`. |
| `funciones.php` | Ayudas sin base de datos: `e()`, `entrada()`, `idValido()`, `redirigir()`, `validarSugerencia()`, `estrellas()`, `fechaCorta()`... |
| `index.php` | Primero la lógica (qué botón se ha pulsado, validar, guardar o votar, consultar) y después el HTML. |
| `estilos.css` | Estilos propios, sin CDN. |

Puntos clave:

- El **INSERT** se prepara con **parámetros con nombre** y cada valor se enlaza con `bindValue()` indicando su
  tipo: `PDO::PARAM_STR` para el departamento y el texto, `PDO::PARAM_INT` para la valoración y `PDO::PARAM_NULL`
  para el autor cuando se deja en blanco (la sugerencia se guarda como anónima, con `NULL`, no con `''`). La fecha
  y los votos los pone la base de datos con sus valores por defecto.
- Después de guardar se **redirige** (`Location: index.php?nueva=N`, con `N = lastInsertId()`): el navegador
  hace un GET y, si se pulsa F5, repite ese GET, no el INSERT (patrón *Post/Redirect/Get*). El mensaje
  "Sugerencia nº N registrada" y el resaltado solo salen si `nueva` es un entero que está en el listado.
- El botón **+1** envía el `id` en un campo oculto. Se valida como entero y se ejecuta
  `UPDATE sugerencias SET votos = votos + 1 WHERE id = ?`: si `rowCount()` es 0, el id no existe (alguien ha
  manipulado el formulario) y se avisa con "La sugerencia no existe".
- El departamento elegido se comprueba contra los que hay en la base de datos: el `select` se puede manipular.
- Ningún error de la base de datos llega al usuario con su texto técnico: `conectar()` y las lecturas
  (`ultimasSugerencias()`, `departamentos()`, `totalSugerencias()`) capturan la `PDOException`, escriben el detalle
  con `error_log()` y muestran una página de error clara (`errorFatal()`); el INSERT y el voto, un aviso en la página.

## Cómo probarla

1. Crea la base de datos con [`../buzon.sql`](../buzon.sql): `mysql -u root -p < buzon.sql` o, en phpMyAdmin,
   *Importar*. Puedes volver a ejecutarlo siempre que quieras para empezar de cero.
2. Desde esta carpeta, `php -S localhost:8000` y abre http://localhost:8000 (o copia la carpeta a `htdocs`).
3. Si tu MySQL / MariaDB no está en el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `config.php`.

Pon un punto de ruptura en `insertarSugerencia()` de `conexion.php` y mira en phpMyAdmin la tabla `sugerencias`
antes y después del `execute()`; fíjate en el valor de `lastInsertId()`. Prueba también a cambiar con las
herramientas del navegador el valor del campo oculto `id` de un botón +1, o el `value` de una opción del
departamento.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de la página) y el esqueleto HTML, sin código PHP. |
| paso2 | `config.php`, `conectar()` (DSN con puerto y `utf8mb4`, opciones de PDO, error sin datos técnicos; lo mismo en cada lectura), `e()`, `estrellas()`, `fechaCorta()` y el listado de las 10 últimas sugerencias (JOIN con `departamentos`, `ORDER BY fecha DESC`, `LIMIT` con `bindValue(..., PDO::PARAM_INT)`). |
| paso3 | Formulario con el `select` de departamentos de la base de datos (`FETCH_KEY_PAIR`), validación con errores por campo y formulario pegajoso, `INSERT` preparado con `bindValue` y tipos (`PARAM_NULL` para el autor vacío), `lastInsertId()` y redirección PRG con el mensaje "Sugerencia nº N registrada". |
| **paso4 (último)** | **Solución completa.** Botón +1 con el id en un campo oculto, `UPDATE ... votos = votos + 1` y `rowCount()` ("La sugerencia no existe"), resaltado de la sugerencia nueva (solo si `nueva` está en el listado) y total de sugerencias con `COUNT(*)` y `fetchColumn()`. |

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
   - paso2 → paso3 en `conexion.php`: `insertarSugerencia()` con `bindValue` y sus tres tipos, y en `index.php`
     por qué se redirige después del INSERT (prueba a quitar `redirigir()` y pulsar F5);
   - paso3 → paso4: `votar()` y `rowCount()`, y por qué `?nueva=999` ya no anuncia nada.
