# TAREA-04 (nivel AVANZADO): Servicio técnico

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

## Caso práctico

El amigo de **Carlos**, el de la tienda de informática, también repara equipos. Lleva el taller con notas
adhesivas pegadas en cada portátil: «presupuestado», «falta la RAM», «avisar al cliente». Cuando llega un pedido
de piezas, nadie se acuerda de qué reparaciones estaban esperándolas.

Carlos ve en esas notas los **estados** de un autómata. Pero no es el autómata de una página: es el de **cada
reparación**, y su estado tiene que seguir ahí al día siguiente, lo abra quien lo abra. **María** se lo resume:
«el estado no viaja en un campo oculto: es una **columna** de la tabla. Y una transición es una **transacción**».

## Enunciado

Diseña con el método de los **diagramas de estado-transición ampliados** (`Claude/tema-02/DIAGRAMAS
ESTADO-TRANSICION/00-Metodo`) el autómata de **una reparación** y programa **a partir de él** una aplicación con
tres páginas (`index.php`, `reparacion.php` y `almacen.php`) sobre la base de datos `taller` (script
[`taller.sql`](taller.sql)), con **PDO**, **consultas preparadas** y **transacciones**. Todavía **no se usan
sesiones**.

Las tablas son `reparaciones` (con las columnas `estado` y `version`), `piezas` (con su `stock`),
`reparacion_piezas` (las piezas del presupuesto) e `historial` (una fila por transición).

| Estado | Significado |
|---|---|
| 1 Recibida | el equipo ha entrado en el taller |
| 2 Presupuestada | tiene diagnóstico y presupuesto; espera la respuesta del cliente |
| 3 En reparación | el cliente ha aceptado y las piezas se han retirado del almacén |
| 4 Esperando piezas | el cliente ha aceptado, pero falta alguna pieza |
| 5 Reparada | lista para recoger |
| 6 Entregada | final |
| 7 Anulada | final |

### Parte 1: el diseño

- **R1. Autómata.** Entrega, antes del código, el **diagrama de estado-transición ampliado** de una reparación (con
  el **evento interno** que se produce cuando entra stock) y las tablas de **descriptores**, **eventos-estados** y
  **transiciones**, con la **comprobación de los predicados**. Indica qué acciones son sentencias SQL.
- **R2. El autómata en el código y el estado en la base de datos.** Constantes para los estados y los eventos, la
  tabla `AUTOMATA[estado][evento]` y **una** función `transitar()` con un `case` por transición. El estado se lee
  de la base de datos, **nunca** de la petición. Los botones de la ficha salen de la tabla: se muestran los eventos
  que el estado admite.

### Parte 2: el taller

- **R3. Listado.** `index.php` muestra las reparaciones (de la más reciente a la más antigua) y un **contador por
  estado** (`GROUP BY`) que sirve de filtro (`?estado=2`). Un filtro no válido muestra todas.
- **R4. Ficha.** `reparacion.php?id=N` muestra los datos, el presupuesto (piezas, mano de obra y **total**,
  calculado en la consulta), las operaciones disponibles y el **historial** (*Recibida → Presupuestada*). Un id que
  no es el de una reparación lleva al listado.
- **R5. Alta.** Cliente (3 a 80 letras), teléfono (9 cifras; empieza por 6, 7, 8 o 9), equipo y avería. Con errores,
  el formulario conserva lo escrito. El alta inserta la reparación **y** la primera fila del historial en una
  transacción y **redirige** a la ficha.
- **R6. Una transición es una transacción.** `transitar()` abre una transacción, lee la fila de la reparación con
  `SELECT ... FOR UPDATE`, decide la transición con la tabla, evalúa los predicados, ejecuta las acciones, guarda
  el estado nuevo, suma 1 a `version` y anota el historial. Si no hay transición, `ROLLBACK`.
- **R7. Presupuesto.** Diagnóstico, mano de obra (0 a 500 €) y de 0 a 5 unidades de cada pieza del catálogo; el
  total no puede ser 0. Se puede **rehacer** mientras el cliente no ha aceptado.
- **R8. Aceptar.** Si hay stock de **todas** las piezas, se retiran del almacén y la reparación pasa a *En
  reparación*; si no, a *Esperando piezas*, y el historial dice cuáles faltan. La pregunta y la retirada van en la
  misma transacción, con las filas de las piezas bloqueadas.
- **R9. Terminar, entregar y anular.** *Entregar* exige que el importe cobrado sea el total. *Anular* pide un motivo
  (5 a 200 caracteres) y es posible hasta *En reparación*; si la reparación ya tenía las piezas, **vuelven al
  almacén**.
- **R10. Almacén y evento interno.** `almacen.php` muestra el stock y cuántas unidades de cada pieza esperan las
  reparaciones, y permite dar entrada a mercancía (1 a 50 unidades). Cada vez que **sube el stock** (por una entrada
  o por una anulación), el programa genera el evento interno *HayPiezas* para las reparaciones que esperan, **de la
  más antigua a la más reciente**: las que ya tienen todas sus piezas pasan solas a *En reparación*.
- **R11. Páginas anticuadas.** Cada formulario envía la `version` que mostraba la ficha. Si no coincide con la de la
  base de datos, no se hace nada y se avisa (*La reparación ha cambiado desde que abriste la página...*). Un evento
  que el estado no admite se explica (*Una reparación «Entregada» no admite la operación «Anular».*). El evento
  interno y el alta **no** se pueden mandar desde un formulario. Ninguna entrada produce avisos de PHP ni se
  muestra sin escapar.

### Pistas

- `array_keys(array_filter(AUTOMATA[$estado]))` da los eventos que admite un estado.
- Retirar y devolver las piezas es el mismo `UPDATE` con `JOIN`, sumando o restando.
- `SELECT ... FOR UPDATE` solo bloquea dentro de una transacción.
- Para probar R11, abre la misma ficha en dos pestañas, rehaz el presupuesto en una y pulsa *Aceptar* en la otra.

### Ampliaciones opcionales

- Un estado *Sin reparación posible* con su evento *Desistir*.
- Buscar reparaciones por cliente o por teléfono.
- Guardar la tabla de eventos-estados en la base de datos.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Diagrama (con el evento interno), tablas y comprobación de predicados (R1) | 2,00 |
| 2. Tabla del autómata, `transitar()` y botones generados desde la tabla (R2) | 1,00 |
| 3. Listado con contadores y filtro; ficha con total e historial (R3, R4) | 1,25 |
| 4. Alta validada, en una transacción y con redirección (R5) | 0,75 |
| 5. Transición = transacción: `FOR UPDATE`, versión e historial (R6, R11) | 1,50 |
| 6. Presupuesto con piezas y aceptación según el stock (R7, R8) | 1,50 |
| 7. Terminar, entregar y anular devolviendo piezas (R9) | 0,75 |
| 8. Almacén y evento interno por orden de antigüedad (R10) | 0,75 |
| 9. Código documentado, salida escapada y sin avisos de PHP | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

- **Autómata**: [`DIAGRAMA ESTADO-TRANSICION/Automata-ServicioTecnico.pdf`](DIAGRAMA%20ESTADO-TRANSICION/Automata-ServicioTecnico.pdf)
  (y `.html`). Contiene el análisis, el diagrama, las tablas, la comprobación de predicados, el paso del autómata
  al código y las pruebas.
- **Código**: [`SOLUCION-01`](SOLUCION-01/), con su construcción paso a paso en
  [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
