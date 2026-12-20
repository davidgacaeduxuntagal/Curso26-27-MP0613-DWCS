# TAREA-06 (nivel MEDIO): Tablón de incidencias TIC del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

## Caso práctico

En el IES de Rodeira (Cangas) las averías de los ordenadores, proyectores e impresoras se apuntan en una hoja
pegada en la puerta del departamento de Informática. **Xoán**, el coordinador TIC, nunca sabe qué está pendiente,
el profesorado no sabe si alguien ya se ocupa de su proyector y las hojas se pierden. La dirección le pide a **BK
Programación** un tablón de incidencias en la intranet.

**María** le pasa el encargo a **Carlos**: el profesorado entra con su usuario, apunta las incidencias y ve en qué
estado están; la coordinación TIC las va pasando de *abierta* a *en curso* y a *resuelta*, explicando cómo se
arreglaron. **Juan** pone dos condiciones: que, una vez dentro, todo funcione **sin recargar la página** (con
**Jaxon**, que ya usan en otros proyectos) y que nadie se fíe del navegador: "cualquiera puede abrir la consola y
llamar a tus métodos de Jaxon con lo que quiera. Cada método tiene que comprobar quién es, qué puede hacer y qué le
llega, como si fuera un formulario más".

## Enunciado

Programa una aplicación web en PHP que trabaje con la base de datos `t06_incidencias`, que se crea con el script
[`incidencias.sql`](incidencias.sql):

- `usuarios` (`id`, `usuario` único, `nombre`, `hash` con el resultado de `password_hash()`, `rol` `'profesorado'`
  o `'coordinacion'`);
- `aulas` (`id`, `nombre`): Aula 101, Aula 102, Aula 203 (informática), Biblioteca, Laboratorio de Física y Sala
  del profesorado;
- `incidencias` (`id`, `aula_id`, `equipo`, `descripcion`, `estado` `ENUM('abierta', 'en_curso', 'resuelta')`,
  `comentario` de resolución, `usuario_id` de quien la creó, `creada`, `actualizada`).

El script crea el usuario de MySQL `gestor` (contraseña `secreto`) y 7 incidencias de ejemplo (3 abiertas, 2 en
curso y 2 resueltas) con fechas relativas a hoy. Usuarios de la aplicación:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `xoan` | `Xoan.2026` | Xoán Vidal Rial | coordinación TIC |
| `antia` | `Antia.2026` | Antía Lorenzo Pazos | profesorado |
| `brais` | `Brais.2026` | Brais Otero Castro | profesorado |

Restricciones:

- Proyecto **Composer** con `jaxon-php/jaxon-core` **^5.0** (Jaxon 5, que necesita PHP 8.1 o posterior). Se entrega `composer.lock`, **nunca** `vendor/`.
- Organización por capas: el modelo (`src/Modelo/`, con todo el SQL), la clase de Jaxon (`src/Ajax/`), las
  funciones que escriben HTML (`src/funciones.php`) y las páginas (`public/`, la única carpeta que debe ver el
  navegador).
- **PDO** con consultas preparadas; **sesiones** con el usuario guardado en el servidor.
- Dentro del tablón **no se recarga nunca la página**: todas las acciones son llamadas a métodos de **una clase
  registrada en Jaxon** (`Jaxon::CALLABLE_CLASS`). La página de login puede ser un formulario normal.
- JavaScript propio en `public/tablon.js` y estilos en `public/estilos.css` (sin librerías ni CDN, salvo los
  ficheros de Jaxon —`chibi.js` y `jaxon.core.js`— que carga `getJs()`).

Estructura que se propone:

```
composer.json  composer.lock  config.php  arranque.php
src/Modelo/   Conexion.php  Usuario.php  Estado.php  Incidencias.php  Sesion.php
src/Ajax/     Tablon.php  AyudasTablon.php
src/funciones.php
public/       index.php  login.php  logout.php  tablon.js  estilos.css
```

### Las capas y el acceso

- **R1. Proyecto Composer.** `composer.json` con `"license": "GPL-3.0-or-later"`, `"require": {"php": ">=8.2",
  "jaxon-php/jaxon-core": "^5.0"}`, `"config": {"optimize-autoloader": true}` y el autoload: **PSR-4**
  `Tic\Modelo\` → `src/Modelo/`, `classmap` de `src/Ajax/` y `files` con `src/funciones.php`. Las páginas empiezan
  por `require __DIR__ . '/../arranque.php';`, que carga `config.php` y `vendor/autoload.php`, instala un manejador
  de excepciones (detalle con `error_log()`, al usuario "No se ha podido completar la operación." con código 500) e
  inicia la sesión.
- **R2. Modelo.** `abstract class Conexion` con una única conexión PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`,
  `ATTR_EMULATE_PREPARES => false`). `final class Usuario` con propiedades `readonly` y los métodos
  `buscarPorNombre()`, `buscarPorId()`, `claveCorrecta()` (`password_verify`) y `esCoordinacion()`.
  `enum Estado: string` con los tres estados y `etiqueta()` ("En curso"). `final class Incidencias` con **todo** el
  SQL de las incidencias en métodos `static`.
- **R3. Sesión y login.** `Sesion::iniciar()` (cookie `httponly`, `SameSite=Lax`, modo estricto), `entrar()`
  (`session_regenerate_id(true)` y el **id** del usuario en `$_SESSION`), `salir()` (vaciar, borrar la cookie y
  `session_destroy()`) y `usuario()` (lee el usuario de la base de datos). `login.php`: si el usuario o la
  contraseña fallan, "Usuario o contraseña incorrectos." (el mismo mensaje) y el usuario escrito se conserva; si son
  correctos, al tablón. `logout.php` solo cierra la sesión por **POST** y vuelve al login con "Has cerrado la sesión.
  ¡Hasta pronto!".
- **R4. El tablón.** `public/index.php` sin sesión lleva al login. Con sesión muestra el nombre y el rol ("Antía
  Lorenzo Pazos (profesorado)"), el botón **Salir**, los **contadores por estado** (Abierta: 3 · En curso: 2 ·
  Resuelta: 2, cada número en un elemento con id `cont-abierta`, `cont-en_curso`, `cont-resuelta`), el formulario
  de alta, el filtro y la tabla con las incidencias, **las más recientes primero**: n.º, fecha (`15/12/2026
  09:35`), aula, equipo, descripción (y, si está resuelta, "Resolución: ..."), quién la creó, estado y acciones.
  Cada fila es `<tr id="inc-7" class="estado-abierta">` y la escribe **una sola función** (`filaIncidencia()`), que
  usan la página y las respuestas de Jaxon.

### Jaxon: la clase `Tablon`

- **R5. Registro.** `index.php` registra la clase `Tablon` y, si la petición es de Jaxon, la atiende con
  `processRequest()` **antes de escribir nada** (y antes de la redirección al login). Al final de la página,
  `getJs()`, `getScript()` y `tablon.js`. `Tablon` va **sin espacio de nombres** (en JavaScript, `JaxonTablon`),
  hereda de `Jaxon\App\FuncComponent`, sus métodos no devuelven nada (`void`: escriben las órdenes en
  `$this->response`) y contiene **solo** los métodos que llama la página; las ayudas comunes (comprobar la sesión, leer un campo, validar
  un id, actualizar los contadores) van en otra clase que **no** se registra.
- **R6. Comprobaciones en cada método.** Todos los métodos de `Tablon`, sin excepción:
  - sin sesión: `alert` "Tu sesión ha terminado. Vuelve a entrar." y `redirect` a `login.php`;
  - reciben los argumentos como `mixed` (llegan con su tipo de JSON: texto, número, `true`, `null`, array...) y
    los validan (un id es un entero mayor que 0, o un texto con él; un estado, uno de la lista blanca del `enum`;
    un formulario, un array de textos);
  - comprueban el rol cuando hace falta: un usuario sin permiso recibe un `alert` y **no cambia nada**;
  - escapan todo el HTML que devuelven.
  Una llamada a una clase o a un método que no existen (`"method":"loQueSea"`), a un método que Jaxon no deja
  llamar (privado, protegido o heredado de `FuncComponent`) o con unos `args` que no son una lista responde con el
  código **400** y "Petición no válida.", sin mensajes técnicos.
- **R7. Filtrar.** El formulario `fFiltro` (aula —"Todas"—, estado —"Todos"— y texto) se envía con
  `JaxonTablon.filtrar(jaxon.getFormValues('fFiltro'))`. El texto busca en el equipo y en la descripción (sin
  distinguir mayúsculas ni tildes; un `%` o un `_` se buscan tal cual) y como mucho tiene 50 caracteres. La
  respuesta cambia el contenido de la tabla (`tbody#cuerpo`) y, si no hay ninguna, muestra "No hay incidencias con
  ese filtro.". Un aula que no existe, un estado que no está en la lista o un campo que no es un texto: `alert` "El
  filtro no es válido." y la tabla no cambia.
- **R8. Dar de alta.** El formulario `fNueva` (aula, equipo y descripción) se envía con
  `JaxonTablon.crear(jaxon.getFormValues('fNueva'))`, para cualquier usuario. Validación **en el servidor** (además
  de `required` y `maxlength` en el navegador):

  | Campo | Regla | Mensaje |
  |---|---|---|
  | Aula | una de la tabla `aulas` | Elige un aula de la lista. |
  | Equipo | de 2 a 40 caracteres (sin espacios al principio ni al final) | Escribe el equipo (de 2 a 40 caracteres): PC-07, proyector... |
  | Descripción | de 10 a 500 caracteres | Describe el problema (de 10 a 500 caracteres). |

  Cada mensaje se escribe con `assign` en el `<span>` de su campo (y los de los campos correctos se vacían). Si todo
  está bien: se inserta, la fila nueva aparece **la primera** de la tabla (`prepend`), se vacía el formulario, se
  muestra "Incidencia n.º 8 registrada." y se actualizan los contadores.
- **R9. Cambiar el estado.** **Solo la coordinación TIC**, y solo al estado siguiente: abierta → en curso (botón
  **Empezar**) → resuelta (botón **Resolver**, que abre una ventana `<dialog>` con el **comentario de resolución**,
  obligatorio, de 5 a 300 caracteres; si falta: "Explica cómo se ha resuelto (de 5 a 300 caracteres)." en la
  ventana, que sigue abierta). `JaxonTablon.cambiarEstado(id, estado, comentario)`. Si va bien, la fila cambia de
  contenido (`html`) y de clase (`assign` de `className`), la ventana se cierra (`call` a una función de
  `tablon.js`), "Incidencia n.º 1: En curso." y los contadores se actualizan. Errores (con `alert` y sin cambiar
  nada): "Solo la coordinación TIC puede cambiar el estado de una incidencia.", "Esa incidencia no existe.", "Una
  incidencia «Abierta» solo puede pasar a «En curso».", "Esa incidencia ya está resuelta.". El `UPDATE` incluye el
  estado anterior en el `WHERE`: si otra persona la ha cambiado entretanto, "Alguien acaba de cambiar esa
  incidencia. Recarga la página.".
- **R10. Borrar.** Botón **Borrar** con `confirm()` en el navegador: `JaxonTablon.borrar(id)`. Puede borrar **quien
  la creó, mientras está abierta**, y la coordinación, cualquiera; el botón solo aparece a quien puede. En el
  servidor: "Esa incidencia no existe." o "Solo puedes borrar las incidencias que has creado tú y mientras están
  abiertas."; si va bien, la fila desaparece (`remove`), "Incidencia n.º 5 borrada." y contadores. El `DELETE` del
  profesorado repite la regla en el `WHERE`.

### Pistas

- `jaxon.getFormValues('fNueva')` usa el atributo **name** de cada campo y llega a PHP como array asociativo de
  textos. Pero Jaxon 5 entrega cada argumento con su tipo de JSON y alguien puede llamar
  `JaxonTablon.crear('hola')`, `JaxonTablon.crear({aula: 3})` o `JaxonTablon.borrar(true)`, o enviar
  `{"aula": ["1"]}`: comprueba `is_array()`, `is_string()` o `is_int()` antes de usar nada (ojo:
  `filter_var(true, FILTER_VALIDATE_INT)` da 1).
- Las llamadas son asíncronas: `tablon.js` no espera ningún resultado; todo lo que cambia lo decide la respuesta.
  Usa `evento.preventDefault()` en el `submit` y **un único escuchador `click` en el documento** para los botones de
  las filas (`data-accion="borrar" data-id="7"`): las filas que añade o cambia Jaxon son elementos nuevos.
- `$this->response->assign('error-equipo', 'innerHTML', ...)`, `$this->response->prepend('cuerpo', 'innerHTML',
  $fila)`, `$this->response->assign('nueva-equipo', 'value', '')`, `$this->response->assign('inc-7', 'className',
  'estado-resuelta')`, `$this->response->remove('inc-7')`, `$this->response->call('cerrarResolver')`. Para que las
  ayudas puedan añadir órdenes, pásales `$this->response` (es un `Jaxon\Response\Response`).
- Jaxon 5 no deja llamar a los métodos privados o protegidos de la clase registrada ni a los que hereda de
  `FuncComponent`, pero **cualquier método público** se puede pedir a mano (`"method":"nombre"` en `jxncall`): por
  eso las ayudas van en otra clase. Y si piden un método que no existe o no se puede llamar, Jaxon lanza una
  `RequestException` (con unos `args` que no son una lista, un `TypeError`): envuelve `canProcessRequest()` /
  `processRequest()` en `try` / `catch`.
- Si buscas ejemplos, muchos son de **Jaxon 4**: allí los métodos devuelven `jaxon()->newResponse()` en vez de
  escribir en `$this->response`, la clase no hereda de nada y la petición lleva `jxncls`, `jxnmthd` y `jxnargs[n]`
  en vez de `jxncall`.
- Un `ENUM` de MySQL y un `enum` de PHP con los mismos valores: `Estado::tryFrom($texto)` es la lista blanca.
- `LIKE ?` con `'%' . addcslashes($texto, '%_\\') . '%'`. Con `ATTR_EMULATE_PREPARES => false` no se puede repetir
  un parámetro con nombre: usa dos `?` con el mismo valor.
- Para probar los permisos, entra como `antia` y escribe en la consola `JaxonTablon.borrar(4)` o
  `JaxonTablon.cambiarEstado(1, 'en_curso', '')`. En la pestaña Red verás la petición (el campo `jxncall`,
  con la clase, el método y los argumentos) y el JSON de la respuesta (`{"jxn":{"commands":[...]}}`).

### Ampliaciones opcionales

- Recordar el filtro en la sesión, para que se mantenga al recargar la página.
- Un token CSRF también en las llamadas de Jaxon (como argumento) y comprobado en cada método.
- Que la coordinación pueda reabrir una incidencia resuelta, guardando el historial de cambios en otra tabla.
- Actualizar el tablón cada minuto (`setInterval` que llama a `filtrar`) para ver las incidencias de los demás.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Proyecto Composer (Jaxon, PSR-4, classmap, files), `arranque.php` y manejador de excepciones (R1). | 0,75 |
| 2. Modelo: `Conexion`, `Usuario` readonly, `enum Estado`, todo el SQL en `Incidencias` con consultas preparadas (R2). | 1,25 |
| 3. Sesión, login con `password_verify` y `session_regenerate_id`, logout por POST (R3). | 1,00 |
| 4. Página protegida con contadores y listado inicial; una sola función para la fila, escapada (R4). | 0,75 |
| 5. Registro de la clase, `processRequest()` antes de la salida, `try`/`catch`, ayudas fuera de la clase registrada (R5, R6). | 1,00 |
| 6. Comprobaciones de sesión, rol y argumentos en cada método; `alert` sin cambiar nada (R6). | 1,50 |
| 7. Filtrar con `getFormValues`, lista blanca y `LIKE` escapado (R7). | 1,00 |
| 8. Alta: validación en el servidor, errores con `assign`, `prepend`, formulario limpio y contadores (R8). | 1,25 |
| 9. Cambio de estado: solo la coordinación, estado siguiente, comentario, ventana y `UPDATE` con el estado anterior (R9). | 1,00 |
| 10. Borrar: `confirm`, permisos, `DELETE` con la regla, `remove` (R10). | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 6 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (capas, login y la página
protegida con los contadores), `paso3` (el listado, el registro de Jaxon y el filtro), `paso4` (el alta), `paso5`
(el cambio de estado de la coordinación) y `paso6` (borrar = solución completa). Pon un punto de ruptura en
`Tablon::crear()` y envía el formulario: verás en `$datos` lo que manda `jaxon.getFormValues()` y, al final
del método, las órdenes de la respuesta en `$this->response->getCommands()`.
