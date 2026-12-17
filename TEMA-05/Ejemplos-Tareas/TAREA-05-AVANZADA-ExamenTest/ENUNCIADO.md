# TAREA-05 (nivel AVANZADO): Examen tipo test

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5 (parte 1)**

## Caso práctico

El departamento quiere que los alumnos hagan en clase un examen tipo test **con tiempo límite**. **Carlos** piensa
en guardar el estado en campos ocultos, como en el tema 2, pero **Juan** le para: «¿la hora a la que empezó el
examen, en un campo oculto? El alumno la cambia y tiene toda la tarde».

Con las **sesiones**, el estado se queda en el servidor. **María** le avisa de que eso trae dos problemas nuevos:
el alumno puede abrir el examen en **dos pestañas**, y el tiempo se acaba **aunque no pulse nada**.

## Enunciado

Diseña con el método de los **diagramas de estado-transición ampliados** (`Claude/tema-02/DIAGRAMAS
ESTADO-TRANSICION/00-Metodo`) y programa **a partir del autómata** un examen tipo test en varias páginas. El
estado del autómata y sus variables están en **`$_SESSION`**. No hay base de datos: las preguntas están en
`preguntas.php` (un `return` con el array).

### Parte 1: el diseño

- **R1. Autómata.** Entrega, antes del código, el **diagrama de estado-transición ampliado** (con el **evento
  interno** del tiempo) y las tablas de **descriptores**, **eventos-estados** y **transiciones**, con la
  **comprobación de los predicados**. Indica qué página corresponde a cada estado.
- **R2. Código que sigue el autómata.** Constantes para los estados y los eventos, la tabla
  `AUTOMATA[estado][evento]` y **una** función `transitar()` con un `case` por transición, que lee el estado de la
  sesión y lo vuelve a guardar en ella.

### Parte 2: el examen

- **R3. Una página por estado.** `index.php` (portada), `pregunta.php` (respondiendo), `revision.php` (revisión) y
  `resultado.php` (entregado). Cada página **exige su estado**: si la sesión está en otro, redirige a la página de
  ese estado. No se puede llegar a ninguna escribiendo su dirección.
- **R4. Un único destino para los formularios.** Todos envían por POST a `evento.php`, que no escribe nada: decide
  el evento, llama a `transitar()` y **redirige** a la página del estado en el que queda la sesión. Los avisos
  viajan como **mensajes flash** (se muestran una vez). Con GET, `evento.php` redirige sin hacer nada.
- **R5. Empezar.** Con un nombre de 3 a 40 letras. Al empezar se llama a `session_regenerate_id(true)`.
- **R6. Responder y navegar.** Cada pregunta muestra sus opciones con la guardada marcada y la opción *Dejar en
  blanco*. *Guardar y seguir* guarda y pasa a la siguiente (después de la última, a la revisión). Hay un botón por
  pregunta para ir a ella, que indica si está contestada.
- **R7. Revisar y entregar.** La revisión muestra lo contestado en cada pregunta y permite volver a cualquiera. Si
  hay preguntas en blanco, para entregar hay que marcar una casilla. La nota es `10 × aciertos / preguntas`; los
  fallos y los blancos no restan. El resultado muestra la corrección de cada pregunta.
- **R8. Tiempo límite (evento interno).** El examen dura 10 minutos desde que se empieza. La hora de fin está en la
  sesión. En **cualquier** petición posterior a esa hora (una página o un evento), y antes de atender nada más, el
  programa genera el evento *Tiempo*: el examen se corrige con lo contestado y queda entregado. El evento que
  estuviera mandando el navegador **se descarta**. Las páginas muestran el tiempo que queda y se recargan solas
  cuando se acaba.
- **R9. Páginas anticuadas.** La sesión lleva un contador `paso` que aumenta en cada transición. Todos los
  formularios lo envían en un campo oculto; si no coincide, no se hace nada y se avisa (*La página desde la que has
  enviado estaba anticuada...*).
- **R10. Cookie.** El nombre se recuerda 30 días en una cookie (`httponly`, `samesite`) para rellenarlo en la
  portada. Lo que llega en la cookie se valida igual que lo que llega de un formulario.
- **R11. Entradas no válidas.** Un evento que el estado no admite no hace nada y se avisa. El evento interno no se
  puede mandar desde un formulario. Ninguna entrada produce avisos de PHP ni se muestra sin escapar.

### Pistas

- `exigirEstado(ST1)` al principio de cada página; dentro, primero el evento interno y después la comparación.
- El aviso flash: guardarlo en `$_SESSION['aviso']`, y leerlo y borrarlo (`unset`) al pintar la cabecera.
- Para probar el tiempo sin esperar 10 minutos, lee la duración de una variable de entorno:
  `define('SEGUNDOS_EXAMEN', (int) (getenv('EXAMEN_SEGUNDOS') ?: 600));`.
- Para probar R9, abre el examen en dos pestañas, responde en una y después en la otra.

### Ampliaciones opcionales

- Marcar preguntas «para repasar».
- Orden aleatorio de las preguntas, distinto en cada examen.
- Un minuto de gracia para entregar desde la revisión.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Diagrama (con el evento interno), tablas y comprobación de predicados (R1) | 2,00 |
| 2. Tabla del autómata y `transitar()` con el estado en la sesión (R2) | 1,00 |
| 3. Una página por estado con control de acceso (R3) | 1,00 |
| 4. `evento.php`, redirección y mensajes flash (R4) | 1,00 |
| 5. Empezar, responder y navegar (R5, R6) | 1,25 |
| 6. Revisión, entrega y corrección (R7) | 1,00 |
| 7. Tiempo límite como evento interno (R8) | 1,25 |
| 8. Páginas anticuadas y cookie validada (R9, R10) | 1,00 |
| 9. Entradas no válidas, salida escapada y código documentado (R11) | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

- **Autómata**: [`DIAGRAMA ESTADO-TRANSICION/Automata-ExamenTest.pdf`](DIAGRAMA%20ESTADO-TRANSICION/Automata-ExamenTest.pdf)
  (y `.html`). Contiene el análisis, el diagrama, las tablas, la comprobación de predicados, el paso del autómata
  al código y las pruebas.
- **Código**: [`SOLUCION-01`](SOLUCION-01/), con su construcción paso a paso en
  [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
