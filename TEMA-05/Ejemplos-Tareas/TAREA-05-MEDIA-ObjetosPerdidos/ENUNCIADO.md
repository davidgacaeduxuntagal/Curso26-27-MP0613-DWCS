# TAREA-05 (nivel MEDIO): Objetos perdidos de la conserjería del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web con PHP: sesiones, autenticación y capas**

## Caso práctico

En la conserjería del IES de Rodeira se acumulan sudaderas, cargadores, estuches y llaves que alguien se dejó en
la cafetería o en el gimnasio. Ahora se apuntan en una libreta y, cuando un alumno pregunta por su chaqueta, hay
que buscar página por página. **Xosé** y **Uxía**, los conserjes, piden a BK Programación una aplicación sencilla:
cualquiera puede consultar qué se ha encontrado, pero solo ellos registran objetos y los entregan a su dueño.

—Cada objeto irá en una bolsa con una **etiqueta con código de barras** —propone **Carlos**—, así lo buscamos con
el lector. —Esta vez lo hacemos bien desde el principio —añade **María**—: **clases** en `src/` con
**namespaces**, **Composer** para las librerías y **plantillas Blade** para el HTML. —Y para probar no vamos a
escribir cien objetos a mano —remata **Juan**—: los inventa **Faker**.

## Enunciado

Programa una aplicación web en PHP **por capas**:

```
public/      lo único accesible desde el navegador: una página (controlador) por acción + estilos.css
src/         las clases, namespace Perdidos\ (autoload PSR-4 de Composer)
views/       plantillas Blade (BladeOne); todas heredan de views/plantillas/base.blade.php
cache/       plantillas compiladas (la carpeta tiene que existir)
arranque.php, config.php, composer.json, composer.lock
```

Los datos se guardan en MySQL / MariaDB: importa [`perdidos.sql`](perdidos.sql) (crea las tablas `objetos` y
`conserjes` y los dos conserjes, pero **ningún objeto**). Las páginas de `public/` no escriben SQL ni HTML: piden
los datos a las clases y se los pasan a una vista. Usa tus propios estilos (`estilos.css`), sin CDN.

### Bloque 1: estructura por capas

- **R1. Composer.** `composer.json` con `eftec/bladeone` (^5.0), `fakerphp/faker` (^1.24) y
  `picqer/php-barcode-generator` (^3.4), `"php": ">=8.2"`, licencia `GPL-3.0-or-later` y autoload **PSR-4**
  `Perdidos\` → `src/`. Se entregan `composer.json` y `composer.lock`, **nunca** `vendor/`.
- **R2. Arranque y configuración.** `config.php` con los datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`,
  `DB_USUARIO`, `DB_CLAVE`). `arranque.php`, que incluyen todas las páginas antes de escribir nada, carga
  `vendor/autoload.php` y `config.php`, inicia la sesión (cookie `httponly` y `SameSite=Lax`) y hace que, si algo
  falla (por ejemplo, la base de datos), el usuario vea un mensaje sencillo y no el error técnico.
- **R3. Clases** (una por fichero, `declare(strict_types=1)`, tipos en parámetros y retornos):

  | Clase | Responsabilidad |
  |---|---|
  | `Conexion` | Una única conexión PDO compartida (`Conexion::pdo()`), con excepciones, `FETCH_ASSOC` y preparadas reales. |
  | `Objeto` | Modelo: constructor con **promoción de propiedades** `readonly` (código, descripción, categoría, lugar, fecha del hallazgo como `DateTimeImmutable`, estado, a quién se devolvió y cuándo); constantes `CATEGORIAS` y `ESTADOS`; `desdeFila()` y `validar()`. |
  | `ObjetoRepositorio` | **Todo el SQL** de `objetos` (recibe el `PDO` en el constructor): listar con filtros, buscar por código, insertar, marcar como devuelto, contar, contar por estado y borrar todo. |
  | `Conserje` | Usuario y nombre, y `login()` con `password_verify()`. |
  | `Sesion` | Mensajes *flash*, el conserje identificado y el token CSRF. |
  | `Etiqueta` | Dígito de control EAN-13 (función **propia**), validación de un código, código nuevo y SVG con picqer. |
  | `Plantillas` | Envuelve BladeOne con las carpetas `views/` y `cache/` (rutas con `__DIR__`). |

- **R4. Plantilla común.** `views/plantillas/base.blade.php` con `@yield('titulo')`, la cabecera incluida con
  `@include` (nombre del conserje identificado o "Invitado"), el mensaje *flash* y `@yield('contenido')`. Las
  vistas (`listado`, `detalle`, `alta`, `login`, `instalacion`) usan `@extends` y `@section`. Toda salida de datos
  con `{{ }}`.

### Bloque 2: datos de prueba y consulta

- **R5. Instalación.** Si la tabla `objetos` está vacía, `index.php` redirige a `instalacion.php`, que explica la
  situación y muestra un formulario POST hacia `crear-datos.php` con la cantidad (entero de 5 a 100; 20 por
  defecto).
- **R6. Datos con Faker.** `crear-datos.php` (solo POST) borra todos los objetos y crea N con
  `Faker\Factory::create('es_ES')` y **semilla fija** `seed(2025)` (para que las pruebas se puedan repetir):
  categoría y lugar de una lista, descripción verosímil para cada categoría, fecha entre el 15/09/2026 y el
  30/11/2026, códigos con `unique()->ean13()` y unos 3 de cada 10 ya devueltos (a un nombre inventado, unos días
  después del hallazgo). Todo en una **transacción**. Vuelve al listado con "Se han creado N objetos de prueba.".
- **R7. Listado** (`index.php`). Tabla con código, descripción, categoría, lugar, fecha (`dd/mm/aaaa`) y estado
  ("En custodia" o "Devuelto"), los más recientes primero, con `@forelse` / `@empty` ("No hay ningún objeto que
  mostrar."), y el número de objetos que se muestran. El código enlaza con la ficha.
- **R8. Filtros y búsqueda** (formulario GET). Categoría y estado, que se comprueban contra **listas blancas**
  (un valor que no está en la lista, o que llega como array, se ignora), y un texto (hasta 50 caracteres) que se
  busca en la descripción y en el lugar con `LIKE` en una consulta preparada; `%` y `_` se buscan como caracteres
  normales, no como comodines. Lo elegido queda marcado en el formulario.
- **R9. Estadísticas.** Encima del listado, cuántos objetos hay en custodia y cuántos se han devuelto, con una sola
  consulta `COUNT(*)` + `GROUP BY` (y 0 si de un estado no hay ninguno). Usa `$loop` en un `@foreach`.
- **R10. Ficha y etiqueta** (`detalle.php?codigo=...`). El código tiene que tener 13 cifras (si no, "El código de
  un objeto tiene 13 cifras.", HTTP 400) y un dígito de control correcto (si no, "... no es un EAN-13 válido: su
  dígito de control debería ser N.", HTTP 400); si no existe, HTTP 404. La ficha muestra los datos y la
  **etiqueta**: el código de barras EAN-13 en SVG (picqer), el código y la descripción. Explica en un comentario
  de la vista por qué aquí, y solo aquí, se pinta con `{!! !!}`.
- **R11. Dígito de control.** `Etiqueta::digitoControl($doce)` calcula el dígito de un código de 12 cifras: se
  multiplican las cifras, de izquierda a derecha, por 1, 3, 1, 3… se suman y el dígito es lo que le falta a la suma
  para llegar a la decena siguiente (0 si ya es decena). Ejemplos reales: `841234567890` → **5**;
  `400638133393` → **1**.

### Bloque 3: conserjes

- **R12. Login** (`login.php`). Usuario y contraseña contra la tabla `conserjes` con `password_verify()`. Si son
  correctos: `session_regenerate_id(true)`, el conserje en la sesión y al listado con "Hola, *nombre*…". Si no,
  "Usuario o contraseña incorrectos." (el mismo mensaje en los dos casos) y el usuario se mantiene escrito.
- **R13. Cerrar la sesión** (`logout.php`, solo POST con token): vacía la sesión, borra su cookie, la destruye y
  muestra el login con "Has cerrado la sesión.".
- **R14. Token CSRF.** Todos los formularios POST (login, cerrar sesión, crear datos, alta y entrega) llevan un
  campo oculto con el token de la sesión (`random_bytes`), que se comprueba con `hash_equals()`. Si no coincide:
  "El formulario ha caducado. Vuelve a intentarlo." y no se hace nada.
- **R15. Permisos.** Sin conserje identificado: `alta.php` y `devolver.php` llevan al login con un aviso, y
  **con objetos en la tabla** no se pueden volver a crear los datos de prueba ("Solo un conserje puede volver a
  crear los datos de prueba."). Con la tabla vacía, cualquiera puede crearlos (es la instalación).
- **R16. Alta** (`alta.php`). Descripción (3-100 caracteres), categoría (de la lista), lugar (2-60) y fecha del
  hallazgo (fecha real, no posterior a hoy). Si hay errores, se guardan en la sesión **con lo escrito** y se
  redirige a `alta.php`, que los muestra debajo de cada campo una sola vez (formulario pegajoso con PRG). Si todo
  está bien, el **servidor** genera el código: `20` + 10 cifras al azar + su dígito de control, sin repetir uno que
  ya exista; guarda el objeto y va a su ficha con "Objeto registrado con el código …".
- **R17. Entrega** (`devolver.php`, POST desde la ficha). Nombre de quien lo recoge obligatorio (3-80 caracteres);
  se guarda con la fecha de hoy y el estado pasa a "devuelto". El código (campo oculto) se valida. Un objeto ya
  devuelto **no se puede devolver otra vez**: "Este objeto no se puede entregar: no existe o ya se había
  devuelto.".

### Pistas

- `composer init` y `composer require eftec/bladeone fakerphp/faker picqer/php-barcode-generator`; después de
  cambiar el autoload, `composer dump-autoload`. Con PSR-4, la clase `Perdidos\Objeto` está en `src/Objeto.php`.
- BladeOne: `new BladeOne($vistas, $cache, BladeOne::MODE_AUTO)` y `echo $blade->run('listado', $datos)`.
  `{{ }}` escapa con `htmlentities()`: en el código fuente de la página `Uxía` aparece como `Ux&iacute;a`.
  **Ojo**: en BladeOne `$loop` solo existe dentro de `@foreach` (no en `@forelse`), y las llaves se compilan
  incluso dentro de un comentario `{{-- --}}`.
- picqer: `(new BarcodeGeneratorSVG())->getBarcode($codigo, BarcodeGeneratorSVG::TYPE_EAN_13, 2, 60)` devuelve
  un fichero SVG completo, con `<?xml ...?>` delante: para meterlo en el HTML quédate desde `<svg`. Con 13 cifras
  comprueba el dígito de control y, si no cuadra, lanza una excepción: valida antes.
- Con `PDO::ATTR_EMULATE_PREPARES => false` no se puede repetir un parámetro con nombre: para buscar el mismo
  texto en dos columnas usa `:texto1` y `:texto2`. Para que `%` no sea comodín: `addcslashes($texto, '%_\\')`.
- `UPDATE ... WHERE codigo = :codigo AND estado = 'custodia'` y `rowCount()` te dicen si se ha entregado.
- `TRUNCATE` no se puede deshacer dentro de una transacción en MySQL: para borrar todo usa `DELETE`.
- Después de un POST, siempre `header('Location: ...')` seguido de `exit` (patrón PRG).
- Depuración: Xdebug + VS Code con `php -S localhost:8000 -t public`; un punto de ruptura en
  `Plantillas::mostrar()` te deja ver los datos que recibe cada vista.

### Ampliaciones opcionales

- Página de etiquetas para imprimir: todas las de los objetos en custodia, varias por hoja (`@foreach` con
  `$loop->iteration`).
- Avisar de los objetos que llevan más de 60 días en custodia (para donarlos) con un filtro más.
- Usar un `enum Estado: string` en lugar de la constante `ESTADOS`.
- Bloquear el login durante unos minutos después de cinco intentos fallidos (guarda los intentos en la sesión o
  en la base de datos: ¿cuál es mejor y por qué?) y actualizar el hash con `password_needs_rehash()`.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Composer (dependencias, PSR-4, `composer.lock`, sin `vendor/`), `arranque.php` y `config.php`; errores sin datos técnicos (R1, R2) | 1,00 |
| 2. Clases con namespace, una por fichero, con su responsabilidad; todo el SQL en el repositorio, preparado (R3) | 1,50 |
| 3. Plantilla común e `@include`, vistas con `@extends` / `@section`, `@forelse` / `@empty`, `$loop`, `{{ }}` en toda salida (R4) | 1,00 |
| 4. Instalación y datos con Faker: POST, semilla fija, `unique()->ean13()`, transacción (R5, R6) | 1,00 |
| 5. Listado, filtros con listas blancas, búsqueda `LIKE` con comodines escapados y estadísticas con `GROUP BY` (R7-R9) | 1,25 |
| 6. Ficha: validación del código (400 / 404), dígito de control propio y código de barras con `{!! !!}` justificado (R10, R11) | 1,25 |
| 7. Login con `password_verify()`, `session_regenerate_id()`, cerrar la sesión bien y permisos (R12, R13, R15) | 1,00 |
| 8. Token CSRF en todos los formularios POST (R14) | 0,50 |
| 9. Alta: validación, errores y valores en la sesión (PRG), código generado sin repetir (R16) | 1,00 |
| 10. Entrega: nombre obligatorio, no se puede devolver dos veces; código comentado y sin avisos con ninguna entrada (R17) | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/): `arranque.php` y `config.php`, siete clases en `src/`, siete vistas Blade (dos comunes: base y cabecera) y una
página por acción en `public/`. Su [`README`](SOLUCION-01/README.md) explica cómo instalarla (`perdidos.sql`,
`composer install`, `php -S localhost:8000 -t public`), los conserjes de prueba (`xose` / `rodeira2026` y
`uxia` / `chaves2026`) y qué mirar con el depurador. Construcción en 6 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/) (`paso1` solo TODOs; `paso6` = solución completa).
