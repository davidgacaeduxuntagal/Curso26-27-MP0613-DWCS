# Requisitos — TAREA-05 (MEDIA): Reserva de pistas del polideportivo municipal de Cangas

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R14) del que procede cada uno. Los criterios de aceptación usan
los datos de [`polideportivo.sql`](polideportivo.sql) recién cargado; "mañana" es hoy + 1 y "pasado mañana", hoy + 2.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Franja | Una hora de una pista: la reserva con `hora = 18` ocupa de 18:00 a 19:00. Hay 12 franjas al día (de 9 a 20). |
| Cuadrante | Tabla de un día con una fila por franja y una columna por pista. |
| Capas | Controladores (`public/`), vistas (`views/`), servicio con las reglas (`Servicio\`), repositorios con el SQL (`Repositorio\`) y modelos (`Modelo\`). |
| Repositorio | Clase con métodos `static` que hacen las consultas de una tabla y devuelven objetos del modelo. |
| PSR-4 | Regla del autoload de Composer: la clase `Polideportivo\Modelo\Pista` está en `src/Modelo/Pista.php`. |
| Token CSRF | Cadena aleatoria guardada en la sesión que viaja en un campo oculto de cada formulario POST; si no coincide, la petición no viene de nuestra web. |
| Mensaje *flash* | Mensaje que se guarda en la sesión antes de redirigir y se muestra una sola vez en la página siguiente. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige, para que recargar no repita la operación. |
| 1062 | Código de error de MySQL / MariaDB de clave duplicada (lo provoca el `UNIQUE (pista_id, fecha, hora)`). |

---

## 1. Requisitos funcionales

### RF-01. Consultar el cuadrante
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | `public/index.php` muestra el cuadrante de un día (`?fecha=aaaa-mm-dd`, por defecto hoy): 7 enlaces de día (de hoy a hoy + 6, el elegido resaltado) y una tabla con las 4 pistas (nombre, deporte y precio por hora) y las horas de 9:00 a 20:00. |
| **Reglas** | Celda libre con la hora ya empezada → `—`. Libre → "Libre" sin sesión, botón **Reservar** con sesión. Ocupada → "Tuya" (y **Cancelar**) si es mía, "Ocupada" si es de otro, el nombre del vecino (y **Cancelar**) si soy el administrador. |
| **Criterios de aceptación** | Sin sesión, el cuadrante de mañana muestra "Ocupada" en Pádel 1 a las 18:00, Tenis a las 19:00, Pádel 2 a las 11:00 y Frontón a las 9:00; ningún botón Reservar, el aviso "Para reservar una pista, inicia sesión" y no aparece ningún nombre de vecino. Las cabeceras dicen "Frontón · frontón · 4,00 €/h". La última fila es la de las 20:00 (no hay fila de las 21:00). Como Lucía, la celda de Pádel 2 a las 11:00 de mañana dice "Tuya" y el resto de celdas libres tienen el botón Reservar. |

### RF-02. Día no válido
| | |
|---|---|
| **Origen** | R5, R6, R14 |
| **Descripción** | Si `fecha` no es una fecha real `aaaa-mm-dd` entre hoy y hoy + 6, se muestra el día de hoy con un aviso. |
| **Criterios de aceptación** | `?fecha=abc`, `?fecha=2099-01-01`, `?fecha=2020-01-01`, `?fecha=2026-02-30`, `?fecha[]=1` y `?fecha=<script>alert(1)</script>` muestran el cuadrante de hoy y "Ese día no se puede consultar: el cuadrante solo muestra hoy y los 6 días siguientes.", sin avisos de PHP y sin que el `<script>` aparezca en la página. En `admin.php`, el aviso es "Ese día no se puede consultar: se muestra el de hoy.". |

### RF-03. Entrar
| | |
|---|---|
| **Origen** | R7, R8 |
| **Descripción** | Formulario con usuario, contraseña y token CSRF. `password_verify()` contra el hash de la base de datos; si es correcto, `session_regenerate_id(true)`, token nuevo, mensaje *flash* y redirección al cuadrante. |
| **Criterios de aceptación** | `lucia` / `mala` → "Usuario o contraseña incorrectos." y el campo usuario sigue con `lucia` (la contraseña vacía). `nadie` / `Lucia.2026` → el mismo mensaje. `usuario[]=lucia` → el mismo mensaje, sin avisos. Usuario `<script>alert(1)</script>` → se ve escapado (`&lt;script&gt;`). `lucia` / `Lucia.2026` → cuadrante con "Hola, Lucía Fernández. Ya puedes reservar.", el nombre en la cabecera y el botón Salir; al recargar, el mensaje ya no sale. Con la sesión iniciada, `login.php` lleva al cuadrante. La cookie de sesión cambia al entrar. |

### RF-04. Salir
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Botón **Salir** en la cabecera: formulario POST a `logout.php` con el token. Cierra la sesión del todo y vuelve a `login.php`. |
| **Criterios de aceptación** | Pulsar Salir lleva a `login.php` con "Has cerrado la sesión. ¡Hasta pronto!" y el cuadrante vuelve a mostrar Entrar y ningún botón Reservar. Abrir `logout.php` con un GET (o un enlace) no cierra la sesión. Un POST a `logout.php` sin token responde 400. |

### RF-05. Control de acceso
| | |
|---|---|
| **Origen** | R10, R14 |
| **Descripción** | Las páginas privadas exigen sesión (`exigirLogin()`) y `admin.php` exige el rol de administrador (`exigirAdmin()`). |
| **Criterios de aceptación** | Sin sesión, abrir `mis-reservas.php` o `admin.php`, o enviar un POST a `reservar.php` o `cancelar.php`, lleva a `login.php` con "Tienes que iniciar sesión para continuar." y no reserva ni cancela nada. Como Lucía, `admin.php` responde con el código **403** y "Acceso no permitido", y su cabecera no tiene el enlace Administración. |

### RF-06. Token CSRF
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Todos los formularios POST llevan el token de la sesión en un campo oculto `csrf`; los controladores lo comprueban con `hash_equals()` antes de hacer nada. |
| **Criterios de aceptación** | Un POST a `login.php`, `logout.php`, `reservar.php` o `cancelar.php` sin el campo `csrf`, con `csrf=falso` o con `csrf[]=...` responde con el código **400** y "Petición rechazada", y no cambia nada (ni la sesión ni la base de datos). |

### RF-07. Reservar
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | El botón Reservar envía por POST `pista`, `fecha`, `hora` y `csrf` a `reservar.php`, que llama a `ReservaServicio::reservar()` y vuelve al cuadrante de ese día con un mensaje *flash*. |
| **Criterios de aceptación** | Como Lucía, reservar Pádel 1 mañana a las 10 muestra "Reserva confirmada: Pádel 1, *día* de 10:00 a 11:00 (8,00 €)." y esa celda pasa a "Tuya". Recargar la página no repite la reserva. Un GET a `reservar.php` vuelve al cuadrante sin reservar nada. |

### RF-08. Reglas de la reserva
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | Las reglas de R11 se comprueban en `ReservaServicio`, en el orden de la tabla, y cada una lanza una `ReservaException` con su mensaje. |
| **Criterios de aceptación** | `pista` = `99`, `0` o `-3` → "Esa pista no existe.". `fecha` = `2099-01-01`, `2020-01-01`, `abc`, vacía o `fecha[]=...` → "Solo se puede reservar de hoy a dentro de 6 días.". `hora` = `25`, `8`, `21` o `-1` → "Las pistas se reservan por horas, de 9:00 a 21:00.". `hora` = `abc`, `12.5` o vacía, `pista[]=1` o sin `pista` → "Los datos de la reserva no son válidos.". Una hora de hoy que ya ha empezado → "Esa hora ya ha pasado.". Lucía (que ya tiene Pádel 2 mañana a las 11) reserva Pádel 1 mañana a las 10; una tercera reserva mañana (Frontón a las 20) → "No puedes tener más de 2 reservas el mismo día.". La administradora reserva Pádel 1, Pádel 2 y Tenis pasado mañana a las 12 sin ese límite. Ningún caso produce avisos de PHP. |

### RF-09. Reserva duplicada (error 1062)
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | No se comprueba antes si la pista está libre: el `INSERT` falla por el `UNIQUE (pista_id, fecha, hora)`, el repositorio captura la `PDOException` con `errorInfo[1] === 1062` y lanza `ReservaException`. Cualquier otro error de la base de datos llega al manejador de excepciones. |
| **Criterios de aceptación** | Como Lucía, un POST con Pádel 1, mañana, 18 (la de Brais) → "Esa pista ya está reservada a esa hora." y la reserva sigue siendo de Brais. Lucía reserva Tenis dentro de 3 días a las 12 ("Reserva confirmada: Tenis...") y repite el mismo POST → "Esa pista ya está reservada a esa hora.". |

### RF-10. Mis reservas
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | `mis-reservas.php` lista las reservas del usuario de hoy en adelante (por fecha y hora) con día, franja, pista, precio y botón Cancelar si no ha empezado; al pie, cuántas son y el total. |
| **Criterios de aceptación** | Como Lucía, con los datos iniciales: Pádel 2 mañana de 11:00 a 12:00 (8,00 €) y Frontón pasado mañana de 17:00 a 18:00 (4,00 €), "2 reservas", "12,00 €". No sale la de ayer. Si no tiene ninguna, "No tienes reservas a partir de hoy". |

### RF-11. Cancelar
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | Botón **Cancelar** (POST con `id`, `csrf`, `fecha` y `volver`) en "Mis reservas" y en el cuadrante. `ReservaServicio::cancelar()` comprueba que la reserva exista, sea del usuario (o el usuario sea el administrador) y no haya empezado. |
| **Criterios de aceptación** | Como Lucía: `id=1` (de Brais) → "Solo puedes cancelar tus propias reservas."; `id=5` (suya, de ayer) → "Esa reserva ya ha empezado o ya ha pasado: no se puede cancelar."; `id` = `999`, `abc`, `0`, `-4`, vacío o `id[]=3` → "Esa reserva no existe."; `id=3` → "Reserva cancelada: Pádel 2, *día* de 11:00 a 12:00." en "Mis reservas", y repetirlo → "Esa reserva no existe.". Después puede reservar otra vez ese día. Cancelar desde el cuadrante vuelve al cuadrante de ese día; con `volver=https://example.com` y `fecha=<script>` vuelve al cuadrante de hoy. La administradora cancela la reserva 1 de Brais desde el cuadrante. |

### RF-12. Administración
| | |
|---|---|
| **Origen** | R14 |
| **Descripción** | `admin.php` (solo administrador) con selector de día: resumen por pista (reservas e importe, también las pistas sin reservas), total recaudado previsto (`SUM` con `JOIN`) y la lista de reservas del día (hora, pista, vecino, precio). |
| **Criterios de aceptación** | Con los datos iniciales, mañana: Pádel 1 → 1 reserva, 8,00 €; Pádel 2 → 1, 8,00 €; Tenis → 1, 6,00 €; Frontón → 1, 4,00 €; "Total recaudado previsto" 4 reservas, **26,00 €**; la lista empieza por la de Iago Castro (Frontón, 9:00 a 10:00). Pasado mañana: Pádel 1 y Pádel 2 con 0 reservas y 0,00 €, total 10,00 €. En el cuadrante, la administradora ve "Brais Lorenzo" en la celda de Pádel 1 de mañana a las 18:00. |

### RF-13. Error de la base de datos
| | |
|---|---|
| **Origen** | R2, R4 |
| **Descripción** | Si la conexión o una consulta fallan por un motivo inesperado, el manejador de excepciones escribe el detalle con `error_log()` y muestra la vista de error con el código 500. |
| **Criterios de aceptación** | Con MySQL parado (o con un puerto incorrecto en `config.php`), el cuadrante responde 500 con "No se ha podido completar la operación" y no aparece `SQLSTATE` ni ningún dato de la conexión. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 y MySQL / MariaDB; funciona con `php -S localhost:8000 -t public` o en XAMPP. | Módulo |
| RNF-02 | Proyecto Composer con autoload PSR-4 `Polideportivo\` → `src/` y `"require": {"php": ">=8.2"}`, sin librerías externas. Se entregan `composer.json` y `composer.lock`, no `vendor/`. | R1 |
| RNF-03 | Acceso a datos solo con PDO: `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`, DSN con puerto y `utf8mb4`. Una sola conexión por petición (atributo `static` de `Conexion`). | R2 |
| RNF-04 | Sin motor de plantillas: las vistas son ficheros PHP de `views/` que se muestran con `vista()`. | Enunciado |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | Capas: los controladores (`public/`) no tienen SQL ni HTML; las vistas no tienen SQL ni leen `$_GET` / `$_POST`; los repositorios tienen todo el SQL; las reglas están en `ReservaServicio`. | R3, R4, R11 |
| RNF-06 | Una clase por fichero, con `declare(strict_types=1)`, `namespace`, `use` y tipos en parámetros, propiedades y retornos. | R1, R3 |
| RNF-07 | Modelos con constructor con promoción de propiedades `readonly` y `desdeFila()`. | R3 |
| RNF-08 | Las cifras de las reglas (9, 21, 7 días, 2 reservas) son constantes de `Calendario` y `ReservaServicio`, y los mensajes se construyen con ellas. | R5, R11 |
| RNF-09 | Las reglas se comunican con una excepción propia, `ReservaException`, cuyo mensaje se muestra al usuario. | R11, R13 |
| RNF-10 | Las piezas comunes de las vistas están en `views/parciales/` (cabecera, pie, selector de días, botón Cancelar). | R4 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-11 | Contraseñas guardadas con `password_hash()` y comprobadas con `password_verify()`; el mismo mensaje si falla el usuario o la contraseña. | R8 |
| RNF-12 | `session_start()` con `cookie_httponly`, `cookie_samesite` y `use_strict_mode`; `session_regenerate_id(true)` al entrar; al salir, `$_SESSION = []`, cookie borrada y `session_destroy()`. En la sesión solo el id del usuario, el token y el *flash*. | R7-R9 |
| RNF-13 | Todas las acciones que cambian datos van por POST con token CSRF (`random_bytes`, `hash_equals`); 400 si no es válido. Ningún enlace GET reserva, cancela ni cierra la sesión. | R9-R13 |
| RNF-14 | Control de acceso en cada página privada (`exigirLogin()`, `exigirAdmin()` con 403), y `header('Location')` siempre seguido de `exit`. | R10 |
| RNF-15 | Consultas preparadas para todo dato que viene del usuario; el `DELETE` filtra también por `usuario_id`. | R3, R13 |
| RNF-16 | Se valida todo lo que llega, también los campos ocultos (`pista`, `hora`, `fecha`, `id`, `volver`) y la URL (`fecha`); la redirección después de cancelar usa una lista blanca. | R6, R11, R13 |
| RNF-17 | Toda salida pasa por `e()` (`htmlspecialchars`); el usuario nunca ve mensajes técnicos (manejador de excepciones con `error_log()`). Ningún aviso de PHP con ninguna entrada. | R4 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-18 | Estilos en `public/estilos.css` propio: el día elegido, las celdas libres, ocupadas, propias y pasadas se distinguen a simple vista. | Enunciado |
| RNF-19 | Después de cada acción se ve un mensaje claro (*flash*) en la página a la que se vuelve, una sola vez. | R8, R11, R13 |
| RNF-20 | Fechas como "mié 16/12", franjas como "18:00 a 19:00" e importes como "8,00 €". | R6, R11 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-21 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad, con `polideportivo.sql`, `composer.json` y `composer.lock` y sin `vendor/` (en `.gitignore`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Registro de vecinos y cambio de contraseña.
- Caducidad de la sesión por inactividad y `password_needs_rehash()`.
- Límite diario a prueba de peticiones simultáneas (transacción con `SELECT ... FOR UPDATE`).
- Un `enum Rol` para el rol del usuario.
- Reservas de más de una hora seguida o en varias semanas.
