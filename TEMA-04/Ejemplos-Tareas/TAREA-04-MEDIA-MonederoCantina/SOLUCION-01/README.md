# TAREA-04 MEDIA: El monedero de la cantina — SOLUCIÓN-01

**Enfoque**: dos páginas (`index.php` y `alumno.php`) que comparten unos ficheros de apoyo. Todo el SQL está en
`monedero.php`; las dos operaciones que modifican datos, `recargar()` y `comprar()`, hacen **todo** su trabajo
dentro de una **transacción** y, si algo no se puede hacer, **lanzan una excepción**. La página captura la
excepción y decide qué mensaje enseñar.

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: datos de conexión (el host y el puerto se pueden cambiar con variables de entorno) y reglas del monedero (`RECARGA_MIN`, `RECARGA_MAX`, `CANTIDAD_MAX`, `MOVIMIENTOS_FICHA`). |
| `conexion.php` | `conectar(): PDO` con `ERRMODE_EXCEPTION`, `FETCH_ASSOC` y preparadas reales. Si no puede conectar, muestra un mensaje claro (sin detalles técnicos) y termina. |
| `excepciones.php` | `CantinaException` (madre) y sus hijas `SaldoInsuficienteException` (guarda lo que falta) y `SinStockException` (guarda el producto y lo que queda). |
| `monedero.php` | Consultas (`alumnos`, `alumno`, `productos`, `movimientos` con `LEFT JOIN` y `LIMIT`, `resumen` y `favorito` con `GROUP BY`) y las transacciones `recargar()` y `comprar()`. |
| `funciones.php` | Ayudas sin SQL: `e()`, `euros()`, `fechaHora()`, `texto()`, `idValido()`, `redirigir()`, `validarImporte()`, `validarCantidad()`, `mensajeError()`, `mensajeOk()`. |
| `index.php` | Listado del alumnado (con su saldo) y de los productos (con su stock). |
| `alumno.php` | Ficha: saldo, resumen, formularios *Recargar* y *Comprar* (POST a la misma página) y últimos movimientos. |
| `estilos.css` | Estilos propios, sin librerías externas. |

El patrón de las dos transacciones es siempre el mismo:

```php
try {
    $pdo->beginTransaction();
    // ... SELECT ... FOR UPDATE, comprobaciones (throw new SinStockException(...)), UPDATE, INSERT ...
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();          // no queda nada a medias
    }
    throw $e;                      // la página decide el mensaje
}
```

Después de una operación correcta se **redirige** (`Location: alumno.php?id=N&ok=compra`): recargar la página no
repite la compra, y el texto del mensaje sale de una lista fija, nunca de la URL.

## Cómo probarla

1. Crea la base de datos con [`../cantina.sql`](../cantina.sql): en phpMyAdmin, *Importar*, o en la terminal
   `mysql -u root -p < cantina.sql`. Puedes volver a ejecutarlo cuando quieras para empezar de cero.
2. Copia esta carpeta a `htdocs` o, desde ella, ejecuta `php -S localhost:8000` y abre http://localhost:8000.
3. Si tu MySQL no está en el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `config.php`.

Casos para probar a mano (con los datos recién cargados):

- Noa (1,10 €) compra un bocadillo de tortilla → "Saldo insuficiente: te faltan 1,40 €" y el importe de la
  recarga queda propuesto en 1,40.
- Antía compra 3 zumos → "Solo quedan 2 unidades de Zumo de naranja"; compra 2 → saldo 10,10 € y el zumo,
  agotado.
- Brais (0 €) recarga 2,50 y compra un bocadillo de tortilla: el saldo queda exactamente en 0,00 €.

Pon un punto de ruptura en `comprar()` (`monedero.php`), justo después de `UPDATE productos`, y mira en phpMyAdmin
la tabla `productos`: el cambio no se ve hasta el `commit()`. Si en ese momento intentas otra compra del mismo
producto desde otra pestaña, se queda esperando en el `SELECT ... FOR UPDATE` (pruébalo con el Apache de XAMPP:
`php -S` atiende las peticiones de una en una).

Para ver el `rollBack()` deshaciendo un cambio de verdad, comenta temporalmente la comprobación del saldo: el
`UPDATE alumnos` falla por el `CHECK (saldo >= 0)` (error 4025) **después** de haber restado el stock, y el
`rollBack()` devuelve el stock a su valor.

## Construcción paso a paso

La carpeta [`SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de cada página) y el esqueleto HTML, sin código PHP. |
| paso2 | `config.php`, `conectar()`, `e()` y las demás ayudas; listado del alumnado y de los productos; ficha del alumno con la comprobación del `id` y sus 10 últimos movimientos (`LEFT JOIN`, `LIMIT` con `bindValue`). Solo lectura. |
| paso3 | Formularios *Recargar* y *Comprar* (pegajosos) y validación completa de la entrada (`validarImporte()` con coma decimal, `validarCantidad()`, producto de la lista). Todavía no se guarda nada: mensaje de "pendiente". |
| paso4 | `recargar()`: primera **transacción** (`UPDATE` + `INSERT`), primera excepción propia (`CantinaException`), patrón `try / catch (Throwable) / rollBack / throw` y **PRG** con mensajes de una lista fija. |
| paso5 | `comprar()`: transacción con **`SELECT ... FOR UPDATE`**, excepciones `SinStockException` y `SaldoInsuficienteException` (con sus datos), `rollBack()` y varios `catch` en la página (las hijas antes que la madre). |
| **paso6 (último)** | **Solución completa.** Resumen del monedero (`SUM` y `COUNT` con `GROUP BY tipo`), lo que más compra cada alumno (`JOIN` + `GROUP BY producto`) y el saldo actual en el mensaje de la operación. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (las comillas son necesarias por los espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso4" "SOLUCION PASO A PASO/paso5"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso3 → paso4 en `monedero.php`: la estructura de una transacción y por qué el `catch` relanza la excepción;
   - paso4 → paso5 en `monedero.php` y `alumno.php`: `FOR UPDATE` (¿qué pasaría sin él si dos personas compran
     el último zumo a la vez?), las excepciones con datos y el orden de los `catch`.
