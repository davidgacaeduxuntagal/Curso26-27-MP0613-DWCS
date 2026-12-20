# Requisitos — TAREA-05 (MEDIA): Objetos perdidos de la conserjería del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R17) del que procede cada uno. Los criterios de aceptación
suponen la base de datos recién importada (`perdidos.sql`, sin objetos), un navegador sin cookies de la
aplicación y PHP 8.2 (con la semilla fija, Faker genera siempre los mismos datos en la misma versión de PHP).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Objeto en custodia | Objeto encontrado que está guardado en la conserjería (estado `custodia`). |
| Entrega (devolución) | Dar el objeto a quien lo reclama: se guarda su nombre y la fecha, y el estado pasa a `devuelto`. |
| EAN-13 | Código de 13 cifras de los códigos de barras de los productos; la última es el **dígito de control**. |
| Dígito de control | Cifra que se calcula con las otras 12 (pesos 1, 3, 1, 3…) y que detecta errores al teclear el código. |
| Capas | Separación del código: controladores (`public/`), modelo y acceso a datos (`src/`) y vistas (`views/`). |
| Repositorio | Clase que contiene todo el SQL de una tabla y devuelve objetos del modelo. |
| PSR-4 | Norma de autoload: el namespace `Perdidos\` corresponde a la carpeta `src/` y cada clase a un fichero con su nombre. |
| Blade / BladeOne | Motor de plantillas: `{{ }}` escapa, `{!! !!}` no escapa, `@extends`, `@section`, `@yield`, `@include`, `@forelse`… |
| Faker | Librería que inventa datos verosímiles (nombres, fechas, códigos); con `seed()` siempre los mismos. |
| Mensaje *flash* | Dato que una página deja en la sesión para que la siguiente lo muestre una sola vez. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige, para que recargar no lo repita. |
| Token CSRF | Valor aleatorio guardado en la sesión que cada formulario POST debe devolver, para que otra web no pueda enviar formularios en nombre del usuario. |

---

## 1. Requisitos funcionales

### RF-01. Instalación cuando no hay objetos
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Si la tabla `objetos` está vacía, `index.php` redirige a `instalacion.php`, que lo explica y ofrece un formulario POST hacia `crear-datos.php` con la cantidad. |
| **Criterios de aceptación** | Con la base de datos recién importada, abrir `index.php` muestra "Datos de prueba", "Todavía no hay ningún objeto registrado" y el botón "Crear datos de prueba". Abrir `crear-datos.php` por GET vuelve a la instalación sin crear nada. |

### RF-02. Crear los datos de prueba con Faker
| | |
|---|---|
| **Origen** | R6 |
| **Descripción** | `crear-datos.php` (solo POST) valida la cantidad, borra todos los objetos y crea N nuevos con Faker `es_ES` y semilla 2025, dentro de una transacción. |
| **Reglas** | Cantidad: entero de 5 a 100. Códigos con `unique()->ean13()`. Fecha del hallazgo entre el 15/09/2026 y el 30/11/2026. Unos 3 de cada 10, devueltos a un nombre inventado unos días después. |
| **Salida** | Mensaje *flash* "Se han creado N objetos de prueba." en el listado. |
| **Criterios de aceptación** | `cantidad=abc`, `cantidad=4` o `cantidad[]=20` → "La cantidad debe ser un número entero entre 5 y 100." y no se crea nada. `cantidad=20` → el listado dice "20 objetos" y el mensaje; al recargar, el mensaje ya no sale. Volver a crear 20 objetos produce los mismos códigos. |

### RF-03. Listado
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Tabla de objetos, los más recientes primero, con el número de objetos mostrados. El código enlaza con `detalle.php?codigo=…`. |
| **Criterios de aceptación** | Después de crear 20 objetos: "20 objetos", 20 filas con su código de 13 cifras, la fecha en formato `dd/mm/aaaa` y "En custodia" o "Devuelto". Si ningún objeto cumple los filtros: "0 objetos" y "No hay ningún objeto que mostrar.". |

### RF-04. Filtros y búsqueda
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Formulario GET con categoría, estado y texto. Categoría y estado se comprueban contra listas blancas; el texto se busca en descripción y lugar con `LIKE` preparado. |
| **Reglas** | Un valor que no está en la lista o que llega como array se ignora (sin avisos). El texto se recorta a 50 caracteres; `%` y `_` se buscan literalmente. |
| **Criterios de aceptación** | `?categoria=llaves` → solo filas de la categoría `llaves` y la opción marcada. `?categoria=xx` y `?categoria[]=ropa&estado[]=1` → los 20 objetos, sin ninguna opción marcada. `?estado=devuelto` → solo objetos devueltos. `?q=biblio` → solo objetos encontrados en la Biblioteca. `?q=%` y `?q=_` → "0 objetos". `?q=<script>alert(1)</script>` → el texto aparece escapado en el campo de búsqueda y no se ejecuta nada. |

### RF-05. Estadísticas
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Encima del listado, "En custodia: N · Devueltos: M", con una consulta `COUNT(*)` y `GROUP BY estado`. |
| **Criterios de aceptación** | Después de crear 20 objetos, N + M = 20. Después de entregar un objeto, N baja 1 y M sube 1. Si no hay devueltos, sale "Devueltos: 0". |

### RF-06. Ficha y etiqueta con código de barras
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `detalle.php?codigo=…` valida el código, busca el objeto y muestra sus datos y la etiqueta: código de barras EAN-13 en SVG, el código y la descripción. |
| **Reglas** | Código que no tiene exactamente 13 cifras (o que llega como array) → HTTP 400 "El código de un objeto tiene 13 cifras.". Dígito de control incorrecto → HTTP 400 "El código … no es un EAN-13 válido: su dígito de control debería ser N.". Código válido inexistente → HTTP 404 "No hay ningún objeto con el código …". |
| **Criterios de aceptación** | El código de un objeto del listado muestra un `<svg>` (sin `<?xml` delante) y el código debajo. `?codigo=abc`, `?codigo=841234567890` y `?codigo[]=1` → 400 "tiene 13 cifras". `?codigo=8412345678901` → 400 "debería ser 5". `?codigo=4006381333930` → 400 "debería ser 1". `?codigo=8412345678905` → 404. Ninguno muestra avisos de PHP. |

### RF-07. Dígito de control
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | `Etiqueta::digitoControl(string $doce): int` calcula el dígito de un código de 12 cifras con pesos 1, 3, 1, 3… de izquierda a derecha; `Etiqueta::esValido()` comprueba un código de 13. Es código propio (no se usa el de la librería). |
| **Criterios de aceptación** | `841234567890` → 5 (suma 105). `400638133393` → 1 (suma 89). Todos los códigos que genera Faker son válidos para `esValido()`. Con un argumento que no son 12 cifras, lanza `InvalidArgumentException`. |

### RF-08. Login de conserjes
| | |
|---|---|
| **Origen** | R12, R14 |
| **Descripción** | Formulario POST con usuario, contraseña y token. La contraseña se comprueba con `password_verify()` contra el hash de la tabla. Si es correcta: `session_regenerate_id(true)`, el conserje en la sesión y redirección al listado. |
| **Criterios de aceptación** | `xose` / `mala` o `nadie` / `rodeira2026` → "Usuario o contraseña incorrectos." y el campo usuario conserva `xose`. Sin token → "El formulario ha caducado.". `clave[]=…` → incorrectos, sin avisos. `xose` / `rodeira2026` → "Hola, Xosé Lorenzo Pazos…", la cabecera muestra su nombre, "Registrar objeto" y "Cerrar sesión". `uxia` / `chaves2026` también entra. Abrir `login.php` ya identificado lleva al listado. |

### RF-09. Cerrar la sesión
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | Botón "Cerrar sesión" (formulario POST con token) hacia `logout.php`: vacía `$_SESSION`, borra la cookie de sesión y llama a `session_destroy()`. |
| **Criterios de aceptación** | Abrir `logout.php` por GET o enviarlo con un token falso no cierra la sesión. Con el token correcto: "Has cerrado la sesión." y la cabecera dice "Invitado"; después, `alta.php` lleva al login. |

### RF-10. Token CSRF
| | |
|---|---|
| **Origen** | R14 |
| **Descripción** | El token se crea una vez por sesión con `random_bytes(32)` y va en un campo oculto de cada formulario POST; se comprueba con `hash_equals()` antes de hacer nada. |
| **Criterios de aceptación** | Enviar login, alta, crear datos o entrega sin token, o con `token=falso` → "El formulario ha caducado. Vuelve a intentarlo." y no cambia nada en la base de datos. |

### RF-11. Permisos
| | |
|---|---|
| **Origen** | R15 |
| **Descripción** | Las páginas que cambian datos comprueban en la sesión que hay un conserje identificado (con `header()` + `exit`). Crear datos de prueba con la tabla vacía está permitido a cualquiera. |
| **Criterios de aceptación** | Sin identificarse: `alta.php` (GET o POST) → login con "Inicia sesión como conserje para registrar objetos."; `devolver.php` → login con "… para entregar objetos."; con 20 objetos en la tabla, `instalacion.php` muestra "Solo un conserje puede volver a crear los datos de prueba." sin formulario, y un POST a `crear-datos.php` con token válido tampoco los crea. Un invitado no ve "Registrar objeto" en la cabecera ni el enlace para volver a crear los datos en el listado. |

### RF-12. Alta de un objeto
| | |
|---|---|
| **Origen** | R16 |
| **Descripción** | Formulario con descripción, categoría, lugar y fecha del hallazgo. Con errores: errores y valores a la sesión y redirección a `alta.php` (PRG). Sin errores: código nuevo generado por el servidor, INSERT y redirección a la ficha. |
| **Reglas** | Descripción 3-100 caracteres, categoría de la lista, lugar 2-60, fecha `AAAA-MM-DD` real y no posterior a hoy. Código: `20` + 10 cifras al azar + dígito de control, que no tenga ya otro objeto. |
| **Criterios de aceptación** | `descripcion=ab, categoria=xx, lugar=<b>X</b>, fecha=2026-02-30` → los errores de descripción, categoría y fecha; los campos conservan `ab`, `&lt;b&gt;X&lt;/b&gt;` (escapado) y `2026-02-30`; al recargar, los errores ya no salen. `categoria[]=ropa, lugar=P, fecha=2099-01-01` → errores de categoría, lugar y "no puede ser posterior a hoy". "Cargador USB-C de Uxía", electrónica, Cafetería, 2026-12-01 → ficha con "Objeto registrado con el código 20…", el código de barras, "01/12/2026" y "En custodia"; el listado pasa a 21 objetos. |

### RF-13. Entrega de un objeto
| | |
|---|---|
| **Origen** | R17 |
| **Descripción** | En la ficha de un objeto en custodia, un conserje ve un formulario POST (token, código en un campo oculto, nombre de quien lo recoge). `devolver.php` valida y ejecuta un `UPDATE` que solo cambia el objeto si sigue en custodia. |
| **Criterios de aceptación** | Nombre vacío (o solo espacios, o como array) → vuelve a la ficha con "Escribe el nombre de quien recoge el objeto (de 3 a 80 caracteres).". Código manipulado (`1234567890123`) → "El código del objeto no es válido.". "Antía Souto" → "Objeto entregado a Antía Souto." y la ficha dice "Devuelto a Antía Souto el (fecha de hoy)" sin formulario. Enviarlo otra vez → "Este objeto no se puede entregar: no existe o ya se había devuelto." y el nombre guardado no cambia. Un invitado ve en la ficha "Para entregar el objeto a su dueño, inicia sesión como conserje.". |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 o superior (XAMPP del aula), sin avisos en PHP 8.4; funciona con `php -S localhost:8000 -t public` o desde `htdocs`. | Normas del módulo |
| RNF-02 | Base de datos MySQL / MariaDB `perdidos` creada con `perdidos.sql`; la aplicación se conecta con el usuario `gestor` (no con `root`). | R2 |
| RNF-03 | Composer con `eftec/bladeone` ^5.0, `fakerphp/faker` ^1.24 y `picqer/php-barcode-generator` ^3.4; autoload PSR-4 `Perdidos\` → `src/`. | R1 |
| RNF-04 | Solo `public/` es accesible desde el navegador; `src/`, `views/`, `cache/`, `vendor/` y la configuración quedan fuera. | R3 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Una clase por fichero en `src/`, namespace `Perdidos`, `declare(strict_types=1)`, tipos en parámetros, propiedades y retornos (`?Tipo` para los que admiten `null`). | R3 |
| RNF-06 | Todo el SQL está en `ObjetoRepositorio` (y el login, en `Conserje`); las páginas de `public/` no escriben SQL ni HTML. | R3 |
| RNF-07 | Las vistas heredan de una plantilla común (`@extends`) con la cabecera incluida (`@include`). | R4 |
| RNF-08 | Rutas de ficheros con `__DIR__` (funcionan se ejecute desde donde se ejecute). | R2, R3 |
| RNF-09 | Código comentado y legible, pensado para depurar con Xdebug (variables intermedias con nombre, métodos cortos). | Normas del módulo |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-10 | Consultas preparadas con parámetros en todo lo que lleva datos (filtros, búsqueda, códigos, login, altas, entregas). | R8, R12, R16, R17 |
| RNF-11 | Toda salida de datos escapada con `{{ }}`; `{!! !!}` solo para el SVG generado por el servidor, justificado en un comentario. | R4, R10 |
| RNF-12 | Se valida todo lo que llega: filtros con listas blancas, el código de la URL y del campo oculto, campos que llegan como array. Ningún aviso de PHP con ninguna entrada. | R8, R10, R17 |
| RNF-13 | Contraseñas con `password_hash()` / `password_verify()`; mismo mensaje si falla el usuario o la contraseña; `session_regenerate_id(true)` al entrar. | R12 |
| RNF-14 | Las acciones que cambian datos van por POST con token CSRF (nunca un enlace GET); después del POST, `header('Location: …')` seguido de `exit`. | R6, R13, R14, R16, R17 |
| RNF-15 | El usuario no ve nunca mensajes técnicos (errores de PDO, rutas): se registran con `error_log()`. | R2 |
| RNF-16 | Cookie de sesión con `httponly` y `SameSite=Lax`. | R2 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-17 | Estilos propios en `public/estilos.css`, sin CDN; al imprimir la ficha solo sale la etiqueta. | Enunciado |
| RNF-18 | Mensajes claros, formularios pegajosos y errores debajo de cada campo. | R12, R16 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-19 | Se entregan `composer.json`, `composer.lock` y la carpeta `cache/` vacía, nunca `vendor/`. | R1 |
| RNF-20 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta indicada por el profesor. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Hoja de etiquetas para imprimir todas las de los objetos en custodia.
- Filtro de objetos con más de 60 días en custodia (para donarlos).
- `enum Estado: string` en lugar de la constante `ESTADOS`.
- Bloqueo temporal del login después de varios intentos fallidos y `password_needs_rehash()`.
