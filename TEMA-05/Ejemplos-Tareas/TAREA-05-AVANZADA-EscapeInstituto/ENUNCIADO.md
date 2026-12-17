# TAREA-05 (nivel AVANZADO): Escape del instituto

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5 (parte 2)**

## Caso práctico

Para la jornada de puertas abiertas, **Juan** quiere un pequeño juego de escape ambientado en el instituto y se lo
encarga a **Carlos**, ahora que ya trabaja con clases, Composer y Blade.

Carlos dibuja el autómata: las **salas** son estados, las **órdenes** son eventos y lo que el jugador lleva encima
son variables de estado. Cuando va a escribir el `switch` de siempre, **María** le hace una pregunta: «las tablas
que has dibujado ya lo dicen todo. ¿Por qué no las escribes tal cual, como **datos**, y haces una clase que las
ejecute?».

## Enunciado

Diseña con el método de los **diagramas de estado-transición ampliados** (`Claude/tema-02/DIAGRAMAS
ESTADO-TRANSICION/00-Metodo`) el autómata del juego y prográmalo con **clases**, **Composer** (autoload PSR-4) y
plantillas **Blade**, de modo que el autómata esté escrito **como datos** y lo ejecute un motor que no sepa nada
del juego. La partida se guarda en la **sesión**. No hay base de datos.

**El juego.** El jugador se ha quedado encerrado en el aula de 2.º DAW y tiene que salir por la puerta principal:

| Sala | Qué hay |
|---|---|
| Aula | La puerta tiene un lector de tarjetas. Al registrar la sala se encuentra una tarjeta de profesor. |
| Pasillo | Lleva a la conserjería, a la biblioteca y al vestíbulo. |
| Conserjería | Al registrarla se encuentra una linterna. En el tablón hay una pista del código de la alarma. |
| Biblioteca | Está a oscuras: sin linterna no se ve nada. Con ella se encuentra la llave de la puerta principal. |
| Vestíbulo | El teclado de la alarma (código `0613`; al tercer fallo, suena) y la puerta principal: sin llave no se abre; con la alarma puesta, suena. |

Cada cosa que se intenta es un **movimiento**. Al vigésimo, el conserje hace la ronda y encuentra al jugador.

### Parte 1: el diseño

- **R1. Autómata.** Entrega, antes del código, el **diagrama de estado-transición ampliado** (con el **evento
  interno** de la ronda) y las tablas de **descriptores**, **eventos-estados** y **transiciones**, con la
  **comprobación de los predicados** de las transiciones con más de dos caminos.

### Parte 2: el programa

- **R2. Composer.** `composer.json` con `philo/laravel-blade` y **autoload PSR-4** (`Escape\` en `src/`). La única
  página, `public/index.php`, carga `vendor/autoload.php`; no hay ningún otro `require` de clases.
- **R3. `Escape\Partida`.** El estado y las variables de estado: jugador, objetos que lleva, lo que ya ha
  conseguido, fallos con el código y movimientos. Los objetos solo se tocan con métodos (`tiene()`, `coger()`...).
  El objeto se guarda en `$_SESSION['partida']`.
- **R4. `Escape\Automata`: el motor.** Recibe en el constructor la tabla de eventos-estados, la tabla de
  transiciones y la lista de eventos internos. Cada transición es una lista de **caminos**; cada camino tiene un
  predicado (`si`), un nuevo estado (`a`), unas acciones (`haz`) y una salida (`di`). El motor ejecuta el
  **primer** camino cuyo predicado se cumple (uno sin predicado vale «en cualquier otro caso»). No contiene ningún
  nombre de sala, de objeto ni de evento.
- **R5. `Escape\Aventura`: la definición.** Las constantes de los estados y de los eventos, los textos y las dos
  tablas, escritas como arrays. Los predicados y las acciones son funciones flecha (`fn (Partida $p) => ...`).
- **R6. La página.** Con POST, pasa el evento al motor, guarda la partida y la salida en la sesión y **redirige**.
  Con GET, pinta la vista del estado con Blade: la portada, una sala o un final. Las vistas heredan de una
  plantilla común (`@extends`, `@section`, `@yield`).
- **R7. Los botones salen de la tabla.** La vista de una sala muestra un botón por cada evento que tiene celda en
  la fila de su estado (y, para *Teclear*, el campo del código). No hay botones escritos a mano en la vista.
- **R8. Evento interno.** Después de cada transición del jugador, el motor comprueba los eventos internos. *Ronda*
  tiene un solo camino, con predicado: si no se cumple, no pasa nada. La sala muestra los movimientos que se
  llevan.
- **R9. Entradas no válidas.** Un evento que el estado no admite, un valor que no es un evento o el evento interno
  enviado desde un formulario dan *Eso no se puede hacer aquí.* y no cuentan como movimiento. Ninguna entrada
  produce avisos de PHP ni se muestra sin escapar.

### Pistas

- `require __DIR__ . '/../vendor/autoload.php';` va **antes** de `session_start()`: en la sesión hay un objeto.
- Las librerías que usa Blade son antiguas: `error_reporting(E_ALL & ~E_DEPRECATED);` antes del autoload. Con
  Composer 2.9 o posterior hace falta `"audit": {"block-insecure": false}` en `config` para instalarlo.
- Una constante de clase no puede contener funciones: las tablas con predicados las devuelve un método.
- Blade también compila lo que hay dentro de los comentarios HTML: no escribas directivas en ellos.

### Ampliaciones opcionales

- Otra sala (el gimnasio) sin tocar el motor.
- Una clave `'antes'` en las transiciones para las acciones previas a los predicados.
- Un método `Automata::comprobar()` que valide las tablas.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Diagrama (con el evento interno), tablas y comprobación de predicados (R1) | 2,00 |
| 2. Composer: dependencia y autoload PSR-4 (R2) | 0,75 |
| 3. Clase `Partida` guardada en la sesión (R3) | 1,00 |
| 4. Clase `Automata`: un motor genérico que ejecuta las tablas (R4) | 1,75 |
| 5. Clase `Aventura`: las tablas como datos, fieles al diseño (R5) | 1,50 |
| 6. Página con POST, redirección, GET y vistas Blade con plantilla común (R6) | 1,25 |
| 7. Botones generados desde la tabla y evento interno (R7, R8) | 1,25 |
| 8. Entradas no válidas, salida escapada y código documentado (R9) | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

- **Autómata**: [`DIAGRAMA ESTADO-TRANSICION/Automata-EscapeInstituto.pdf`](DIAGRAMA%20ESTADO-TRANSICION/Automata-EscapeInstituto.pdf)
  (y `.html`). Contiene el análisis, el diagrama, las tablas, la comprobación de predicados, el paso del autómata
  al código y las pruebas.
- **Código**: [`SOLUCION-01`](SOLUCION-01/), con su construcción paso a paso en
  [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/). Antes de probarla (también cada paso desde el 2):
  `composer install`.
