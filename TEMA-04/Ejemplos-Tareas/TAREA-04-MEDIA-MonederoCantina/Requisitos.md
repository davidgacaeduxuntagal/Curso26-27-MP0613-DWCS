# Requisitos — TAREA-04 (MEDIA): El monedero de la cantina

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R12) del que procede cada uno. Los criterios de aceptación usan
los datos de ejemplo de [`cantina.sql`](cantina.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Saldo | Dinero que el alumno tiene en el monedero (`DECIMAL(6,2)`, nunca negativo). |
| Stock | Unidades que quedan de un producto (`INT UNSIGNED`). |
| Movimiento | Fila de `movimientos`: una recarga (suma) o una compra (resta). El importe siempre es positivo. |
| Transacción | Grupo de sentencias que se confirman todas (`commit`) o no se confirma ninguna (`rollBack`). |
| Bloqueo de fila | `SELECT ... FOR UPDATE`: hasta el final de la transacción, nadie más puede modificar (ni bloquear) esas filas. |
| Excepción propia | Clase que hereda de `Exception` para un error del negocio (`SaldoInsuficienteException`...). |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita la operación. |

---

## 1. Requisitos funcionales

### RF-01. Listar el alumnado y los productos
| | |
|---|---|
| **Origen** | R2 |
| **Descripción** | `index.php` muestra el alumnado ordenado por nombre (nombre con enlace a `alumno.php?id=N`, curso y saldo) y los productos (nombre, precio y unidades). |
| **Reglas** | Saldos con dos decimales, coma y símbolo: `12,50 €`; un saldo 0 se destaca. Un producto sin unidades muestra "agotado". |
| **Criterios de aceptación** | Aparecen los 7 alumnos, el primero *Antía Fernández Rial* con *12,50 €*; *Brais Lorenzo Castro* y *Sabela Míguez Lago* tienen el saldo destacado (*0,00 €*). *Croissant* aparece como *agotado*. |

### RF-02. Ver la ficha de un alumno
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | `alumno.php?id=N` muestra nombre, curso, saldo y los 10 últimos movimientos (fecha `dd/mm/aaaa hh:mm`, concepto e importe con signo), del más reciente al más antiguo. |
| **Criterios de aceptación** | `alumno.php?id=4` (Iago, 14 movimientos) muestra *Saldo: 25,00 €*, primero *26/11/2026 11:08 — 1 × Empanada de atún — -1,90 €*, la recarga *+10,00 €* y como último el del *06/10/2026 08:32*; no aparecen los de septiembre. `alumno.php?id=1` muestra *2 × Napolitana de chocolate* (*-2,60 €*). `alumno.php?id=7` muestra "Todavía no hay movimientos". |

### RF-03. Comprobar el identificador
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Si el `id` de la URL no es válido o no existe el alumno (también en un POST), se redirige a `index.php?error=alumno`. |
| **Criterios de aceptación** | `alumno.php`, `?id=abc`, `?id=-3`, `?id=1.5`, `?id[]=1` y `?id=999` acaban en el listado con "Ese alumno no existe". `index.php?error=<script>alert(1)</script>` y `index.php?error[]=alumno` no muestran ningún aviso ni el texto del parámetro. |

### RF-04. Validar la recarga
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | El importe es obligatorio, numérico (se admite la coma decimal), con 2 decimales como máximo y entre 1,00 y 50,00 €. Si no es válido, no se toca la base de datos y el campo conserva lo escrito. |
| **Criterios de aceptación** | `abc` → "El importe debe ser un número, por ejemplo 10 o 7,50". `3,456` → "El importe puede tener como máximo 2 decimales". `-5`, `0,99` y `50,01` → "El importe debe estar entre 1,00 € y 50,00 €". Vacío o `importe[]=10` → "Escribe el importe de la recarga". `<script>alert(1)</script>` sale escapado en el campo. |

### RF-05. Recargar el monedero
| | |
|---|---|
| **Origen** | R6, R7 |
| **Descripción** | En una transacción, se suma el importe al saldo y se inserta el movimiento `recarga`. Después se redirige a `alumno.php?id=N&ok=recarga`. |
| **Criterios de aceptación** | Recargar `7,50` a Brais (id 2) muestra "Recarga anotada: tu saldo es ahora 7,50 €", el saldo *7,50 €* y el movimiento *+7,50 €*. Volver a pedir `alumno.php?id=2` no repite la recarga ni el mensaje. Recargar `50` a Iago deja *75,00 €*; recargar ` 1 ` (con espacios) a Xián deja *9,00 €*. |

### RF-06. Mensajes después de redirigir
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `ok` solo puede ser una clave de la lista fija (`recarga`, `compra`); cualquier otro valor se ignora. |
| **Criterios de aceptación** | `alumno.php?id=1&ok=<script>alert(1)</script>` y `alumno.php?id=1&ok[]=recarga` no muestran ningún mensaje ni el texto del parámetro. |

### RF-07. Validar la compra
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | El producto debe ser uno de la lista y la cantidad un entero de 1 a 5. Se muestran los dos errores a la vez; el formulario conserva el producto elegido y la cantidad. |
| **Criterios de aceptación** | Producto `999` y cantidad `0` → "Elige un producto de la lista" y "La cantidad debe ser un número entero entre 1 y 5". Lo mismo con `abc` / `6`, con `producto[]` / `cantidad[]` y con cantidad `2.5` (en este caso, con el producto 4 seleccionado). |

### RF-08. Comprar sin saldo suficiente
| | |
|---|---|
| **Origen** | R9, R10, R11 |
| **Descripción** | Si el total es mayor que el saldo, `comprar()` lanza `SaldoInsuficienteException`, se deshace la transacción y la página muestra el mensaje y propone recargar lo que falta (como mínimo 1,00). |
| **Criterios de aceptación** | Noa (id 5, 1,10 €) compra 1 *Bocadillo de tortilla* → "Saldo insuficiente: te faltan 1,40 €" y el importe de recarga propuesto *1,40*; después, la ficha sigue con *1,10 €*, la tortilla con *quedan 12* y sin ningún movimiento nuevo. Noa compra 1 *Napolitana* → "te faltan 0,20 €" y se propone *1,00*. Uxía (id 3, 4,00 €) compra 2 *Bocadillos de jamón* → "te faltan 1,60 €"; su saldo sigue en *4,00 €* y el jamón en *quedan 8*. |

### RF-09. Comprar sin unidades suficientes
| | |
|---|---|
| **Origen** | R9, R10, R11 |
| **Descripción** | Si no quedan unidades suficientes, `comprar()` lanza `SinStockException`, se deshace la transacción y la página muestra el mensaje y propone la cantidad que queda. |
| **Criterios de aceptación** | Antía (id 1) compra 3 *Zumos de naranja* (quedan 2) → "Solo quedan 2 unidades de Zumo de naranja" y la cantidad cambia a 2; su saldo sigue en *12,50 €* y el zumo en *quedan 2*. 2 *Empanadas de atún* → "Solo queda 1 unidad de Empanada de atún". 1 *Croissant* → "No quedan unidades de Croissant". |

### RF-10. Comprar
| | |
|---|---|
| **Origen** | R10, R7 |
| **Descripción** | En una sola transacción (con las filas bloqueadas por `FOR UPDATE`) se resta el stock, se resta el saldo y se inserta el movimiento `compra`. Después se redirige a `alumno.php?id=N&ok=compra`. |
| **Criterios de aceptación** | Antía compra 2 *Zumos de naranja* → "Compra anotada: tu saldo es ahora 10,10 €", movimiento *2 × Zumo de naranja -2,40 €* y el zumo pasa a *agotado*; una tercera compra de zumo → "No quedan unidades de Zumo de naranja" y el saldo sigue en *10,10 €*. Brais, después de recargar 7,50, compra 3 *Bocadillos de tortilla* → saldo exactamente *0,00 €* y la tortilla con *quedan 9*; si después intenta comprar un agua → "te faltan 0,80 €". |

### RF-11. Errores técnicos
| | |
|---|---|
| **Origen** | R1, R11 |
| **Descripción** | Un fallo de conexión o una `PDOException` durante una operación muestran un mensaje claro sin detalles técnicos; el detalle va al registro de errores. La transacción se deshace. |
| **Criterios de aceptación** | Con el servidor MySQL parado, cualquier página muestra "No se puede conectar con la base de datos..." sin usuario ni contraseña. Si se fuerza un error de la base de datos en una recarga (por ejemplo, un saldo que no cabe en `DECIMAL(6,2)`), se ve "No se ha podido hacer la recarga. Inténtalo de nuevo." y no se anota ningún movimiento. |

### RF-12. Resumen del monedero
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | La ficha muestra el total recargado y el total gastado (con el número de operaciones) agrupando por tipo, y el producto del que ha comprado más unidades (si hay empate, el primero por orden alfabético). |
| **Criterios de aceptación** | Iago: "Recargado: 40,00 € (3 recargas)", "Gastado: 15,00 € (11 compras)", "Lo que más compra: Café con leche (3 unidades)". Sabela: "Recargado: 0,00 € (0 recargas)" y sin "Lo que más compra"; tras recargar 5 € y comprar una *Pieza de fruta*: "(1 recarga)", "(1 compra)", "Pieza de fruta (1 unidad)" y saldo *4,50 €*. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MySQL / MariaDB; funciona en XAMPP o con `php -S`. | Módulo |
| RNF-02 | Acceso a la base de datos solo con **PDO**, con `ERRMODE_EXCEPTION` y `ATTR_EMULATE_PREPARES => false`. | R1 |
| RNF-03 | Sin `$_SESSION`: los datos pasan por GET y POST. | Enunciado |
| RNF-04 | Los datos de conexión están en `config.php`; el usuario es `gestor`, que solo tiene permisos sobre `cantina`. | R1 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Todo el SQL está en `monedero.php`; las páginas no contienen SQL. | R1 |
| RNF-06 | `recargar()` y `comprar()` hacen la transacción completa y comunican los problemas **lanzando excepciones**, no devolviendo textos ni códigos. | R6, R10 |
| RNF-07 | Las excepciones propias están en `excepciones.php` y heredan de `CantinaException`. | R9 |
| RNF-08 | En cada página, primero la lógica (y las redirecciones) y después el HTML. | R7 |
| RNF-09 | `declare(strict_types=1)` y tipos en los parámetros y en los valores de retorno. | Calidad |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-10 | Todas las sentencias con datos del usuario son consultas preparadas; nunca se concatenan datos en el SQL. | R1 |
| RNF-11 | Todo texto que se escribe en la página pasa por `htmlspecialchars()`. | Seguridad |
| RNF-12 | Las operaciones que modifican datos solo se hacen por POST. | R5, R8 |
| RNF-13 | Nunca se muestra al usuario el mensaje técnico de una excepción de la base de datos. | R11 |
| RNF-14 | La aplicación no produce avisos ni errores de PHP con ninguna entrada (`?id[]=1`, `importe[]=...`...). | Calidad |
| RNF-15 | Una compra que no se completa no cambia ni el saldo ni el stock ni los movimientos (`rollBack`). | R10 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | Un `estilos.css` propio y sencillo, sin CDN; los errores, junto a su formulario. | Enunciado |
| RNF-17 | Importes con coma decimal y `€`; fechas `dd/mm/aaaa hh:mm`. | Presentación |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-18 | El trabajo se entrega en el repositorio privado de GitHub del alumno, incluido `cantina.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Ventas del día por producto.
- Paginación de los movimientos.
- Devolución de una compra.
- Saldo máximo del monedero.
- Alta y edición de alumnos y productos.
