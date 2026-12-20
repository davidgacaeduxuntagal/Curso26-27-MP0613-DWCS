# Requisitos — TAREA-04 (MEDIA): La colección de cómics de Carlos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R13) del que procede cada uno. Los criterios de aceptación usan
los datos de ejemplo de [`comics.sql`](comics.sql) recién cargado (25 cómics; editoriales 1 Astiberri,
2 Demo Editorial, 3 ECC Ediciones, 4 Norma Editorial y 5 Panini Cómics).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Cómic | Un número concreto de una serie de una editorial: *Sandman nº 3* de *ECC Ediciones*. |
| Repositorio | Clase que guarda y recupera objetos de la base de datos; es el único sitio con SQL. |
| `FETCH_CLASS` | Modo de PDO que crea un objeto de una clase por cada fila y copia cada columna en la propiedad del mismo nombre. |
| `FETCH_PROPS_LATE` | Con `FETCH_CLASS`: llama al constructor **antes** de copiar las columnas. |
| Lista blanca | Lista fija de valores permitidos; cualquier otro valor se sustituye por uno por defecto. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita la operación. |
| Error 1062 | Código de MySQL / MariaDB para una clave duplicada (`UNIQUE` o clave primaria). |

---

## 1. Requisitos funcionales

### RF-01. Listar los cómics por páginas
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | `index.php` muestra una tabla con título, número, editorial (nombre), año, precio ("16,00 €") y leído, de 10 en 10, ordenados por título y número. Encima: "*N* cómics · página *P* de *T*". |
| **Criterios de aceptación** | Sin parámetros: "25 cómics · página 1 de 3"; aparecen *Akira*, *Batman: Año uno* y *La casa*, los textos *Norma Editorial* y *16,00 €*, pero no *Watchmen*. `?pagina=2` muestra *Lendas do Morrazo* y *Persépolis* y no *Akira*. |

### RF-02. Navegar entre páginas
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Enlaces *« Anterior*, números y *Siguiente »*. La página pedida se valida y se deja dentro del rango. |
| **Criterios de aceptación** | En la página 1 no hay *« Anterior* y sí `index.php?pagina=2&amp;orden=titulo`. `?pagina=99` → "página 3 de 3" con *Watchmen* y *V de Vendetta*. `?pagina=abc`, `?pagina=-2` y `?pagina[]=2` → página 1, sin avisos de PHP. |

### RF-03. Filtrar por editorial
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Desplegable con las editoriales de la tabla y la opción *Todas*. Una editorial que no existe o no es un número = *Todas*. |
| **Criterios de aceptación** | `?editorial=2` → "3 cómics · página 1 de 1" (*As aventuras de Brétema* y *Lendas do Morrazo*, sin *Sandman*) y la opción 2 seleccionada. `?editorial=99`, `?editorial=abc` y `?editorial[]=1` → los 25 cómics. |

### RF-04. Elegir el orden (lista blanca)
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | `orden` puede ser `titulo`, `anio` o `precio` (de menor a mayor; a igualdad, por título y número). Cualquier otro valor → `titulo`. Los enlaces de paginación conservan el orden y el filtro. |
| **Criterios de aceptación** | `?orden=precio` empieza por *Liga de la Justicia* (*3,50 €*) y no muestra *Akira* ni *Watchmen*. `?orden=anio` empieza por *Blacksad* (2000). `?orden=precio;DROP TABLE comics` se ordena por título (*Akira* primero), sin error, y la tabla sigue existiendo. `?editorial=3&orden=anio` → "12 cómics · página 1 de 2" con el enlace `index.php?pagina=2&amp;orden=anio&amp;editorial=3`, que lleva a *Liga de la Justicia* nº 1 y 2. |

### RF-05. Dar de alta un cómic
| | |
|---|---|
| **Origen** | R7, R8, R12 |
| **Descripción** | `formulario.php` (sin id) muestra "Añadir un cómic" y el formulario vacío (editorial: "Elige una editorial"). Si los datos son correctos, INSERT preparado y redirección a `index.php?msg=creado`. |
| **Criterios de aceptación** | *Lendas do Morrazo*, número 2, editorial 2, año 2024, precio `12,95`, leído → "Cómic añadido a la colección", "26 cómics", y `?editorial=2` muestra *12,95 €*. Con precio `9.95` (punto) también se acepta. |

### RF-06. Validar el formulario
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Se validan en el servidor todos los campos y se muestran todos los errores a la vez, cada uno junto a su campo; el formulario conserva lo escrito. |
| **Criterios de aceptación** | Título vacío, número `0`, editorial `99`, año `1899` y precio `-3` → "El título es obligatorio", "El número debe ser un entero entre 1 y 9999", "Elige una editorial de la lista", "El año debe estar entre 1900 y …", "El precio debe ser un número entre 0 y 9999,99…". Número `2,5`, año `3000` o precio `abc` también dan error. Campos enviados como arrays (`titulo[]=x`) se tratan como vacíos, sin avisos. |

### RF-07. Rechazar un cómic repetido
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Si el INSERT o el UPDATE falla con el error 1062 (`UNIQUE (titulo, numero, editorial)`), se muestra "Ese cómic ya está en la colección" y el formulario conserva lo escrito. |
| **Criterios de aceptación** | Alta de *Blacksad* nº 1 de Norma (o `  BLACKSAD  `) → "Ese cómic ya está en la colección" con `value="Blacksad"`. *Blacksad* nº 4 de Norma sí se puede añadir. Editar *Blacksad* nº 3 (id 15) poniéndole el número 1 → el mismo mensaje. |

### RF-08. Editar un cómic
| | |
|---|---|
| **Origen** | R10, R12 |
| **Descripción** | `formulario.php?id=N` muestra "Editar «*título* nº *n*»" con los datos del cómic; al guardar, UPDATE preparado y redirección a `index.php?msg=editado`. Cada fila del listado tiene el enlace *Editar*. |
| **Criterios de aceptación** | `formulario.php?id=15` → "Editar «Blacksad nº 3»", `value="Blacksad"`, `value="3"`, Norma seleccionada, `value="2005"`, `value="16,00"` y la casilla sin marcar. Guardar con precio `17.5` y leído → "Cambios guardados" y *17,50 €* en el listado; guardar otra vez sin cambiar nada → también "Cambios guardados". |

### RF-09. Comprobar el identificador
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Si `id` no es un entero ≥ 1 o no corresponde a ningún cómic, `formulario.php` redirige a `index.php?msg=no-existe` (también si se envía el formulario por POST). |
| **Criterios de aceptación** | `formulario.php?id=999`, `?id=abc`, `?id[]=1` y `?id=` → listado con "Ese cómic no existe". Un POST a `formulario.php?id=999` no crea ningún cómic. |

### RF-10. Borrar un cómic
| | |
|---|---|
| **Origen** | R11, R12 |
| **Descripción** | Botón *Borrar* en un formulario POST con el id oculto y `confirm()`. `borrar.php` solo borra por POST, valida el id y usa `rowCount()`: redirige a `index.php?msg=borrado` o `index.php?msg=no-existe`. |
| **Criterios de aceptación** | `borrar.php?id=24` por GET vuelve al listado y *Spiderman* sigue en `?editorial=5`. POST con `id=24` → "Cómic borrado de la colección" y *Spiderman* ya no está. Repetir el POST, o enviar `id=abc`, `id[]=1` o ningún id → "Ese cómic no existe". |

### RF-11. Mensajes después de redirigir
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | `msg` solo puede ser una clave de la lista fija; cualquier otro valor se ignora. |
| **Criterios de aceptación** | `index.php?msg=creado` → "Cómic añadido a la colección". `index.php?msg=<script>alert(1)</script>` y `?msg[]=creado` no muestran ningún mensaje ni el texto del parámetro. |

### RF-12. Resumen de la colección
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | Encima del listado, el número de cómics, los leídos y la suma de los precios (`COUNT` y `SUM`). |
| **Criterios de aceptación** | Con los datos iniciales: "25 cómics en la colección · 12 leídos · valor total 542,90 €". |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MySQL / MariaDB; funciona en XAMPP o con `php -S`. | Normas del módulo |
| RNF-02 | Acceso a la base de datos solo con **PDO**, con `ERRMODE_EXCEPTION` y `ATTR_EMULATE_PREPARES => false`. | R1 |
| RNF-03 | Sin `$_SESSION`: los datos pasan por GET y POST. | Enunciado |
| RNF-04 | Los datos de conexión están en `config.php`; el usuario es `gestor`, que solo tiene permisos sobre `comics`. | R1 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Todo el SQL está en `ComicRepositorio`; las páginas no contienen SQL. | R3 |
| RNF-06 | Los cómics se manejan como objetos `Comic` creados con `FETCH_CLASS \| FETCH_PROPS_LATE`, con un comentario que explica por qué. | R2, R3 |
| RNF-07 | Las funciones de ayuda (escapar, leer la entrada, validar, paginar, mensajes) están en `funciones.php`. | Organización |
| RNF-08 | El alta y la edición usan el mismo `formulario.php`. | R7, R10 |
| RNF-09 | En cada página, primero la lógica (y las redirecciones) y después el HTML. Tipos en parámetros y retornos y `declare(strict_types=1)`. | Organización |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-10 | Todas las sentencias con datos del usuario son consultas preparadas; `LIMIT` y `OFFSET` con `bindValue(..., PDO::PARAM_INT)`. | R3, R4 |
| RNF-11 | El orden del listado sale de una lista blanca: nada de lo que llega por la URL se escribe en el SQL. | R6 |
| RNF-12 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (un título `<script>alert(1)</script>` se ve como texto). | Seguridad |
| RNF-13 | Se validan todos los datos que llegan, también los ids de la URL y del campo oculto. | R5, R10, R11 |
| RNF-14 | Crear, editar y borrar solo se hacen por POST. | R11 |
| RNF-15 | El usuario nunca ve el mensaje técnico de una excepción (ni al conectar ni al guardar). | R1, R9 |
| RNF-16 | La aplicación no produce avisos ni errores de PHP con ninguna entrada. | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-17 | Estilos en un `estilos.css` propio, sin frameworks ni CDN; los errores de cada campo, junto al campo. | Enunciado |
| RNF-18 | El borrado pide confirmación en el navegador (`confirm()`). | R11 |
| RNF-19 | Los precios se muestran con coma decimal y el símbolo del euro ("16,00 €"). | R2 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-20 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta tarea, incluido `comics.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Alta y borrado de editoriales (con el error 1451 de `ON DELETE RESTRICT` al borrar una que tiene cómics).
- Órdenes descendentes.
- Búsqueda por título.
- Marcar como leído desde el listado con un solo botón.
