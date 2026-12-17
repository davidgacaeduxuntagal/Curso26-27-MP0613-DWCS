# Requisitos — TAREA-05 (BÁSICA): Preferencias de la carta del Bar Baio

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los criterios de aceptación parten
de un navegador **sin cookies** de la aplicación (ventana privada nueva) y usan los platos de la solución.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Preferencia | Cada opción con la que el cliente quiere ver la carta: `idioma`, `tema`, `letra` y `alergenos`. Se guarda en una cookie con el mismo nombre. |
| Lista blanca | Los únicos valores permitidos de una preferencia. Cualquier otro (venga del formulario o de una cookie) se rechaza. |
| Cookie de sesión del navegador | Cookie sin fecha de caducidad (`expires` 0): el navegador la borra al cerrarse. No tiene nada que ver con `$_SESSION`. |
| Cookie persistente | Cookie con `expires` en el futuro: dura hasta esa fecha aunque se cierre el navegador. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`; la página siguiente es un GET (y ya recibe las cookies nuevas). |
| Marca de tiempo | Segundos desde el 1-1-1970 (`time()`). |

---

## 1. Requisitos funcionales

### RF-01. Ver la carta con las preferencias por defecto
| | |
|---|---|
| **Origen** | R1, R2, R3 |
| **Descripción** | Sin cookies, `index.php` muestra la carta en gallego, tema claro, letra normal y con alérgenos: los platos agrupados por categorías (Tapas, Racións, Sobremesas, Bebidas), con el nombre, el precio y la línea de alérgenos. |
| **Criterios de aceptación** | La página empieza por `<html lang="gl">`, el `<body>` tiene `class="tema-claro letra-normal"`, el título es "A carta do Bar Baio", aparece *Polbo á feira* con *14,50 €* y las croquetas con "Alérxenos: glute, lácteos, ovo"; los *Pementos de Padrón*, con "Alérxenos: ningún". |

### RF-02. Formulario de preferencias pegajoso
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | `preferencias.php` muestra un grupo de botones de radio por preferencia, marcado con el valor actual, y el botón **Gardar**. |
| **Criterios de aceptación** | Sin cookies, salen marcados *Galego*, *Claro*, *Normal* y *Si*. Con las preferencias de RF-04 guardadas, *Español*, *Oscuro*, *Grande* y *No* (y los textos de la página, en castellano: "Preferencias de la carta"). |

### RF-03. Validar las preferencias contra la lista blanca
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Al pulsar **Gardar** se comprueba cada valor recibido. Si alguno no es una cadena de la lista blanca, no se guarda nada y se muestra el error debajo de su grupo; los valores correctos se conservan. |
| **Criterios de aceptación** | Un POST con `idioma=fr`, `tema[]=oscuro`, `letra=grande` y `alergenos=talvez` muestra "Escolle unha opción válida en «Idioma».", "... en «Tema de cor»." y "... en «Mostrar alérxenos».", deja marcado *Grande* y *Galego*, y no produce avisos. Un POST solo con `guardar` da error en los cuatro grupos. `idioma=es<script>alert(1)</script>` da error y el `<script>` no aparece en la página. |

### RF-04. Guardar las preferencias en cookies (PRG)
| | |
|---|---|
| **Origen** | R5, R3 |
| **Descripción** | Con todos los valores correctos se escribe una cookie por preferencia con `setcookie()` y el array de opciones (`expires`, `path` `/`, `httponly`, `samesite` `Lax`) y se redirige a `index.php?guardado=1`. |
| **Criterios de aceptación** | Guardar *Español*, *Oscuro*, *Grande* y *No* lleva a la carta con `<html lang="es">`, `class="tema-oscuro letra-grande"`, "La carta del Bar Baio", "Preferencias guardadas.", *Pulpo a la gallega* y la categoría *Postres*, y **sin** líneas de alérgenos. La respuesta del POST es un `302` con `Location: index.php?guardado=1` y cabeceras `Set-Cookie` con `path=/; HttpOnly; SameSite=Lax`. Al recargar la carta se mantienen las preferencias y ya no sale el aviso. `?guardado=2` o `?guardado=<script>...` no muestran ningún aviso ni escriben el `<script>`. |

### RF-05. Leer las cookies con lista blanca
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | `preferencia()` devuelve el valor de la cookie si está en la lista blanca y, si no, el valor por defecto. |
| **Criterios de aceptación** | Con las cookies `idioma=fr; tema=<script>alert(1)</script>; letra[]=grande; alergenos=talvez` la carta sale como en RF-01 (gallego, `tema-claro letra-normal`, con alérgenos), sin avisos y sin el `<script>`. Con `idioma=EN; tema=Oscuro` (mayúsculas) también. Con `idioma=en; tema=contraste; letra=pequena; alergenos=si` sale "Bar Baio menu", `class="tema-contraste letra-pequena"`, *Galician-style octopus*, la categoría *Sharing plates* y "Allergens: gluten, milk, egg". |

### RF-06. Restablecer
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | El botón **Restablecer** (POST) borra todas las cookies de la carta y redirige a `index.php?restablecido=1`. |
| **Criterios de aceptación** | La respuesta es un `302` con `Location: index.php?restablecido=1` y una cabecera `Set-Cookie` por cada una de las 7 cookies con `Max-Age=0; path=/`. La carta muestra "Preferencias restablecidas: borráronse as cookies da carta.", en gallego, `tema-claro letra-normal` y "É a túa primeira visita.". |

### RF-07. Recordar 30 días o solo esta sesión del navegador
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Con la casilla *Recordar* marcada, las cookies caducan a los 30 días; sin marcar, son cookies de sesión. La cookie `recordar` (`si` / `no`) deja la casilla marcada la próxima vez. |
| **Criterios de aceptación** | Guardar con la casilla marcada envía `Set-Cookie: recordar=si; expires=...; Max-Age=2592000; path=/; HttpOnly; SameSite=Lax` (y lo mismo con cada preferencia) y, al volver a `preferencias.php`, la casilla está marcada. Guardar sin marcarla envía `recordar=no; path=/; HttpOnly; SameSite=Lax`, **sin** `expires`, y la casilla sale sin marcar. En F12 → *Cookies*, la caducidad es una fecha dentro de 30 días o *Sesión*; al cerrar y abrir el navegador, en el segundo caso la carta vuelve a los valores por defecto. |

### RF-08. Contador de visitas y visita anterior
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Cada vez que se abre la carta se suma una visita en la cookie `visitas` (un año) y se guarda la hora en `ultima_visita`; la carta muestra el número de visita y la fecha de la anterior en el idioma elegido. |
| **Criterios de aceptación** | Después de restablecer: "É a túa primeira visita."; al recargar, "Esta é a túa visita número 2." y "A túa visita anterior foi o ..." con la fecha y la hora de la carga anterior (por ejemplo, "15 de decembro de 2026, 12:46"). Con las cookies `visitas=41; ultima_visita=1765800000`: "Esta é a túa visita número 42." y "A túa visita anterior foi o 15 de decembro de 2025, 13:00."; con `idioma=es` además, "Tu visita anterior fue el 15 de diciembre de 2025, 13:00."; con `idioma=en`, "Your previous visit was on 15 December 2025, 13:00.". Con `visitas=abc`, `visitas=-4` o `visitas[]=7`: "É a túa primeira visita.". Con `visitas=9; ultima_visita=abc` (o una marca del futuro, o `<script>`): "Esta é a túa visita número 10." y ninguna fecha. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2; funciona en XAMPP o con `php -S`. Sin base de datos ni Composer. | Módulo |
| RNF-02 | Las preferencias y las visitas se guardan solo en cookies; no se usa `$_SESSION`. | Enunciado |
| RNF-03 | Toda cookie se escribe con `setcookie()` y el array de opciones (`expires`, `path`, `httponly`, `samesite`). | R5 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Los datos (carta, traducciones, listas blancas, valores por defecto, días de las cookies) están en `config.php`, como constantes. | R1 |
| RNF-05 | Las funciones de las cookies y de traducción están en `funciones.php`; las páginas solo las llaman. | Organización |
| RNF-06 | Las listas blancas se escriben **una sola vez** y se usan tanto para dibujar el formulario como para validar el POST y las cookies. | R4, R6 |
| RNF-07 | En cada página, primero la lógica (cookies, redirecciones) y después el HTML. | R5 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-08 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`). | Seguridad |
| RNF-09 | Se valida todo lo que llega: los campos del formulario y **las cookies** contra su lista blanca; `visitas` y `ultima_visita` con `filter_var` y rango; los parámetros `guardado` y `restablecido` comparándolos con `'1'`. | R4, R6, R9 |
| RNF-10 | Las cookies son `httponly` y `samesite` `Lax`, y no guardan ningún dato personal ni sensible. | R5 |
| RNF-11 | `header('Location: ...')` siempre va seguido de `exit`; restablecer (que borra datos) es un POST, nunca un enlace GET. | R5, R7 |
| RNF-12 | La aplicación no produce avisos ni errores de PHP con ninguna entrada (campos o cookies como array, valores que faltan...). | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-13 | Estilos en un `estilos.css` propio: tres temas (el de alto contraste, negro, blanco y amarillo) y tres tamaños de letra. | R3 |
| RNF-14 | Los errores de cada preferencia, debajo de su grupo; el primer botón del formulario es **Gardar** (el que pulsa *Intro*). | R4 |
| RNF-15 | Las fechas se muestran en el idioma elegido, sin `strftime()`. | R9 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Orden de la carta como preferencia.
- Alérgenos que evita el cliente, con los platos marcados.
- Cookies firmadas con `hash_hmac()` / `hash_equals()`.
- Idioma por defecto según la cabecera `Accept-Language`.
- Guardar las preferencias en una cuenta de usuario (necesitaría sesiones y base de datos).
