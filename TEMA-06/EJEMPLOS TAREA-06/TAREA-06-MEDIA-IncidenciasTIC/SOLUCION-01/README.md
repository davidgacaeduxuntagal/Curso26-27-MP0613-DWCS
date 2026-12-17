# TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira — SOLUCIÓN-01

**Enfoque**: el login es una página "clásica" (formulario POST y redirección). Una vez dentro, la página del tablón
se dibuja **una sola vez** con PHP (listado inicial y contadores) y a partir de ahí todo funciona **sin recargar**:
`tablon.js` recoge los datos y llama a los métodos de la clase `Tablon` publicada con **Jaxon 5**; cada método
comprueba la sesión, el rol y los argumentos, trabaja con la base de datos a través del modelo y escribe en la
respuesta de Jaxon (`$this->response`) lo que cambia en la página (`html`, `assign`, `prepend`, `remove`, `alert`,
`call`, `redirect`).

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | Proyecto Composer: `jaxon-php/jaxon-core` ^5.0 (necesita PHP 8.1 o posterior); autoload PSR-4 `Tic\Modelo\` → `src/Modelo/`, `classmap` de `src/Ajax/` (clases sin namespace) y `files` con `src/funciones.php`. `vendor/` se crea con `composer install` y no se entrega. |
| `config.php` | Datos de conexión (`DB_HOST`, `DB_PUERTO`, `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE`). |
| `arranque.php` | Lo incluye cada página: configuración, autoload, zona horaria, manejador de excepciones (detalle con `error_log`, al usuario un mensaje sin datos técnicos y código 500) y `Sesion::iniciar()`. |
| `src/Modelo/Conexion.php` | `abstract class Conexion`: una única conexión PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, preparadas reales). Si no puede conectar, anota el detalle y lanza una excepción con un mensaje genérico. |
| `src/Modelo/Usuario.php` | Usuario `readonly` (id, usuario, nombre, rol), `buscarPorNombre()`, `buscarPorId()`, `claveCorrecta()` (`password_verify`), `esCoordinacion()` y la regla `puedeBorrar()`. |
| `src/Modelo/Estado.php` | `enum Estado: string` (`abierta`, `en_curso`, `resuelta`): `etiqueta()`, `desde()` (**lista blanca** para lo que llega del navegador) y `siguiente()` (abierta → en curso → resuelta). |
| `src/Modelo/Incidencias.php` | Todo el SQL de las incidencias con consultas preparadas: `contadores()` (`GROUP BY`), `aulas()`, `listar()` (filtros con `?` y `LIKE` con `%` y `_` escapados), `buscar()`, `crear()`, `cambiarEstado()` (`UPDATE ... WHERE id = ? AND estado = ?`) y `borrar()` (la regla del profesorado repetida en el `WHERE`). |
| `src/Modelo/Sesion.php` | `iniciar()` (cookie `httponly`, `SameSite=Lax`, modo estricto), `entrar()` (`session_regenerate_id(true)`), `salir()` y `usuario()` (en la sesión solo está el id; el usuario se lee de la base de datos en cada petición). |
| `src/funciones.php` | `e()`, `fecha()`, `celdasIncidencia()` y `filaIncidencia()`: el HTML de una fila se escribe **en un solo sitio**, escapado, y lo usan tanto la página como las respuestas AJAX. |
| `src/Ajax/Tablon.php` | La clase registrada en Jaxon (`JaxonTablon` en JavaScript), sin espacio de nombres: `extends FuncComponent` y métodos `void` que escriben en `$this->response`. **Solo** tiene los cuatro métodos que llama la página: `filtrar()`, `crear()`, `cambiarEstado()` y `borrar()`. |
| `src/Ajax/AyudasTablon.php` | Lo que comparten esos métodos (`usuario()`, `texto()`, `id()`, `contadores()`), en una clase que **no** se registra (ver "Seguridad"). |
| `public/index.php` | El tablón: registra `Tablon`, atiende las llamadas de Jaxon (antes de cualquier salida, dentro de un `try`) y, en una visita normal, exige la sesión y dibuja la página. |
| `public/login.php`, `public/logout.php` | Entrar (POST, `password_verify`, mismo mensaje si falla el usuario o la contraseña, campo pegajoso) y salir (solo por POST). |
| `public/tablon.js` | Escuchadores: `submit` de los formularios con `jaxon.getFormValues()`, un único `click` en el documento para los botones de las filas (delegación: las filas las cambia Jaxon), `confirm()` antes de borrar y la ventana `<dialog>` del comentario de resolución. |
| `public/estilos.css` | Estilos propios, sin CDN. |

## Seguridad

- **Cada método** de `Tablon` comprueba la sesión (sin sesión: `alert` y `redirect` al login), el rol cuando hace
  falta (cambiar el estado: solo la coordinación TIC; borrar: quien la creó mientras está abierta, o la
  coordinación) y **todos** los argumentos: los parámetros son `mixed` porque Jaxon 5 los entrega con su tipo de
  JSON y desde la consola pueden llegar con cualquiera (un texto, un número, `true`, `null`, un array...). Los ids
  tienen que ser un entero o un texto con un entero mayor que 0 (primero se mira el tipo: `filter_var(true, ...)`
  daría 1), los estados se comprueban con el `enum` y los campos de un formulario tienen que ser textos
  (`jaxon.getFormValues` siempre los envía así; un `{aula: 3}` escrito en la consola es "El filtro no es válido."). Un usuario sin permiso que llama al método desde la consola (`JaxonTablon.borrar(4)`) recibe un
  `alert` y no cambia nada.
- **Cualquier método público de la clase registrada se puede pedir a mano** (un POST con
  `jxncall={"type":"class","name":"Tablon","method":"...","args":[...]}`). Jaxon 5 rechaza los privados y los
  protegidos, y también los que `Tablon` hereda de `FuncComponent` (`paginator`, `stash`...), pero no puede saber
  qué métodos públicos son "de ayuda". Por eso `Tablon` solo contiene los métodos que el navegador puede llamar y
  las ayudas están en `AyudasTablon`, que no se registra.
- Una clase o un método que no existen o que no se pueden llamar provocan una `RequestException` de Jaxon, y unos
  `args` que no son una lista, un `TypeError`: `index.php` los captura (`try` / `catch (Throwable)`), los anota con
  `error_log()` y responde **400** "Petición no válida." (500 y un mensaje genérico para cualquier otro error, por
  ejemplo MariaDB parado: Jaxon 5 envuelve la excepción del método en una `AppException`), sin rutas ni mensajes técnicos. Un `jxncall` que no es una llamada de Jaxon (JSON mal
  formado) no se atiende como AJAX: se ve la página normal.
- El HTML que se devuelve por AJAX se escapa igual que el de la página (`e()` en `celdasIncidencia()`): un
  `<script>` en el equipo o en la descripción se ve como texto.
- Las reglas se repiten en el SQL (`UPDATE ... AND estado = ?`, `DELETE ... AND usuario_id = ? AND estado =
  'abierta'`): si dos personas actúan a la vez, la segunda recibe "Alguien acaba de cambiar esa incidencia".
- La cookie de sesión es `SameSite=Lax`: el navegador no la envía en un POST que venga de otra web, así que nadie
  puede provocar una llamada de Jaxon en nombre del usuario desde otro sitio (por eso no hay token CSRF en las
  llamadas AJAX; ver las ampliaciones del enunciado).

## Cómo instalar y probar

1. Crea la base de datos con [`../incidencias.sql`](../incidencias.sql): `mysql -u root -p < incidencias.sql` o,
   en phpMyAdmin, *Importar*. Se puede volver a ejecutar para empezar de cero (las fechas son relativas a hoy).
2. Desde esta carpeta, instala Jaxon y crea el autoload:

   ```bash
   composer install
   ```

3. Arranca el servidor con `public/` como raíz y abre http://localhost:8000:

   ```bash
   php -S localhost:8000 -t public
   ```

   (O copia la carpeta a `htdocs` y abre `http://localhost/.../public/`.) Si tu MariaDB no está en el puerto 3306
   (en algunos XAMPP es el 3307), cámbialo en `config.php`.
4. El JavaScript de Jaxon 5 (`chibi.js` y `jaxon.core.js`) lo carga `getJs()` desde el CDN de jsDelivr: hace falta
   conexión a Internet en el navegador.

Usuarios de prueba:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `xoan` | `Xoan.2026` | Xoán Vidal Rial | coordinación TIC |
| `antia` | `Antia.2026` | Antía Lorenzo Pazos | profesorado |
| `brais` | `Brais.2026` | Brais Otero Castro | profesorado |

## Qué mirar con las herramientas del navegador (F12)

- **Red** (filtra por *Fetch/XHR*): cada acción es un POST a `index.php` con un único campo `jxncall`, un JSON
  como `{"type":"class","name":"Tablon","method":"crear","args":[{"aula":"3","equipo":"PC-21",...}]}` (el
  formulario es un objeto con textos; el id de `cambiarEstado` y `borrar`, un número). La respuesta es un JSON con
  la lista de órdenes, `{"jxn":{"commands":[...]}}`: `node.assign` (`assign` y `html`), `node.prepend`,
  `node.remove`, `node.clear`, `dialog.alert.show`, `script.exec.call` (`call`) y `script.redirect`.
- **Consola**: entra como `antia` y escribe `JaxonTablon.cambiarEstado(1, 'en_curso', '')` o
  `JaxonTablon.borrar(4)`: sale el `alert` y no cambia nada. Escribe `JaxonTablon.filtrar({aula: '99'})` o
  `JaxonTablon.filtrar({aula: 3})` (un número, no un texto): "El filtro no es válido.". Y
  `JaxonTablon.borrar(true)`: "Esa incidencia no existe.".
- **Elementos**: quita el atributo `required` del formulario de alta y envíalo vacío: los errores llegan del
  servidor, junto a cada campo.

## Qué mirar con el depurador (Xdebug + VS Code)

- Un punto de ruptura en `Tablon::crear()`: mira cómo llega `$datos` (el array de `jaxon.getFormValues`) y, al
  final del método, las órdenes que lleva la respuesta (`$this->response->getCommands()` en la consola de
  depuración).
- En `Tablon::cambiarEstado()`: llama al método desde la consola con un estado inventado y sigue el camino de
  `Estado::desde()`.
- En `Incidencias::listar()`: el SQL que se construye y el array `$valores` con cada filtro.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene el proyecto completo (sin `vendor/`)
tal como queda al terminar cada paso. En cada paso hay que ejecutar `composer install` una vez antes de probarlo
(`composer.json` y `composer.lock` son iguales en todos).

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase con sus métodos (firma y descripción), cada página y `tablon.js` con sus TODO y el esqueleto HTML, sin código PHP. |
| paso2 | Capas y acceso: `config.php`, `arranque.php`, `Conexion`, `Usuario`, `Estado` (etiquetas), `Sesion`, `Incidencias::contadores()`; login con `password_verify` y `session_regenerate_id`, logout por POST y la página protegida con los contadores. Todavía sin Jaxon. |
| paso3 | El listado y Jaxon: `filaIncidencia()` (HTML escapado), `listar()` con filtros y `aulas()`; registrar la clase `Tablon` (`extends FuncComponent`), `processRequest()` antes de cualquier salida, `getJs()` / `getScript()`; `filtrar()` con `jaxon.getFormValues`, sesión comprobada y lista blanca; `AyudasTablon`. |
| paso4 | Alta sin recargar: `crear()` valida en el servidor y pone cada error junto a su campo (`assign`), inserta la fila arriba (`prepend`), limpia el formulario y actualiza los contadores. |
| paso5 | Cambio de estado solo para la coordinación TIC: botones Empezar / Resolver, la ventana con el comentario, `Estado::siguiente()`, `UPDATE` con el estado anterior en el `WHERE`, `html` + `assign className` de la fila y `call('cerrarResolver')`. |
| **paso6 (último)** | **Solución completa.** Borrar con `confirm()`: `Usuario::puedeBorrar()`, el botón solo a quien puede, `DELETE` con la regla en el `WHERE` y `remove` de la fila. |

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

1. Entregar el enunciado, `incidencias.sql` y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3: por qué `processRequest()` va antes de cualquier salida y antes de la redirección al login, y
     por qué `filaIncidencia()` sirve a la vez para la página y para la respuesta AJAX;
   - paso3 → paso4: el `foreach` que pone (o vacía) el error de cada campo con `assign`, y `prepend` frente a
     rehacer toda la tabla;
   - paso4 → paso5: llamar a `cambiarEstado` desde la consola con la sesión de una profesora, y el `AND estado = ?`
     del `UPDATE`;
   - por qué las ayudas no están en `Tablon`: añádele un método privado y otro público "de ayuda" y llámalos a mano
     desde la pestaña Red (*Editar y reenviar*, cambiando `method` en `jxncall`) o con `curl`: el privado da 400
     (Jaxon 5 lo rechaza), pero el público se ejecuta.
