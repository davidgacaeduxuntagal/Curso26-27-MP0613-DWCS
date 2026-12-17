# TAREA-05 AVANZADA: Inventario del material informático — SOLUCIÓN-01

**Enfoque**: las páginas de `public/` son "controladores" muy cortos: recogen la entrada, llaman a métodos de las
clases y eligen la vista. Todo el SQL está en `Equipo` y todo el HTML en las vistas Blade.

| Fichero | Qué hace |
|---|---|
| `arranque.php` | Lo incluye cada página: oculta los *Deprecated* de las librerías, `vendor/autoload.php`, `session_start()`, `irA()` y `campo()`. |
| `src/Conexion.php` | `abstract class Conexion`: la conexión PDO única, en `protected static ?PDO $pdo`. |
| `src/Equipo.php` | `class Equipo extends Conexion`: `TIPOS`, `AULAS` y un método por consulta (`listar`, `insertar`, `existe`, `nuevoCodigo`, `borrar`...) y `validar()`. |
| `src/Mensaje.php` | Mensajes *flash* en la sesión (métodos `static`). |
| `src/Vista.php` | Envuelve Blade: `mostrar($vista, $datos)` añade siempre el mensaje *flash*. |
| `src/CodigoBarras.php` | `class CodigoBarras extends DNS1D`: le pasa la carpeta `cache/` a la librería (con su método `protected setStorPath()`) y `svg($codigo)` devuelve el CODE128 listo para el HTML. |
| `public/*.php` | `index`, `instalacion`, `crearDatos` (Faker), `equipos`, `fcrear` + `crearEquipo`, `borrar`, `etiquetas`. |
| `views/` | `plantillas/plantilla.blade.php` y una vista por página: `vinstalacion`, `vequipos`, `vcrear`, `vetiquetas`. |

Dos detalles de las librerías que conviene comentar en clase:

- **Composer 2.9 o posterior** no instala `illuminate/view` 5.x (la que pide `philo/laravel-blade`) porque tiene
  avisos de seguridad: por eso `composer.json` lleva `"audit": {"block-insecure": false}`. Es una buena ocasión
  para hablar de librerías abandonadas (`composer audit`, `composer outdated`).
- `milon/barcode` 6.0.5: `getBarcodeSVG(..., $inline = true)` tiene un fallo (usa una variable sin inicializar),
  así que `CodigoBarras::svg()` pide el SVG completo y se queda desde `<svg`.

## Cómo probarla

1. Crea la base de datos con [`sql/inventario.sql`](sql/inventario.sql) (phpMyAdmin → SQL, o
   `mysql -u root -p < sql/inventario.sql`). Puedes volver a ejecutarlo para empezar de cero.
2. Instala las dependencias desde esta carpeta (crea `vendor/`):

   ```bash
   composer install
   ```

3. Arranca el servidor y abre http://localhost:8000 (o copia la carpeta a `htdocs` y abre `…/public/`):

   ```bash
   php -S localhost:8000 -t public
   ```

4. Si tu MySQL no está en el puerto 3306, define la variable de entorno `DB_PUERTO`.

## Construcción paso a paso

La carpeta [`PASO A PASO`](PASO%20A%20PASO/) tiene el proyecto completo (sin `vendor/`) tal como queda al
terminar cada paso. En cada paso hay que ejecutar `composer install` una vez antes de probarlo. `composer.json`,
`composer.lock` y `sql/inventario.sql` son iguales en todos los pasos.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase con sus métodos (firma y descripción) y cada página y vista con sus TODO, sin código PHP. |
| paso2 | Estructura: `arranque.php`, `Conexion` (abstracta, conexión única), `Equipo::hayEquipos()`, `Mensaje`, `Vista` con Blade, la plantilla común, `index.php` (redirección según haya datos) e `instalacion.php`. |
| paso3 | Listado: `listar()` y `contarPorAula()`, `equipos.php` con el filtro `?aula=` validado y la vista `vequipos` (`@forelse`, `@if`, fecha `dd/mm/aaaa`, "Sin número de serie"). |
| paso4 | Datos de prueba con Faker (`crearDatos.php`, solo POST, `unique()`, `boolean(80)`…) y baja (`buscar()`, `borrar()`, `borrar.php` por POST con confirmación). |
| paso5 | Alta: `validar()`, `existe()`, `nuevoCodigo()`, `fcrear.php` y `crearEquipo.php` con los errores y los valores en la sesión, y la vista `vcrear`. |
| **paso6 (último)** | **Solución completa.** `CodigoBarras extends DNS1D`, la columna con el código de barras en el listado y la hoja de etiquetas por aula (`etiquetas.php`, `vetiquetas`, `@media print`). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde esta carpeta (las comillas son necesarias por los espacios):

```bash
git diff --no-index "PASO A PASO/paso1" "PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "PASO A PASO/paso4" "PASO A PASO/paso5"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden, empezando por
   `composer init` / `composer require`.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2: `Conexion` abstracta con la conexión en un atributo `static` (¿cuántas conexiones se abren
     si una página crea tres objetos `Equipo`?) y cómo `Vista` esconde Blade a las páginas;
   - paso4 → paso5: el viaje de los errores y de lo escrito por la sesión (`crearEquipo.php` → `fcrear.php`) y por
     qué se borran después de mostrarlos;
   - paso5 → paso6: heredar de una clase de una librería para usar su método `protected`, y por qué el SVG se
     pinta con `{!! !!}` y todo lo demás con `{{ }}`.
