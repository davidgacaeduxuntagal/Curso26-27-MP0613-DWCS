# Requisitos — TAREA-04 (BÁSICA): Notas de los módulos del ciclo DAW

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R10) del que procede cada uno. Los criterios de aceptación usan
los datos de ejemplo de [`notas.sql`](notas.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Evaluación | Cada uno de los tres trimestres (1, 2 o 3) en los que se pone nota a un módulo. |
| NP (no presentado) | Alumno que no se presentó a una evaluación: su nota es `NULL` en la base de datos. |
| Presentado | Alumno cuya nota no es `NULL`. |
| Nota final | Media de las notas de las evaluaciones a las que se presentó, redondeada a dos decimales; NP si no se presentó a ninguna. |
| Aprobado | Nota mayor o igual que 5. |
| Consulta preparada | Sentencia SQL con marcadores `?` que se envía al servidor (`prepare`) antes que los datos (`bind_param` + `execute`). |
| Función agregada | `COUNT`, `SUM`, `AVG`, `MAX`, `MIN`: calculan un único valor a partir de muchas filas. |

---

## 1. Requisitos funcionales

### RF-01. Mostrar el formulario
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | `index.php` muestra un formulario GET con el `select` de módulos (primera opción "Elige un módulo" y un módulo por opción, leídos de la base de datos y ordenados por curso y código) y el de evaluaciones (1.ª, 2.ª, 3.ª y Final). |
| **Criterios de aceptación** | La primera vez aparecen los 6 módulos, del `MP0373 · Lenguajes de marcas y sistemas de gestión de información (1.º)` al `MP0614 · Despliegue de aplicaciones web (2.º)`, y la opción `Final (media de las tres)`; no hay ningún mensaje de error ni ninguna opción seleccionada. |

### RF-02. Recordar lo elegido
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Después de enviar el formulario, quedan seleccionados el módulo y la evaluación elegidos. |
| **Criterios de aceptación** | `?modulo=MP0613&evaluacion=1` marca `MP0613` y `1.ª evaluación`. `?evaluacion=2` (sin módulo) marca la 2.ª evaluación y no muestra errores ni resultado. |

### RF-03. Validar el módulo y la evaluación
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | El módulo debe existir en la base de datos y la evaluación debe ser `1`, `2`, `3` o `final`. Si no, se muestran los errores (los dos a la vez si hace falta) y no se consultan las notas. |
| **Criterios de aceptación** | `?modulo=MP9999&evaluacion=1` y `?modulo=&evaluacion=final` → "Elige un módulo de la lista.". `?modulo=MP0613&evaluacion=0` → "Elige una evaluación de la lista (1.ª, 2.ª, 3.ª o final).". `?modulo[]=MP0613&evaluacion[]=1` y `?modulo=<script>alert(1)</script>&evaluacion=4` → los dos errores, sin avisos de PHP y sin el texto recibido en la página. `?modulo=MP0613' OR '1'='1&evaluacion=1` → error de módulo. |

### RF-04. Cabecera del módulo
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Encima de las notas: código y nombre del módulo, curso, horas y evaluación. |
| **Criterios de aceptación** | `?modulo=MP0613&evaluacion=1` → *MP0613 · Desarrollo web en entorno servidor* y *2.º curso · 175 horas · 1.ª evaluación*. `?modulo=MP0485&evaluacion=final` → *1.º curso · 240 horas*. |

### RF-05. Notas de una evaluación
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Tabla con "Apellidos, Nombre", la nota (dos decimales y coma, o NP) y el resultado (Aprobado, Suspenso o No presentado), ordenada por apellidos y nombre, con el número de alumnos. |
| **Criterios de aceptación** | `MP0613`, 1.ª evaluación: *6 alumnos*; la primera fila es *Álvarez Couto, Noa · 8,50 · Aprobado*; *Martínez Cid, Sabela · 4,25 · Suspenso*; *Seoane Mouriño, Anxo · NP · No presentado*; *Varela Novo, Breixo · 5,00 · Aprobado* (el 5 aprueba). 2.ª evaluación: *Vázquez Dopico, Martiño · 10,00* y *Varela Novo, Breixo · 4,90 · Suspenso*. |

### RF-06. Nota final
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Con *Final*, la nota de cada alumno es `ROUND(AVG(nota), 2)` agrupando por alumno: la media de las evaluaciones a las que se presentó. Si no se presentó a ninguna, NP. |
| **Criterios de aceptación** | `MP0613`, Final: *Álvarez Couto, Noa · 8,17 · Aprobado*; *Martínez Cid, Sabela · 4,38 · Suspenso*; *Varela Novo, Breixo · 4,95 · Suspenso* (5,00 · 4,90 · NP); *Seoane Mouriño, Anxo · 2,00 · Suspenso* (NP · NP · 2,00). `MP0612`, Final: *Seoane Mouriño, Anxo · NP · No presentado* y *Martínez Cid, Sabela · 5,08 · Aprobado*. `MP0485`, Final: *Fernández Rial, Iago · 1,80*. `MP0614`, Final: *Gómez Piñeiro, Aldara · 7,25* (7,25 · NP). |

### RF-07. Evaluación sin notas
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Si no hay ninguna nota del módulo en esa evaluación, se muestra un aviso en lugar de la tabla y de las estadísticas. |
| **Criterios de aceptación** | `MP0614`, 3.ª evaluación → "Todavía no hay notas de esta evaluación en este módulo.", sin tabla y sin estadísticas. |

### RF-08. Estadísticas de una evaluación
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Alumnos, presentados, no presentados, aprobados, suspensos, media, nota máxima y nota mínima, calculados con una sola consulta de funciones agregadas y leídos con `bind_result` + `fetch`. |
| **Criterios de aceptación** | `MP0613`, 1.ª evaluación: alumnos 6, presentados 5, no presentados 1, aprobados 4, suspensos 1, media 6,75, máxima 9,25, mínima 4,25. 2.ª evaluación: aprobados 3, media 6,24, mínima 3,80. |

### RF-09. Estadísticas de la nota final
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Con *Final*, las mismas estadísticas sobre las notas finales (una por alumno). |
| **Criterios de aceptación** | `MP0613`, Final: alumnos 6, no presentados 0, aprobados 3, media 5,86, máxima 9,58, mínima 2,00. `MP0612`, Final: presentados 5, no presentados 1, aprobados 5, media 6,85. |

### RF-10. Error de la base de datos
| | |
|---|---|
| **Origen** | R2 |
| **Descripción** | Si falla la conexión o una consulta, se muestra un mensaje amable y no el formulario. |
| **Criterios de aceptación** | Con un puerto o una contraseña incorrectos en `config.php`, la página dice "Ahora mismo no se pueden consultar las notas. Inténtalo de nuevo más tarde." y no aparece ningún texto técnico (`Access denied`, `Connection refused`, el usuario, la contraseña ni avisos de PHP). |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MySQL / MariaDB; funciona en XAMPP o con `php -S`. | Enunciado |
| RNF-02 | Acceso a la base de datos solo con **mysqli orientado a objetos** (ni PDO ni las funciones `mysqli_*` procedurales, salvo `mysqli_report`). No se usa `stmt_init()`. | Enunciado |
| RNF-03 | Una única página (`index.php`) con un formulario GET; sin sesiones. | Enunciado |
| RNF-04 | Los datos de conexión están en `config.php`; el usuario es `gestor`, que solo tiene permisos sobre la base de datos `notas`. | R1 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | `conectar(): mysqli` en `conexion.php`; todo el SQL en funciones de `consultas.php` que devuelven arrays; `index.php` no contiene SQL. | R1, R3 |
| RNF-06 | Las funciones de ayuda sin base de datos (`e()`, formatear la nota, calcular el resultado) están en `funciones.php`. | R3 |
| RNF-07 | En `index.php`, primero la lógica (entrada, validación, consultas) y después el HTML. Tipos en parámetros y retornos y `declare(strict_types=1)`. | Organización |
| RNF-08 | Los cálculos de la nota final y de las estadísticas se hacen en SQL (`AVG`, `COUNT`, `SUM`, `MAX`, `MIN`, `GROUP BY`), no recorriendo las filas en PHP. | R8, R10 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Los valores que elige el usuario solo llegan al SQL en consultas preparadas (`prepare` + `bind_param`); nunca se concatenan. | R7 |
| RNF-10 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`). | Seguridad |
| RNF-11 | Se valida todo lo que llega por `$_GET`, también si llega como array. | R5 |
| RNF-12 | Los mensajes técnicos de las excepciones no se muestran al usuario. | R2 |
| RNF-13 | La aplicación no produce avisos ni errores de PHP con ninguna entrada. | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | Una hoja de estilos propia (`estilos.css`), sin librerías externas. Aprobado, suspenso y no presentado se distinguen por el color. | Presentación |
| RNF-15 | Las notas se escriben con dos decimales y coma decimal (`8,50`). | Presentación |
| RNF-16 | El formulario recuerda lo elegido. | R4 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-17 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta tarea, incluido `notas.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Contar los NP como 0 en la media (`AVG(COALESCE(nota, 0))`).
- Porcentaje de aprobados sobre los presentados.
- Boletín de un alumno con las notas de todos sus módulos.
- Media de cada módulo en una evaluación (`GROUP BY modulo`).
- Introducir o modificar notas (`INSERT` / `UPDATE`).
