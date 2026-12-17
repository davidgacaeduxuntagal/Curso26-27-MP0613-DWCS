# Requisitos — TAREA-06 (BÁSICA): Lista de la compra del Bar Baio (htmx)

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y htmx**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R13) del que procede cada uno. Los criterios de aceptación se
encadenan: cada uno parte del estado en que lo deja el anterior, empezando sin el fichero `datos/lista.json`.
Las peticiones a `acciones.php` se hacen como las hace htmx (cabecera `HX-Request: true`) y, desde que existe el
token CSRF, con la cookie de sesión y la cabecera `X-CSRF-Token`.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Fragmento | Trozo de HTML (no una página entera) que devuelve `acciones.php` para que htmx lo meta en la página. |
| Destino (`hx-target`) | Elemento de la página donde htmx coloca el fragmento: `#lista`, `closest li` (el `<li>` más cercano)... |
| Intercambio (`hx-swap`) | Cómo se coloca: `beforeend` (al final, dentro), `outerHTML` (sustituye al elemento entero), `innerHTML` (sustituye su contenido). |
| Fuera de banda (OOB) | Elemento de la respuesta con `hx-swap-oob="true"`: sustituye al elemento de la página con el mismo `id`, además del intercambio principal. |
| `responseHandling` | Configuración de htmx que dice, según el código HTTP, si la respuesta se intercambia y si cuenta como error. |
| Token CSRF | Valor secreto de la sesión que la página manda en cada petición (`X-CSRF-Token`) para demostrar que viene de ella. |
| Bloqueo | `flock()`: `LOCK_SH` (compartido, para leer) o `LOCK_EX` (exclusivo, para leer-cambiar-guardar). |

---

## 1. Requisitos funcionales

### RF-01. Ver la lista
| | |
|---|---|
| **Origen** | R1, R2, R3, R4 |
| **Descripción** | `index.php` dibuja con PHP el formulario, la caja de errores, el contador y una fila por producto (con `htmlFila()`), leyendo `datos/lista.json` o, si no existe, `datos/lista-inicial.json`. |
| **Criterios de aceptación** | Sin `datos/lista.json`: la página carga `js/htmx.min.js`; el desplegable tiene `kg`, `l`, `unidades` y `cajas`; la lista tiene `<li id="producto-1">` … `<li id="producto-5" class="comprado">` con «Pan de Cea» (4 unidades), «Pementos de Padrón» (2 kg), «Leite» (12 l), «Estrella Galicia» (3 cajas) y «Polbo» (1,5 kg; tachado y sin botón «Comprado»); el contador dice «Quedan **4** productos por comprar.»; `<div id="errores" role="alert"></div>` está vacía. `index.php?accion=x&producto[]=1&id[]=2` muestra lo mismo, sin avisos. |

### RF-02. Añadir productos
| | |
|---|---|
| **Origen** | R5, R7 |
| **Descripción** | `POST acciones.php?accion=anadir` valida el producto, la cantidad y la unidad, añade el producto al final y responde con su fila, el contador y la caja de errores vacía (los dos últimos con `hx-swap-oob`). |
| **Criterios de aceptación** | «Grelos», `3`, `kg` → 200 con `<li id="producto-6">` («Grelos», «3 kg»), sin `<!DOCTYPE` ni `<form`; se crea `datos/lista.json` con `"siguienteId": 7`. «Pan de millo», `0.5`, `unidades` → «0,5 unidades». «Té», `999`, `cajas` y «Cebolas de Betanzos para tortilla do bar» (40 caracteres), `2.25`, `kg` → se añaden («2,25 kg»). `"  Queixo   de Arzúa  "` (con espacios de sobra y un tabulador entre «de» y «Arzúa»), `1,5`, `kg` → «Queixo de Arzúa», «1,5 kg». «Ovos», `1,234` → «1,23 unidades». La respuesta trae `<p id="contador" hx-swap-oob="true">Quedan <strong>N</strong> productos por comprar.</p>` y `<div id="errores" role="alert" hx-swap-oob="true"></div>`. |

### RF-03. Errores de validación (422)
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | Si algún campo no vale, la respuesta es 422 con todos los mensajes en la caja de errores y las cabeceras `HX-Retarget: #errores` y `HX-Reswap: outerHTML`; la lista no cambia. |
| **Criterios de aceptación** | «x», `0`, `docenas` → 422 con `<div id="errores" role="alert"><ul><li>El producto tiene que tener entre 2 y 40 caracteres.</li><li>La cantidad tiene que ser un número mayor que 0 y no mayor que 999.</li><li>Elige la unidad en la lista: kg, l, unidades, cajas.</li></ul></div>`, sin ningún `<li id=` ni `hx-swap-oob`. También 422 (y nada nuevo en la lista) con: producto `"   "`, `"  T  "`, de 41 caracteres, `producto[]`, bytes que no son UTF-8 o sin producto; cantidad `0`, `-1`, `1000`, `999.01`, `0.001`, `abc`, vacía, `1e999`, `NAN`, `2,5,0`, `cantidad[]` o sin cantidad; unidad `docenas`, `KG`, vacía, `unidad[]` o sin unidad; sin ningún campo. |

### RF-04. Contador
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `htmlContador()` cuenta los productos sin comprar; la página lo pinta y cada respuesta correcta lo trae fuera de banda. |
| **Criterios de aceptación** | 4 sin comprar → «Quedan <strong>4</strong> productos por comprar.»; 1 → «Queda <strong>1</strong> producto por comprar.»; todos comprados → «¡Ya está todo comprado!»; sin productos → «La lista está vacía.». |

### RF-05. Marcar como comprado
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | `POST acciones.php?accion=comprar` con el `id` (de `hx-vals`) marca el producto y responde con su fila tachada. |
| **Criterios de aceptación** | `id=1` → `<li id="producto-1" class="comprado">` sin `accion=comprar` y con el contador una unidad más bajo; otra vez `id=1` → la misma fila y el mismo contador. `id` = `abc`, `999`, `0`, `1.5`, vacío, `<script>`, `id[]=3` o sin `id` → 422 con «Ese producto ya no está en la lista (quizá lo ha borrado otro compañero): recarga la página.» en la caja de errores (`HX-Retarget: #errores`). En la página, cada fila sin comprar tiene `hx-post="acciones.php?accion=comprar" hx-vals='{"id": N}'` y `hx-target="closest li" hx-swap="outerHTML"`. |

### RF-06. Borrar
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `DELETE acciones.php?accion=borrar&id=N` (htmx pone el `id` de `hx-vals` en la URL) quita el producto y responde sin fila. |
| **Criterios de aceptación** | `&id=2` → 200 sin ningún `<li`, con el contador (`Quedan <strong>9</strong>…` si había 10) y la caja de errores vacía; otra vez `&id=2` → 422 con el mensaje de RF-05; `&id=abc`, `&id[]=3`, `&id=-4` o sin id → 422. Después, la página ya no tiene `producto-2`. Cada botón «Borrar» lleva `hx-confirm="¿Borrar «Pan de Cea» de la lista?"` (con el nombre escapado) y `hx-swap="outerHTML swap:300ms"`. |

### RF-07. Quitar los comprados
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `POST acciones.php?accion=quitar-comprados` deja solo los productos sin comprar y responde con todas sus filas. |
| **Criterios de aceptación** | Con 1 y 5 comprados: la respuesta tiene las filas de los demás, ninguna `class="comprado"` ni `producto-1"`/`producto-5"`, y el contador; repetirla da lo mismo. Si se compra todo y se quitan los comprados: respuesta sin filas y «La lista está vacía.»; la página muestra `<ul id="lista">` vacía y ese contador; al añadir «Grelos», «Queda <strong>1</strong> producto por comprar.». |

### RF-08. Token CSRF
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | Todas las peticiones a `acciones.php` deben traer en `X-CSRF-Token` el token de la sesión, que la página pone en `hx-headers` del `<body>`. |
| **Criterios de aceptación** | La página contiene `<body hx-headers='{"X-CSRF-Token": "…64 caracteres hexadecimales…"}'>`. Añadir, comprar, borrar o quitar los comprados sin la cabecera, con un token de 64 ceros o sin la cookie de sesión → **403** con «La sesión ha caducado o la petición no es válida: recarga la página.» en la caja de errores (`HX-Retarget: #errores`) y nada cambia. `<meta name="htmx-config">` tiene las reglas `{"code": "422", "swap": true, "error": true}` y `{"code": "403", "swap": true, "error": true}`. |

### RF-09. Peticiones no válidas
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | Lo que no es una de las cuatro acciones responde 400 «Petición no válida.» sin cambiar nada. |
| **Criterios de aceptación** | `GET acciones.php`, `GET acciones.php?accion=anadir&producto=Leite…`, `GET acciones.php?accion=comprar&id=3`, `POST acciones.php`, `POST acciones.php?accion=borrar&id=1`, `POST acciones.php?accion[]=anadir`, `PUT acciones.php?accion=anadir` y `DELETE acciones.php?accion=comprar&id=1` → 400. |

### RF-10. Escapar lo que escribe la gente
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | Todo lo que ha escrito alguien se escapa en la página y en los fragmentos. |
| **Criterios de aceptación** | El producto `<script>alert(1)</script>` se guarda y se ve como `&lt;script&gt;alert(1)&lt;/script&gt;` (también dentro de `hx-confirm`); `<b hx-get="/x">Viño</b>` se ve como texto y en el HTML no aparece `hx-get="/x"`. |

### RF-11. En el navegador (htmx)
| | |
|---|---|
| **Origen** | R5, R6, R9 |
| **Descripción** | Lo que hace htmx en la página (no lo pueden comprobar las pruebas automáticas). |
| **Criterios de aceptación** | Al añadir, la fila aparece al final (poco a poco), el formulario se vacía y el contador cambia, sin recargar la página. Con un error, los mensajes salen en la caja roja y el formulario **conserva** lo escrito; la caja desaparece con la siguiente acción correcta. «Borrar» y «Quitar los comprados» piden confirmación; la fila borrada se desvanece en 300 ms. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y **htmx 2.0.11** en `js/htmx.min.js` (copia local, sin CDN); funciona con `php -S localhost:8000` o en XAMPP. Sin Composer, sin base de datos. | Enunciado |
| RNF-02 | **Sin JavaScript propio**: ni ficheros `.js` (salvo htmx) ni `<script>`, ni en la página ni en los fragmentos; solo el `hx-on::after-request` del formulario. | Enunciado |
| RNF-03 | `acciones.php` devuelve **fragmentos**, nunca la página entera. Los datos se cambian solo con POST o DELETE. | R5-R10, R13 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Unidades, límites y rutas son constantes de `config.php`. | R1 |
| RNF-05 | El HTML de una fila lo genera **una sola función** (`htmlFila()` con `parciales/fila.php`); el contador y la caja de errores, también (`htmlContador()`, `htmlErrores()`), en la página y en las respuestas. | R4, R7 |
| RNF-06 | La configuración de `responseHandling` está explicada en un comentario o en el README. | R6 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | Todo texto que se escribe en la página o en un fragmento pasa por `htmlspecialchars()` (función `e()`). | R13 |
| RNF-08 | Se valida en el servidor el tipo y el valor de cada parámetro (`is_string`, `filter_var`, `in_array(..., true)`); los atributos `required` y `maxlength` del formulario no bastan. | R5, R8, R9 |
| RNF-09 | Token CSRF en la sesión, comprobado con `hash_equals()` en cada petición antes de hacer nada. `HX-Request` no se usa como medida de seguridad. | R11 |
| RNF-10 | Leer-cambiar-guardar con el fichero bloqueado en exclusiva todo el tiempo; leer, con `LOCK_SH`. | R2, R12 |
| RNF-11 | Ningún aviso ni error de PHP con ninguna entrada; los errores no muestran mensajes técnicos. | R13 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Diseño para el móvil (`viewport`, botones grandes) en un `estilos.css` propio; los comprados, tachados; la caja de errores con `role="alert"`, oculta mientras está vacía. | R3 |
| RNF-13 | Animaciones solo con CSS y las clases de htmx (`htmx-added`, `htmx-swapping`). Un aviso `<noscript>` si no hay JavaScript. | R9 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad, con `datos/lista-inicial.json` y **sin** `datos/lista.json`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Funcionar sin JavaScript (PRG + mensajes flash).
- Editar la cantidad en la fila (`hx-get` + `hx-put`).
- Volver a marcar un producto como pendiente.
- Refresco automático de la lista (`hx-trigger="every 30s"`).
- Indicador de carga (`hx-indicator`) y `hx-disabled-elt`.
- Usuarios con contraseña y roles (cocina / barra).
