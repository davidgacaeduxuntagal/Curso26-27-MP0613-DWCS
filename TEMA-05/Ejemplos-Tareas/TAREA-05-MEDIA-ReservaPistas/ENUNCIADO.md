# TAREA-05 (nivel MEDIO): Reserva de pistas del polideportivo municipal de Cangas

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

## Caso práctico

En el polideportivo municipal de Cangas las pistas de pádel, tenis y frontón se reservan por teléfono y se apuntan
en una libreta en conserjería. Los fines de semana el teléfono no para, hay reservas apuntadas dos veces y algún
vecino coge la pista de pádel todas las tardes. El Concello le encarga a **BK Programación** una web sencilla para
que los vecinos reserven por horas desde casa.

**María** le pasa el encargo a **Carlos**: un cuadrante con las pistas y las horas de cada día, entrar con usuario
y contraseña, reservar y cancelar, y una página para la conserjería con lo que se va a recaudar.

—Esta vez no lo metas todo en un `index.php` —le dice **Juan**—. Hazlo **por capas**: clases con `namespace` y el
autoload de Composer, el SQL en los repositorios, las reglas en un servicio y el HTML en las vistas. Y cuidado con
dos cosas: que nadie pueda reservar una pista ya cogida aunque pulsen dos a la vez (de eso se encarga la base de
datos) y que todos los formularios lleven **token CSRF**.

## Enunciado

Programa una aplicación web en PHP que trabaje con la base de datos `polideportivo`, que se crea con el script
[`polideportivo.sql`](polideportivo.sql):

- `usuarios` (`id`, `usuario` único, `nombre`, `hash` con el resultado de `password_hash()`, `rol` `'vecino'` o
  `'admin'`);
- `pistas` (`id`, `nombre`, `deporte`, `precio_hora`): Pádel 1 y Pádel 2 (8 €/h), Tenis (6 €/h) y Frontón (4 €/h);
- `reservas` (`id`, `pista_id`, `usuario_id`, `fecha`, `hora`, `creada`) con **`UNIQUE (pista_id, fecha, hora)`**:
  cada reserva ocupa una pista una hora, de `hora` a `hora + 1`.

El script crea el usuario de MySQL `gestor` (contraseña `secreto`) y datos de prueba con **fechas relativas a hoy**
(`CURDATE() + INTERVAL n DAY`), así que se puede volver a cargar cualquier día. Usuarios de la aplicación:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `admin` | `Admin.2026` | Rosa Abal | administradora |
| `lucia` | `Lucia.2026` | Lucía Fernández | vecina |
| `brais` | `Brais.2026` | Brais Lorenzo | vecino |
| `uxia` | `Uxia.2026` | Uxía Rodal | vecina |
| `iago` | `Iago.2026` | Iago Castro | vecino |

Restricciones:

- **Composer solo para el autoload**: `composer.json` con `"require": {"php": ">=8.2"}` y autoload **PSR-4**
  `Polideportivo\` → `src/`. Sin librerías externas. Se entrega `composer.lock`, **nunca** `vendor/`.
- **Sin motor de plantillas**: las vistas son ficheros PHP de `views/` que se muestran con una función
  `vista(string $nombre, array $datos = []): void`.
- Acceso a datos con **PDO** y consultas preparadas; todo el SQL dentro de las clases de `src/Repositorio/`.
- Toda acción que cambia algo (entrar, salir, reservar, cancelar) va por **POST** con **token CSRF** y termina
  redirigiendo (patrón PRG) con un mensaje *flash*.
- Estilos en un `public/estilos.css` propio (sin CDN).

Estructura que se propone:

```
composer.json  composer.lock  config.php  arranque.php
src/        Conexion.php  Calendario.php  Sesion.php  ReservaException.php
            Modelo/Pista.php  Modelo/Reserva.php  Modelo/Usuario.php
            Repositorio/PistaRepositorio.php  Repositorio/ReservaRepositorio.php  Repositorio/UsuarioRepositorio.php
            Servicio/ReservaServicio.php
public/     index.php  login.php  logout.php  reservar.php  cancelar.php  mis-reservas.php  admin.php  estilos.css
views/      cuadrante.php  login.php  mis-reservas.php  admin.php  error.php
            parciales/cabecera.php  parciales/pie.php  parciales/dias.php  parciales/cancelar.php
```

### Las capas

- **R1. Proyecto Composer.** `composer.json` con nombre, descripción, `"license": "GPL-3.0-or-later"`,
  `"require": {"php": ">=8.2"}`, el autoload PSR-4 y `"config": {"optimize-autoloader": true}`. Cada página de
  `public/` empieza con `require __DIR__ . '/../arranque.php';`, que carga `config.php` y `vendor/autoload.php`.
  Todas las clases usan `declare(strict_types=1);`, su `namespace` y `use` para las de otros namespaces.
- **R2. Conexión.** `config.php` define `DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO` y `DB_CLAVE`.
  `abstract class Conexion` guarda **una única** conexión PDO en un atributo `private static ?PDO`, que crea el
  método `protected static function pdo(): PDO` la primera vez, con DSN con puerto y `charset=utf8mb4` y las opciones
  `ERRMODE_EXCEPTION`, `FETCH_ASSOC` y `ATTR_EMULATE_PREPARES => false`. Los repositorios heredan de `Conexion`.
- **R3. Modelos y repositorios.** `Modelo\Pista`, `Modelo\Reserva` y `Modelo\Usuario` son clases `final` con
  **constructor con promoción de propiedades `public readonly`** y un método `static desdeFila(array $fila): self`.
  Los repositorios tienen **todo** el SQL en métodos `static` que devuelven objetos (o `null`, o números):
  `PistaRepositorio::todas()` / `buscar(id)`, `UsuarioRepositorio::buscarPorNombre(usuario)` / `buscarPorId(id)` y
  `ReservaRepositorio::ocupadas(fecha)`, `contarDelDia(usuarioId, fecha)`, `reservar(...)`, `deUsuario(usuarioId)`,
  `buscar(id)`, `cancelar(id, usuarioId)`, `delDia(fecha)`, `resumenDelDia(fecha)` y `totalDelDia(fecha)`.
- **R4. Vistas y errores.** `arranque.php` define `e()` (`htmlspecialchars` con `ENT_QUOTES` y UTF-8), `euros()`
  (`8.5` → `8,50 €`) y `vista()`, que añade a los datos `$usuario`, `$csrf` y `$flash`, crea una variable por cada
  dato (`extract`) e incluye `views/$nombre.php`. Cada vista incluye `parciales/cabecera.php` y `parciales/pie.php`.
  Con `set_exception_handler()`, cualquier excepción no capturada (por ejemplo, MySQL parado) escribe el detalle con
  `error_log()` y muestra la vista `error` con código **500** y el texto "No se ha podido completar la operación",
  **sin** el mensaje técnico.

### El cuadrante

- **R5. Días y horas.** `Calendario` tiene las constantes `APERTURA = 9`, `CIERRE = 21` y `DIAS = 7`. Se puede
  consultar y reservar **de hoy a hoy + 6**, en franjas de una hora de **9:00 a 21:00** (la última empieza a las 20).
  `fechaValida(mixed $valor): ?string` devuelve la fecha si es una cadena `aaaa-mm-dd` real y está en ese rango;
  si no, `null`.
- **R6. Cuadrante.** `public/index.php?fecha=aaaa-mm-dd` muestra el título "Cuadrante del mié 16/12", un enlace por
  cada uno de los 7 días (el elegido, resaltado) y una tabla: **filas = horas** (`9:00` … `20:00`), **columnas =
  pistas** (nombre, deporte y precio por hora). Sin `fecha` se muestra hoy; con una fecha no válida (`abc`,
  `2099-01-01`, `fecha[]=1`...) también hoy, con el aviso "Ese día no se puede consultar: el cuadrante solo muestra
  hoy y los 6 días siguientes.". Cada celda:

  | Situación | Se muestra |
  |---|---|
  | La hora ya ha empezado (hoy) y está libre | `—` |
  | Libre, sin sesión | "Libre" (y encima: "Para reservar una pista, inicia sesión") |
  | Libre, con sesión | Botón **Reservar** (formulario POST a `reservar.php`) |
  | Reservada por mí | "Tuya" y botón **Cancelar** |
  | Reservada por otro | "Ocupada" (el administrador ve el nombre del vecino y el botón **Cancelar**) |

### Sesiones y control de acceso

- **R7. Clase `Sesion`.** Métodos `static`: `iniciar()` (`session_start` con `cookie_httponly`,
  `cookie_samesite = Lax` y `use_strict_mode`), `entrar(Usuario)`, `salir()`, `usuario(): ?Usuario`,
  `exigirLogin(): Usuario`, `exigirAdmin(): Usuario`, `tokenCsrf(): string`, `comprobarCsrf(): void`,
  `flash(tipo, texto)` y `leerFlash(): ?array`. En `$_SESSION` solo se guardan el **id** del usuario, el token y el
  mensaje *flash*; los datos del usuario se leen de la base de datos (una vez por petición).
- **R8. Entrar.** `login.php` muestra el formulario (usuario, contraseña y token). Al enviarlo se comprueba el
  token, se busca el usuario y se verifica la contraseña con **`password_verify()`**. Si falla el usuario **o** la
  contraseña, el mismo mensaje: "Usuario o contraseña incorrectos." (el campo usuario conserva lo escrito; la
  contraseña, nunca). Si es correcto: `session_regenerate_id(true)`, token nuevo, *flash* "Hola, Lucía Fernández. Ya
  puedes reservar." y redirección al cuadrante. Con la sesión iniciada, la cabecera muestra el nombre, los enlaces
  (Mis reservas y, al administrador, Administración) y el botón **Salir**; si no, el enlace **Entrar**.
- **R9. Salir.** `logout.php` solo actúa por **POST** con token: vacía `$_SESSION`, borra la cookie de la sesión
  (`session_get_cookie_params()`) y llama a `session_destroy()`; después redirige a `login.php`, que muestra "Has
  cerrado la sesión. ¡Hasta pronto!". Por GET no cierra nada.
- **R10. Control de acceso y CSRF.** `reservar.php`, `cancelar.php` y `mis-reservas.php` llaman a
  `exigirLogin()`: sin sesión, *flash* "Tienes que iniciar sesión para continuar." y a `login.php`. `admin.php` llama a
  `exigirAdmin()`: sin sesión, igual; con la sesión de un vecino, código **403** y "Acceso no permitido". Todos los
  POST comprueban el token con **`hash_equals()`**: si falta o no coincide, código **400** y "Petición rechazada",
  sin hacer nada.

### Reservar y cancelar

- **R11. Reservar.** `reservar.php` (solo POST) lee `pista` y `hora` con `filter_input(..., FILTER_VALIDATE_INT)`
  (si no son enteros: "Los datos de la reserva no son válidos.") y `fecha` como texto, y llama a
  `ReservaServicio::reservar(Usuario, int $pistaId, string $fecha, int $hora): Reserva`, que comprueba, **en este
  orden**, y lanza una **`ReservaException`** (excepción propia) con el mensaje:

  | Regla | Mensaje |
  |---|---|
  | La pista existe | "Esa pista no existe." |
  | El día es válido (de hoy a hoy + 6) | "Solo se puede reservar de hoy a dentro de 6 días." |
  | La hora es de 9 a 20 | "Las pistas se reservan por horas, de 9:00 a 21:00." |
  | La hora no ha empezado | "Esa hora ya ha pasado." |
  | Un vecino tiene como mucho **2 reservas el mismo día** (el administrador, sin límite) | "No puedes tener más de 2 reservas el mismo día." |
  | La pista está libre | "Esa pista ya está reservada a esa hora." |

  La última regla **no se comprueba consultando antes**: se hace el `INSERT` y, si el `UNIQUE` lo rechaza, se
  captura la `PDOException` y, si `errorInfo[1]` es **1062**, se lanza la `ReservaException`. Si todo va bien:
  "Reserva confirmada: Pádel 1, mié 16/12 de 10:00 a 11:00 (8,00 €).". Siempre se vuelve al cuadrante de ese día.
- **R12. Mis reservas.** `mis-reservas.php` lista las reservas del usuario **de hoy en adelante** (día, hora,
  pista, precio y botón Cancelar si no ha empezado), el número de reservas y el total ("2 reservas", "12,00 €").
- **R13. Cancelar.** `cancelar.php` (solo POST) recibe el `id` y llama a `ReservaServicio::cancelar(Usuario, int $id)`:
  "Esa reserva no existe." (id inexistente o no válido), "Solo puedes cancelar tus propias reservas." (de otro
  vecino; el administrador puede cancelar cualquiera) y "Esa reserva ya ha empezado o ya ha pasado: no se puede
  cancelar.". El `DELETE` vuelve a filtrar por `usuario_id` (salvo para el administrador). Si se cancela:
  "Reserva cancelada: Pádel 2, mié 16/12 de 11:00 a 12:00.". Vuelve a `mis-reservas.php` o al cuadrante del día,
  según un campo `volver` que se comprueba con una **lista blanca**.

### Administración

- **R14. Página del administrador.** `admin.php?fecha=...` (mismo selector de días y la misma validación) muestra:
  - el **resumen por pista**: número de reservas e importe de cada pista, **también las que no tienen ninguna**
    (`LEFT JOIN` con la fecha en el `ON` y `GROUP BY`);
  - el **total recaudado previsto** del día, con `SUM(p.precio_hora)` y `JOIN` ("Total recaudado previsto ...
    26,00 €");
  - la lista de reservas del día (hora, pista, vecino y precio), ordenada por hora.

### Pistas

- `composer init` (o escribir `composer.json` a mano) y `composer dump-autoload` crean `vendor/autoload.php`. Con
  `optimize-autoloader`, si creas una clase nueva vuelve a ejecutar `composer dump-autoload`.
- `final class PistaRepositorio extends Conexion` y, dentro, `self::pdo()->prepare(...)`.
- `new self((int) $fila['id'], ...)`: un `DECIMAL` llega de MySQL como texto (`'8.00'`): conviértelo a `float`.
- `extract($datos, EXTR_SKIP)` crea `$pistas` a partir de `['pistas' => ...]`. Úsalo solo con datos que elige el
  controlador, **nunca** con `$_POST`.
- `DateTimeImmutable::createFromFormat('!Y-m-d', $texto)` y compara su `format('Y-m-d')` con el texto para rechazar
  fechas imposibles como `2026-02-30`.
- `catch (PDOException $e) { if (($e->errorInfo[1] ?? 0) === 1062) ... }`. Ojo: con InnoDB, el `INSERT` fallido
  también gasta un valor del `AUTO_INCREMENT`.
- `filter_input(INPUT_POST, 'hora', FILTER_VALIDATE_INT)` devuelve `null` si el campo no llega y `false` si no es un
  entero (también si llega `hora[]=10`).
- Para probar las reglas, cambia con F12 los campos ocultos de un botón *Reservar* (`hora` a 25, `pista` a 99,
  `fecha` a otro día) o borra el campo `csrf`.
- `header('Location: ...')` siempre seguido de `exit` (función `irA()`).

### Ampliaciones opcionales

- Caducidad de la sesión por inactividad (guardar en la sesión la hora de la última petición).
- `password_needs_rehash()` al entrar y actualizar el hash si hace falta.
- Hacer a prueba de peticiones simultáneas el límite diario: transacción con `SELECT ... FOR UPDATE`.
- Un `enum Rol: string` en lugar de la cadena `'vecino'` / `'admin'`.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Proyecto Composer con autoload PSR-4, namespaces y `arranque.php` (R1). | 0,75 |
| 2. `Conexion` abstracta con la conexión compartida y opciones de PDO; `config.php` (R2). | 0,75 |
| 3. Modelos `readonly` con `desdeFila()` y repositorios con todo el SQL en consultas preparadas (R3). | 1,25 |
| 4. `vista()`, `e()`, vistas con cabecera y pie, y error 500 sin datos técnicos (R4). | 0,75 |
| 5. Cuadrante: selector de día validado y los cinco estados de cada celda (R5, R6). | 1,25 |
| 6. Clase `Sesion`, login con `password_verify` y `session_regenerate_id`, logout completo por POST (R7-R9). | 1,25 |
| 7. Control de acceso (login, 403) y token CSRF en todos los POST (400) (R10). | 1,00 |
| 8. Reservar: `ReservaServicio`, `ReservaException`, reglas, límite diario, error 1062 y PRG con *flash* (R11). | 1,50 |
| 9. Mis reservas y cancelar (solo las propias, el administrador todas, lista blanca para volver) (R12, R13). | 0,75 |
| 10. Administración: resumen con `LEFT JOIN` y `GROUP BY`, total con `SUM` y `JOIN` (R14). | 0,50 |
| 11. Seguridad general (`e()` en toda salida, sin avisos de PHP con ninguna entrada), comentarios y presentación. | 0,25 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 6 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO: cada clase con sus métodos), `paso2`
(las capas y el cuadrante de solo lectura), `paso3` (entrar y salir con la clase `Sesion`), `paso4` (reservar con
las reglas y el error 1062), `paso5` (mis reservas y cancelar) y `paso6` (administración = solución completa).
Pon un punto de ruptura en el `catch` de `ReservaRepositorio::reservar()` y reserva una pista ocupada cambiando con
F12 el campo oculto `hora`: verás el 1062 en `$e->errorInfo`.
