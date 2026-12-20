# TAREA-04 AVANZADA: Entradas del salón de actos — SOLUCIÓN-01

Enfoque: **programada a partir del autómata** de `../DIAGRAMA ESTADO-TRANSICION/Automata-EntradasTeatro.pdf`
(6 estados, 7 eventos entrantes, 7 transiciones). Es el autómata de la **página**, como en el tema 2: el estado
viaja en campos ocultos y `index.php` tiene las constantes, la tabla `$automata[estado][evento]` y un `switch` con
un `case` por transición. Lo nuevo es la base de datos:

- las acciones y los predicados que la consultan están en `bd.php` (`funcionesEnCartel()`, `funcion()`,
  `butacasOcupadas()`, `vender()`, `compra()`, `anular()`);
- **AC1 y PL0** vuelven a leer la base de datos en cada petición: la función de los campos ocultos tiene que
  seguir a la venta;
- **PL6** (*la venta se ha hecho*) es el resultado de AC5: `vender()` es una transacción que no pregunta antes si
  las butacas están libres; si un `INSERT` falla con el error 1062 (clave primaria repetida), hace `ROLLBACK` y
  devuelve `null`.

`funciones.php` tiene las ayudas: `leerButacas()` (PL3), `validarComprador()` (PL5), `localizador()` y
`compraDeLocalizador()` (PL7).

Cómo probarla: ejecuta `../teatro.sql` (phpMyAdmin o `mysql -u root -p < teatro.sql`), copia la carpeta a `htdocs`
o lanza `php -S localhost:8000` en ella y abre http://localhost:8000. Los datos de conexión están en `config.php`.

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición a partir del autómata, solo con TODOs. |
| paso2 | Conexión PDO, el esqueleto del autómata (constantes, tabla, estado y evento), T1 y la cartelera con las butacas libres (`LEFT JOIN` + `GROUP BY`). |
| paso3 | T2 *Elegir*, el plano de la sala, T5 *Volver* y AC1/PL0: la función se vuelve a leer en cada petición. |
| paso4 | T3 *Continuar*: `leerButacas()` (PL3), comprobar que siguen libres (PL4) y el resumen con el formulario. |
| paso5 | T4 *Comprar*: `validarComprador()`, `vender()` en una transacción (1062 = butaca ya vendida) y el justificante con el localizador. |
| **paso6 (último)** | **Solución completa.** Añade T6 *Consultar* y T7 *Anular* (`compraDeLocalizador()`, `anular()`). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados*.

**Terminal** (desde esta carpeta):

    git diff --no-index "PASO A PASO/paso4" "PASO A PASO/paso5"
    git diff --no-index "PASO A PASO/paso4/bd.php" "PASO A PASO/paso5/bd.php"

## Propuesta de uso en clase

1. Entregar el enunciado y pedir el **autómata** antes de programar. Preguntar qué predicados son consultas y cuál
   no se puede preguntar antes de actuar.
2. Entregar el **paso2** (el esqueleto con la cartelera) y pedir las transiciones.
3. Al corregir, revisar el diff **paso4 → paso5** (`vender()`). Abrir dos pestañas, llegar con las dos al
   formulario de datos con una butaca en común y comprar en las dos: la segunda vuelve al plano y **ninguna** de
   sus butacas queda vendida.
4. Poner un punto de ruptura dentro del `foreach` de `vender()` y mirar la tabla `entradas` en phpMyAdmin antes del
   `commit()`: las filas todavía no se ven desde fuera de la transacción.
