# Ejemplos de código: aplicaciones web dinámicas con PHP y JavaScript (AJAX con Jaxon)

Código de los apuntes, actualizado a PHP 8 (probado con PHP 8.2 y MariaDB 10.4 del XAMPP del aula) y Jaxon 5.8
(`"jaxon-php/jaxon-core": "^5.0"`, que necesita PHP 8.1 o posterior); el último ejemplo usa la versión anterior,
Jaxon 4.8, para comparar.

## Antes de empezar

1. Crea la base de datos de la tienda con los scripts de `datos/`, en este orden (phpMyAdmin → Importar, o
   `mysql -u root -p < fichero.sql`):
   - `proyecto.sql`: base de datos `proyecto`, sus tablas y el usuario `gestor` / `secreto`;
   - `datosProyecto.sql`: familias, productos, tiendas y stocks;
   - `usuarios.sql`: tabla `usuarios` con los usuarios de prueba **admin / secreto** y **gestor / pass**
     (contraseñas guardadas con `password_hash()`);
   - para el ejemplo `13-tarea-valoraciones`, además, `13-tarea-valoraciones/sql/votos.sql`.

   Los ejemplos `01` a `04`, `06`, `07`, `08`, `10`, `11`, `12` y `14` no usan la base de datos.
2. Arranca el servidor de PHP **en esta carpeta** (`CODIGO EJEMPLOS`) y abre cada ejemplo con su ruta:

   ```bash
   php -S localhost:8000
   ```

   por ejemplo http://localhost:8000/01-javascript-ajax/validar-email.html o
   http://localhost:8000/07-jaxon-primeros-pasos/public/hola-funcion.php (también puedes copiar la carpeta a
   `htdocs`). El comentario del principio de cada fichero dice qué muestra y cuál es su dirección.
3. Si tu MySQL / MariaDB no usa el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en la conexión del ejemplo
   (o define las variables de entorno `DB_HOST`, `DB_PUERTO` y `DB_NOMBRE` antes de arrancar `php -S`).
4. Abre las herramientas del navegador (**F12**): en **Red** verás cada petición AJAX y su respuesta (en las de
   Jaxon, el parámetro `jxncall` con la función y sus argumentos en JSON, y la respuesta `{"jxn":{"commands":[…]}}`
   con las órdenes), y en **Consola**, los errores de JavaScript.

Hace falta conexión a Internet en el navegador para los estilos (Bootstrap 5 y Font Awesome 6), jQuery y la
librería JavaScript de Jaxon (`chibi.js` y `jaxon.core.js` de jaxon-js 5), que se cargan desde un CDN, y para la
API de Open-Meteo (`06` y `11`). Sin red, los ejemplos de Open-Meteo muestran un mensaje;
`datos/open-meteo-santiago.json` es una respuesta real guardada para ver su formato.

## Contenido

| Carpeta | Contenido | Apartado de los apuntes |
|---|---|---|
| `datos` | Scripts SQL de la tienda y `open-meteo-santiago.json` (respuesta real de la API de Open-Meteo) | — |
| `01-javascript-ajax` | `validar-email.html` (JavaScript en `onsubmit`), `ajax-jquery.html` (`$.ajax`), `ajax-fetch.html` (`fetch`) y `email.php`, que responde con texto | 1 |
| `02-php-a-javascript` | `abrir-email.php` (`http_build_query`, `encodeURIComponent`, PHP que escribe JavaScript) y `datos-php-js.php` (`json_encode` con `JSON_HEX_*`, atributos `data-*`) | 2.1 |
| `03-validacion-servidor` | Formulario de registro validado en PHP (`registro.php` y `validar.php`) | 2.2 |
| `04-validacion-cliente` | El mismo formulario validado también con JavaScript y jQuery (`validar.js`) | 2.3 |
| `05-fetch-json-tienda` | AJAX "a mano": `fetch` a `productos.php`, que devuelve en JSON los productos de una familia | 2.4 |
| `06-api-web-open-meteo` | Una primera mirada a una API web: el tiempo de Open-Meteo desde JavaScript (`tiempo-js.html`) y desde PHP (`tiempo-php.php`, `tiempo.php`) | 3 |
| `07-jaxon-primeros-pasos` | Jaxon: una función (`hola-funcion.php`, `jaxon()->getResponse()`), una clase que hereda de `FuncComponent` (`hola-clase.php`, `$this->response`), las opciones (`opciones.php`) y devolver datos a JavaScript con `call()` (`devolver-datos.php`) | 4.1 a 4.6 |
| `08-jaxon-validar-formulario` | El formulario de registro validado en el servidor con Jaxon (`jaxon.getFormValues`) | 4.4 |
| `09-jaxon-login-tienda` | Ejercicio resuelto: login de la tienda con Jaxon, sesión y listado de productos; las peticiones van a `ajax.php` | 4.7 y 4.8 |
| `10-jaxon-chat` | Chat: mensajes en un fichero y consulta cada 2 segundos con `setInterval` | 4.9 |
| `11-jaxon-api-tiempo` | Jaxon + API web: la función PHP pide el tiempo a Open-Meteo y responde con el HTML | 4.10 |
| `12-jquery4php` | jQuery4PHP: primer ejemplo, validación con `getJSON` (`registro-getjson.php`, `validar.php`) y con la extensión JqValidate (`registro-validate.php`) | 5 |
| `13-tarea-valoraciones` | Solución de ejemplo: valorar los productos de la tienda con estrellas (Jaxon, sesión y tabla `votos`) | 6 |
| `14-jaxon4` | Para saber más: si encuentras código de Jaxon 4, el mismo hola mundo con la versión anterior (lo que cambia de la 4 a la 5) | 4.12 |

Los proyectos con Composer (`07` a `14`) incluyen `vendor/` para que funcionen sin instalar nada; si lo borras,
vuelve a crearlo con `composer install` en la carpeta del ejemplo. En `10-jaxon-chat`, el servidor necesita
permiso de escritura en `datos/` (en Linux, el usuario del servidor web).

jQuery4PHP (`12`) está abandonada: funciona, pero en PHP 8.1+ produce avisos *Deprecated* dentro de la librería,
que sus páginas ocultan (se explica en `primer-ejemplo.php`).
