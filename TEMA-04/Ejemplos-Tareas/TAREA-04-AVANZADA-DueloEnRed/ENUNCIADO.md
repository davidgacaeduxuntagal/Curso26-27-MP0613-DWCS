# TAREA-04 (nivel AVANZADO): Duelo en red

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

## Caso práctico

En el recreo, dos compañeros de **Carlos** se juegan a piedra, papel o tijera quién borra la pizarra. Carlos
quiere que puedan hacerlo **cada uno desde su móvil**, y que quede una clasificación.

Hasta ahora, todas sus aplicaciones tenían un solo jugador y el estado viajaba en su página. Aquí hay **dos
navegadores** mirando la **misma partida**, que a veces pulsan a la vez, y cada jugador solo puede ver **su**
jugada hasta que han elegido los dos. **María** le recuerda lo que ya sabe (el estado en la base de datos, el
evento interno) y le plantea lo que falta: «todavía no hemos visto las sesiones. ¿Cómo sabes quién es quién?».

## Enunciado

Diseña con el método de los **diagramas de estado-transición ampliados** (`Claude/tema-02/DIAGRAMAS
ESTADO-TRANSICION/00-Metodo`) el autómata de **una partida** y programa **a partir de él** una aplicación con dos
páginas (`index.php` y `partida.php`) sobre la base de datos `duelo` (script [`duelo.sql`](duelo.sql)), con
**PDO**, **consultas preparadas** y **transacciones**. **No se usan sesiones** ni JavaScript.

Las tablas son `partidas` (una fila por partida, con el `estado`, los nombres, la ronda, **las jugadas de la ronda
en curso**, los puntos y el ganador) y `rondas` (las rondas ya resueltas).

### Parte 1: el diseño

- **R1. Autómata.** Entrega, antes del código, el **diagrama de estado-transición ampliado** de una partida y las
  tablas de **descriptores**, **eventos-estados** y **transiciones**, con la **comprobación de los predicados**. La
  ronda en la que ya han elegido los dos es un estado **transitorio** con su **evento interno**. Indica qué
  eventos puede mandar cada jugador.
- **R2. El autómata en el código y el estado en la base de datos.** Constantes, la tabla `AUTOMATA[estado][evento]`
  y **una** función `transitar()` con un `case` por transición y el bucle del evento interno. El estado
  transitorio **nunca** se guarda.

### Parte 2: el juego

- **R3. Portada.** `index.php` muestra las partidas que **esperan rival** (con un enlace para unirse), las que **se
  están jugando** (con su marcador) y un formulario para **crear** una partida con un nombre (3 a 20 letras, cifras
  o espacios).
- **R4. Quién es quién, sin sesiones.** Cada jugador se identifica con una **clave** en la URL
  (`partida.php?id=6&clave=...`): los 16 primeros caracteres de `hash_hmac('sha256', "id-A", CLAVE)` para el
  jugador A y lo mismo con `B` para el otro. No se guarda: se vuelve a calcular. Sin clave, o con una que no es de
  esa partida, se es **espectador**. La clave de B no vale mientras no haya jugador B.
- **R5. Crear y unirse.** Al crear, se redirige a la partida con la clave de A, que ve el **enlace de invitación**
  (sin clave). Quien lo abre ve el formulario *Unirse*; su nombre debe ser distinto del de su rival. Al unirse, se
  redirige con la clave de B y empieza la ronda 1. Un tercero ya no puede unirse.
- **R6. Jugar.** Cada jugador elige piedra, papel o tijera **una vez por ronda**. Quien ya ha elegido ve **su**
  jugada y espera. **La jugada pendiente de un jugador no aparece nunca en la página del otro ni en la del
  espectador**: del rival solo se dice si ya ha elegido.
- **R7. Resolver la ronda (evento interno).** Cuando el segundo jugador elige, **en la misma petición** se resuelve
  la ronda: se anota en `rondas`, se da el punto al ganador (con empate, a nadie), se borran las jugadas y empieza
  la ronda siguiente. Gana la partida quien antes llega a **3 puntos**. Siempre se ven el marcador y las rondas
  resueltas.
- **R8. Una transición es una transacción.** `transitar()` lee la fila de la partida con `SELECT ... FOR UPDATE`
  dentro de una transacción, de modo que si los dos jugadores pulsan a la vez, una petición espera a la otra. Las
  variables de estado se guardan con un único `UPDATE`, en la misma transacción que la ronda.
- **R9. Abandonar y esperar.** Cualquiera de los dos jugadores puede abandonar: sin rival, la partida queda
  cancelada; con rival, **gana el otro**. La página de quien espera al otro (y la del espectador) se **recarga
  sola** cada 3 segundos (`<meta http-equiv="refresh">`); la de quien tiene que elegir, no.
- **R10. Clasificación.** En la portada: los 10 jugadores con más partidas ganadas, con las ganadas y las jugadas,
  en **una** consulta (`UNION ALL` y `GROUP BY`). Solo cuentan las partidas con ganador.
- **R11. Entradas no válidas.** Un evento que no se puede hacer en el estado de la partida (unirse a una que ya
  tiene rival, jugar en una terminada) no cambia nada y se explica. Un id que no existe lleva a la portada.
  Ninguna entrada produce avisos de PHP ni se muestra sin escapar. Después de cada transición se **redirige**.

### Pistas

- El evento interno se programa con un bucle alrededor del `switch`:
  `$transicion = $estado === ST3 ? AUTOMATA[ST3][EE_INTERNO] : null;` al final de cada vuelta.
- Durante la transición, cambia las variables de estado en el array de la partida y guárdalas todas al final.
- `'jugada_' . strtolower($quien)` da el nombre de la columna de quien juega.
- Para probarlo, abre la partida en dos navegadores (o en una ventana normal y otra privada).

### Ampliaciones opcionales

- Tiempo límite para elegir.
- Revancha.
- Más jugadas (lagarto y Spock): ¿cambia el autómata?

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Diagrama (con el estado transitorio y el evento interno), tablas y comprobación de predicados (R1) | 2,00 |
| 2. Tabla del autómata y `transitar()` con el bucle del evento interno (R2) | 1,00 |
| 3. Portada: partidas abiertas, en juego y crear partida (R3) | 0,75 |
| 4. Identificación de los jugadores con la clave calculada (R4, R5) | 1,25 |
| 5. Jugar sin que se vea la jugada del rival (R6) | 1,25 |
| 6. Resolver la ronda en la misma petición y terminar la partida (R7) | 1,00 |
| 7. Transacción con `FOR UPDATE` y un único `UPDATE` (R8) | 1,00 |
| 8. Abandonar, recarga automática y clasificación (R9, R10) | 1,25 |
| 9. Entradas no válidas, salida escapada y código documentado (R11) | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

- **Autómata**: [`DIAGRAMA ESTADO-TRANSICION/Automata-DueloEnRed.pdf`](DIAGRAMA%20ESTADO-TRANSICION/Automata-DueloEnRed.pdf)
  (y `.html`). Contiene el análisis, el diagrama, las tablas, la comprobación de predicados, el paso del autómata
  al código y las pruebas.
- **Código**: [`SOLUCION-01`](SOLUCION-01/), con su construcción paso a paso en
  [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
