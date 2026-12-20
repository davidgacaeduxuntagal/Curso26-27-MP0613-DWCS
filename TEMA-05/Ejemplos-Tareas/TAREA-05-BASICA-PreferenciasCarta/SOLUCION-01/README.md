# TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio — SOLUCIÓN-01

**Enfoque**: dos páginas que comparten los datos (`config.php`) y las funciones (`funciones.php`). Las preferencias
del cliente se guardan **solo en cookies** del navegador (sin sesiones ni base de datos): una cookie por
preferencia (`idioma`, `tema`, `letra`, `alergenos`), más `recordar`, `visitas` y `ultima_visita`.

| Fichero | Qué hace |
|---|---|
| `config.php` | Los datos: `LISTA_BLANCA` (valores permitidos de cada preferencia) y `POR_DEFECTO`, la carta (`PLATOS`, con el nombre en gallego, castellano e inglés), `CATEGORIAS`, `ALERGENOS`, los textos de la interfaz (`TEXTOS`) y las constantes de las cookies (`DIAS_RECORDAR`, `DIAS_VISITAS`, `COOKIES_CARTA`, `LOCALES`). |
| `funciones.php` | `e()`, `euros()`, `t()` (traducir) y **todo lo de las cookies**: `preferencia()` (leer y validar), `escribirCookie()` (el único `setcookie()`, con el array de opciones), `guardarPreferencia()`, `borrarCookie()`, `borrarPreferencias()`, `contarVisita()`, `cambiarUltimaVisita()` y `fechaLarga()`. |
| `index.php` | La carta: cuenta la visita, lee las preferencias y dibuja la carta por categorías en el idioma, el tema, la letra y con o sin alérgenos. |
| `preferencias.php` | Formulario pegajoso: **Gardar** valida, escribe las cookies y redirige (PRG); **Restablecer** las borra todas. |
| `estilos.css` | Estilos propios: un juego de variables CSS por tema (`tema-claro`, `tema-oscuro`, `tema-contraste`) y un tamaño de letra por clase (`letra-pequena`, `letra-normal`, `letra-grande`). |

Puntos clave:

- **Una cookie es una entrada más**: la escribe el navegador y el usuario la puede cambiar (F12 → *Aplicación* →
  *Cookies*, o `curl -b "idioma=fr"`). Por eso `preferencia()` solo acepta un valor que sea una cadena **y** esté
  en la lista blanca de esa preferencia (`in_array(..., true)`); si no, devuelve el valor por defecto, sin avisos
  y sin escribir nunca en la página lo que traía la cookie. Lo mismo con `visitas` y `ultima_visita`, que se
  validan con `filter_var(..., FILTER_VALIDATE_INT)` y un rango.
- **`setcookie()` con el array de opciones**: `expires`, `path => '/'`, `httponly => true` y `samesite => 'Lax'`.
  Con `expires` a 0 la cookie es **de sesión del navegador** (desaparece al cerrarlo); con
  `time() + 30 * 24 * 60 * 60`, dura 30 días. Es lo que decide la casilla *Recordar*.
- **PRG**: después de guardar se redirige (`header('Location: index.php?guardado=1')` + `exit`). Además de evitar
  que F5 reenvíe el formulario, hace falta porque **`$_COOKIE` no tiene el valor nuevo hasta la petición
  siguiente**: `setcookie()` solo añade una cabecera `Set-Cookie` a la respuesta.
- **Borrar** una cookie es volver a enviarla, vacía, con `expires` en el pasado y **el mismo `path`**. PHP, al ver
  el valor vacío, envía `nombre=deleted; expires=Thu, 01 Jan 1970 ...; Max-Age=0`.
- El navegador **no** devuelve la caducidad de las cookies (solo `nombre=valor`): para saber si se están
  recordando las preferencias (y dejar marcada la casilla) se guarda una cookie más, `recordar`.
- La fecha de la visita anterior se escribe con `IntlDateFormatter` (extensión `intl`) en el idioma elegido
  ("15 de decembro de 2025, 13:00"); si la extensión no está activa, se usa `format('d/m/Y H:i')`. Nunca
  `strftime()`, obsoleta desde PHP 8.1.

## Cómo probarla

Desde esta carpeta, `php -S localhost:8000` y abre http://localhost:8000 (o copia la carpeta a `htdocs`). No hace
falta base de datos ni Composer.

Para ver las cookies: F12 → *Aplicación* (Chrome / Edge) o *Almacenamiento* (Firefox) → *Cookies* →
`http://localhost:8000`. Fíjate en la columna *Caduca / Expires*: con la casilla *Recordar* marcada pone una
fecha dentro de 30 días; sin marcar, *Sesión*. Cambia a mano el valor de `idioma` a `fr` o el de `visitas` a
`abc` y recarga: la carta sale con los valores por defecto. Desde la terminal:

```bash
curl -i -b "idioma=xx; tema=<script>; visitas=41; ultima_visita=1765800000" http://localhost:8000/
```

**Depuración** (Xdebug + VS Code): pon un punto de ruptura en `preferencia()` y mira `$_COOKIE` en el panel de
variables; después pon otro en la línea del `header('Location: ...')` de `preferencias.php` y comprueba que
`$_COOKIE` todavía tiene los valores **antiguos** aunque ya se haya llamado a `setcookie()`. En la pestaña *Red*
de F12, la respuesta del POST es un `302` con varias cabeceras `Set-Cookie`.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (constantes, funciones con su descripción, partes de la página) y el esqueleto HTML, sin código PHP. |
| paso2 | `config.php` (listas blancas, valores por defecto, carta y textos en tres idiomas), `e()`, `euros()`, `t()`, la carta por categorías aplicando las preferencias (de momento `preferencia()` devuelve siempre el valor por defecto) y el formulario pegajoso con la validación contra la lista blanca, que todavía no guarda. |
| paso3 | Cookies: `escribirCookie()` con el array de opciones, `guardarPreferencia()` (30 días), guardar y redirigir (PRG) con el aviso "Preferencias gardadas", y `preferencia()` de verdad: lee `$_COOKIE` y descarta lo que no está en la lista blanca. |
| **paso4 (último)** | **Solución completa.** Restablecer (`borrarCookie()` con `expires` en el pasado y `borrarPreferencias()`), casilla *Recordar* (30 días o cookie de sesión, y la cookie `recordar` para dejarla marcada), contador de visitas y fecha de la visita anterior con `IntlDateFormatter`. |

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

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden. Los datos de `config.php`
   (carta y traducciones) se pueden copiar del **paso2**: lo importante de la tarea son las cookies.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `funciones.php`: `preferencia()` pasa de devolver el valor por defecto a leer `$_COOKIE`
     **con lista blanca**; y en `preferencias.php`, por qué hace falta la redirección (quita el `header()` y mira
     qué idioma sale justo después de guardar);
   - paso3 → paso4: cómo se borra una cookie (mismo `path`, `expires` en el pasado), `expires` a 0 frente a 30
     días (cierra el navegador y vuelve a abrirlo) y la validación de `visitas` con `filter_var`.
