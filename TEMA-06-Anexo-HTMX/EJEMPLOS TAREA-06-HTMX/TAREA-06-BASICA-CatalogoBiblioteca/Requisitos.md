# Requisitos — TAREA-06 (BÁSICA): Catálogo de la biblioteca del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y htmx**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R11) del que procede cada uno. Los criterios de aceptación usan
los 42 libros de `datos/biblioteca.sql`; en orden de título, el 10.º es *El principito*, el 11.º *El programador
pragmático*, el 20.º *Learning PHP, MySQL & JavaScript*, el 21.º *Longa noite de pedra* y el último *Sempre en
Galiza*. Las peticiones «de htmx» llevan la cabecera `HX-Request: true`.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Filtros | Lo que llega en la URL: `q` (texto de búsqueda), `genero` y `pagina`. |
| Fragmento | Un trozo de HTML (sin `<html>` ni `<head>`) que el servidor devuelve a htmx para meterlo en la página. |
| `HX-Request` | Cabecera que htmx añade a todas sus peticiones (`true`). En PHP, `$_SERVER['HTTP_HX_REQUEST']`. |
| `HX-History-Restore-Request` | Cabecera que htmx añade (junto a `HX-Request`) cuando pide una URL para restaurar el historial: necesita la página entera. |
| Búsqueda activa | Los resultados cambian mientras se escribe, sin recargar la página. |
| Mejora progresiva | La página funciona sin JavaScript y htmx solo la mejora. |
| Comodines de `LIKE` | `%` (cualquier texto) y `_` (un carácter cualquiera). |

---

## 1. Requisitos funcionales

### RF-01. Página entera sin JavaScript
| | |
|---|---|
| **Origen** | R1, R2, R4 |
| **Descripción** | `index.php` crea la base de datos si hace falta, valida los filtros y pinta el buscador (formulario GET) y los resultados. |
| **Criterios de aceptación** | Sin parámetros: «42 libros.», la tabla empieza por *A esmorga* y termina en *El principito* (sin *El programador pragmático*), el campo `q` tiene `value=""` y `maxlength="50"`, el desplegable tiene «Todos los géneros» y los cuatro géneros, ninguno `selected`. *Harry Potter y la piedra filosofal* aparece con «prestados». |

### RF-02. Buscar por título o autor y por género
| | |
|---|---|
| **Origen** | R2, R4 |
| **Descripción** | `q` se busca en cualquier parte del título o del autor; `genero` filtra además por género. El formulario queda «pegajoso». |
| **Criterios de aceptación** | `?q=rosalía` → «2 libros con «rosalía».» (*Cantares gallegos* y *Follas novas*) y `value="rosalía"`. `?q=CASTRO` → 2 libros. `?q=ende` → 3 (también *Made in Galiza*, de Séchu Sende). `?q=ende&genero=Juvenil` → «2 libros con «ende» en Juvenil.» y `<option selected>Juvenil</option>`. `?genero=Juvenil` → «10 libros en Juvenil.». `?q=martin&genero=Informática` → 2. `?q=Learning PHP, MySQL & JavaScript` → «1 libro con «Learning PHP, MySQL &amp; JavaScript».». |

### RF-03. Sin resultados
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Si nada coincide, un aviso en lugar de la tabla, con el texto escapado. |
| **Criterios de aceptación** | `?q=xyz` → `<p class="vacio">No hay libros que coincidan con «xyz».</p>` y ninguna `<table>`. `?q=Rivas&genero=Juvenil` → «No hay libros que coincidan con «Rivas» en Juvenil.». `?q=<script>alert(1)</script>` → «No hay libros que coincidan con «&lt;script&gt;alert(1)&lt;/script&gt;».» y el campo con `value="&lt;script&gt;…"`; `<script>alert` no aparece en la respuesta. |

### RF-04. Validar los filtros
| | |
|---|---|
| **Origen** | R3, R8 |
| **Descripción** | Cualquier valor raro de `q`, `genero` o `pagina` se corrige sin avisos de PHP. |
| **Criterios de aceptación** | `?q=  rivas  ` → `value="rivas"`. Un `q` de 51 caracteres se queda en los 50 primeros; 60 «ñ», en 50 «ñ». `?q[]=x&genero[]=Juvenil`, `?genero=Poesía` y `?genero=juvenil` → «42 libros.» sin ningún género elegido. `?pagina=abc`, `0`, `-1`, `2.5`, vacío, `101`, `99999999999999999999` o `?pagina[]=3` → la página 1 (10 libros y el enlace a la 2). |

### RF-05. Búsqueda activa (htmx)
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | La página carga htmx y los atributos `hx-*` hacen que el campo, el desplegable y el formulario pidan `buscar.php` y cambien solo `#resultados`. |
| **Criterios de aceptación** | La página contiene `<script src="js/htmx.min.js"></script>`; el formulario, `hx-get="buscar.php" hx-target="#resultados" hx-indicator="#cargando" hx-sync="this:replace"`; el campo, `hx-trigger="input changed delay:300ms, search" hx-include="#genero"`; el desplegable, `hx-trigger="change" hx-include="#q"`; existen `#resultados`, `#q`, `#genero` y `<span id="cargando" class="htmx-indicator">`. En el navegador: al escribir `ende` (sin pulsar nada) la tabla cambia sin recargar la página y «Buscando…» se ve solo mientras se espera. |

### RF-06. El fragmento de `buscar.php`
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Con `HX-Request: true`, `buscar.php` devuelve solo el contenido de `#resultados`; sin ella, la página entera. |
| **Criterios de aceptación** | `GET buscar.php?q=rosalía&genero=` con `HX-Request: true` → `<p class="resumen">2 libros con «rosalía».</p>` y la tabla, **sin** `<!DOCTYPE`, `<html`, `<head`, `<body` ni `<form`. Con `q=xyz` → el aviso, sin tabla. Con `q=<script>…` → escapado. `GET buscar.php?q=rivas` **sin** `HX-Request` (o con `HX-Request: false`) → la página entera con `value="rivas"` y «2 libros con «rivas».». |

### RF-07. Cargar más
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | La última fila de la tabla carga los 10 siguientes sustituyéndose a sí misma; sin JavaScript, la página entera enseña todo lo cargado. |
| **Criterios de aceptación** | Sin filtros, la tabla acaba en `<tr class="mas">` con `href="index.php?q=&amp;genero=&amp;pagina=2"`, `hx-get="buscar.php?q=&amp;genero=&amp;pagina=2" hx-target="closest tr" hx-swap="outerHTML"` y «Cargar más (quedan 32)». `buscar.php?…&pagina=2` con `HX-Request` → solo filas, de *El programador pragmático* a *Learning PHP…*, y «Cargar más (quedan 22)» con `pagina=3`, sin resumen ni `<table>`. `pagina=4` → de *Momo* a *Que me queres, amor?* y «quedan 2»; `pagina=5` → *Refactoring* y *Sempre en Galiza*, sin «Cargar más»; `pagina=6` → respuesta vacía. `?genero=Literatura gallega` → 12 libros y `hx-get="buscar.php?q=&amp;genero=Literatura+gallega&amp;pagina=2"`; `?genero=Juvenil` (justo 10) → sin «Cargar más». Sin htmx, `index.php?q=&genero=&pagina=2` → la página entera con los 20 primeros y el enlace a la 3. |

### RF-08. URL e historial
| | |
|---|---|
| **Origen** | R9, R10 |
| **Descripción** | La búsqueda queda en la URL; al restaurar el historial, `buscar.php` devuelve la página entera. `Vary` en todas las respuestas de `buscar.php`. |
| **Criterios de aceptación** | El formulario lleva `hx-push-url="true"` y el `<body>`, `hx-history="false"`. `buscar.php?q=rivas` con `HX-Request: true` **y** `HX-History-Restore-Request: true` → la página entera (`<!DOCTYPE html>`, `value="rivas"`). Las respuestas de `buscar.php` (fragmento y página) llevan `Vary: HX-Request`. En el navegador: después de buscar `ende` y luego `rivas`, **Atrás** vuelve a `ende` con el campo y la tabla de acuerdo; recargar `buscar.php?q=ende&genero=Juvenil` enseña la página entera con esa búsqueda. |

### RF-09. Comodines de `LIKE`
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | `%`, `_` y `\` que escribe el usuario se buscan como caracteres normales. |
| **Criterios de aceptación** | `?q=%`, `?q=_`, `?q=%%`, `?q=Manuel%Rivas`, `?q=Rosal_a` y `?q=\` → «No hay libros que coincidan con «…».» (también en el fragmento). `?q=Que me queres, amor?` → 1 libro. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 con `pdo_sqlite`; funciona con `php -S localhost:8000` en la carpeta o en XAMPP. Sin Composer. | Enunciado |
| RNF-02 | htmx 2.0.11 en `js/htmx.min.js`, cargado sin CDN; **ningún** JavaScript propio. | R5 |
| RNF-03 | La base de datos se crea sola desde `datos/biblioteca.sql`; su ruta se puede cambiar con la variable de entorno `BIBLIOTECA_BD`. | R1 |
| RNF-04 | Mejora progresiva: sin JavaScript, el formulario GET y los enlaces «Cargar más» hacen lo mismo recargando la página. | R2, R8 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Géneros, libros por página, longitudes y rutas son constantes de `config.php`. | R1, R3 |
| RNF-06 | El resumen, la tabla, las filas y «Cargar más» los pinta **una sola función** cada uno, que usan `index.php` y `buscar.php`. `buscar.php` reutiliza `index.php` para la página entera. | R7 |
| RNF-07 | La validación de los filtros está en una función (`leerFiltros()`) que usan las dos páginas. | R3 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-08 | Consultas preparadas con parámetros (también `LIMIT` y `OFFSET`, como enteros); en el SQL solo hay textos fijos. | R4, R11 |
| RNF-09 | Todo texto que se escribe en la página o en un fragmento pasa por `htmlspecialchars()` (función `e()`); las URL, por `http_build_query()` y `e()`. | R4, R8 |
| RNF-10 | `HX-Request` solo decide qué HTML se devuelve: los filtros se validan siempre. | R7 |
| RNF-11 | Ningún aviso ni error de PHP con ninguna entrada; los errores de la base de datos van a `error_log` y el usuario no ve mensajes técnicos. | R1, R3 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Estilos propios en `estilos.css`, sin CDN; la página se lee en el móvil (`viewport`). | Enunciado |
| RNF-13 | El indicador «Buscando…» solo se ve durante las peticiones de htmx. | R6 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad, **sin** `datos/biblioteca.sqlite` (se crea sola). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Buscar sin distinguir tildes ni mayúsculas en las letras con tilde.
- Ordenar por otras columnas.
- Cargar más al llegar al final de la tabla (`hx-trigger="revealed"`).
- Resaltar el texto buscado.
- Préstamos y devoluciones (cambiar datos: POST, sesión y token CSRF).
