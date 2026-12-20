# Requisitos — TAREA-04 (MEDIA): La biblioteca del instituto

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 4**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R12) del que procede cada uno. Los criterios de aceptación usan
los datos de ejemplo de [`biblioteca.sql`](biblioteca.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Ejemplares | Número de copias de un libro que tiene la biblioteca. |
| Disponibles | Ejemplares que están en la estantería: ejemplares − préstamos sin devolver. |
| Préstamo activo | Préstamo con `fecha_devolucion` a `NULL`. |
| Retrasado | Préstamo activo de hace más de 15 días. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita la operación. |
| Transacción | Grupo de sentencias que se confirman todas (`commit`) o no se confirma ninguna (`rollBack`). |

---

## 1. Requisitos funcionales

### RF-01. Listar los libros
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | `index.php` muestra una tabla con título, autor, nombre del género y "disponibles / ejemplares" de todos los libros, ordenados por título. Cada fila tiene los botones *Detalle*, *Editar* y *Borrar*. Hay un botón *Nuevo libro*. |
| **Criterios de aceptación** | Sin filtros aparecen los 8 libros, el primero *Aprende PHP en un fin de semana* y el último *Memorias de un niño de aldea*. *La casa de Bernarda Alba* muestra *Teatro* y *3 / 4*. |

### RF-02. Buscar libros
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Formulario GET con `texto` (busca en título o autor, sin distinguir mayúsculas) y `genero` (código o vacío = todos). Los filtros se combinan con AND y el formulario conserva los valores. Se muestra el número de resultados. |
| **Criterios de aceptación** | `texto=castro` → 1 libro (*Cantares gallegos*, por la autora). `genero=INF` → 2 libros. `texto=bases&genero=INF` → 1 libro. `texto=zzz` → "No hay libros que cumplan la búsqueda". `texto=%` busca el carácter `%` (los comodines `%` y `_` de `LIKE` se escapan), así que no encuentra ningún libro. |

### RF-03. Ver el detalle de un libro
| | |
|---|---|
| **Origen** | R5, R11 |
| **Descripción** | `detalle.php?id=N` muestra ISBN (con guiones `978-84-9759-312-0`), título, autor, género, año ("desconocido" si es `NULL`) y "*D* de *E* disponibles", y la tabla de préstamos activos. |
| **Criterios de aceptación** | `detalle.php?id=2` muestra *Federico García Lorca*, *3 de 4 disponibles* y el préstamo de *Ana López Rial*. `detalle.php?id=8` muestra el año como *desconocido*. |

### RF-04. Comprobar el identificador
| | |
|---|---|
| **Origen** | R5, R9 |
| **Descripción** | `detalle.php` y `editar.php` redirigen a `index.php` si `id` no existe, no es un entero ≥ 1 o no corresponde a ningún libro. |
| **Criterios de aceptación** | `detalle.php`, `detalle.php?id=abc`, `detalle.php?id=-3` y `detalle.php?id=999` acaban en el listado. |

### RF-05. Dar de alta un libro
| | |
|---|---|
| **Origen** | R6, R8 |
| **Descripción** | `crear.php` muestra el formulario vacío (género: "Elige un género"). Si los datos son correctos, inserta el libro con `disponibles = ejemplares` y redirige a `detalle.php?id=N&msg=creado`. |
| **Criterios de aceptación** | Al crear *Sempre en Galiza* de *Castelao*, ISBN `978-84-9734-880-5`, género `NOV`, año `1944`, 2 ejemplares, se ve su detalle con el mensaje *Libro dado de alta* y *2 de 2 disponibles*. |

### RF-06. Validar los datos del libro
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Reglas de la tabla de R6. Se muestran todos los errores juntos, cada uno junto a su campo; el formulario conserva lo escrito y no se guarda nada. |
| **Criterios de aceptación** | ISBN `978-84-9759-312-1` → "El dígito de control del ISBN no es correcto". ISBN `12345` → "El ISBN debe tener 13 dígitos". Título vacío, género `ZZZ`, año `3000` y ejemplares `0` producen 4 errores más. |

### RF-07. ISBN repetido
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Si el ISBN ya existe, la inserción falla con el error 1062 y se muestra el error en el campo ISBN. |
| **Criterios de aceptación** | Crear un libro con el ISBN `9788497593120` (el de *Cantares gallegos*) muestra "Ya hay un libro con ese ISBN" y no crea nada. |

### RF-08. Modificar un libro
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `editar.php?id=N` muestra el formulario con los datos actuales y el género seleccionado. Al guardar, valida como en RF-06 y RF-07 (el ISBN puede ser el suyo) y redirige a `detalle.php?id=N&msg=modificado`. Los disponibles cambian lo mismo que los ejemplares. |
| **Criterios de aceptación** | Cambiar los ejemplares de *La casa de Bernarda Alba* (4, 1 prestado) a 6 deja *5 de 6 disponibles*. Ponerle 0 da el error de rango; ponerle 1 se acepta (*0 de 1 disponibles*). Con 2 préstamos activos y 1 ejemplar: "Hay 2 ejemplares prestados: no puede tener menos de 2". |

### RF-09. Borrar un libro
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `borrar.php` recibe el `id` por POST. Si el libro no tiene préstamos activos, lo borra (y su historial de préstamos, por el `ON DELETE CASCADE`). Muestra el resultado y un botón *Volver*. |
| **Criterios de aceptación** | Borrar *Arrugas* (id 7) muestra "Se ha borrado «Arrugas»" y ya no está en el listado. Borrar *La casa de Bernarda Alba* (id 2) muestra "No se puede borrar «La casa de Bernarda Alba»: hay 1 ejemplar prestado". `borrar.php` por GET vuelve al listado. |

### RF-10. Prestar un libro
| | |
|---|---|
| **Origen** | R11, R12 |
| **Descripción** | En el detalle, si quedan disponibles, un formulario con el nombre del lector. Al enviarlo, en una transacción se resta un disponible (solo si queda alguno) y se inserta el préstamo con la fecha de hoy. Después, redirige a `detalle.php?id=N&msg=prestado`. |
| **Criterios de aceptación** | Prestar *Breve historia del tiempo* (id 6, 1 ejemplar) a *Breixo Varela* deja *0 de 1 disponibles*, el préstamo en la tabla y ya no se ve el formulario. Un segundo POST de préstamo (por ejemplo, desde otra pestaña) muestra "No quedan ejemplares disponibles" y no crea ningún préstamo. Lector `X1` → error de validación. |

### RF-11. Devolver un libro
| | |
|---|---|
| **Origen** | R11, R12 |
| **Descripción** | Botón *Devolver* en cada préstamo activo. En una transacción se pone la fecha de devolución (solo si estaba sin devolver) y se suma un disponible. Redirige a `detalle.php?id=N&msg=devuelto`. |
| **Criterios de aceptación** | Devolver el préstamo de *Iago Castro Sanmartín* en *Bases de datos con MySQL* (id 4) deja *5 de 5 disponibles* y la tabla de préstamos vacía. Repetir la misma petición muestra "Ese préstamo no existe o ya está devuelto" y los disponibles siguen en 5. |

### RF-12. Mostrar mensajes después de redirigir
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | `msg` solo puede ser una clave de la lista fija; cualquier otro valor se ignora. |
| **Criterios de aceptación** | `detalle.php?id=1&msg=<script>alert(1)</script>` no muestra ningún mensaje ni el texto del parámetro. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8 y MySQL / MariaDB; funciona en XAMPP o con `php -S`. | Tema 1 |
| RNF-02 | Acceso a la base de datos solo con **PDO**. | Enunciado |
| RNF-03 | Sin `$_SESSION`: los datos pasan por GET y POST. | Enunciado |
| RNF-04 | Los datos de conexión están en `config.php`; el usuario es `bibliotecario`, que solo tiene permisos sobre `biblioteca`. | R1 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Todo el SQL está en `bd.php`; las páginas no contienen SQL. | R2 |
| RNF-06 | Las funciones de ayuda (escapar, validar, formatear) están en `funciones.php`; la cabecera y el pie HTML, en `plantilla.php`. | Organización |
| RNF-07 | `crear.php` y `editar.php` comparten `formulario.php`. | R9 |
| RNF-08 | En cada página, primero la lógica (y las redirecciones) y después el HTML. | R5, R8 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Todas las sentencias con datos del usuario son consultas preparadas; nunca se concatenan datos en el SQL. | R2 |
| RNF-10 | Todo texto que se escribe en la página pasa por `htmlspecialchars()`. | Seguridad |
| RNF-11 | Las operaciones que modifican datos (crear, editar, borrar, prestar, devolver) solo se hacen por POST. | R10 |
| RNF-12 | Si falla la conexión, el mensaje no muestra la contraseña ni la cadena de conexión. | R1 |
| RNF-13 | La aplicación no produce avisos ni errores de PHP con ninguna entrada. | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | Bootstrap para los estilos; los errores de cada campo, debajo del campo. | Enunciado |
| RNF-15 | El borrado pide confirmación en el navegador (`confirm`). | R3 |
| RNF-16 | Las fechas se muestran como `dd/mm/aaaa`. | Presentación |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-17 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta `TEMA-04`, incluido `biblioteca.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Historial de préstamos devueltos.
- Paginación del listado.
- Listado general de préstamos retrasados.
- Exportar a CSV.
- Gestión de los géneros y de los lectores (tablas propias).
