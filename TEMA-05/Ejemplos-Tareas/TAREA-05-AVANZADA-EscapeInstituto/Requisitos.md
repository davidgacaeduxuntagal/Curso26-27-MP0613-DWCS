# Requisitos — TAREA-05 (AVANZADA): Escape del instituto

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5 (parte 2)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los eventos se envían por POST a
`public/index.php` en el campo `evento`: 1 Empezar, 2 Registrar, 3 Abrir, 4 Ir a la conserjería, 5 Ir a la
biblioteca, 6 Bajar al vestíbulo, 7 Volver, 8 Leer, 9 Teclear, 10 Jugar otra vez (el 11, la ronda, es interno).

## Glosario

| Término | Significado |
|---|---|
| Motor | La clase `Escape\Automata`: ejecuta cualquier autómata que se le dé como datos. |
| Definición | La clase `Escape\Aventura`: las tablas de este juego. |
| Camino | Una fila de la tabla de transiciones: predicado, nuevo estado, acciones y salida. |
| Movimiento | Una transición del jugador (aunque no consiga nada). Los eventos no admitidos no cuentan. |

---

## 1. Requisitos funcionales

### RF-01. Empezar
| | |
|---|---|
| **Origen** | R1, R6, R9 |
| **Descripción** | La portada y el comienzo de la partida. |
| **Criterios de aceptación** | La portada: "Te has quedado encerrado en el IES de Rodeira". Nombre `x`, `nombre[]` o `<script>...`: "Escribe tu nombre (de 3 a 20 letras)." sin `<script>` en la página. Cualquier otro evento en la portada: "Eso no se puede hacer aquí.". `Uxía`: "Aula de 2.º DAW", "Te has quedado dormido en la última fila", botones *Registrar la sala* y *Abrir la puerta* (y no *Ir a la conserjería*), "Uxía, llevas: nada.". |

### RF-02. El aula y los eventos no admitidos
| | |
|---|---|
| **Origen** | R4, R5, R7, R9 |
| **Descripción** | Primeras transiciones; lo que la tabla no admite. |
| **Criterios de aceptación** | Abrir: "La puerta está cerrada: hace falta una tarjeta.". Evento 4 (de otra sala), `abc`, `evento[]`, 11 (interno), 99 o ninguno: "Eso no se puede hacer aquí." y se sigue en el aula. Registrar: "...una tarjeta magnética olvidada. Te la guardas." y "llevas: tarjeta de profesor."; otra vez: "No hay nada más que merezca la pena.". Abrir: "...Sales al pasillo." y "Pasillo del primer piso". |

### RF-03. El resto del mapa
| | |
|---|---|
| **Origen** | R5, R7 |
| **Descripción** | Pasillo, conserjería y biblioteca. |
| **Criterios de aceptación** | El pasillo ofrece los tres destinos y no *Registrar la sala*. Biblioteca sin linterna: "Está completamente a oscuras: no ves nada.". Conserjería: "En un cajón encuentras una linterna que funciona."; tablón: "el código es el número del módulo de servidor". Biblioteca con linterna: "...un libro hueco: dentro está la llave de la puerta principal."; otra vez: "Ya no queda nada escondido.". |

### RF-04. El vestíbulo y los finales
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | Alarma, puerta principal, los dos finales y jugar otra vez. |
| **Criterios de aceptación** | El vestíbulo tiene el campo `codigo`. `1234`: "Código incorrecto. El teclado pita una vez."; `0613`: "...alarma desactivada."; otra vez: "La alarma ya está desactivada.". Abrir con llave y alarma desactivada: "Has escapado" y "Uxía, has salido del instituto en 19 movimientos.". En un final, cualquier otro evento: "Eso no se puede hacer aquí."; *Jugar otra vez*: la portada. Sin llave: "La puerta principal está cerrada con llave.". Tres códigos malos (también `<script>` o `codigo[]`): "Tercer código incorrecto: la alarma empieza a sonar." y "Te han pillado". Con llave y alarma puesta: "Abres la puerta... y salta la alarma.". |

### RF-05. Evento interno
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | La ronda del conserje al vigésimo movimiento. |
| **Criterios de aceptación** | Al empezar: "Movimientos: 0 de 20."; tras registrar: "Movimientos: 1 de 20.". Con 19 movimientos se sigue en el aula; el vigésimo: "No hay nada más que merezca la pena. Se enciende la luz: el conserje hace la ronda de las diez y te encuentra." y "Has hecho 20 movimientos.". |

---

## 2. Requisitos no funcionales

| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8, Composer y `philo/laravel-blade`; sin base de datos ni JavaScript. | Tema 5 |
| RNF-02 | Clases en el espacio de nombres `Escape`, una por fichero en `src/`, cargadas por el autoload PSR-4. | R2 |
| RNF-03 | `Automata` no contiene nada del juego; `Aventura` no contiene estructuras de control del autómata (ni `if` ni `switch`). | R4, R5 |
| RNF-04 | Añadir una sala no obliga a tocar el motor, la página ni las vistas. | R4, R7 |
| RNF-05 | Después de cada POST se redirige; todo lo que llega se valida y Blade escapa toda la salida (`{{ }}`). | R6, R9 |
| RNF-06 | La entrega no incluye `vendor/` ni el contenido de `cache/`. El diagrama y las tablas se entregan en PDF junto al código, en el repositorio privado de GitHub del alumno (carpeta `TEMA-05`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Otra sala.
- Acciones previas a los predicados (`'antes'`).
- Validación de las tablas.
