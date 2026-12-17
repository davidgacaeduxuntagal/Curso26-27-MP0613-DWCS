# Requisitos — TAREA-05 (AVANZADA): Inventario del material informático del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5, parte 2**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R13) del que procede cada uno. Los criterios de aceptación
suponen la base de datos recién creada con `sql/inventario.sql` (tabla vacía) y una sesión nueva; los datos de
Faker son al azar, así que con ellos solo se comprueban cantidades y formatos.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Composer | Gestor de dependencias de PHP: descarga las librerías de Packagist en `vendor/` y genera el autoload. |
| Autoload PSR-4 | Regla que relaciona un espacio de nombres con una carpeta: `Clases\Equipo` → `src/Equipo.php`. |
| Blade | Motor de plantillas: vistas `.blade.php` con `@extends`, `@section`, `@foreach`, `{{ }}`… que se compilan a PHP en `cache/`. |
| Faker | Librería que inventa datos realistas (nombres, fechas, códigos) para probar. |
| CODE128 | Formato de código de barras lineal que admite letras y cifras. |
| Código del inventario | `RD` + año de alta con 2 cifras + 6 cifras, p. ej. `RD25004817`. Único. |
| Mensaje *flash* | Mensaje que una página deja en la sesión para que la siguiente lo muestre una sola vez. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige, para que recargar no repita la operación. |

---

## 1. Requisitos funcionales

### RF-01. Página de inicio
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | `index.php` no muestra nada: redirige a `equipos.php` si `hayEquipos()` y a `instalacion.php` si no. |
| **Criterios de aceptación** | Con la tabla vacía, `index.php` muestra "El inventario está vacío" y el botón *Crear datos de prueba*. Después de crearlos, `index.php` muestra el listado con "20 equipos". |

### RF-02. Crear los datos de prueba
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | `crearDatos.php` por POST vacía la tabla (`TRUNCATE`) y crea 20 equipos con Faker; por GET solo redirige a `index.php`. |
| **Criterios de aceptación** | `GET crearDatos.php` con la tabla vacía → sigue saliendo la instalación. `POST crearDatos.php` → "Se han creado 20 equipos de prueba.", "20 equipos" y todos los códigos empiezan por `RD`. Volver a crearlos deja otra vez 20 equipos (no 40). |

### RF-03. Listar los equipos
| | |
|---|---|
| **Origen** | R9, R13 |
| **Descripción** | Tabla ordenada por aula, tipo, marca y modelo. Fecha `dd/mm/aaaa`; "Sin número de serie" si es `NULL`. Si no hay equipos: "Todavía no hay equipos." con un enlace a la instalación. |
| **Criterios de aceptación** | Con la tabla vacía, `equipos.php` muestra "0 equipos" y "Todavía no hay equipos". Un equipo dado de alta el 2025-09-01 sale como `01/09/2025`. |

### RF-04. Filtrar por aula
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | `?aula=` filtra si es una de `AULAS`; si no (o si llega como array), se ignora. El desplegable muestra cuántos equipos tiene cada aula y conserva la elegida. |
| **Criterios de aceptación** | `?aula=B-11` → "… equipos en el aula B-11" y la opción B-11 seleccionada. `?aula=<script>alert(1)</script>` y `?aula[]=A-01` → se muestran los 20 equipos, sin avisos y sin que aparezca `<script>alert`. |

### RF-05. Formulario de alta
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `fcrear.php` muestra el formulario con los tipos y las aulas de las constantes, la fecha de hoy por defecto y el aviso "El código del inventario se genera automáticamente al guardar.". Muestra los errores y los valores que haya en la sesión y los borra. |
| **Criterios de aceptación** | Después de un alta con errores, `fcrear.php` los muestra con `value="Lenovo"`; si se vuelve a pedir `fcrear.php`, ya no salen ni los errores ni los valores. |

### RF-06. Validar el alta
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `crearEquipo.php` (solo POST; por GET redirige a `fcrear.php`) valida con `Equipo::validar()` y comprueba que el número de serie no está en la tabla. Con errores: `$_SESSION['errores']`, `$_SESSION['viejos']` y redirección a `fcrear.php`. |
| **Criterios de aceptación** | `tipo=Tostadora, marca=Lenovo, modelo=(vacío), aula=Z-99, fecha_alta=2031-01-01, numero_serie=a` → los cinco errores de tipo, modelo, aula, fecha y número de serie, y la marca se conserva. `tipo[]=Monitor` → "Elige un tipo de la lista.". `fecha_alta=2024-02-30` → error de fecha. `marca=<b>X</b>` sale escapada (`&lt;b&gt;`). |

### RF-07. Guardar el alta
| | |
|---|---|
| **Origen** | R4, R10 |
| **Descripción** | Sin errores: `nuevoCodigo()` genera un código que no existe, `insertar()` lo guarda (número de serie en mayúsculas, `NULL` si está vacío) y se redirige a `equipos.php?aula=…` con el mensaje. |
| **Criterios de aceptación** | Portátil, Lenovo, ThinkPad E14, B-11, 2025-09-01, `pf-3x9k2` → "Equipo dado de alta con el código RD…", listado del aula B-11 con "Lenovo ThinkPad E14" y `PF-3X9K2`. Otro equipo con el número de serie `PF-3X9K2` → "Ya hay un equipo con ese número de serie.". Proyector Epson EB-X51 sin número de serie → "Sin número de serie". Después, el listado tiene 22 equipos. |

### RF-08. Dar de baja
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | `borrar.php` por POST con `id` entero positivo de un equipo que existe: lo borra. En cualquier otro caso, "Ese equipo no existe.". Siempre redirige a `equipos.php`. |
| **Criterios de aceptación** | `id=abc`, `id[]=1`, `id=999999` y `GET borrar.php?id=1` → "Ese equipo no existe." y no se borra nada. `POST id=1` → "Equipo RD… dado de baja." y un equipo menos. |

### RF-09. Códigos de barras
| | |
|---|---|
| **Origen** | R6, R9 |
| **Descripción** | Cada fila del listado tiene el código del inventario como código de barras CODE128 en SVG, con el texto debajo. |
| **Criterios de aceptación** | El listado contiene la columna "Código de barras" y elementos `<svg` (sin `<?xml` dentro del HTML). Un lector de códigos de barras (o una aplicación del móvil) lee el mismo código que sale en la columna *Código*. |

### RF-10. Hoja de etiquetas
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | `etiquetas.php?aula=…` muestra una tarjeta por equipo del aula. Sin aula válida, redirige al listado con un aviso. El listado filtrado tiene el botón *Etiquetas de …*. |
| **Criterios de aceptación** | `etiquetas.php?aula=B-11` → "Etiquetas del aula B-11", "IES de Rodeira - B-11", "Lenovo ThinkPad E14" y su `<svg`. `etiquetas.php` sin aula → "Elige un aula para imprimir sus etiquetas.". En la vista previa de impresión no aparecen ni el menú ni los botones. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | **PHP 8** y MySQL / MariaDB (XAMPP); funciona con `php -S localhost:8000 -t public` o desde `htdocs`. | Tema 1 |
| RNF-02 | Dependencias instaladas con **Composer**: `philo/laravel-blade`, `milon/barcode` y `fzaninotto/faker`; autoload PSR-4 (`Clases\` → `src/`) con `optimize-autoloader`. | Enunciado |
| RNF-03 | Estructura de carpetas `public/`, `src/`, `views/`, `cache/`, `sql/`; `vendor/` no se entrega. | Enunciado |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Un fichero por clase, todas en el espacio de nombres `Clases`; herencia `Equipo extends Conexion` (abstracta) y `CodigoBarras extends DNS1D`. | Rúbrica |
| RNF-05 | Las páginas de `public/` no contienen SQL ni HTML: llaman a métodos de las clases y a `Vista::mostrar()`. | Enunciado |
| RNF-06 | Todas las vistas heredan de una plantilla común. | Rúbrica |
| RNF-07 | Código comentado y nombres en castellano. | Rúbrica |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-08 | Consultas preparadas para todo lo que llega del usuario; el nombre de columna de `existe()` se comprueba contra una lista fija. | Tema 4 |
| RNF-09 | En las vistas, `{{ }}` (escapa con `htmlspecialchars`); `{!! !!}` solo para el SVG que genera la librería. | Tema 5 |
| RNF-10 | Las operaciones que modifican datos (crear datos de prueba, alta, baja) solo se hacen por POST, y las que borran piden confirmación. | Buenas prácticas |
| RNF-11 | Se valida en el servidor todo lo que llega (también `id` y `aula`); ninguna entrada produce avisos de PHP. | Normas del módulo |
| RNF-12 | Si no se puede conectar, se muestra un mensaje sin datos internos (ni usuario, ni contraseña, ni la excepción). | Tema 4 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-13 | Bootstrap 5 y Font Awesome 6 por CDN; errores debajo de cada campo y formularios pegajosos. | Enunciado |
| RNF-14 | La hoja de etiquetas se imprime sin el menú ni los botones (`@media print`). | R12 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-15 | Se entrega en el repositorio privado de GitHub del alumno, en la carpeta `TEMA-05`, **sin** `vendor/` ni los ficheros de `cache/` (con un `.gitignore`), con capturas del listado, del formulario con errores y de la hoja de etiquetas. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Modificar equipos, buscar por código con un lector, códigos QR, paginación.
- Usuarios y permisos (solo el departamento puede dar de alta o de baja).
- Sustituir `philo/laravel-blade` y `fzaninotto/faker` (abandonados) por librerías mantenidas, como
  `jenssegers/blade` y `fakerphp/faker`.
