# Requisitos — TAREA-04 (BÁSICA): La carta del Bar Baio

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Bases de datos con PHP**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R10) del que procede cada uno. Los criterios de aceptación usan
los datos de ejemplo de [`barbaio.sql`](barbaio.sql) recién cargado.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Carta | Los platos disponibles (`disponible = 1`), agrupados por categoría. |
| Categoría | Sección de la carta (Entrantes, Raciones...). Su posición la decide la columna `orden`, no el `id`. |
| Filtro | Condición opcional que elige el cliente: categoría, solo vegetarianos o precio máximo. |
| Formulario pegajoso | Después de enviarlo, conserva los valores elegidos o escritos. |
| Consulta preparada | Sentencia SQL con marcadores (`:categoria`) que se envía al servidor con `prepare()`; los valores se pasan aparte en `execute()`. |
| Marcador con nombre | `:nombre` dentro del SQL; su valor va en el array de `execute()` con la clave `nombre`. |

---

## 1. Requisitos funcionales

### RF-01. Mostrar la carta disponible
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | `index.php` sin parámetros muestra todos los platos con `disponible = 1`: nombre, descripción, la marca *vegetariano* si lo es y el precio con el formato `14,50 €`. |
| **Criterios de aceptación** | Aparecen *Pulpo á feira* (`14,50 €`), *Entrecot de ternera gallega* (`19,50 €`) y *Tarta de Santiago* (`5,00 €`). *Ensalada de tomate del país* lleva la marca *vegetariano*. No aparecen *Lacón con grelos* ni *Lamprea a la bordelesa* (no disponibles). |

### RF-02. Agrupar por categoría
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Un título por categoría con platos que mostrar, en el orden de `categorias.orden`; dentro de cada una, los platos por precio y, a igual precio, por nombre. |
| **Criterios de aceptación** | Sin filtros salen, en este orden, *Entrantes*, *Raciones*, *Pescados y mariscos*, *Carnes* y *Postres* (aunque *Postres* es la categoría con `id` 1). *Sugerencias de temporada* no sale (no tiene platos disponibles). En *Postres*, *Filloas con crema* va antes que *Tarta de Santiago* (las dos cuestan `5,00 €`). |

### RF-03. Resumen al pie
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | Número de platos mostrados y precio medio con el formato de la carta. |
| **Criterios de aceptación** | Sin filtros: "18 platos · precio medio: 9,36 €". `?vegetariano=1`: "7 platos · precio medio: 6,14 €". `?categoria=4&vegetariano=1`: "1 plato · precio medio: 9,00 €". |

### RF-04. Formulario de filtros
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Formulario GET con `categoria` (`select` desde la tabla `categorias`, en su orden, con la opción *Todas* de valor vacío), `vegetariano` (checkbox) y `precio_max` (número), y un enlace *Quitar filtros*. Es pegajoso. |
| **Criterios de aceptación** | El `select` tiene *Todas* y las 6 categorías, de *Entrantes* a *Sugerencias de temporada*. Con `?categoria=1&vegetariano=1&precio_max=9,5` la opción *Postres* sale seleccionada, la casilla marcada y el campo con `9,5`. |

### RF-05. Filtrar por categoría
| | |
|---|---|
| **Origen** | R7, R8 |
| **Descripción** | Solo los platos de la categoría elegida. |
| **Criterios de aceptación** | `?categoria=1` → los 4 postres ("4 platos · precio medio: 5,13 €") y ningún otro plato. `?categoria=6` → "No hay platos con esos filtros". |

### RF-06. Filtrar los vegetarianos
| | |
|---|---|
| **Origen** | R7, R8 |
| **Descripción** | Con la casilla marcada, solo los platos con `vegetariano = 1`. |
| **Criterios de aceptación** | `?vegetariano=1` → 7 platos (*Pimientos de Padrón*, *Tortilla de Betanzos*, los postres...); no salen *Caldo gallego* ni *Pulpo á feira*, ni los títulos *Pescados y mariscos* ni *Carnes*. |

### RF-07. Filtrar por precio máximo
| | |
|---|---|
| **Origen** | R7, R8, R9 |
| **Descripción** | Solo los platos con `precio <= precio_max`. Se admite la coma decimal. |
| **Criterios de aceptación** | `?precio_max=9` → 11 platos ("precio medio: 6,73 €"), incluidos *Empanada de zamburiñas* y *Tortilla de Betanzos* (cuestan justo `9,00 €`) pero no *Zorza con cachelos* (`9,50 €`). `?precio_max=9,5` → 12 platos, ya con *Zorza con cachelos*. `?precio_max=0` → "No hay platos con esos filtros". `?vegetariano=1&precio_max=5` → "3 platos · precio medio: 4,83 €". |

### RF-08. Validar la categoría
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `categoria` vacía = todas. Si llega y no es un entero de una categoría existente, se muestra "Categoría no válida" y no se filtra por categoría (los demás filtros sí se aplican). |
| **Criterios de aceptación** | `?categoria=99`, `?categoria=abc`, `?categoria=0`, `?categoria=1.5`, `?categoria[]=1` y `?categoria=1 OR 1=1` muestran "Categoría no válida" y la carta completa (18 platos), con *Todas* seleccionada. |

### RF-09. Validar el precio máximo
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `precio_max` vacío = sin límite. Si llega y no es un número mayor o igual que 0, se muestra "El precio máximo debe ser un número mayor o igual que 0" y no se filtra por precio. |
| **Criterios de aceptación** | `?precio_max=abc`, `?precio_max=-3`, `?precio_max[]=1` y `?precio_max=1 OR 1=1` muestran el error y la carta completa. `?categoria=99&precio_max=abc&vegetariano=1` muestra los dos errores y los 7 platos vegetarianos. |

### RF-10. Sin resultados
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Si ningún plato cumple los filtros, el mensaje "No hay platos con esos filtros", sin títulos de categoría ni resumen. |
| **Criterios de aceptación** | `?categoria=6` y `?precio_max=0` muestran el mensaje y ningún precio medio. |

### RF-11. Error de la base de datos
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | Si la conexión o una consulta lanzan una `PDOException`, se muestra "La carta no está disponible en este momento" y nada más (ni el formulario ni detalles técnicos). |
| **Criterios de aceptación** | Con un puerto equivocado en `config.php`, la página muestra solo ese mensaje: no aparecen `SQLSTATE`, el mensaje de la excepción, el usuario ni la contraseña. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MySQL / MariaDB; funciona en XAMPP o con `php -S`. | Normas del módulo |
| RNF-02 | Acceso a la base de datos solo con **PDO**. | Enunciado |
| RNF-03 | Una única página `index.php` que se envía a sí misma por GET; la aplicación solo lee la base de datos. | Enunciado |
| RNF-04 | El usuario de la aplicación es `gestor`, que solo tiene permiso `SELECT` sobre `barbaio` (mínimo privilegio). | Enunciado |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Datos de conexión en `config.php`; `conectar()` en `conexion.php`. Las consultas, en funciones con parámetros y valor de retorno (por ejemplo, en `consultas.php`). | R1, R2 |
| RNF-06 | En `index.php`, primero la lógica (leer, validar, consultar, preparar los datos) y después el HTML, con `foreach ... :` / `endforeach`. | Organización |
| RNF-07 | Tipos en los parámetros y en los valores de retorno de las funciones; comentarios que expliquen cada parte. | Calidad |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-08 | Todo valor que viene del usuario llega a la base de datos con una consulta preparada y marcadores con nombre; nunca se concatena en el SQL. | R8 |
| RNF-09 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`), también los datos de la base de datos y lo que escribió el usuario. | Seguridad |
| RNF-10 | Se valida todo lo que llega por la URL, también si llega como array (`?categoria[]=1`). | R9 |
| RNF-11 | El mensaje de error de la base de datos no muestra detalles técnicos (mensaje de la excepción, usuario, contraseña). | R3 |
| RNF-12 | La aplicación no produce avisos ni errores de PHP con ninguna entrada. | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-13 | Hoja de estilos propia (`estilos.css`), sin librerías externas. | Enunciado |
| RNF-14 | Precios con dos decimales, coma decimal y el símbolo del euro (`14,50 €`). | R4 |
| RNF-15 | Los mensajes de error de los filtros se ven encima de la carta y la carta se sigue mostrando. | R9 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de la tarea, incluido `barbaio.sql`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Número de platos de cada categoría junto a su título.
- Búsqueda por texto en el nombre o la descripción.
- Mostrar también los platos no disponibles, tachados.
- Elegir el orden de la carta (con una lista fija de órdenes permitidos).
- Gestión de la carta (alta, modificación y baja de platos): necesitaría un usuario con más permisos.
