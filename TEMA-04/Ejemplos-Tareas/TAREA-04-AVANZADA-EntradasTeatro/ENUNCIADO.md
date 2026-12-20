# TAREA-04 (nivel AVANZADO): Entradas del salón de actos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

## Caso práctico

El grupo de teatro del instituto llena el salón de actos en cada función y quiere dejar de vender las entradas
en un folio cuadriculado. **BK Programación** se encarga de la taquilla en la web.

**Carlos** ya ha hecho asistentes de varios pasos con el método de los diagramas de estado-transición, pero aquí
hay algo nuevo: mientras un comprador elige sus butacas, **otro puede estar comprando las mismas**. **María** le
da dos reglas: lo que dice la base de datos se vuelve a preguntar **en cada petición**, y quien decide si una
butaca está libre no es un `SELECT`, sino la **clave primaria** de la tabla de entradas.

## Enunciado

Diseña con el método de los **diagramas de estado-transición ampliados** (`Claude/tema-02/DIAGRAMAS
ESTADO-TRANSICION/00-Metodo`) y programa **a partir del autómata** una aplicación web en **una única página**
(`index.php`) que se envía a sí misma por **POST**. El estado de la página viaja en **campos ocultos**; los datos
están en la base de datos `teatro` (script [`teatro.sql`](teatro.sql)), a la que se accede con **PDO** y
**consultas preparadas**. Todo el SQL está en `bd.php`. Todavía **no se usan sesiones**.

La sala tiene **6 filas de 8 butacas**. Las tablas son `funciones`, `compras` y `entradas` (una fila por butaca
vendida, con clave primaria `(funcion, fila, butaca)`).

### Parte 1: el diseño

- **R1. Autómata.** Entrega, antes del código, el **diagrama de estado-transición ampliado** y las tablas de
  **descriptores**, **eventos-estados** y **transiciones**, con la **comprobación de los predicados** de las
  transiciones con más de dos caminos. Indica qué predicados y qué acciones son consultas a la base de datos.
- **R2. Código que sigue el autómata.** Constantes, la tabla `$automata[estado][evento]`, un `case` por transición
  y los predicados en variables. Las acciones y los predicados que usan la base de datos son funciones de `bd.php`.

### Parte 2: la taquilla

- **R3. Cartelera.** Las funciones que **aún no se han celebrado**, por fecha, con la obra, el grupo, la fecha, el
  precio y las **butacas libres** (*45 de 48*), calculadas con una sola consulta (`LEFT JOIN` y `GROUP BY`). Las
  agotadas muestran *Entradas agotadas* en lugar del botón *Elegir butacas*.
- **R4. Plano de la sala.** Al elegir una función se muestra una casilla por butaca; las vendidas, desactivadas.
  *Continuar* exige **de 1 a 6 butacas** de la sala, sin repetir, y que sigan libres; si no, se explica y se vuelve
  a mostrar el plano. *Volver* lleva a la cartelera.
- **R5. Datos del comprador.** Resumen (*fila 2, butaca 3 · fila 2, butaca 4*, total) y formulario con el nombre
  (de 3 a 80 letras) y el correo. Con errores, se muestran junto a cada campo y se conserva lo escrito. *Volver*
  lleva al plano **con las butacas marcadas**.
- **R6. Compra.** Es una **transacción**: una fila en `compras` y una en `entradas` por butaca, con la misma
  consulta preparada ejecutada varias veces. **No se comprueba antes** si las butacas siguen libres: se intenta
  insertar y, si alguna ya estaba vendida (error **1062**), se hace `ROLLBACK`, **no se vende ninguna** y se vuelve
  al plano con un aviso. Si todo va bien, se muestra el justificante.
- **R7. Localizador.** El justificante lleva un localizador como `17-A3F29C`: el id de la compra y los 6 primeros
  caracteres (en mayúsculas) de `hash_hmac('sha256', id, CLAVE)`. No se guarda en la base de datos.
- **R8. Consultar y anular.** Desde la cartelera, con el localizador y el correo, se ve la compra. Si alguno de los
  dos no es correcto, el aviso es **el mismo** (*No hay ninguna compra con ese localizador y ese correo.*). La
  compra se puede **anular** si la función no se ha celebrado: sus butacas vuelven a estar libres (`ON DELETE
  CASCADE`).
- **R9. No fiarse del navegador ni de lo que se leyó antes.** En cada petición (salvo la carga) se recuperan las
  variables del estado y se comprueba que siguen siendo posibles **consultando la base de datos**: la función
  existe, no se ha celebrado y le quedan butacas; las butacas son de la sala; la compra consultada sigue
  existiendo. Si no, se vuelve a la cartelera con un aviso. Ninguna entrada produce avisos de PHP ni se muestra sin
  escapar, y un fallo de conexión se explica en una página de error.

### Pistas

- Las butacas marcadas llegan como un array (`name="butacas[]"`); en el estado siguiente viajan en **un** campo
  oculto (`2-3,2-4`).
- El código de MySQL de una `PDOException` está en `$e->errorInfo[1]`: 1062 es «clave duplicada».
- `TIMESTAMP(CURDATE() + INTERVAL 10 DAY, '19:00:00')` en el script hace que siempre haya funciones a la venta.
- Para probar que la compra se deshace entera, compra `2-3` y `2-4` y, desde otra pestaña que se quedó en el
  formulario de datos, intenta comprar `2-4` y `2-5`: la `2-5` debe seguir libre.

### Ampliaciones opcionales

- Reservar las butacas diez minutos mientras se escriben los datos.
- Precios distintos por fila.
- Después de comprar, redirigir (POST, redirección, GET) para que recargar la página no repita el envío.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Diagrama, tablas y comprobación de predicados, indicando cuáles consultan la base de datos (R1) | 2,00 |
| 2. Código programado a partir del autómata, con el SQL en `bd.php` (R2) | 1,00 |
| 3. Conexión PDO, control de errores y cartelera con butacas libres en una consulta (R3) | 1,25 |
| 4. Plano de la sala y validación de las butacas (R4) | 1,00 |
| 5. Datos del comprador, validación y *Volver* (R5) | 0,75 |
| 6. Compra en una transacción, error 1062 y `ROLLBACK` (R6) | 1,75 |
| 7. Localizador, consulta y anulación (R7, R8) | 1,00 |
| 8. Estado recontrastado con la base de datos y salida escapada (R9) | 0,75 |
| 9. Código documentado y sin avisos de PHP | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

- **Autómata**: [`DIAGRAMA ESTADO-TRANSICION/Automata-EntradasTeatro.pdf`](DIAGRAMA%20ESTADO-TRANSICION/Automata-EntradasTeatro.pdf)
  (y `.html`). Contiene el análisis, el diagrama, las tablas, la comprobación de predicados, el paso del autómata
  al código y las pruebas.
- **Código**: [`SOLUCION-01`](SOLUCION-01/), con su construcción paso a paso en
  [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
