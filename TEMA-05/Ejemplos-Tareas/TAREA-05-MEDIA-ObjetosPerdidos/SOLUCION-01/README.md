# TAREA-05 MEDIA: Objetos perdidos de la conserjería del IES de Rodeira — SOLUCIÓN-01

**Enfoque**: aplicación **por capas** con Composer. Solo la carpeta `public/` se abre desde el navegador; las
clases (namespace `Perdidos\`, autoload PSR-4) están en `src/` y las plantillas Blade (BladeOne) en `views/`.
Cada página de `public/` es un pequeño **controlador**: lee y valida la entrada, pide los datos al repositorio
(que es el único que escribe SQL) y le pasa el resultado a una vista.

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | Librerías (`eftec/bladeone`, `fakerphp/faker`, `picqer/php-barcode-generator`) y autoload PSR-4 `Perdidos\` → `src/`. |
| `config.php` | Datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`). |
| `arranque.php` | Lo primero que incluye cada página: `vendor/autoload.php`, `config.php`, manejador de excepciones (sin datos técnicos para el usuario), `session_start()` y las funciones `irA()` y `campo()`. |
| `src/Conexion.php` | Una única conexión PDO compartida (atributo `static`): `Conexion::pdo()`. |
| `src/Objeto.php` | **Modelo**: constructor con promoción de propiedades `readonly`, `CATEGORIAS` y `ESTADOS` (listas blancas), `desdeFila()`, `estaDevuelto()` y `validar()`. |
| `src/ObjetoRepositorio.php` | **Todo el SQL** de `objetos`: `listar()` con filtros y `LIKE`, `contar()`, `borrarTodo()`, `insertar()`, `buscarPorCodigo()`, `codigoNuevo()`, `marcarDevuelto()` y `contarPorEstado()` (`GROUP BY`). Recibe el PDO en el constructor. |
| `src/Conserje.php` | Conserje identificado y `Conserje::login()` con `password_verify()`. |
| `src/Sesion.php` | Lo que se guarda en `$_SESSION`: datos *flash* (`flash()`, `sacar()`, `mensaje()`), el conserje (`entrar()`, `salir()`, `conserje()`) y el token CSRF (`token()`, `tokenValido()`). |
| `src/Etiqueta.php` | EAN-13: `digitoControl()` (función propia), `esValido()`, `nuevoCodigo()` y `svg()` (código de barras con picqer). |
| `src/Plantillas.php` | Envuelve BladeOne (`views/` y `cache/` con `__DIR__`); `mostrar()` añade a todas las vistas el mensaje *flash*, el conserje y el token. |
| `views/plantillas/base.blade.php` | Plantilla común: `@yield('titulo')`, `@include` de la cabecera, mensaje *flash* y `@yield('contenido')`. |
| `views/plantillas/cabecera.blade.php` | Nombre del conserje (o "Invitado") y su menú; "Cerrar sesión" es un formulario POST. |
| `views/*.blade.php` | `listado`, `detalle`, `alta`, `login` e `instalacion`: heredan de la base con `@extends` / `@section`. |
| `public/index.php` | Listado con filtros GET validados con listas blancas; si no hay objetos, a `instalacion.php`. |
| `public/instalacion.php` + `crear-datos.php` | Datos de prueba con Faker (`es_ES`, `seed(2025)`, `unique()->ean13()`), por POST y en una transacción. |
| `public/detalle.php` | Ficha y etiqueta de `?codigo=...` (13 cifras y dígito de control; 400 / 404 si no vale o no existe). |
| `public/login.php`, `logout.php` | Entrar (`session_regenerate_id(true)`) y salir (vaciar la sesión, borrar su cookie, `session_destroy()`), siempre con token CSRF. |
| `public/alta.php` | Alta (solo conserjes) con errores por campo y valores guardados en la sesión (PRG); el código lo genera el servidor. |
| `public/devolver.php` | Entrega de un objeto (solo conserjes, POST con token): nombre obligatorio, `UPDATE ... WHERE estado = 'custodia'` y `rowCount()`. |
| `cache/` | Plantillas compiladas por BladeOne (se crean solas; la carpeta tiene que existir y poder escribirse). |

## Cómo instalarla y probarla

1. Base de datos: importa [`../perdidos.sql`](../perdidos.sql) con `mysql -u root -p < perdidos.sql` o, en
   phpMyAdmin, *Importar*. Crea las tablas, los conserjes y el usuario `gestor`, pero **ningún objeto**. Se puede
   volver a ejecutar siempre que se quiera para empezar de cero. Si tu MySQL / MariaDB no usa el puerto 3306 (en
   algunos XAMPP es el 3307), cámbialo en `config.php`.
2. Librerías: en esta carpeta, `composer install` (crea `vendor/`, que no se entrega nunca).
3. Servidor: `php -S localhost:8000 -t public` en esta carpeta y abre http://localhost:8000. También se puede
   copiar la carpeta a `htdocs` y abrir `http://localhost/<carpeta>/public/`.
4. La primera vez, la aplicación lleva a la página de **instalación**: crea 20 objetos de prueba. La semilla de
   Faker es fija (2025), así que con la misma cantidad salen siempre los mismos objetos (en la misma versión de
   PHP: desde PHP 8.3 Faker usa otro generador de números aleatorios y los datos cambian).

Conserjes de prueba (las contraseñas están guardadas en la base de datos con `password_hash()`):

| Usuario | Contraseña | Nombre |
|---|---|---|
| `xose` | `rodeira2026` | Xosé Lorenzo Pazos |
| `uxia` | `chaves2026` | Uxía Rivas Otero |

Cosas que conviene probar a mano: `detalle.php?codigo=8412345678901` (dígito de control incorrecto: debería ser
5), `index.php?categoria=xx` o `index.php?estado[]=1` (se ignoran), buscar `%` (no encuentra nada: el comodín se
escapa), registrar un objeto con la fecha `2026-02-30`, entregar un objeto dos veces (abre la ficha en dos
pestañas) y cambiar con el inspector el valor del campo oculto `token` antes de enviar un formulario.

**Con el depurador** (Xdebug + VS Code, configuración *Listen for Xdebug* y el servidor con
`php -S localhost:8000 -t public`): pon un punto de ruptura en `Plantillas::mostrar()` y mira `$datos` antes de
pintar cada vista; en `Etiqueta::digitoControl()` mira cómo crece `$suma`; en `ObjetoRepositorio::listar()` mira
la consulta y `$parametros` con distintos filtros; y en `alta.php` sigue un envío con errores: POST → `flash()` →
redirección → GET → `sacar()`. Para ver la sesión: herramientas del navegador → *Aplicación* → *Cookies*
(`PHPSESSID`, con `HttpOnly` y `SameSite=Lax`).

## Tres trampas de BladeOne (comprobadas)

- `{{ }}` escapa con `htmlentities()`, no con `htmlspecialchars()`: en el HTML generado `Uxía` aparece como
  `Ux&iacute;a` (el navegador lo muestra bien, pero si buscas el texto en el código fuente no lo encuentras).
- `$loop` solo existe dentro de `@foreach`; con `@forelse` no está definido (avisos *Undefined variable $loop*).
  Por eso el listado usa `@forelse` / `@empty` y las estadísticas, `@foreach` con `$loop->last`.
- Además, BladeOne compila las llaves **aunque estén dentro de un comentario** `{{-- --}}`: en un comentario no
  escribas llaves dobles ni llaves con admiraciones.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar (después de `composer install`
en el paso): lo que aún no está hecho no aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (cada clase con sus métodos y su firma, cada página con sus partes, cada vista con sus bloques) y la estructura Blade (`@extends`, `@section`), sin código PHP. |
| paso2 | Estructura por capas: `composer.json` (autoload PSR-4), `config.php`, `arranque.php`, `Conexion`, `Objeto` (promoción de propiedades, `readonly`, `desdeFila()`), `ObjetoRepositorio::listar()` sencillo, `Plantillas` con BladeOne, plantilla común con `@include` de la cabecera y listado con `@forelse` / `@empty`. |
| paso3 | Datos de prueba con Faker: `instalacion.php` y `crear-datos.php` (solo POST, cantidad validada, semilla fija, `unique()->ean13()`, transacción), sesión y mensajes *flash* (`Sesion`), `irA()`, `campo()` e inicio que lleva a la instalación si no hay objetos. |
| paso4 | Ficha de un objeto: `Etiqueta::digitoControl()` y `esValido()`, validación del código de la URL (400 / 404), `buscarPorCodigo()`, código de barras SVG con picqer pintado con `{!! !!}` y enlaces desde el listado. |
| paso5 | Conserjes: `Conserje::login()` con `password_verify()`, `session_regenerate_id(true)`, token CSRF en todos los formularios POST, cerrar la sesión por POST, permisos (crear datos, alta) y alta con validación, errores y valores en la sesión (PRG) y código EAN-13 generado sin repetir. |
| **paso6 (último)** | **Solución completa.** Filtros por categoría y estado (listas blancas) y búsqueda con `LIKE` (comodines escapados, dos parámetros), estadísticas con `COUNT(*)` y `GROUP BY`, y entrega de objetos (`devolver.php`: POST, CSRF, nombre obligatorio, no se puede devolver dos veces). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso4" "SOLUCION PASO A PASO/paso5"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden (primero `composer install`).
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2: cómo encuentra Composer la clase `Perdidos\ObjetoRepositorio` en
     `src/ObjetoRepositorio.php` (PSR-4) y por qué la página no escribe SQL ni HTML;
   - paso2 → paso3 en `crear-datos.php`: por qué la semilla fija, por qué `DELETE` y no `TRUNCATE` dentro de la
     transacción y por qué crear datos va por POST y no con un enlace;
   - paso3 → paso4 en `Etiqueta.php` y `detalle.blade.php`: el dígito de control y por qué aquí sí se usa
     `{!! !!}`;
   - paso4 → paso5: el token CSRF (prueba a cambiarlo con el inspector) y el patrón PRG con los errores en la
     sesión (recarga la página después de un error);
   - paso5 → paso6 en `ObjetoRepositorio`: `addcslashes()` para `%` y `_`, los dos parámetros `:texto1` y
     `:texto2`, y el `WHERE estado = 'custodia'` de `marcarDevuelto()`.
