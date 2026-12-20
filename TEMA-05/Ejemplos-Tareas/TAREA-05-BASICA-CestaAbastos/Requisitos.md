# Requisitos — TAREA-05 (BÁSICA): Cesta de la compra de la Praza de Abastos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los criterios de aceptación se
encadenan: cada uno parte de la cesta como la deja el anterior, empezando con una sesión nueva (navegador
privado o sin la cookie `PHPSESSID`).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Sesión | Datos que el servidor guarda para cada navegador (`$_SESSION`), identificado por la cookie `PHPSESSID`. |
| Cesta | `$_SESSION['cesta']`: array `id del producto => cantidad`. |
| Línea | Cada producto distinto de la cesta. "3 productos" son 3 líneas, sea cual sea la cantidad de cada una. |
| Unidad de venta | `kg`, `unidad` o `docena`: en qué se mide la cantidad y a qué se refiere el precio. |
| Paso | Cantidad mínima en la que se puede aumentar o disminuir un pedido: 0,25 para `kg`, 1 para `unidad` y `docena`. |
| Mensaje flash | Mensaje que se guarda en la sesión para la página siguiente y se borra en cuanto se muestra. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita la acción. |
| IVA incluido | El precio ya lleva el IVA: base = total / 1,04 e IVA = total − base. |

---

## 1. Requisitos funcionales

### RF-01. Mostrar el catálogo
| | |
|---|---|
| **Origen** | R1, R2, R6 |
| **Descripción** | `index.php` muestra los 7 productos de la constante del catálogo en una tabla, cada uno con su formulario POST (id oculto, cantidad y botón **Añadir**). |
| **Criterios de aceptación** | Sale *Manzana reineta del Morrazo* con `2,40 € / kg` y máximo `10,00 kg`; *Huevos camperos* con `3,90 € / docena` y `5 docenas`; *Lechuga de Cangas* con `6 unidades`. El campo de cantidad de la manzana tiene `step="0.25"` y el de los huevos `min="1"`. La cabecera dice `Tu cesta: vacía`. |

### RF-02. Mensajes flash
| | |
|---|---|
| **Origen** | R3, R4 |
| **Descripción** | Los mensajes se guardan en la sesión antes de redirigir, la cabecera común los muestra y se borran. |
| **Criterios de aceptación** | Después de añadir un producto se ve "Añadido a la cesta: ..."; al recargar (F5) o volver a pedir `index.php`, el mensaje ya no aparece. |

### RF-03. Añadir a la cesta
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | Con un id y una cantidad válidos, la cantidad se suma en `$_SESSION['cesta']`, se deja un mensaje y se redirige a `index.php`. |
| **Criterios de aceptación** | Añadir `1,5` de manzana → "Añadido a la cesta: 1,50 kg de Manzana reineta del Morrazo." y `Tu cesta: 1 producto, 3,60 €`. Volver a pedir `index.php` sigue mostrando `3,60 €` (F5 no repite la acción). Añadir `2` de huevos → `2 productos, 11,40 €`; `0.75` de pimientos → `3 productos, 16,50 €`; `0,5` de manzana → la manzana pasa a 2,00 kg y la cabecera dice `3 productos, 17,70 €`. |

### RF-04. Validar la cantidad
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Reglas de la tabla de R5. Con un error, la cesta no cambia y se muestra el mensaje. |
| **Criterios de aceptación** | Con la cesta de RF-03 (17,70 €): patata `0` o `-1` → "La cantidad debe ser mayor que 0."; patata `0,3` → "La cantidad de Patata gallega debe ser múltiplo de 0,25 kg."; `abc`, vacío, sin campo `cantidad`, `cantidad[]=1` o `<script>alert(1)</script>` → "Escribe la cantidad con un número (por ejemplo, 1,5)." (y el `<script>` no aparece en la página); huevos `1.5` → "... múltiplo de 1 docena."; pimientos `2,5` → "Como máximo se pueden pedir 3,00 kg de Pimientos de Padrón (ya tienes 0,75 kg en la cesta)."; pan `5` → "Como máximo se pueden pedir 4 unidades de Pan de Cea.". En todos los casos la cabecera sigue diciendo `3 productos, 17,70 €`. Patata `25` (justo el máximo) se acepta (`4 productos, 47,70 €`) y después patata `0,25` da "... (ya tienes 25,00 kg en la cesta).". |

### RF-05. Validar el producto
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | El id oculto se valida como entero que existe en el catálogo. |
| **Criterios de aceptación** | `id` = `abc`, `99`, `0`, `2.5`, `id[]=1` o un POST sin `id` → "Ese producto no está en el catálogo.", sin avisos de PHP y sin cambiar la cesta. |

### RF-06. Ver la cesta
| | |
|---|---|
| **Origen** | R6, R7 |
| **Descripción** | `cesta.php` muestra cada línea (producto, cantidad, precio, subtotal), el total y el IVA incluido desglosado. |
| **Criterios de aceptación** | Con manzana 2 kg, huevos 2 docenas, pimientos 0,75 kg y patata 25 kg: `2,00 kg` → `4,80 €`, `2 docenas` → `7,80 €`, `0,75 kg` → `5,10 €`, `25,00 kg` → `30,00 €`; total `47,70 €`, base imponible `45,87 €`, `IVA (4 %)` `1,83 €`. Con la cesta vacía: "La cesta está vacía.". |

### RF-07. Cambiar la cantidad y quitar una línea
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Formulario POST por línea con el id oculto, la nueva cantidad y los botones **Cambiar** y **Quitar**; al terminar, redirección a `cesta.php`. |
| **Criterios de aceptación** | Quitar la patata → "Patata gallega ya no está en la cesta." y `3 productos, 17,70 €`. Cambiar los pimientos a `1,25` → "Pimientos de Padrón: ahora llevas 1,25 kg.", subtotal `8,50 €`, `21,10 €`. Cambiarlos a `3,5` → "Como máximo se pueden pedir 3,00 kg de Pimientos de Padrón." (sin "ya tienes": la cantidad sustituye a la anterior); a `0` → "mayor que 0"; la manzana a `1,1` → "múltiplo de 0,25 kg". Cambiar o quitar con `id` `5` (no está en la cesta), `abc`, `id[]=1` o sin `id` → "Ese producto no está en la cesta.". Quitar los huevos → `2 productos, 13,30 €` (base `12,79 €`, IVA `0,51 €`). |

### RF-08. Vaciar la cesta y confirmar el pedido
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | **Confirmar pedido** asigna el siguiente número de la sesión, lo muestra con el total y vacía la cesta; **Vaciar la cesta** la deja vacía. Todo por POST con redirección. |
| **Criterios de aceptación** | Con la cesta de 13,30 €, confirmar → "Pedido nº 1 confirmado: 13,30 €. Pasa a recogerlo por el puesto.", `Tu cesta: vacía` y "La cesta está vacía."; recargar no muestra otra vez el mensaje ni confirma otro pedido. Confirmar con la cesta vacía → "La cesta está vacía: añade algún producto antes de confirmar el pedido." (no gasta número). Añadir 2 panes y confirmar → "Pedido nº 2 confirmado: 7,00 €.". Añadir 3 lechugas (`3,30 €`) y vaciar → "Has vaciado la cesta." y `Tu cesta: vacía`. Un POST con `accion` = `borrar-todo`, `accion[]=vaciar` o sin `accion` → "Acción no válida." y la cesta no cambia. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2; funciona en XAMPP o con `php -S`. Sin base de datos y sin Composer. | Enunciado |
| RNF-02 | El estado (cesta, mensajes flash, contador de pedidos) se guarda **solo** en `$_SESSION`. | R3, R4, R9 |
| RNF-03 | `session_start()` al principio de cada página, antes de cualquier salida; la cookie de sesión es `httponly` y `samesite=Lax`. | R3 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | El catálogo, los pasos de cada unidad y el IVA son constantes de `config.php`: cambiar un precio o un máximo no obliga a tocar el resto del código. | R1, R7 |
| RNF-05 | Las funciones auxiliares (`e()`, `flash()`, `leerFlash()`, `cantidadValida()`, `totalCesta()`, formatos...) están en `funciones.php` y no escriben nada. | Organización |
| RNF-06 | La cabecera común (resumen de la cesta y mensajes) está en un solo fichero que incluyen las dos páginas. | R3 |
| RNF-07 | En cada página, primero la lógica (y las redirecciones) y después el HTML. | PRG |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-08 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`). | Seguridad |
| RNF-09 | Se valida en el servidor todo lo que llega: el id oculto contra el catálogo (y contra la cesta al cambiar o quitar), la cantidad y la acción. Los límites del `input type="number"` no bastan. | R5, R8, R9 |
| RNF-10 | Las acciones que cambian la cesta van por POST y terminan con `header('Location: ...')` + `exit`. | R5, R8, R9 |
| RNF-11 | La aplicación no produce avisos ni errores de PHP con ninguna entrada (arrays en lugar de textos, campos que faltan...). Pedir directamente `cabecera.php` no muestra errores. | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Estilos en un `estilos.css` propio; los mensajes de éxito, error y aviso se distinguen por el color. | R4 |
| RNF-13 | Importes con dos decimales, coma decimal, punto de miles y `€`; cantidades por kg con dos decimales. | R6 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Token CSRF en los formularios POST.
- Historial de los pedidos confirmados en la sesión.
- Caducidad de la cesta por inactividad.
- Varios tipos de IVA y desglose por tipo.
- Guardar los pedidos en una base de datos (el contador de la sesión vuelve a 1 en cada navegador).
