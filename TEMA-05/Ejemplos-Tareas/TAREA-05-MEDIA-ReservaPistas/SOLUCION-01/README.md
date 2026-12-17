# TAREA-05 MEDIA: Reserva de pistas del polideportivo municipal de Cangas — SOLUCIÓN-01

**Enfoque**: una aplicación **por capas**, sin motor de plantillas. Las páginas de `public/` son controladores
cortos: leen y validan la entrada, llaman a las clases y eligen una vista. Las reglas están en un servicio, todo el
SQL en los repositorios y todo el HTML en `views/`. Las clases están en el namespace `Polideportivo\` y las carga
el **autoload PSR-4 de Composer** (no hay librerías externas: `composer.json` solo pide `"php": ">=8.2"`).

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | Proyecto Composer: `Polideportivo\` → `src/` (PSR-4). `vendor/` se crea con `composer install` y no se entrega. |
| `config.php` | Datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`). |
| `arranque.php` | Lo incluye cada página: `config.php`, `vendor/autoload.php`, zona horaria, `Sesion::iniciar()`, las funciones `e()`, `euros()`, `vista()`, `irA()` y `campo()`, y un **manejador de excepciones** que escribe el detalle con `error_log()` y muestra una página de error 500 sin datos técnicos. |
| `src/Conexion.php` | `abstract class Conexion`: una única conexión PDO en un atributo `static` (excepciones, `FETCH_ASSOC`, preparadas reales). |
| `src/Modelo/` | `Pista`, `Reserva` y `Usuario`: constructor con **promoción de propiedades `readonly`** y `desdeFila()`. `Reserva` añade `dia()`, `franja()` y `haEmpezado()`; `Usuario`, `claveCorrecta()` (`password_verify`) y `esAdmin()`. |
| `src/Repositorio/` | Todo el SQL (consultas preparadas), con métodos `static`: `PistaRepositorio` (`todas`, `buscar`), `UsuarioRepositorio` (`buscarPorNombre`, `buscarPorId`) y `ReservaRepositorio` (`ocupadas`, `contarDelDia`, `reservar`, `deUsuario`, `buscar`, `cancelar`, `delDia`, `resumenDelDia`, `totalDelDia`). |
| `src/Servicio/ReservaServicio.php` | Las **reglas**: `reservar()` (pista, día, horario, hora pasada, límite diario) y `cancelar()` (solo las propias salvo el administrador, y si no han empezado). Si algo falla, lanza `ReservaException`. |
| `src/ReservaException.php` | Excepción propia; su mensaje se muestra tal cual al usuario. |
| `src/Calendario.php` | Días y horas reservables: `dias()`, `fechaValida()`, `horas()`, `yaEmpezada()`, `nombreDia()`, `franja()`. |
| `src/Sesion.php` | `iniciar()`, `entrar()` (`session_regenerate_id(true)`), `salir()`, `usuario()`, `exigirLogin()`, `exigirAdmin()` (403), `tokenCsrf()`, `comprobarCsrf()` (400), `flash()` y `leerFlash()`. |
| `public/` | `index.php` (cuadrante), `login.php`, `logout.php`, `reservar.php`, `cancelar.php`, `mis-reservas.php`, `admin.php` y `estilos.css`. Es lo único que debería ver el navegador. |
| `views/` | `cuadrante`, `login`, `mis-reservas`, `admin`, `error` y las piezas comunes de `parciales/` (`cabecera`, `pie`, `dias`, `cancelar`). |

Puntos clave:

- **Separación controlador / vista**: `vista('cuadrante', [...])` hace `extract()` de los datos que elige el
  controlador e incluye `views/cuadrante.php`; además añade siempre `$usuario`, `$csrf` y `$flash`. Las vistas solo
  usan `e()`, `euros()`, `if` / `foreach` y métodos de los modelos: nunca SQL ni `$_POST`.
- **Reserva duplicada**: no se pregunta antes si la pista está libre. Se hace el `INSERT` y, si el `UNIQUE
  (pista_id, fecha, hora)` lo rechaza, la `PDOException` trae el código **1062** en `errorInfo[1]` y el repositorio
  lanza `ReservaException('Esa pista ya está reservada a esa hora.')`. Así funciona aunque dos vecinos pulsen a la
  vez. (El límite de 2 reservas por día sí se comprueba con un `COUNT(*)` previo; con dos peticiones simultáneas del
  mismo vecino se podría pasar: para evitarlo haría falta una transacción con `SELECT ... FOR UPDATE`.)
- **Sesión**: solo guarda `usuario_id`, `csrf` y `flash`. `Sesion::usuario()` lee el usuario de la base de datos
  una vez por petición. Al entrar se cambia el identificador de sesión y el token; al salir se vacía `$_SESSION`, se
  borra la cookie y se llama a `session_destroy()`.
- **CSRF**: todos los formularios POST (entrar, salir, reservar, cancelar) llevan el token en un campo oculto y
  `comprobarCsrf()` lo compara con `hash_equals()`; si falla, responde **400** sin hacer nada.
- **PRG**: `reservar.php`, `cancelar.php`, `login.php` y `logout.php` terminan con `irA(...)` (`header('Location')`
  + `exit`) y el resultado se ve en la página siguiente con un mensaje *flash*. `cancelar.php` vuelve a una página
  de una **lista blanca** (`mis-reservas.php` o el cuadrante de un día válido), nunca a una URL que mande el usuario.
- **Administración**: `ocupadas()`, `delDia()` y `deUsuario()` comparten la constante `CONSULTA` (JOIN de las tres
  tablas). `resumenDelDia()` usa `LEFT JOIN ... AND r.fecha = ?` y `GROUP BY` para que también salgan las pistas sin
  reservas; `totalDelDia()`, `SUM(p.precio_hora)` con `JOIN`.

## Cómo instalar y probar

1. Crea la base de datos con [`../polideportivo.sql`](../polideportivo.sql): `mysql -u root -p < polideportivo.sql`
   o, en phpMyAdmin, *Importar*. Se puede volver a ejecutar para empezar de cero (las reservas de ejemplo usan
   fechas relativas a hoy, `CURDATE() + INTERVAL n DAY`, así que nunca caducan).
2. Desde esta carpeta, crea `vendor/` (solo el autoload):

   ```bash
   composer install
   ```

3. Arranca el servidor con `public/` como raíz y abre http://localhost:8000:

   ```bash
   php -S localhost:8000 -t public
   ```

   (O copia la carpeta a `htdocs` y abre `http://localhost/.../public/`. En un servidor real, la raíz del sitio
   sería `public/`: `config.php`, `src/` y `views/` no deben ser accesibles.)
4. Si tu MySQL / MariaDB no está en el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `config.php`.

Usuarios de prueba:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `admin` | `Admin.2026` | Rosa Abal | administradora |
| `lucia` | `Lucia.2026` | Lucía Fernández | vecina |
| `brais` | `Brais.2026` | Brais Lorenzo | vecino |
| `uxia` | `Uxia.2026` | Uxía Rodal | vecina |
| `iago` | `Iago.2026` | Iago Castro | vecino |

## Qué mirar con el depurador (Xdebug + VS Code)

- Un punto de ruptura en `ReservaRepositorio::reservar()`, en el `catch`: reserva una pista ocupada (por ejemplo,
  manipulando con F12 el campo oculto `hora` de un botón *Reservar*) y mira `$e->errorInfo` (`['23000', 1062,
  "Duplicate entry ..."]`).
- En `Sesion::entrar()`: compara `session_id()` antes y después de `session_regenerate_id(true)`, y la cookie
  `PHPSESSID` en las herramientas del navegador.
- En `vista()`: las variables que crea `extract()` y cómo la vista las usa.
- En `Conexion::pdo()`: cuántas veces se crea la conexión en una petición que usa tres repositorios (una).

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene el proyecto completo (sin
`vendor/`) tal como queda al terminar cada paso. En cada paso hay que ejecutar `composer install` una vez antes de
probarlo. `composer.json` y `composer.lock` son iguales en todos los pasos.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase con sus constantes, atributos y métodos (firma y descripción), cada controlador y cada vista con sus TODO y el esqueleto HTML, sin código PHP. |
| paso2 | Las capas y el cuadrante de solo lectura: `config.php`, `arranque.php` (autoload, `e()`, `euros()`, `vista()`, manejador de excepciones), `Conexion`, `Calendario`, `Pista` y `Reserva` (readonly), `PistaRepositorio::todas()`, `ReservaRepositorio::ocupadas()` (JOIN), las vistas `cuadrante` y `error` con `cabecera`, `pie` y el selector de día, y `?fecha=` validada. |
| paso3 | Entrar y salir: `Usuario`, `UsuarioRepositorio`, la clase `Sesion` (`session_start` con opciones, `password_verify`, `session_regenerate_id`, `exigirLogin`, token CSRF y *flash*), `login.php` (error genérico, campo pegajoso, PRG), `logout.php` (POST + token) y el menú del usuario. |
| paso4 | Reservar: `ReservaServicio::reservar()` con las reglas, `ReservaException`, `contarDelDia()` (límite de 2) y `reservar()` (INSERT y código 1062), `reservar.php` (POST, login, CSRF, `filter_input`, PRG) y el botón *Reservar* / "Tuya" en el cuadrante. |
| paso5 | Mis reservas y cancelar: `deUsuario()`, `buscar()`, `cancelar()` (DELETE con `rowCount()`), `ReservaServicio::cancelar()`, `mis-reservas.php` con el total, `cancelar.php` (vuelta con lista blanca) y el botón *Cancelar* (vista parcial). |
| **paso6 (último)** | **Solución completa.** `Sesion::exigirAdmin()` (403), `admin.php` con las reservas del día (`delDia()`), el resumen por pista (`LEFT JOIN` + `GROUP BY`) y el total (`SUM` + `JOIN`), y el administrador ve quién ha reservado cada pista y puede cancelar cualquier reserva. |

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

1. Entregar el enunciado, `polideportivo.sql` y el **paso1**, y pedir que se completen los TODO en orden,
   empezando por `composer init` (o el `composer.json` a mano) y `composer dump-autoload`.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2: `Conexion` abstracta con la conexión `static`, `desdeFila()` y por qué `vista()` puede usar
     `extract()` sin peligro (los datos no vienen de `$_POST`);
   - paso3 → paso4: `ReservaServicio` frente a `ReservaRepositorio` (reglas frente a SQL), el `catch` del 1062 y
     por qué no basta con consultar antes si la pista está libre;
   - paso4 → paso5: el `DELETE ... WHERE id = ? AND usuario_id = ?` como segunda barrera y la lista blanca de
     `cancelar.php`;
   - paso5 → paso6: `LEFT JOIN` con la condición en el `ON` frente al `WHERE` (prueba a cambiarla y mira qué pistas
     desaparecen del resumen).
