# Requisitos — TAREA-05 (BÁSICA): Área de socios del Club de Remo de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R12) del que procede cada uno. Los criterios de aceptación usan
los usuarios de prueba del enunciado y un navegador **sin** sesión abierta al empezar cada caso (salvo que se
diga otra cosa).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Hash | Resultado de `password_hash()`: incluye el algoritmo, el coste, una sal aleatoria y el resumen. No se puede "deshacer" para obtener la contraseña. |
| Hash ficticio | Hash de una contraseña aleatoria que nadie conoce; se usa en `password_verify()` cuando el usuario no existe, para que la respuesta tarde lo mismo. |
| Sesión | Datos que guarda el servidor para un navegador concreto, identificado por la cookie `PHPSESSID`. |
| Fijación de sesión | Ataque en el que se hace que la víctima use un identificador de sesión que el atacante ya conoce; se evita con `session_regenerate_id(true)` al entrar. |
| Rol | `socio` o `directiva`: decide qué páginas puede ver cada persona. |
| 403 | Código HTTP *Forbidden*: se sabe quién es, pero no tiene permiso para esa página. |
| Inactividad | Tiempo transcurrido desde la última petición a una página protegida. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita el envío. |

---

## 1. Requisitos funcionales

### RF-01. Pedir el acceso a quien no ha entrado
| | |
|---|---|
| **Origen** | R6, R7 |
| **Descripción** | `index.php` y `directiva.php`, sin sesión, redirigen a `login.php`. |
| **Criterios de aceptación** | Abrir `http://localhost:8000/` sin sesión muestra el formulario "Iniciar sesión" y no las regatas. Lo mismo con `directiva.php`. |

### RF-02. Validar que los campos no están vacíos
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Usuario y contraseña obligatorios (`trim`); cada error junto a su campo; el usuario se conserva escapado; la contraseña nunca se rellena. |
| **Criterios de aceptación** | Enviar el formulario vacío, o con solo espacios, da "Escribe tu usuario." y "Escribe tu contraseña.". Con usuario `  uxia ` y contraseña vacía sale solo "Escribe tu contraseña." y el campo usuario contiene `uxia`. `usuario[]=uxia&clave[]=x` da los dos errores, sin avisos de PHP. |

### RF-03. Rechazar credenciales incorrectas sin dar pistas
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | `password_verify()`; el mismo mensaje si el usuario no existe o si la contraseña no es la suya; verificación contra el hash ficticio si el usuario no existe. |
| **Criterios de aceptación** | `pepe` / `Remo-2025` y `uxia` / `remo-2025` muestran exactamente "Usuario o contraseña incorrectos.". En el segundo caso, el campo usuario conserva `uxia` y `remo-2025` no aparece en el HTML. Usuario `<script>alert(1)</script>` → el mismo mensaje y el campo contiene `&lt;script&gt;alert(1)&lt;/script&gt;` (no se ejecuta nada). |

### RF-04. Entrar
| | |
|---|---|
| **Origen** | R6, R8 |
| **Descripción** | Con credenciales correctas: nuevo id de sesión, datos en la sesión (sin el hash), redirección a `index.php` con el saludo, el rol y las regatas. |
| **Criterios de aceptación** | `uxia` / `Remo-2025` lleva a `index.php` con "Hola, **Uxía Lorenzo Piñeiro**", la etiqueta *Socio/a*, la tabla de próximas regatas (la primera, *Regata de bateles Vila de Cangas*, *14/03/2027*, *Cangas*, *Batel*) y el botón *Cerrar sesión*; no hay enlace a `directiva.php` y no aparece ningún `$2y$`. La cookie `PHPSESSID` es distinta de la que había antes de entrar. Abrir después `login.php` lleva otra vez a `index.php`. |

### RF-05. Cerrar la sesión
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | POST a `logout.php`: `$_SESSION = []`, borrar la cookie, `session_destroy()` y `login.php?salida=1`. |
| **Criterios de aceptación** | Pulsar *Cerrar sesión* muestra "Has cerrado la sesión. ¡Hasta pronto!" y el formulario; la cookie `PHPSESSID` desaparece del navegador; abrir `index.php` vuelve a pedir el acceso. Abrir `logout.php` escribiendo la URL (GET) con la sesión abierta no la cierra: vuelve a `index.php`. `login.php?salida=<script>alert(1)</script>` no escribe el `<script>` en la página. |

### RF-06. Zona de la directiva
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `directiva.php` solo para el rol `directiva` (`exigirRol()`); para otro rol, 403 y "Acceso denegado"; el enlace de `index.php` solo para la directiva. |
| **Criterios de aceptación** | Con la sesión de `uxia`, abrir `directiva.php` escribiendo la URL devuelve el código **403** y "Acceso denegado" (y no la lista). Con `brais` / `Traineira-7`, `index.php` tiene el enlace a la zona de la directiva y `directiva.php` muestra la tabla con los 4 usuarios (*Uxía Lorenzo Piñeiro*, *Noa Rial Vidal*...), "Total: 4 personas" y ningún hash. |

### RF-07. Aviso de intentos fallidos
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | Contador de intentos fallidos en la sesión; aviso a partir del tercero; se borra al entrar. |
| **Criterios de aceptación** | Tras dos intentos fallidos no hay aviso; tras el tercero, "Llevas 3 intentos fallidos...". Los envíos con campos vacíos no cuentan. Después de entrar y salir, el formulario ya no muestra el aviso. |

### RF-08. Caducidad por inactividad
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | Más de `INACTIVIDAD` segundos sin peticiones a páginas protegidas → `cerrarSesion()` y `login.php?caducada=1`. |
| **Criterios de aceptación** | Con `REMO_INACTIVIDAD=2`: entrar como `brais` y abrir `index.php` tres veces seguidas con 1 segundo de pausa entre ellas mantiene la sesión (más de 2 s en total, pero nunca 2 s sin actividad). Esperar 3 segundos y abrir `index.php` muestra "Sesión caducada por inactividad. Vuelve a entrar." y el formulario; después, `directiva.php` pide el acceso sin el mensaje de caducada. Sin la variable de entorno, la sesión dura 10 minutos sin actividad. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 o superior (XAMPP del aula o `php -S`), sin base de datos ni Composer. | Enunciado |
| RNF-02 | Todas las páginas empiezan con `require __DIR__ . '/arranque.php'`, que inicia la sesión con `cookie_httponly`, `cookie_samesite` y `use_strict_mode`. | R2 |
| RNF-03 | `INACTIVIDAD` se lee de la variable de entorno `REMO_INACTIVIDAD` (entero positivo) o vale 600. | R12 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Ficheros con una responsabilidad clara (tabla del enunciado); funciones con tipos en parámetros y retornos (`exigirLogin(): array`, `redirigir(): never`) y `declare(strict_types=1)`. | Enunciado |
| RNF-05 | El control de acceso está en funciones (`exigirLogin()`, `exigirRol()`), no copiado en cada página. | R7, R10 |
| RNF-06 | Comentarios que explican el porqué de cada medida de seguridad. | Normas del módulo |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | Las contraseñas solo se guardan como hash de `password_hash(..., PASSWORD_DEFAULT)` y se comprueban con `password_verify()`; nunca `md5`, `sha1` ni comparación en claro. | R1, R5 |
| RNF-08 | Mismo mensaje y mismo coste de cálculo exista o no el usuario (hash ficticio). | R5 |
| RNF-09 | `session_regenerate_id(true)` al entrar; en la sesión no se guarda ni la contraseña ni el hash. | R6 |
| RNF-10 | Toda salida escapada con `e()`; los parámetros `salida` y `caducada` de la URL nunca se escriben. | R3, R9, R12 |
| RNF-11 | Cada `header('Location: ...')` va seguido de `exit` (función `redirigir(): never`). | R3 |
| RNF-12 | Cerrar la sesión solo por POST y con las tres operaciones (vaciar, borrar la cookie, destruir). | R9 |
| RNF-13 | Ningún aviso de PHP con ninguna entrada (campos que faltan, arrays en lugar de texto, parámetros extraños en la URL). | R4 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | Mensajes claros en castellano: errores junto a su campo, avisos en la parte superior del formulario. | R4, R9, R11, R12 |
| RNF-15 | `estilos.css` propio, sin CDN; el campo de contraseña es `type="password"` con `autocomplete="current-password"`. | Enunciado |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de la tarea, con todos los ficheros de la aplicación. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Token CSRF en los formularios de acceso y de cerrar sesión.
- Guardar los usuarios en un fichero JSON y actualizar el hash cuando `password_needs_rehash()` lo pida.
- Más roles o páginas permitidas a varios roles.
- Bloqueo temporal de la cuenta tras varios fallos, contado en el servidor (no en la sesión).
- Recordar al usuario con una cookie ("Recuérdame") o recuperar la contraseña por correo.
