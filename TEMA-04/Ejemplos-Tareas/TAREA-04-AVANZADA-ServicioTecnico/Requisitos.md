# Requisitos — TAREA-04 (AVANZADA): Servicio técnico

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R11) del que procede cada uno. Los criterios de aceptación usan
los datos de [`taller.sql`](taller.sql) recién ejecutado y se aplican en el orden en que están escritos.

## Glosario

| Término | Significado |
|---|---|
| Reparación | Un equipo que entra en el taller. Su estado es la columna `estado`. |
| Presupuesto | Diagnóstico, mano de obra y piezas del catálogo; su total se calcula en la consulta. |
| Versión | Contador de transiciones de una reparación: dice si una página está anticuada. |
| Evento interno | *HayPiezas*: lo genera el programa cuando sube el stock; no llega de ningún formulario. |
| Historial | Una fila por transición: estado anterior, estado nuevo, evento y nota. |

---

## 1. Requisitos funcionales

### RF-01. Diseño con el autómata
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | Diagrama, tablas, `transitar()` y botones generados desde la tabla. |
| **Criterios de aceptación** | La ficha de una reparación *Reparada* solo ofrece *Entregar*; la de una *Entregada* o *Anulada* no tiene el apartado "Operaciones". |

### RF-02. Listado y ficha
| | |
|---|---|
| **Origen** | R3, R4 |
| **Descripción** | Contadores por estado, filtro, ficha con total e historial. |
| **Criterios de aceptación** | "Todas (8)", "Recibida (1)", "Presupuestada (2)", "Esperando piezas (1)". `?estado=2`: Martiño Lago y Xoel Pazos, sin Sabela Outeiro; `?estado=abc`, `estado[]` o `9`: todas. Ficha 2: "79,90 €", "Recibida → Presupuestada". `reparacion.php` sin id, con `abc`, `999` o `id[]`: el listado. |

### RF-03. Alta
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Validación, transacción y redirección a la ficha. |
| **Criterios de aceptación** | Cliente `X`, teléfono `123`, sin equipo: "El nombre del cliente debe tener entre 3 y 80 letras.", "El teléfono debe tener 9 cifras...", "Indica el equipo..."; una avería `<script>...` se conserva escapada. Uxía O'Neill, `698 765 432`: "Reparación n.º 9", "698765432", "— → Recibida"; el listado pasa a "Todas (9)". |

### RF-04. Transiciones sencillas
| | |
|---|---|
| **Origen** | R6, R9 |
| **Descripción** | Terminar, entregar (cobro exacto) y anular (motivo). |
| **Criterios de aceptación** | *Terminar* la 5: "En reparación → Reparada". Cobrar `60`, `<script>` o `cobrado[]` por la 6: "El importe cobrado debe ser 64,00 €."; `64,00`: "Reparada → Entregada", "Cobrado: 64,00 €". Anular la 1 con el motivo `no`: "Escribe el motivo de la anulación (de 5 a 200 caracteres)."; con un motivo válido: "Recibida → Anulada" (el motivo, escapado). |

### RF-05. Páginas anticuadas y eventos imposibles
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | Versión, eventos que el estado no admite y eventos que no pueden llegar de un formulario. |
| **Criterios de aceptación** | Anular la 5 con `version=3` después de terminarla: "La reparación ha cambiado desde que abriste la página: revisa cómo está ahora.". *Terminar* la 5 otra vez: "Una reparación «Reparada» no admite la operación «Terminar».". *Anular* la 7: "Una reparación «Entregada» no admite la operación «Anular».". `evento=4` (interno), `evento=1`, `abc`, `evento[]`, sin `version` o con `version[]`: "Operación no válida.". |

### RF-06. Presupuesto y aceptación
| | |
|---|---|
| **Origen** | R7, R8 |
| **Descripción** | Presupuesto con piezas; al aceptar, según el stock. |
| **Criterios de aceptación** | En la 9: sin diagnóstico y `abc`: los dos errores; `600`: error de mano de obra; pieza `99`, 9 unidades o un array: "De cada pieza del catálogo se pueden usar de 0 a 5 unidades."; todo a 0: "El presupuesto no puede ser de 0 euros...". 25 € y una pasta térmica: "Presupuesto guardado: 31,50 €."; rehecho con 25,5 € y tres SSD: "175,20 €". *Aceptar* con la versión del primer presupuesto: "La reparación ha cambiado...". *Aceptar* la 2: "Presupuestada → En reparación"; la 9: "faltan piezas (Disco SSD 500 GB)"; la 4: "faltan piezas (Memoria RAM 8 GB)". |

### RF-07. Almacén y evento interno
| | |
|---|---|
| **Origen** | R10, R9 |
| **Descripción** | Entrada de mercancía; las reparaciones que esperan empiezan solas, por orden. |
| **Criterios de aceptación** | Cantidad `0` o `<script>`: "La cantidad debe ser un número entero entre 1 y 50."; pieza `99` o `pieza[]`: "Esa pieza no existe.". Entran 2 RAM: "Una reparación que esperaba piezas ha pasado a «En reparación»." (la 3; la 4 necesita 2 y queda 1). Entra una fuente: "Ninguna reparación ha dejado de esperar.". Entra 1 RAM: pasa la 4. Anular la 2 (en reparación): "Reparación anulada. Con las piezas devueltas, una reparación que esperaba ha pasado a «En reparación»." (la 9) y el SSD queda a 0. Al final: "Esperando piezas (0)", "En reparación (3)", "Anulada (3)". |

---

## 2. Requisitos no funcionales

| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8 y MariaDB (XAMPP), tablas InnoDB; acceso con PDO, excepciones y consultas preparadas; sin `$_SESSION`. | Tema 4 |
| RNF-02 | El estado de una reparación se lee siempre de la base de datos, nunca de la petición. | R2 |
| RNF-03 | Cada transición es una transacción que bloquea la fila de la reparación; si falla algo, no cambia nada. | R6 |
| RNF-04 | El stock no puede quedar negativo ni repartirse dos veces, aunque dos peticiones lleguen a la vez. | R8 |
| RNF-05 | Después de un alta o de una entrada de mercancía se redirige (recargar no repite la operación). | R5, R10 |
| RNF-06 | Todo lo que llega se valida y toda la salida se escapa; sin conexión, página de error. | R11 |
| RNF-07 | El diagrama y las tablas se entregan en PDF junto al código y al script SQL, en el repositorio privado de GitHub del alumno (carpeta `TEMA-04`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Estado *Sin reparación posible*.
- Búsqueda por cliente o teléfono.
- Tabla de eventos-estados en la base de datos.
