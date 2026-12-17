# TAREA-07 BÁSICA: La carta del Bar Baio por SOAP — SOLUCIÓN-01

**Enfoque**: en la misma carpeta van las dos partes, que en la realidad estarían en servidores distintos:

- el **servicio** del bar: `servicio.php` publica con `SoapServer` la clase `CartaBaio`, descrita en un **WSDL
  escrito a mano** (`carta.wsdl.xml`, estilo **rpc/literal**). Los datos están en `datos/carta.json`;
- el **cliente** de la empresa de reparto: `index.php` consulta el servicio con `SoapClient` y el WSDL y, gracias al
  mismo **`classmap`**, recibe cada plato como un objeto `Plato` con sus métodos (`precioFormateado()`,
  `alergenosTexto()`), no como un `stdClass`.

| Fichero | Qué hace |
|---|---|
| `datos/carta.json` | La carta: 4 categorías (Raciones, Platos, Postres, Menú infantil) con sus platos (código, nombre, precio, alérgenos, disponible). |
| `carta.wsdl.xml` | El WSDL: `types` (XML Schema: `Plato`, `ListaPlatos`, `ListaCategorias`), `message`, `portType`, `binding` (rpc/literal) y `service`. |
| `Plato.php` | La clase del tipo complejo `Plato`: propiedades públicas con el **mismo nombre** que los elementos del WSDL y con valor por defecto. `desdeArray()` (servidor), `precioFormateado()` y `alergenosTexto()` (cliente). |
| `CartaBaio.php` | La clase del servicio: `getCategorias()`, `getPlatos($categoria)` y `getPrecio($codigo)`. Lanza `SoapFault` si la categoría o el código no existen, si el plato está agotado o si no se puede leer la carta. |
| `config.php` | Rutas de la carta y del WSDL, la dirección que figura en el WSDL y `URL_SERVICIO` (dónde está el servicio para el cliente). |
| `funciones.php` | `e()`, `formatoEuros()`, `crearServidor()`, `crearCliente()`, `textoDeLaUrl()`, `xmlBonito()` y `mensajeDeError()`. |
| `servicio.php` | El servicio: `GET ?wsdl` devuelve el WSDL con la `soap:address` cambiada por la URL del propio script; `POST` → `handle()`; otro GET → una página que explica qué es. |
| `index.php` | La página cliente: la carta por categorías, el filtro por categoría (`?categoria=`), la consulta de precio (`?codigo=`) y la sección **Explorar el servicio** (`__getFunctions()`, `__getTypes()`, últimos mensajes SOAP). |
| `ClienteSoapLocal.php` | **Proporcionado** (no hay que programarlo): un `SoapClient` que pasa la petición a un `SoapServer` del mismo proceso, para probar con un solo `php -S` (ver más abajo). |
| `estilos.css` | Estilos propios, sin CDN. |

Puntos clave:

- **rpc/literal**: la llamada es `$cliente->getPlatos('Postres')` (parámetros por posición) y en el Body viaja
  `<ns1:getPlatos><categoria>Postres</categoria></ns1:getPlatos>`. La respuesta es el tipo `ListaPlatos`: un objeto
  con la propiedad `plato` (el nombre del elemento) → `$cliente->getPlatos('Postres')->plato`. El servidor devuelve
  esa misma forma: `['plato' => [Plato, Plato...]]`.
- **La trampa del elemento único**: en XML una lista de un elemento es igual que un elemento suelto. Sin la opción
  `'features' => SOAP_SINGLE_ELEMENT_ARRAYS`, el *Menú infantil* (un solo plato) llega como un objeto en vez de un
  array, y un plato con un solo alérgeno (*Pulpo á feira*) da `TypeError: Cannot assign string to property
  Plato::$alergeno of type array`. Una lista vacía no trae la propiedad: `->plato ?? []`.
- **`classmap`**: `SoapClient` crea los `Plato` **sin llamar al constructor**: por eso todas las propiedades tienen
  un valor por defecto (si un plato no tiene alérgenos, no llega ningún `<alergeno>` y `$alergeno` se queda en `[]`).
- **Faults**: `SoapFault('Client', ...)` cuando la culpa es de la petición (categoría o código que no existen,
  plato agotado) y `SoapFault('Server', ...)` cuando es del servicio (no se puede leer `carta.json`), sin detalles
  internos. El cliente enseña el texto solo de los Fault `...:Client` que vienen del servicio; los demás
  (`SOAP-ENV:Server`, o los que crea el propio `SoapClient`: `HTTP` si no conecta, `WSDL` si no puede leerlo...)
  dan un mensaje genérico (`mensajeDeError()`).
- **El WSDL no tiene un puerto "a fuego"**: la `soap:address` de `carta.wsdl.xml` (`http://127.0.0.1:8000/servicio.php`)
  es solo una marca: `servicio.php?wsdl` la sustituye por la URL con la que se ha pedido (escapada para XML, porque
  la cabecera `Host` la escribe el cliente). El cliente encuentra el servicio con `URL_SERVICIO` de `config.php`, que
  se cambia ahí o con la variable de entorno `URL_SERVICIO`.
- El propio `SoapServer` rechaza, gracias al WSDL, las peticiones mal formadas: sin parámetro (`Missing parameter`),
  con una operación que no está en el WSDL (`Procedure 'borrarCarta' not present`, también para el método privado
  `leerCarta`) o con XML roto (`Bad Request`). En el registro de `php -S` verás entonces un `PHP Fatal error` con el
  mismo texto: es normal, `SoapServer` termina el script después de enviar el Fault.
- La carta se lee en cada petición (en un servidor web cada petición empieza de cero). Los datos del JSON se
  escapan en la página con `e()` (en las pruebas, `?categoria=<script>...` vuelve dentro del Fault y sale escapado).

## Cómo probarla

El servidor integrado de PHP atiende **una petición cada vez**: si `index.php` llama a `servicio.php` del **mismo**
`php -S`, se queda esperando para siempre. Hay tres formas de probar:

1. **Dos servidores** (lo normal en un servicio web), desde esta carpeta y en dos terminales:

   ```
   php -S 127.0.0.1:8000        (el servicio: http://127.0.0.1:8000/servicio.php?wsdl)
   php -S 127.0.0.1:8001        (el cliente:  http://127.0.0.1:8001)
   ```

   `URL_SERVICIO` ya apunta a `http://127.0.0.1:8000/servicio.php`. Usa `127.0.0.1` y no `localhost`: en Windows,
   `localhost` prueba antes IPv6 y cada llamada tarda unos 2 segundos.
2. **XAMPP**: copia la carpeta a `htdocs` (por ejemplo, `htdocs/carta-baio`; Apache sí atiende varias peticiones a
   la vez) y cambia `URL_SERVICIO` por `http://127.0.0.1/carta-baio/servicio.php`.
3. **Un solo `php -S` con `SOAP_LOCAL=1`** (es lo que usan las pruebas automáticas): `crearCliente()` devuelve un
   `ClienteSoapLocal`, que pasa la petición a un `SoapServer` creado en el mismo proceso.

   ```
   SOAP_LOCAL=1 php -S 127.0.0.1:8000                     (Git Bash)
   $env:SOAP_LOCAL = "1"; php -S 127.0.0.1:8000           (PowerShell)
   ```

**Probar el servicio sin cliente**: con el servicio arrancado, pide el WSDL (`curl http://127.0.0.1:8000/servicio.php?wsdl`)
y envíale un sobre SOAP escrito a mano:

```bash
curl -i -H "Content-Type: text/xml; charset=utf-8" --data-binary '<?xml version="1.0" encoding="UTF-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:b="urn:bar-baio">
  <soap:Body><b:getPlatos><categoria>Postres</categoria></b:getPlatos></soap:Body>
</soap:Envelope>' http://127.0.0.1:8000/servicio.php
```

Cambia `Postres` por `Bebidas` y verás un Fault con código HTTP 500. También puedes usar SoapUI (lee el WSDL y prepara
los sobres de cada operación).

**En el navegador** (F12 → *Red*): la página `index.php` es una sola petición; las llamadas SOAP las hace el
**servidor**, no el navegador, así que no salen en la pestaña Red. Para verlas abre la sección **Explorar el
servicio** → *Mensajes SOAP de la última llamada* (gracias a `'trace' => true`), o mira la consola de
`php -S 127.0.0.1:8000`, donde aparece cada `POST /servicio.php`.

**Con el depurador** (Xdebug 3 + VS Code, *Listen for Xdebug*): pon un punto de ruptura en la línea
`$carta[$categoria] = $cliente->getPlatos($categoria)->plato ?? [];` de `index.php` y mira en el panel de variables
que los platos son objetos `Plato`. Con `SOAP_LOCAL=1`, pulsa F11 en esa línea: entrarás hasta
`CartaBaio::getPlatos()`, porque el servidor está en el mismo proceso.

Datos de prueba: categorías `Raciones`, `Platos`, `Postres` y `Menú infantil` (un solo plato); códigos `RAC01`
(14,50 €), `RAC02` (agotado), `POS02` (4,50 €); `POS99` no existe.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (también el WSDL, solo con sus partes: types, message, portType, binding, service) y el esqueleto HTML, sin código PHP. `ClienteSoapLocal.php` ya viene hecho. |
| paso2 | **El servicio**: `carta.json`, la clase `Plato`, `CartaBaio` con `getCategorias()` y `getPlatos()`, el WSDL de esas dos operaciones y `servicio.php` (`SoapServer` con `classmap` y `setClass`, `?wsdl` con la dirección cambiada). Se prueba con sobres SOAP (curl). |
| paso3 | **El cliente**: `crearCliente()` (`SoapClient` con el WSDL, el mismo `classmap` y `SOAP_SINGLE_ELEMENT_ARRAYS`), la carta por categorías con el precio formateado, los alérgenos y los platos agotados. |
| **paso4 (último)** | **Solución completa.** La operación `getPrecio` (WSDL y clase), los `SoapFault` del servidor (categoría o código que no existen, plato agotado, carta ilegible) y su captura en el cliente (`mensajeDeError()`), el filtro por categoría, la consulta de precio y la sección **Explorar el servicio**. |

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

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden: primero el servicio (y probarlo
   con curl), después el cliente.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2 en `carta.wsdl.xml`: cómo se relacionan `types` ↔ `Plato.php`, `message` ↔ parámetros de
     `CartaBaio` y `return` ↔ lo que devuelve cada método (`['plato' => ...]`);
   - paso2 → paso3 en `funciones.php`: las opciones de `crearCliente()`; quitar `SOAP_SINGLE_ELEMENT_ARRAYS` y ver
     qué pasa con el *Menú infantil* y con el *Pulpo á feira*;
   - paso3 → paso4 en el WSDL: qué hay que añadir para una operación nueva (`message`, `portType`, `binding`), y en
     `CartaBaio.php` / `funciones.php`: Fault `Client` frente a `Server` y qué mensaje ve el usuario en cada caso.
