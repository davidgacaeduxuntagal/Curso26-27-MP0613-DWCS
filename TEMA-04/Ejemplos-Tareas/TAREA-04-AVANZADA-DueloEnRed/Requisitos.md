# Requisitos — TAREA-04 (AVANZADA): Duelo en red

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R11) del que procede cada uno. Los criterios de aceptación usan
los datos de [`duelo.sql`](duelo.sql) recién ejecutado y se aplican en el orden en que están escritos.

## Glosario

| Término | Significado |
|---|---|
| Partida | Un duelo entre el jugador A (quien la crea) y el jugador B (quien se une). |
| Ronda | Una jugada de cada uno. La gana uno de los dos o hay empate. |
| Clave | Texto de 16 caracteres en la URL que identifica a un jugador de una partida. Se calcula, no se guarda. |
| Espectador | Quien abre la partida sin la clave de ninguno de los dos jugadores. |
| Estado transitorio | La ronda completa (ST3): se resuelve en la misma petición y nunca se guarda. |

---

## 1. Requisitos funcionales

### RF-01. Diseño con el autómata
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | Diagrama, tablas y `transitar()` con el evento interno. |
| **Criterios de aceptación** | Después de cualquier petición, la columna `estado` de una partida nunca vale 3. |

### RF-02. Portada y crear
| | |
|---|---|
| **Origen** | R3, R5 |
| **Descripción** | Partidas abiertas y en juego; crear una partida. |
| **Criterios de aceptación** | "Jugar contra Sabela" e "Iria 1 – 0 Xoel"; no aparecen las partidas terminadas ni las canceladas. Nombre `x`, `<script>...` o `nombre[]`: "El nombre debe tener de 3 a 20 letras, cifras o espacios.". `Martiño`: "Partida n.º 6", "Esperando rival, Martiño" y "Enlace de invitación a la partida n.º 6" (el enlace no lleva clave). |

### RF-03. Quién mira
| | |
|---|---|
| **Origen** | R4, R6 |
| **Descripción** | La misma partida, vista por A, por B y por un espectador. |
| **Criterios de aceptación** | La 6 sin clave, con la clave de B (aún no existe) o con `clave[]`: el formulario "Unirse a la partida". La 4 sin clave: "Iria 1 – 0 Xoel", "Ronda en juego" y **no** aparece «Tijera» (la jugada pendiente de Iria). Con la clave de Iria: "Has elegido ✌️ Tijera. Esperando a Xoel". Con la de Xoel: "Iria ya ha elegido. Elige tú:" y los tres botones. La 1: "🏆 Gana Uxía por 3 a 1.". `partida.php` sin id, con `abc`, `999` o `id[]`: la portada. |

### RF-04. Unirse
| | |
|---|---|
| **Origen** | R5, R11 |
| **Descripción** | El segundo jugador; un tercero no puede. |
| **Criterios de aceptación** | Sin nombre o con `<script>`: el aviso del nombre. `MARTIÑO`: "Elige un nombre distinto del de tu rival.". `Noa`: "Martiño 0 – 0 Noa", "Ronda 1", "Martiño todavía está pensando. Elige tú:". Después, `Roi`: "Eso no se puede hacer ahora en esta partida." y Roi no aparece. Un POST sin ningún botón: "Operación no válida.". |

### RF-05. Jugar y resolver la ronda
| | |
|---|---|
| **Origen** | R6, R7, R8 |
| **Descripción** | Una jugada por ronda; la ronda se resuelve con la segunda jugada, en la misma petición. |
| **Criterios de aceptación** | Jugar sin clave: "Solo los dos jugadores pueden jugar.". `lagarto` o `jugar[]`: "Elige piedra, papel o tijera.". Martiño juega piedra: "Has elegido ✊ Piedra. Esperando a Noa"; juega otra vez: "Ya has jugado esta ronda: espera a tu rival."; Noa ve "Martiño ya ha elegido" y el espectador no ve «Piedra». Noa juega tijera: "Martiño 1 – 0 Noa", "Ronda 2". Papel y papel: "Empate", "Ronda 3". Tras tres rondas más: "🏆 Gana Martiño por 3 a 1." y jugar otra vez da "Eso no se puede hacer ahora en esta partida.". Xoel juega piedra en la 4: "Iria 1 – 1 Xoel". |

### RF-06. Abandonar, recarga y clasificación
| | |
|---|---|
| **Origen** | R9, R10 |
| **Descripción** | Abandono con o sin rival; recarga automática de quien espera; clasificación. |
| **Criterios de aceptación** | La 3 con la clave de Sabela lleva `http-equiv="refresh" content="3"` y "Cancelar la partida"; sin clave, ni lo uno ni lo otro. La 4: con recarga para el espectador y sin ella para Iria, que tiene que elegir. Abandonar la 3 sin clave o con la clave de B: "Solo los dos jugadores pueden abandonar la partida."; con la de Sabela: "Partida cancelada antes de empezar.". Xoel abandona la 4: "Xoel ha abandonado: gana Iria.". Clasificación: Martiño 1 de 1, Iria 1 de 1, Breixo 1 de 2, Noa 0 de 1; Sabela y Roi no aparecen. |

---

## 2. Requisitos no funcionales

| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8 y MariaDB (XAMPP), tablas InnoDB; PDO, excepciones y consultas preparadas; sin `$_SESSION` ni JavaScript. | Tema 4 |
| RNF-02 | El estado de la partida se lee siempre de la base de datos; el transitorio no se guarda nunca. | R2 |
| RNF-03 | La jugada pendiente de un jugador no sale en ninguna página que no sea la suya. | R6 |
| RNF-04 | Cada transición es una transacción que bloquea la fila de la partida: dos jugadas simultáneas no se pierden. | R8 |
| RNF-05 | Después de cada transición se redirige (recargar no repite la jugada). | R11 |
| RNF-06 | Todo lo que llega se valida y toda la salida se escapa; sin conexión, página de error. | R11 |
| RNF-07 | El diagrama y las tablas se entregan en PDF junto al código y al script SQL, en el repositorio privado de GitHub del alumno (carpeta `TEMA-04`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Tiempo límite para elegir.
- Revancha.
- Más jugadas.
