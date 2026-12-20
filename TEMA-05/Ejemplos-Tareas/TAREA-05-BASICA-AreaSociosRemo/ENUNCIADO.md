# TAREA-05 (nivel BÁSICO): Área de socios del Club de Remo de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

## Caso práctico

El Club de Remo de Rodeira, de Cangas, quiere una pequeña **zona privada** en su web: los socios y socias deben
poder consultar el calendario de regatas de la temporada y la directiva necesita, además, una página con la lista
de las personas que tienen acceso. Hasta ahora todo se repartía por un grupo de mensajería y el calendario
cambiaba cada semana.

**María** le encarga el trabajo a **Carlos**, de BK Programación. Antes de empezar, **Juan** le avisa:

—En una zona privada lo importante no es el diseño, es **no dejar puertas abiertas**: las contraseñas nunca en
claro, el mismo mensaje tanto si el usuario no existe como si se equivoca de contraseña, un identificador de
sesión nuevo al entrar, cada página comprobando en el servidor quién eres y qué puedes ver, y un cierre de sesión
que borre de verdad la sesión y la cookie.

## Enunciado

Programa en PHP el área de socios del club. Restricciones:

- **Sin base de datos y sin Composer**: los usuarios están en un array en `usuarios.php`, con el **hash** de su
  contraseña (nunca la contraseña en claro).
- Autenticación con un **formulario propio** y **sesiones** de PHP (`$_SESSION`).
- Todas las páginas empiezan con `require __DIR__ . '/arranque.php';`.
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `arranque.php` | Carga `config.php`, `usuarios.php` y `funciones.php` e inicia la sesión. |
| `config.php` | Constantes: roles, próximas regatas, segundos de inactividad y a partir de cuántos intentos fallidos se avisa. |
| `usuarios.php` | Array de usuarios y un hash ficticio (ver R5). |
| `funciones.php` | `e()`, `redirigir()`, `exigirLogin()`, `exigirRol()`, `cerrarSesion()` y las que necesites. |
| `login.php` | Formulario de acceso. |
| `index.php` | Portada del área de socios. |
| `directiva.php` | Página solo para la directiva. |
| `logout.php` | Cierra la sesión (sin HTML). |
| `estilos.css` | Los estilos. |

Usuarios de prueba (las contraseñas en claro solo están aquí; en `usuarios.php`, solo su hash):

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `uxia` | `Remo-2025` | Uxía Lorenzo Piñeiro | `socio` |
| `antia` | `Bateleira-3` | Antía Graña Soliño | `socio` |
| `noa` | `Ciaboga-12` | Noa Rial Vidal | `socio` |
| `brais` | `Traineira-7` | Brais Costas Pazos | `directiva` |

### Usuarios, sesión y formulario de acceso

- **R1. Usuarios.** `usuarios.php` define el array `USUARIOS`: `usuario => ['nombre' => ..., 'hash' => ...,
  'rol' => 'socio' | 'directiva']`. Los hashes se generan **una vez** con
  `password_hash('Remo-2025', PASSWORD_DEFAULT)` (por ejemplo con `php -r "echo password_hash('Remo-2025',
  PASSWORD_DEFAULT), PHP_EOL;"`) y se pegan en el fichero.
- **R2. Arranque y sesión.** `arranque.php` carga los demás ficheros e inicia la sesión **antes de cualquier
  salida** con opciones seguras:
  `session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true])`.
- **R3. Funciones auxiliares.** `e(string $texto): string` (escapar con `htmlspecialchars`) y
  `redirigir(string $url): never` (cabecera `Location` **seguida de `exit`**).
- **R4. Formulario de acceso.** `login.php` muestra un formulario POST con *Usuario* y *Contraseña*
  (`type="password"`). Al enviarlo se comprueba que ninguno está vacío (`trim`): "Escribe tu usuario.",
  "Escribe tu contraseña.", cada uno junto a su campo. El usuario escrito se conserva (escapado); la contraseña
  **nunca** se vuelve a escribir en el HTML. Ningún dato manipulado (`usuario[]=x`, un campo que no llega...)
  produce avisos de PHP.

### Entrar, la zona de socios y salir

- **R5. Comprobar la contraseña.** Con `password_verify($clave, $hash)`. Si el usuario no existe **o** la
  contraseña no es correcta, el mensaje es el mismo: **"Usuario o contraseña incorrectos."** (no se revela qué
  usuarios existen). Para que tampoco se note por el **tiempo** de respuesta, cuando el usuario no existe se
  llama igualmente a `password_verify()` con un hash ficticio (`HASH_FICTICIO`, el hash de una contraseña
  aleatoria).
- **R6. Entrar.** Si las credenciales son correctas: `session_regenerate_id(true)`, se guardan en la sesión el
  usuario, el nombre, el rol (nunca el hash) y la hora de la última actividad (`time()`) y se **redirige** a
  `index.php` (patrón PRG). Si alguien con la sesión ya abierta abre `login.php`, se le redirige a `index.php`.
- **R7. Control de acceso.** `exigirLogin(): array` devuelve los datos del socio guardados en la sesión o, si no
  ha entrado, redirige a `login.php`. Se llama al principio de cada página protegida.
- **R8. Portada.** `index.php` (cualquier rol) saluda con el nombre y el rol ("Hola, **Uxía Lorenzo Piñeiro**
  *Socio/a*"), muestra la tabla de **próximas regatas** (constante `REGATAS` de `config.php`: fecha en formato
  `d/m/Y`, nombre, lugar y embarcación) y un botón **Cerrar sesión**.
- **R9. Cerrar la sesión.** El botón es un formulario **POST** a `logout.php` (si se abre por GET, solo se
  redirige a `index.php`). `cerrarSesion()` hace las tres cosas: `$_SESSION = []`, borra la cookie de sesión
  (`setcookie()` con los parámetros de `session_get_cookie_params()` y una fecha pasada) y `session_destroy()`.
  Después se redirige a `login.php?salida=1`, que muestra "Has cerrado la sesión. ¡Hasta pronto!" (el mensaje va
  en la URL porque la sesión ya no existe; la página solo mira si el parámetro está, nunca escribe su valor).
  Tras salir, `index.php` vuelve a pedir el usuario y la contraseña.

### Roles, intentos fallidos e inactividad

- **R10. Roles.** `exigirRol(string $rol): array` llama a `exigirLogin()` y, si el rol del socio no es el pedido,
  responde con **`http_response_code(403)`** y una página "Acceso denegado", y termina. `directiva.php` solo es
  para el rol `directiva`: muestra la tabla de personas con acceso (usuario, nombre y rol, **nunca el hash**) y
  cuántas son. En `index.php`, el enlace a la zona de la directiva **solo** aparece si el rol es `directiva`; pero
  ocultar el enlace no basta: una socia que escribe `directiva.php` en la barra de direcciones recibe el 403, y
  sin sesión se redirige a `login.php`.
- **R11. Intentos fallidos.** Cada intento fallido (credenciales incorrectas, no campos vacíos) suma 1 a un
  contador en la sesión. A partir del **tercero**, el formulario muestra "Llevas N intentos fallidos. Si no
  recuerdas tu contraseña, pídele una nueva a la directiva del club." (sin bloquear la cuenta). Al entrar, el
  contador se borra.
- **R12. Caducidad por inactividad.** Si entre dos peticiones a páginas protegidas pasan más de `INACTIVIDAD`
  segundos, se cierra la sesión (`cerrarSesion()`) y se redirige a `login.php?caducada=1`, que muestra "Sesión
  caducada por inactividad. Vuelve a entrar.". Cada petición correcta actualiza la hora de la última actividad
  (cuenta el tiempo **sin hacer nada**, no el tiempo total). `INACTIVIDAD` vale 600 (10 minutos), pero se puede
  cambiar con la variable de entorno `REMO_INACTIVIDAD` para probar:
  `define('INACTIVIDAD', filter_var(getenv('REMO_INACTIVIDAD'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 600);`.

### Pistas

- `session_start()` envía una cabecera (la cookie): debe ejecutarse antes de escribir **nada**, ni un espacio
  antes de `<?php`. Lo mismo `header()`, `setcookie()` y `http_response_code()`.
- `password_hash()` da un resultado distinto cada vez (lleva una sal aleatoria); por eso no se compara con `===`:
  se usa `password_verify()`. El hash empieza por `$2y$10$`: algoritmo bcrypt y coste 10.
- `USUARIOS[$usuario] ?? null` devuelve `null` si el usuario no existe, sin avisos.
- `$_POST['usuario'] ?? ''` puede ser un **array** (`usuario[]=x`): comprueba `is_string()` antes de usar `trim()`.
- Prueba la caducidad sin esperar 10 minutos: `REMO_INACTIVIDAD=20 php -S localhost:8000` (Git Bash) o
  `$env:REMO_INACTIVIDAD=20; php -S localhost:8000` (PowerShell).
- F12 → *Aplicación* → *Cookies*: la cookie `PHPSESSID` debe **cambiar** al entrar y **desaparecer** al salir. En
  *Red* verás el 403 de `directiva.php`.

### Ampliaciones opcionales

- **Token CSRF** en el formulario de acceso y en el de cerrar sesión (`random_bytes`, `bin2hex`, `hash_equals`).
- Guardar los usuarios en un fichero JSON en lugar de en una constante y, cuando `password_needs_rehash()` diga
  que un hash se hizo con un coste antiguo (en PHP 8.4 el coste por defecto de bcrypt sube de 10 a 12),
  sustituirlo por `password_hash($clave, PASSWORD_DEFAULT)` al entrar. (La solución propuesta solo lo anota con
  `error_log()`.)
- Un tercer rol `entrenador` con su propia página, o una página permitida a varios roles
  (`exigirRol(string ...$roles)`).
- Contar los intentos fallidos por usuario en un fichero del servidor (la sesión se pierde con solo borrar la
  cookie) y bloquear 5 minutos tras 5 fallos.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. `usuarios.php` con hashes de `password_hash()` y `arranque.php` con `session_start()` y sus opciones (R1, R2). | 1,00 |
| 2. Formulario de acceso: vacíos con `trim`, usuario pegajoso y escapado, contraseña sin rellenar, sin avisos (R3, R4). | 1,25 |
| 3. `password_verify()`, mensaje genérico y hash ficticio para el usuario inexistente (R5). | 1,50 |
| 4. Entrar: `session_regenerate_id(true)`, datos en la sesión sin el hash, PRG y redirección si ya ha entrado (R6). | 1,25 |
| 5. `exigirLogin()` y portada con saludo, rol y regatas (R7, R8). | 1,00 |
| 6. Cerrar la sesión por POST con las tres operaciones y el mensaje por la URL (R9). | 1,25 |
| 7. `exigirRol()` con 403, `directiva.php` y enlace solo para la directiva (R10). | 1,25 |
| 8. Intentos fallidos con aviso desde el tercero (R11). | 0,50 |
| 9. Caducidad por inactividad (R12). | 0,75 |
| 10. Seguridad general (`htmlspecialchars` en toda salida, `exit` tras cada `Location`, sin avisos), comentarios y presentación. | 0,25 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (usuarios, sesión y
formulario con validación), `paso3` (`password_verify`, entrar, zona protegida y cerrar sesión) y `paso4` (roles
y 403, intentos fallidos y caducidad = solución completa). Pon un punto de ruptura en `autenticar()` de
`funciones.php` y compara `$hash` con un usuario que existe y con uno que no; y otro antes y después de
`session_regenerate_id(true)` en `login.php` para ver cómo cambia `session_id()`.
