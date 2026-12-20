# TAREA-04 AVANZADA: Servicio técnico — SOLUCIÓN-01

Enfoque: **programada a partir del autómata** de `../DIAGRAMA ESTADO-TRANSICION/Automata-ServicioTecnico.pdf`
(8 estados, 7 eventos entrantes, uno de ellos **interno**, y 7 transiciones). Es el autómata de **cada
reparación**: su estado no viaja en la página, está en la columna `estado` de la tabla `reparaciones`.

- `automata.php` tiene las constantes, los nombres, la tabla `AUTOMATA[estado][evento]`, `alta()` (T1) y
  `transitar()`: una **transacción** que lee la fila con `SELECT ... FOR UPDATE`, comprueba la versión (PL0), hace
  el `switch` de las transiciones, guarda el estado nuevo, suma 1 a la versión y anota el historial.
  `avisarEsperando()` genera el evento interno *HayPiezas* para las reparaciones que esperan.
- `bd.php` tiene la conexión y las consultas de lectura (contadores con `GROUP BY`, total del presupuesto con una
  subconsulta, catálogo con las unidades que esperan las reparaciones).
- `reparacion.php` dibuja los botones con la fila del estado en la tabla y manda por POST el evento y la versión.
- `almacen.php` da entrada a la mercancía y llama a `avisarEsperando()`.

Cómo probarla: ejecuta `../taller.sql` (phpMyAdmin o `mysql -u root -p < taller.sql`), copia la carpeta a `htdocs`
o lanza `php -S localhost:8000` en ella y abre http://localhost:8000. Los datos de conexión están en `config.php`.

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición a partir del autómata, solo con TODOs. |
| paso2 | Conexión PDO, los estados y los eventos con sus nombres, y el listado con un contador por estado y filtro. |
| paso3 | La ficha de una reparación (solo lectura): datos, presupuesto con el total e historial. |
| paso4 | T1 *Alta*: validación y transacción con la reparación y la primera fila del historial. |
| paso5 | El autómata en la base de datos: la tabla, los botones que salen de ella y `transitar()` (transacción, `FOR UPDATE`, versión e historial), con T5 *Terminar*, T6 *Entregar* y T7 *Anular*. |
| paso6 | T2 *Presupuestar* (con piezas) y T3 *Aceptar*: comprobar el stock dentro de la transacción y retirar las piezas. |
| **paso7 (último)** | **Solución completa.** Añade el almacén, el evento interno (T4) y la devolución de piezas al anular. |

Tiene un paso más de lo habitual porque son tres páginas: así cada diff se queda en 100 a 170 líneas.

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados*.

**Terminal** (desde esta carpeta):

    git diff --no-index "PASO A PASO/paso4/automata.php" "PASO A PASO/paso5/automata.php"
    git diff --no-index --stat "PASO A PASO/paso6" "PASO A PASO/paso7"

## Propuesta de uso en clase

1. Entregar el enunciado y pedir el **autómata de una reparación** antes de programar. Discutir dónde está el
   estado y qué significa ahora `---`.
2. Entregar el **paso4** (lectura y alta) y pedir `transitar()`.
3. Al corregir, revisar el diff **paso4 → paso5** y hacer la prueba de las dos pestañas: rehacer el presupuesto en
   una y aceptar en la otra.
4. Para ver el bloqueo, poner un punto de ruptura dentro de `transitar()` (después del `SELECT ... FOR UPDATE`) y
   pulsar un botón de la misma reparación en otra pestaña: se queda esperando hasta que la primera termina (si la
   primera tarda más de 50 segundos, la segunda acaba con el error *Lock wait timeout exceeded*).
5. Con el **paso7**, dar entrada a 2 módulos de RAM y mirar el historial de las reparaciones 3 y 4: solo ha pasado
   la más antigua.
