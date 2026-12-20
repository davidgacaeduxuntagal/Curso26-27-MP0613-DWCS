# Requisitos — TAREA-04 (AVANZADA): Entradas del salón de actos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los criterios de aceptación usan
los datos de [`teatro.sql`](teatro.sql) recién ejecutado.

## Glosario

| Término | Significado |
|---|---|
| Función | Una representación de una obra en una fecha, con su precio. |
| Butaca | Un asiento de la sala, `fila-butaca` (por ejemplo `2-3`). La sala tiene 6 filas de 8. |
| Entrada | Una butaca vendida de una función: una fila de la tabla `entradas`. |
| Compra | Las entradas que se venden juntas a una persona, en una transacción. |
| Localizador | El id de la compra y una firma (`5-13F41E`) que solo sabe calcular el servidor. |

---

## 1. Requisitos funcionales

### RF-01. Diseño con el autómata
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | Diagrama, tablas y código que los sigue. |
| **Criterios de aceptación** | `estado=9`, `estado[]` o un evento que no se espera (*Anular* en ST4, *Comprar* sin estado) muestran la cartelera. |

### RF-02. Cartelera
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | Funciones por celebrar con sus butacas libres. |
| **Criterios de aceptación** | "Luces de bohemia" con "45 de 48", "La casa de Bernarda Alba" con "2 de 48" y "6,50 €", "Entradas agotadas" en "Monólogos de ciencia"; "Cuento de Navidad" (ya celebrada) no aparece. |

### RF-03. Elegir función y butacas
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Plano de la sala y validación de la selección. |
| **Criterios de aceptación** | `elegir=1`: "ESCENARIO", "quedan 45 butacas". `elegir=3` o `4`: "«…» ya no está a la venta."; `99`, `abc` o `elegir[]`: "Esa función no existe.". *Continuar* sin butacas, con 7, con `7-1`, `1-9`, repetidas, sin ser un array o con `<script>`: "Marca entre 1 y 6 butacas de la sala." (sin `<script>` en la página). Con `1-4` (vendida): "Alguna de las butacas marcadas se acaba de vender: elige otras.". |

### RF-04. Datos del comprador
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Resumen, formulario pegajoso y *Volver*. |
| **Criterios de aceptación** | Con `2-4` y `2-3`: "fila 2, butaca 3 · fila 2, butaca 4", "10,00 €", "2 × 5,00 €". *Volver*: el plano con casillas marcadas. Nombre `X` y correo `no-es-un-correo`: "El nombre debe tener entre 3 y 80 letras." y "Escribe un correo electrónico válido.", con lo escrito en los campos. |

### RF-05. Compra
| | |
|---|---|
| **Origen** | R6, R7 |
| **Descripción** | Transacción con la compra y sus entradas; justificante con localizador. |
| **Criterios de aceptación** | Breixo Varela compra `2-3` y `2-4`: "Compra realizada", "5-13F41E", "10,00 €". Otro comprador que tenía `2-4` y `2-5`: "Otra persona acaba de comprar alguna de esas butacas: no se ha cobrado nada." y el plano con "quedan 43 butacas" (la `2-5` sigue libre). Comprar las dos últimas de la función 2: "7-DE31E4", "13,00 €"; la función pasa a agotada. |

### RF-06. Consultar y anular
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Con localizador y correo; anular si la función no se ha celebrado. |
| **Criterios de aceptación** | `5-13f41e` (en minúsculas) y `BREIXO@example.com`: "Tu compra". Otro correo, `5-000000`, `999-ABCDEF`, `<script>` o arrays: "No hay ninguna compra con ese localizador y ese correo.". `4-906849` y *Anular*: "La función ya se ha celebrado: la compra no se puede anular.". Anular la 5: "Compra anulada: vuelven a estar libres 2 butacas de «Luces de bohemia»." y "45 de 48". |

### RF-07. Estado recibido
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Las variables del estado se contrastan con la base de datos en cada petición. |
| **Criterios de aceptación** | ST2 con la función 3 (agotada), con `<script>` o con `funcion[]`; ST3 con `2-3,9-9` o con `butacas[]`; ST2 con la función 2 después de agotarse; ST5 con una compra ya anulada o sin localizador: "La función ya no está a la venta o los datos recibidos no son válidos." y la cartelera. |

---

## 2. Requisitos no funcionales

| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8 y MariaDB (XAMPP); acceso con PDO, excepciones y consultas preparadas; sin `$_SESSION`. | Tema 4 |
| RNF-02 | Todo el SQL está en `bd.php`; `index.php` solo tiene el autómata y el HTML. | R2 |
| RNF-03 | Una butaca no se puede vender dos veces aunque dos compras lleguen a la vez: lo impide la clave primaria. | R6 |
| RNF-04 | Una compra se hace entera o no se hace (transacción). | R6 |
| RNF-05 | Todo lo que llega se valida (también los campos ocultos) y toda la salida se escapa; sin conexión, página de error. | R9 |
| RNF-06 | El diagrama y las tablas se entregan en PDF junto al código y al script SQL, en el repositorio privado de GitHub del alumno (carpeta `TEMA-04`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Reserva temporal de butacas.
- Precios por fila.
- Patrón POST, redirección, GET después de comprar.
