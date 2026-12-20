# Requisitos — TAREA-05 (AVANZADA): Examen tipo test

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5 (parte 1)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R11) del que procede cada uno. Los criterios de aceptación se
aplican en el orden en que están escritos, en una misma sesión.

## Glosario

| Término | Significado |
|---|---|
| Estado | El del autómata del examen (portada, respondiendo, revisión, entregado). Está en `$_SESSION['estado']`. |
| Evento interno | *Tiempo*: lo genera el programa cuando se ha acabado el tiempo; no llega de ningún formulario. |
| Paso | Contador de transiciones de la sesión; dice si una página está anticuada. |
| Mensaje flash | Aviso que se guarda en la sesión y se muestra una sola vez, en la página siguiente. |

---

## 1. Requisitos funcionales

### RF-01. Diseño con el autómata
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | Diagrama, tablas y `transitar()` con el estado en la sesión. |
| **Criterios de aceptación** | Un evento que el estado no admite (*Empezar* con un examen en marcha, *Responder* en la revisión o con el examen entregado, un POST sin botón): "Eso no se puede hacer ahora." y la página del estado actual. |

### RF-02. Una página por estado
| | |
|---|---|
| **Origen** | R3, R4 |
| **Descripción** | Control de acceso por estado; `evento.php` redirige. |
| **Criterios de aceptación** | Sin examen, `pregunta.php`, `revision.php`, `resultado.php` y `evento.php` (GET) muestran la portada ("tiene 6 preguntas"). Con el examen empezado, `index.php` muestra "Pregunta 1 de 6". En la revisión, `pregunta.php` y `resultado.php` muestran "Revisión del examen". Entregado, `pregunta.php` muestra "Examen entregado". |

### RF-03. Empezar
| | |
|---|---|
| **Origen** | R5, R11 |
| **Descripción** | Nombre validado. |
| **Criterios de aceptación** | Nombre `x`, `nombre[]` o `<script>...`: "Escribe tu nombre (de 3 a 40 letras)." sin `<script>` en la página. `Uxía Rey` (con espacios alrededor): "Pregunta 1 de 6", "Examen de Uxía Rey". |

### RF-04. Responder y navegar
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Guardar la respuesta y pasar a la siguiente; ir a cualquier pregunta. |
| **Criterios de aceptación** | Opción `9`, `<script>` u `opcion[]`: "Marca una de las opciones o deja la pregunta en blanco.". Opción 1: "Pregunta 2 de 6". Ir a la 1: su opción aparece marcada. Ir a la `9`, a `abc` o con `ir[]`: "Esa pregunta no existe.". |

### RF-05. Revisar, entregar y corregir
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Revisión, confirmación de los blancos, nota y corrección. |
| **Criterios de aceptación** | Con las respuestas 1, 0, en blanco, 3, 0 y 0: tras la sexta, "Revisión del examen" y "Entregar aunque haya preguntas en blanco (1)". Entregar sin la casilla: "Tienes una pregunta en blanco: marca la casilla para entregar el examen así.". Con la casilla: "Uxía Rey, tu nota es 6,67", con aciertos, un fallo y una en blanco. *Hacer otro examen*: la portada. |

### RF-06. Tiempo límite
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Evento interno en la primera petición posterior a la hora de fin. |
| **Criterios de aceptación** | Con el examen empezado se ve "Te quedan 00:.." y la página lleva `http-equiv="refresh"`. Respondida bien la primera pregunta y pasado el tiempo, pedir `pregunta.php`: "Se ha acabado el tiempo: el examen se ha entregado con lo que tenías contestado.", nota "1,67" y "El examen se entregó solo al acabarse el tiempo.". En otro examen, pasado el tiempo, pulsar *Guardar y seguir*: el mismo aviso, nota "0,00" (la respuesta no cuenta) y **no** "Eso no se puede hacer ahora". |

### RF-07. Páginas anticuadas y cookie
| | |
|---|---|
| **Origen** | R9, R10 |
| **Descripción** | Contador `paso` y nombre recordado. |
| **Criterios de aceptación** | La portada trae el último nombre usado (`value="Antía"`). Un envío con `paso` antiguo, sin `paso` o con `paso[]`: "La página desde la que has enviado estaba anticuada..." y no cambia nada. |

---

## 2. Requisitos no funcionales

| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8 (XAMPP o `php -S`); sesiones y cookies; sin base de datos ni JavaScript. | Tema 5 |
| RNF-02 | El estado, las respuestas y la hora de fin están solo en la sesión: nada de eso viaja en la página. | R2, R8 |
| RNF-03 | El tiempo límite se cumple aunque el navegador no recargue la página. | R8 |
| RNF-04 | Después de cada POST se redirige (recargar no repite el envío). | R4 |
| RNF-05 | Cookie de sesión y cookie del nombre con `httponly` y `samesite`; identificador de sesión nuevo al empezar. | R5, R10 |
| RNF-06 | Todo lo que llega se valida (también la cookie) y toda la salida se escapa. | R11 |
| RNF-07 | El diagrama y las tablas se entregan en PDF junto al código, en el repositorio privado de GitHub del alumno (carpeta `TEMA-05`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Marcar preguntas para repasar.
- Orden aleatorio de las preguntas.
- Minuto de gracia.
