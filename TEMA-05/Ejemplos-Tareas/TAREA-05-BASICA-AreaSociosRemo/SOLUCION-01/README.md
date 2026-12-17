# TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira — SOLUCIÓN-01

**Enfoque**: varias páginas pequeñas que empiezan todas igual (`require arranque.php`) y un fichero de funciones
de seguridad. Los usuarios están en un array (sin base de datos) con el **hash** de su contraseña; quien ha
entrado se guarda en la **sesión**, que es lo que miran las páginas protegidas.

| Fichero | Qué hace |
|---|---|
| `arranque.php` | Carga `config.php`, `usuarios.php` y `funciones.php` e inicia la sesión con opciones seguras (`cookie_httponly`, `cookie_samesite` y `use_strict_mode`). |
| `config.php` | Constantes: `ROLES` (nombre que se muestra de cada rol), `REGATAS`, `INACTIVIDAD` (de la variable de entorno `REMO_INACTIVIDAD` o 600 s) y `AVISO_INTENTOS` (3). |
| `usuarios.php` | `USUARIOS`: usuario ⇒ nombre, hash (`password_hash(..., PASSWORD_DEFAULT)`) y rol; y `HASH_FICTICIO`, para verificar cuando el usuario no existe. |
| `funciones.php` | `e()`, `campo()`, `redirigir(): never`, `autenticar()` (con `password_verify()` y `password_needs_rehash()`), `exigirLogin(): array` (con la caducidad por inactividad), `exigirRol()` (403) y `cerrarSesion()`. |
| `login.php` | Formulario de acceso: vacíos, credenciales, `session_regenerate_id(true)`, PRG, intentos fallidos y los mensajes que llegan por la URL (`?salida=1`, `?caducada=1`). |
| `index.php` | Portada del área de socios: saludo, rol, próximas regatas, enlace a la directiva (solo si el rol lo permite) y botón *Cerrar sesión*. |
| `directiva.php` | Solo rol `directiva`: listado de las personas con acceso (nunca el hash). Un socio recibe un **403**. |
| `logout.php` | Solo por POST: `cerrarSesion()` y a `login.php?salida=1`. Sin HTML. |
| `estilos.css` | Estilos propios, sin CDN. |

Contenido de la sesión de un socio que ha entrado:

```php
$_SESSION = [
    'usuario'          => ['usuario' => 'uxia', 'nombre' => 'Uxía Lorenzo Piñeiro', 'rol' => 'socio'],
    'ultima_actividad' => 1797328800,     // time() de la última petición a una página protegida
    // 'intentos' => 2,                   // solo antes de entrar, si ha habido intentos fallidos
];
```

Puntos clave:

- **Nunca se guarda ni se compara la contraseña en claro**: `password_verify($clave, $hash)` calcula el hash de lo
  escrito con la misma sal y el mismo coste que el guardado y los compara.
- **Mismo mensaje y mismo tiempo** exista o no el usuario: si no existe, se verifica igualmente contra
  `HASH_FICTICIO` (si no, la respuesta a un usuario inexistente sería unas décimas de segundo más rápida y
  revelaría qué usuarios existen).
- **`session_regenerate_id(true)`** al entrar: el identificador de sesión anterior deja de valer (fijación de
  sesión). Después, redirección a `index.php` (PRG): F5 no vuelve a enviar la contraseña.
- **Control de acceso en cada página**, en el servidor: ocultar el enlace a la directiva no basta (se puede
  escribir la URL); `exigirRol('directiva')` responde `403` a quien ha entrado con otro rol.
- **Cerrar la sesión bien**: `$_SESSION = []`, borrar la cookie con los mismos parámetros que tenía
  (`session_get_cookie_params()`) y fecha pasada, y `session_destroy()`. El mensaje "Has cerrado la sesión" no
  puede ir en la sesión (ya no existe): va en la URL (`?salida=1`), y la página no escribe su valor, solo mira si
  está.
- **Caducidad por inactividad**: `exigirLogin()` compara `time()` con `$_SESSION['ultima_actividad']` y, si han
  pasado más de `INACTIVIDAD` segundos, cierra la sesión y redirige a `login.php?caducada=1`; si no, actualiza la
  hora (cuenta el tiempo **sin actividad**, no el tiempo total).
- Los **intentos fallidos** se cuentan en la sesión del navegador: basta con borrar la cookie para empezar de cero,
  así que es solo un aviso, no una protección (para bloquear de verdad habría que contarlos en el servidor por
  usuario y por IP, normalmente en la base de datos).

## Cómo probarla

No necesita base de datos ni Composer. Desde esta carpeta, `php -S localhost:8000` y abre http://localhost:8000
(o copia la carpeta a `htdocs`). Usuarios de prueba:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `uxia` | `Remo-2025` | Uxía Lorenzo Piñeiro | socio |
| `antia` | `Bateleira-3` | Antía Graña Soliño | socio |
| `noa` | `Ciaboga-12` | Noa Rial Vidal | socio |
| `brais` | `Traineira-7` | Brais Costas Pazos | directiva |

Para no esperar 10 minutos al probar la caducidad, arranca el servidor con la variable de entorno
`REMO_INACTIVIDAD` (en segundos): en Git Bash `REMO_INACTIVIDAD=20 php -S localhost:8000`; en PowerShell
`$env:REMO_INACTIVIDAD=20; php -S localhost:8000`.

Para crear el hash de una contraseña nueva:

```bash
php -r "echo password_hash('NuevaClave-1', PASSWORD_DEFAULT), PHP_EOL;"
```

Con las herramientas del navegador (F12 → *Aplicación* → *Cookies*) mira la cookie `PHPSESSID`: fíjate en que
**cambia** al entrar (`session_regenerate_id`), en que tiene marcadas *HttpOnly* y *SameSite=Lax*, y en que
desaparece al cerrar la sesión. En la pestaña *Red* verás el código **403** de `directiva.php` al entrar como
socia y las redirecciones **302** del login.

## Qué mirar con el depurador

Con Xdebug 3 y VS Code (extensión *PHP Debug*, `xdebug.mode=debug` y `xdebug.start_with_request=yes` en el
`php.ini`):

- Punto de ruptura en `autenticar()` (`funciones.php`): mira `$hash` con un usuario que existe y con uno que no
  (`HASH_FICTICIO`), y el resultado de `password_verify()`. Fíjate en las partes del hash: `$2y$` (bcrypt), `10$`
  (coste) y, después, la sal y el resultado.
- Punto de ruptura en `login.php` justo antes y después de `session_regenerate_id(true)`: compara
  `session_id()` en los dos momentos.
- Punto de ruptura en `exigirLogin()`: mira `$_SESSION['ultima_actividad']`, `time()` y la resta.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de cada página) y el esqueleto HTML, sin código PHP. |
| paso2 | `usuarios.php` con los hashes, `config.php` (roles y regatas), `e()`, `campo()`, `redirigir()`, `arranque.php` con `session_start()` y sus opciones, y el formulario de acceso con la validación de campos vacíos (`trim`), el usuario pegajoso y un mensaje provisional. |
| paso3 | `autenticar()` con `password_verify()`, el hash ficticio y `password_needs_rehash()`; el login completo (mensaje genérico, `session_regenerate_id(true)`, datos en la sesión y PRG); `exigirLogin()` en `index.php` (saludo, rol y regatas); `cerrarSesion()` y `logout.php` por POST con `?salida=1`. |
| **paso4 (último)** | **Solución completa.** Roles: `exigirRol()` con el 403, `directiva.php` y el enlace solo para la directiva; intentos fallidos en la sesión con el aviso desde el tercero; caducidad por inactividad (`INACTIVIDAD`, `?caducada=1`). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso3" "SOLUCION PASO A PASO/paso4"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `funciones.php`: `autenticar()` (por qué se verifica también cuando el usuario no existe y
     por qué el mensaje es el mismo) y `cerrarSesion()` (qué queda si solo se hace `session_destroy()`: la cookie
     sigue en el navegador);
   - paso2 → paso3 en `login.php`: `session_regenerate_id(true)` y la redirección después de entrar;
   - paso3 → paso4: `exigirRol()` y el 403 (prueba a escribir `directiva.php` en la barra de direcciones con la
     sesión de `uxia`), y la caducidad dentro de `exigirLogin()`.
