# TAREA-05 (nivel AVANZADO): Inventario del material informático del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5, parte 2 (POO, Composer y Blade)**

## Caso práctico

Cada septiembre el departamento de Informática del IES de Rodeira cuenta a mano los portátiles, monitores,
impresoras y proyectores de cada aula, y cada año la hoja de cálculo tiene más errores. **Juan** propone
programar un pequeño inventario web y pegar en cada equipo una **etiqueta con un código de barras**, para
identificarlo con un lector en segundos.

—No vamos a programar desde cero lo que ya existe —dice **Carlos**—. En Packagist hay librerías para los
códigos de barras, para las plantillas y para inventar datos de prueba; con **Composer** las instalamos en un
minuto. —Y organizamos el código con **clases** y **espacios de nombres** —añade **María**—, que luego hay que
mantenerlo.

## Enunciado

Programa una aplicación web en PHP con programación orientada a objetos para gestionar la tabla `equipos` de la
base de datos `inventario`, que se crea con [`sql/inventario.sql`](SOLUCION-01/sql/inventario.sql) (usuario
`gestor`, contraseña `secreto`; la tabla se crea vacía).

**Dependencias obligatorias**, instaladas con Composer:

| Paquete | Para qué |
|---|---|
| `philo/laravel-blade` | Motor de plantillas Blade: las páginas no escriben HTML. |
| `milon/barcode` | Códigos de barras (se usa el formato **CODE128**, que admite letras y cifras). |
| `fzaninotto/faker` | Datos de prueba inventados. |

El autoload de Composer (PSR-4, con optimizador) carga también nuestras clases: espacio de nombres `Clases`, en
la carpeta `src/`.

```
inventario/
  composer.json  composer.lock  arranque.php
  cache/          plantillas compiladas de Blade (y temporales de milon/barcode)
  public/         las páginas que se piden desde el navegador
  sql/            inventario.sql
  src/            Conexion.php  Equipo.php  Mensaje.php  Vista.php  CodigoBarras.php
  vendor/         lo crea Composer (no se entrega)
  views/          plantillas/plantilla.blade.php  vinstalacion  vequipos  vcrear  vetiquetas
```

```
index.php ──(tabla vacía)──► instalacion.php ──POST──► crearDatos.php ──┐
    └──────(con equipos)──► equipos.php?aula=… ◄──────────────────────────┘
                              │   ├──► fcrear.php ──POST──► crearEquipo.php ──► equipos.php / fcrear.php
                              │   └──POST──► borrar.php ──► equipos.php
                              └──► etiquetas.php?aula=…
```

### Parte 1: el proyecto y las clases

- **R1. Estructura y dependencias.** La estructura de carpetas de arriba, el `composer.json` con las tres
  dependencias, el autoload PSR-4 y `optimize-autoloader`. La carpeta `vendor/` no se entrega: se crea con
  `composer install`.
- **R2. Arranque.** `arranque.php` hace lo que necesitan todas las páginas: incluye `vendor/autoload.php`, inicia
  la sesión y oculta los avisos *Deprecated* de las librerías antiguas. Tiene también dos funciones auxiliares:
  `irA($pagina)` (redirigir y terminar) y `campo($origen, $nombre)` (un campo de `$_POST` / `$_GET` como texto).
- **R3. `Clases\Conexion`.** Clase **abstracta** con los datos de conexión como constantes privadas y la conexión
  PDO en un atributo `protected static`: se crea la primera vez que se construye un objeto de una clase hija y
  la comparten todos (excepciones y `PDO::FETCH_OBJ` por defecto). Si no se puede conectar, un mensaje claro
  sin datos internos.
- **R4. `Clases\Equipo extends Conexion`.** Las constantes `TIPOS` y `AULAS` y **todas** las consultas de la tabla
  (preparadas cuando llevan datos): `hayEquipos()`, `listar(?string $aula)`, `contarPorAula()`, `borrarTodo()`,
  `insertar(array $datos)`, `existe($columna, $valor)`, `nuevoCodigo()`, `buscar($id)`, `borrar($id)` y el método
  estático `validar(array $datos)`.
- **R5. `Clases\Mensaje` y `Clases\Vista`.** `Mensaje` guarda y saca de la sesión un mensaje *flash* (métodos
  `static`). `Vista` envuelve Blade (vistas en `views/`, compiladas en `cache/`) con un método
  `mostrar($vista, $datos)` que añade siempre el mensaje *flash* a los datos.
- **R6. `Clases\CodigoBarras extends Milon\Barcode\DNS1D`.** Le da a la clase de la librería su carpeta de
  temporales (`setStorPath()` es `protected`: lo llama desde su constructor) y tiene un método `svg($codigo)`
  que devuelve el código de barras CODE128 en SVG, con el texto debajo, listo para meter en el HTML.

### Parte 2: las páginas

- **R7. Inicio** (`index.php`). Si la tabla tiene equipos redirige a `equipos.php`; si está vacía, a
  `instalacion.php`, que explica la situación y tiene el botón *Crear datos de prueba*.
- **R8. Datos de prueba** (`crearDatos.php`, **solo por POST**). Vacía la tabla y crea 20 equipos con Faker:
  código `RD` + año de alta (2 cifras) + 6 cifras (`unique()`), tipo y aula al azar de las listas, una marca de
  una lista, modelo como `AB-123`, fecha de alta de los últimos 6 años y, en 8 de cada 10, un número de serie
  único. Después redirige al listado con "Se han creado 20 equipos de prueba.".
- **R9. Listado** (`equipos.php?aula=…`). Tabla con código, tipo, marca y modelo, aula, fecha de alta (`dd/mm/aaaa`),
  número de serie ("Sin número de serie" si es `NULL`), el **código de barras** y un botón de baja. Encima, un
  filtro GET por aula con el número de equipos de cada una ("B-11 (3)") y el número de equipos mostrados. Un
  aula que no es de la lista se ignora (se muestran todas). Debajo, un botón para volver a crear los datos de
  prueba (con confirmación).
- **R10. Alta** (`fcrear.php` + `crearEquipo.php`). Formulario con tipo y aula (`select`), marca, modelo, fecha de
  alta (hoy por defecto) y número de serie opcional. `crearEquipo.php` valida (tabla siguiente); si hay errores
  los guarda **en la sesión** junto con lo escrito y vuelve a `fcrear.php`, que los muestra debajo de cada campo.
  Si todo está bien, genera el código con `nuevoCodigo()` (que no exista ya), inserta, y redirige al listado del
  aula con "Equipo dado de alta con el código RD…".

  | Campo | Regla | Error |
  |---|---|---|
  | tipo | uno de `TIPOS` | Elige un tipo de la lista. |
  | marca | de 2 a 30 caracteres | La marca debe tener entre 2 y 30 caracteres. |
  | modelo | de 1 a 40 caracteres | El modelo debe tener entre 1 y 40 caracteres. |
  | aula | una de `AULAS` | Elige un aula de la lista. |
  | fecha de alta | fecha real entre el 01/01/2000 y hoy | La fecha de alta debe ser una fecha real… |
  | número de serie | vacío, o de 4 a 20 letras, cifras o guiones (se pasa a mayúsculas) y **no repetido** | El número de serie debe tener… / Ya hay un equipo con ese número de serie. |

- **R11. Baja** (`borrar.php`, solo por POST). Valida el `id`; si el equipo existe lo borra ("Equipo RD… dado de
  baja."); si no, "Ese equipo no existe.". Siempre vuelve al listado.
- **R12. Etiquetas** (`etiquetas.php?aula=…`). Hoja para imprimir con una tarjeta por equipo del aula: "IES de
  Rodeira - aula", tipo, marca y modelo y el código de barras. Al imprimir no salen ni el menú ni los botones.
  Sin aula válida, vuelve al listado con "Elige un aula para imprimir sus etiquetas.". Desde el listado filtrado
  hay un botón *Etiquetas de B-11*.
- **R13. Vistas Blade.** Todas las vistas heredan de `plantillas/plantilla.blade.php` (`@extends`, `@section`,
  `@yield`), que tiene la barra de navegación, el título y el mensaje *flash*. Se usan `@foreach`, `@forelse`,
  `@if`, `{{ }}` para escapar y `{!! !!}` solo para el SVG.

### Pistas

- `composer init` crea el `composer.json` paso a paso; `composer require philo/laravel-blade` añade una
  dependencia; `composer dump-autoload -o` regenera el autoload si añades una clase. **Composer 2.9 o posterior**
  se niega a instalar `illuminate/view` 5.x (la que usa `philo/laravel-blade`) porque tiene avisos de seguridad:
  añade `"audit": {"block-insecure": false}` a `config` (y recuerda que en un proyecto real habría que usar una
  librería mantenida).
- `use Clases\Equipo;` al principio de cada página; dentro de una clase con `namespace`, las clases globales de
  PHP se importan (`use PDO;`) o se escriben con `\` (`\PDO`).
- `DNS1D::getBarcodeSVG($codigo, 'C128', $ancho, $alto, $color, $mostrarTexto)` devuelve un fichero SVG entero:
  para meterlo en el HTML, quédate desde `<svg`.
- Faker: `Factory::create('es_ES')`, `randomElement()`, `numerify('RD26######')`, `bothify('??-###')`,
  `dateTimeBetween('-6 years', 'now')`, `boolean(80)` y `unique()` para no repetir.
- Mira lo que genera Blade en `cache/`: es PHP normal y se puede depurar.

### Ampliaciones opcionales

- Modificar un equipo (cambiarlo de aula) con el mismo formulario del alta.
- Buscar un equipo por su código escribiéndolo con un lector de códigos de barras (un lector "teclea" el código
  y pulsa *Intro*).
- Un código QR (`DNS2D`) en la etiqueta con un enlace a la ficha del equipo.
- Paginar el listado de 10 en 10.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Estructura del proyecto, `composer.json` y dependencias instaladas con Composer, autoload PSR-4 optimizado (R1, R2) | 2,00 |
| 2. Clases `Conexion` (abstracta, conexión única) y `Equipo` (herencia, consultas preparadas), con `namespace` (R3, R4) | 2,00 |
| 3. `Mensaje`, `Vista` y `CodigoBarras` (herencia de una clase de una librería) (R5, R6) | 1,00 |
| 4. Datos de prueba con Faker, solo por POST (R8) | 1,00 |
| 5. Inicio con la redirección según haya datos o no, e instalación (R7) | 0,50 |
| 6. Listado con el filtro por aula, "Sin número de serie" y número de equipos (R9) | 1,00 |
| 7. Alta con validación completa, errores y valores en la sesión, número de serie repetido y código único (R10) | 1,25 |
| 8. Baja por POST con mensajes (R11) | 0,50 |
| 9. Códigos de barras en el listado y hoja de etiquetas por aula (R6, R12) | 0,50 |
| 10. Vistas Blade con una plantilla común, diseño con Bootstrap y Font Awesome, código comentado (R13) | 0,25 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/): las páginas de `public/` solo recogen datos, llaman a los métodos de las clases
y eligen la vista; todo el SQL está en `Equipo` y todo el HTML en `views/`. Con el depurador, sigue una petición a
`equipos.php` hasta dentro de `Vista::mostrar()` y abre el fichero compilado que Blade deja en `cache/`.
Construcción paso a paso en [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
