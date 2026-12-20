# Requisitos — TAREA-04 (BÁSICA): Buzón de sugerencias del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los criterios de aceptación usan
los datos de ejemplo de [`buzon.sql`](buzon.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Sugerencia anónima | Sugerencia con `autor` a `NULL` (el campo "Tu nombre" se dejó en blanco). |
| Valoración | Importancia que le da el autor, de 1 a 5 estrellas. |
| Votos | Número de veces que se ha pulsado **+1** en la sugerencia. |
| `bindValue` con tipo | Enlazar cada parámetro de una consulta preparada indicando su tipo: `PDO::PARAM_STR`, `PDO::PARAM_INT`, `PDO::PARAM_NULL`. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita la operación. |

---

## 1. Requisitos funcionales

### RF-01. Listar las últimas sugerencias
| | |
|---|---|
| **Origen** | R2 |
| **Descripción** | `index.php` muestra las 10 sugerencias más recientes (`ORDER BY fecha DESC`), con el nombre del departamento, las estrellas, el texto, el autor o *Anónimo*, la fecha `d/m/Y H:i` y los votos. |
| **Criterios de aceptación** | Con los datos de ejemplo salen las 8 sugerencias y la primera es la de *Lucía Fernández* (*Biblioteca*, `★★★★☆`, *25/11/2026 10:50*, *1 voto*). La de la biblioteca sin autor muestra *Anónimo* y *12 votos*. El texto `2ª planta & otro` se escribe escapado (`&amp;`). |

### RF-02. Mostrar el formulario
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | Formulario POST con el `select` de departamentos (de la base de datos, ordenados por nombre, con "Elige un departamento" al principio), el nombre opcional, el texto y 5 botones de radio para la importancia. |
| **Criterios de aceptación** | El `select` tiene 7 opciones: "Elige un departamento" y, por este orden, *Aulas de informática*, *Biblioteca*, *Cafetería*, *Conserjería*, *Mantenimiento y limpieza* y *Secretaría*. |

### RF-03. Validar la sugerencia
| | |
|---|---|
| **Origen** | R3, R4 |
| **Descripción** | Reglas de la tabla de R3. Se muestran todos los errores juntos, cada uno debajo de su campo; el formulario conserva lo escrito y no se guarda nada. |
| **Criterios de aceptación** | Enviar el formulario vacío da "Elige un departamento", "Escribe tu sugerencia" y "Elige una valoración de 1 a 5 estrellas". Departamento `ZZZ` (o `' OR 1=1 -- `) → "Ese departamento no existe". Texto `Corto` → "La sugerencia debe tener al menos 10 caracteres (tiene 5)" y el `textarea` sigue conteniendo `Corto`. Un texto de 501 caracteres → "... no puede tener más de 500 caracteres (tiene 501)", con el departamento seleccionado y la valoración marcada. Un nombre de 61 caracteres → "El nombre no puede tener más de 60 caracteres". Valoración `6` o `abc` → error de valoración. `texto[]=x` no produce avisos. |

### RF-04. Guardar la sugerencia
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | Con datos correctos, `INSERT` preparado con parámetros con nombre y `bindValue` con tipo (`PARAM_NULL` si el autor está vacío); después, redirección a `index.php?nueva=X` con el id de `lastInsertId()` y el mensaje "Sugerencia nº X registrada". |
| **Criterios de aceptación** | Enviar *Aulas de informática*, nombre en blanco, "Poner enchufes en todas las mesas del aula 14 para cargar los portátiles." y 4 estrellas muestra "Sugerencia nº 9 registrada", la sugerencia la primera del listado y como *Anónimo*; en phpMyAdmin su `autor` es `NULL`, su `fecha` la de ahora y sus `votos` 0. Un texto de exactamente 10 caracteres (`Más bancos`) y uno de 500 se aceptan. Pulsar F5 después de guardar no crea otra sugerencia. |

### RF-05. Listar solo las 10 últimas
| | |
|---|---|
| **Origen** | R2, R9 |
| **Descripción** | Cuando hay más de 10 sugerencias, las más antiguas dejan de verse; encima del listado se indica el total. |
| **Criterios de aceptación** | Después de dar de alta 4 sugerencias (12 en total), ya no aparecen la de los *bocadillos vegetales* ni la del *horario de la biblioteca*, y se lee "Hay 12 sugerencias en el buzón; aquí tienes las 10 más recientes". |

### RF-06. Votar una sugerencia
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Botón **+1** en cada sugerencia (POST con el `id` oculto). `UPDATE ... votos = votos + 1` preparado; si `rowCount()` es 0, "La sugerencia no existe". Después de votar se redirige. |
| **Criterios de aceptación** | Pulsar +1 en la de *Iago Castro* (9 votos) la deja en *10 votos*; otra vez, *11 votos*. Un POST de voto con `id` `999`, `abc`, `0`, `-1`, `2.5`, vacío, `id[]=6` o sin `id` muestra "La sugerencia no existe" y no cambia ningún voto. |

### RF-07. Resaltar la sugerencia nueva
| | |
|---|---|
| **Origen** | R6, R8 |
| **Descripción** | `nueva` se valida como entero; si corresponde a una sugerencia del listado, se muestra el mensaje y esa sugerencia se resalta (clase `nueva`). |
| **Criterios de aceptación** | `index.php?nueva=9` (después de crearla) resalta la nº 9. `?nueva=999`, `?nueva=1` (ya no está entre las 10 últimas), `?nueva=abc`, `?nueva=-3`, `?nueva[]=9` y `?nueva=<script>alert(1)</script>` no muestran ningún mensaje ni resaltan nada, y el `<script>` no aparece en la página. |

### RF-08. Error de conexión
| | |
|---|---|
| **Origen** | R1 |
| **Descripción** | Si la base de datos no está disponible o falla una lectura (listado, departamentos, total), la página muestra un mensaje claro y termina; el detalle técnico se escribe con `error_log()`. |
| **Criterios de aceptación** | Con el servidor de MySQL parado (o con un puerto incorrecto en `config.php`) se ve "No se puede conectar con la base de datos del buzón" y no aparece el texto de la `PDOException` (`SQLSTATE...`). |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MySQL / MariaDB; funciona en XAMPP o con `php -S`. | Módulo |
| RNF-02 | Acceso a la base de datos solo con **PDO**, con `ERRMODE_EXCEPTION`, `FETCH_ASSOC` y preparadas reales (`ATTR_EMULATE_PREPARES => false`). | R1 |
| RNF-03 | Una sola página, `index.php`, que se envía a sí misma por POST. Sin `$_SESSION` ni cookies. | Enunciado |
| RNF-04 | Los datos de conexión están en `config.php`; el usuario es `gestor`, que solo tiene permisos sobre `buzon`. | R1 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | El SQL está en funciones de `conexion.php`; `index.php` solo las llama. | Organización |
| RNF-06 | `e()`, la validación y los formatos (estrellas, fecha) están en `funciones.php`. | Organización |
| RNF-07 | En `index.php`, primero la lógica (y las redirecciones) y después el HTML. | R6 |
| RNF-08 | Las reglas (10 sugerencias, 10-500 caracteres, 60 del nombre) son constantes de `config.php`. | Mantenibilidad |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Todas las sentencias con datos del usuario son consultas preparadas; el `INSERT` usa parámetros con nombre y `bindValue` con tipo. | R5, R7 |
| RNF-10 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`). | Seguridad |
| RNF-11 | Se valida todo lo que llega: el departamento contra la base de datos, el `id` oculto y el parámetro `nueva` como enteros. | R4, R7, R8 |
| RNF-12 | El usuario nunca ve el mensaje técnico de una excepción de la base de datos: la conexión, las lecturas, el INSERT y el UPDATE capturan la `PDOException`. | R1, R2, R5, R7 |
| RNF-13 | La aplicación no produce avisos ni errores de PHP con ninguna entrada. | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | Estilos en un `estilos.css` propio; los errores de cada campo, debajo del campo. | Enunciado |
| RNF-15 | La sugerencia recién creada se distingue del resto (color de fondo). | R8 |
| RNF-16 | Las fechas se muestran como `dd/mm/aaaa hh:mm`. | R2 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-17 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad, incluido `buzon.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Ordenar por votos o filtrar por departamento.
- Paginación del listado.
- Contador de caracteres en el navegador.
- Impedir que una misma persona vote dos veces (necesitaría sesiones o usuarios).
- Moderación: ocultar o borrar sugerencias.
