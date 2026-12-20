# TAREA-07 (nivel BÁSICO): La carta del Bar Baio por SOAP

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

## Caso práctico

El **Bar Baio** ya tiene su web, pero ahora una empresa de reparto de la comarca quiere ofrecer sus platos en su
aplicación de pedidos. Cada vez que cambia algo (el precio del pulpo, unas zamburiñas que se acaban), el dueño
tiene que llamar por teléfono para que lo cambien a mano, y siempre hay algún pedido con el precio viejo.

**Carlos**, de BK Programación, propone que el bar publique su carta como un **servicio web**: la aplicación de la
empresa de reparto preguntará al servicio las categorías, los platos de cada una y, antes de cobrar un pedido, el
precio actual de cada plato. La empresa de reparto trabaja con un programa que habla **SOAP**, así que
**María** le pide a Carlos que escriba también el **WSDL**, "el contrato": con él, cualquier cliente sabe qué
operaciones hay, qué parámetros llevan y qué devuelven.

—Y escríbelo a mano —le dice **Juan**—, que así entiendes cada parte. Con el `classmap`, en el cliente los platos
te llegan como objetos de tu clase `Plato`, con sus métodos, y no como un `stdClass` cualquiera.

## Enunciado

Programa en PHP, en una misma carpeta:

- el **servicio web SOAP** de la carta (`servicio.php`), descrito por un **WSDL escrito a mano**, y
- una **página cliente** (`index.php`) que hace de aplicación de la empresa de reparto: consulta el servicio con
  `SoapClient` y muestra la carta.

Restricciones:

- **Sin base de datos y sin Composer**: la carta está en un fichero JSON.
- Extensión **SOAP** de PHP (`SoapServer` y `SoapClient`) **con WSDL**, en los dos lados (nada de modo sin WSDL).
- El servidor y el cliente usan la **misma clase `Plato`** con la opción `classmap`.
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `datos/carta.json` | La carta (se da hecha: ver R1). |
| `carta.wsdl.xml` | El WSDL escrito a mano (la extensión `.xml` es para que el editor lo coloree). |
| `Plato.php` | La clase `Plato`. |
| `CartaBaio.php` | La clase que implementa el servicio. |
| `config.php` | Constantes: rutas de los ficheros y dirección del servicio. |
| `funciones.php` | `e()`, `formatoEuros()`, `crearServidor()`, `crearCliente()`... |
| `servicio.php` | El servidor SOAP. |
| `index.php` | La página cliente. |
| `ClienteSoapLocal.php` | **Se da hecho**: un cliente para probar con un solo `php -S` (ver las pistas). |
| `estilos.css` | Los estilos. |

### Bloque 1: el servicio

- **R1. Datos.** `datos/carta.json` tiene las categorías en orden y, en cada una, sus platos con `codigo` (3 letras
  y 2 cifras), `nombre`, `precio` (euros), `alergenos` (lista de textos, puede estar vacía) y `disponible`:

  | Categoría | Platos |
  |---|---|
  | Raciones | RAC01 Pulpo á feira 14,50 € (moluscos) · RAC02 Zamburiñas a la plancha 12,00 € (moluscos, **agotado**) · RAC03 Pimientos de Padrón 6,50 € · RAC04 Croquetas caseras de lacón 8,00 € (gluten, lácteos, huevo) · RAC05 Raxo con patatas 9,50 € |
  | Platos | PLA01 Caldo gallego 5,00 € · PLA02 Merluza a la gallega 16,00 € (pescado) · PLA03 Churrasco de ternera 13,50 € |
  | Postres | POS01 Filloas con crema 4,00 € (gluten, lácteos, huevo) · POS02 Tarta de Santiago 4,50 € (huevo, frutos de cáscara) · POS03 Queso de tetilla con membrillo 4,00 € (lácteos) |
  | Menú infantil | INF01 Milanesa con patatas 7,50 € (gluten, huevo) |

- **R2. El WSDL.** `carta.wsdl.xml`, espacio de nombres `urn:bar-baio`, estilo **rpc/literal**, con sus cinco
  partes:
  - `types` (XML Schema): el tipo complejo **`Plato`** (`codigo` string, `nombre` string, `precio` float,
    `alergeno` string que puede repetirse de 0 a N veces, `disponible` boolean), **`ListaPlatos`** (0 a N elementos
    `plato` de tipo `Plato`) y **`ListaCategorias`** (0 a N elementos `categoria` de tipo string);
  - `message`, `portType`, `binding` (SOAP sobre HTTP, `style="rpc"`, `use="literal"`) y `service` para tres
    operaciones:

    | Operación | Recibe | Devuelve |
    |---|---|---|
    | `getCategorias()` | nada | `ListaCategorias` |
    | `getPlatos(categoria)` | `categoria` (string) | `ListaPlatos` |
    | `getPrecio(codigo)` | `codigo` (string) | float |

- **R3. La clase `Plato`.** Propiedades **públicas** con los mismos nombres que los elementos del tipo `Plato` del
  WSDL (`codigo`, `nombre`, `precio`, `alergeno` —un array—, `disponible`), con tipo y **valor por defecto**;
  un método estático `desdeArray(array $datos): Plato` que crea un plato con los datos del JSON, y los métodos
  `precioFormateado()` (`14,50 €`) y `alergenosTexto()` (`gluten, lácteos, huevo` o `sin alérgenos`).
- **R4. La clase del servicio `CartaBaio`.** Recibe en el constructor la ruta del JSON y tiene un método público
  por operación:
  - `getCategorias()`: los nombres de las categorías, en el orden del JSON;
  - `getPlatos($categoria)`: los platos de esa categoría como objetos `Plato`;
  - `getPrecio($codigo)`: el precio del plato.

  Lo que devuelve cada método tiene la forma del tipo del WSDL: `['categoria' => [...]]` y `['plato' => [...]]`.
- **R5. Errores del servicio.** Con `SoapFault`:

  | Caso | faultcode | faultstring |
  |---|---|---|
  | `getPlatos` de una categoría que no existe (`Bebidas`) | `Client` | No existe la categoría «Bebidas» en la carta. |
  | `getPrecio` de un código que no existe (`POS99`) | `Client` | No hay ningún plato con el código POS99. |
  | `getPrecio` de un plato agotado (`RAC02`) | `Client` | Zamburiñas a la plancha (RAC02) no está disponible hoy. |
  | No se puede leer `carta.json` | `Server` | La carta no está disponible en este momento. |

- **R6. El servidor `servicio.php`.**
  - `POST`: `new SoapServer(RUTA_WSDL, ['classmap' => ['Plato' => Plato::class], 'cache_wsdl' => WSDL_CACHE_NONE])`,
    `setClass(CartaBaio::class, ...)` y `handle()`.
  - `GET servicio.php?wsdl`: devuelve el WSDL (`Content-Type: text/xml`) con la dirección de `soap:address`
    cambiada por la URL del propio `servicio.php`, de modo que el WSDL sirva en cualquier equipo y puerto **sin
    tocarlo**.
  - Cualquier otro `GET`: una pequeña página que diga que es un servicio SOAP y enlace el WSDL.

### Bloque 2: el cliente

- **R7. Crear el cliente.** Una función `crearCliente()` crea un `SoapClient` con la URL del WSDL
  (`servicio.php?wsdl`, a partir de una constante `URL_SERVICIO` de `config.php` que se pueda cambiar sin tocar
  el resto del código) y las opciones `classmap` (la misma que el servidor), `features` =>
  `SOAP_SINGLE_ELEMENT_ARRAYS`, `cache_wsdl` => `WSDL_CACHE_NONE`, `trace` y `exceptions`. Si existe la variable
  de entorno `SOAP_LOCAL=1`, devuelve en su lugar un `ClienteSoapLocal` (ver las pistas).
- **R8. La carta.** `index.php` pide las categorías y, para cada una, sus platos, y muestra una **tabla por
  categoría** con el código, el nombre, los alérgenos y el precio formateado (`14,50 €`), usando los **métodos de
  `Plato`** (prueba de que el `classmap` funciona). Los platos agotados se distinguen (estilo y etiqueta
  "agotado"). Al pie, la dirección del servicio que se está usando.
- **R9. Filtro por categoría.** Un formulario GET con un desplegable de las categorías (las da el servicio) y la
  opción "Todas". Con `?categoria=Postres` se muestra solo esa categoría (y queda elegida en el desplegable). Si la
  categoría no existe, se muestra el mensaje del Fault ("No existe la categoría «Bebidas» en la carta.").
- **R10. Consulta del precio.** Un formulario GET con el código del plato. El cliente pasa el código a mayúsculas,
  comprueba que son 3 letras y 2 cifras ("El código de un plato tiene 3 letras y 2 cifras (por ejemplo, RAC01).")
  y llama a `getPrecio`: "El plato RAC01 cuesta 14,50 €." o el mensaje del Fault.
- **R11. Errores en el cliente.** Se capturan los `SoapFault`. Solo se enseña el texto de los Fault `Client` que
  envía el servicio; en cualquier otro caso (servicio parado, Fault `Server`...): "Ahora mismo no se puede
  consultar la carta. Inténtalo más tarde.", sin detalles técnicos.
- **R12. Explorar el servicio.** Una sección con lo que el cliente ha leído del WSDL: el resultado de
  `__getFunctions()` y de `__getTypes()` y, en un `<details>`, los mensajes SOAP de la última llamada
  (`__getLastRequest()` y `__getLastResponse()`), con sangría y escapados.

### Pistas

- El WSDL se lee **de abajo arriba**: `service` (dónde) → `binding` (cómo: rpc/literal) → `portType` (qué
  operaciones) → `message` (parámetros y resultado; en rpc, un `<part>` por parámetro y uno `return`) → `types`.
  En `binding`, cada `soap:body` lleva `use="literal"` y `namespace="urn:bar-baio"`.
- En rpc/literal, `$cliente->getPlatos('Postres')` envía `<ns1:getPlatos><categoria>Postres</categoria></ns1:getPlatos>`
  y devuelve un objeto con la propiedad `plato` (el nombre del elemento del tipo `ListaPlatos`):
  `$cliente->getPlatos('Postres')->plato`. Si la lista está vacía, la propiedad no existe: `?? []`.
- **La trampa del elemento único**: en XML, una lista de un elemento es igual que un elemento suelto. Sin
  `SOAP_SINGLE_ELEMENT_ARRAYS`, el *Menú infantil* llega como un objeto y no como un array, y un plato con un solo
  alérgeno hace que PHP intente guardar un texto en la propiedad `array $alergeno` (`TypeError`). Pruébalo.
- `SoapClient` crea los objetos del `classmap` **sin llamar al constructor**: da valor por defecto a todas las
  propiedades.
- `"No existe la categoría «$categoria»"` no funciona: PHP toma `»` como parte del nombre de la variable. Escribe
  `{$categoria}`.
- **El servidor integrado de PHP atiende una petición cada vez**: si la página llama a `servicio.php` del mismo
  `php -S`, se queda esperando para siempre. Arranca dos (`php -S 127.0.0.1:8000` para el servicio y
  `php -S 127.0.0.1:8001` para el cliente), usa XAMPP, o arranca uno solo con la variable `SOAP_LOCAL=1`: entonces
  `crearCliente()` usa `ClienteSoapLocal`, que pasa la petición a un `SoapServer` del mismo proceso (se da hecho).
  Usa `127.0.0.1` y no `localhost`: en Windows, `localhost` prueba antes IPv6 y cada llamada tarda unos 2 s.
- Prueba el servicio **antes** de programar el cliente, enviándole sobres SOAP con `curl` (el ejemplo está en el
  README de la solución) o con SoapUI. Un Fault llega con el código HTTP 500.
- Con `'trace' => true`, `__getLastRequest()` y `__getLastResponse()` devuelven el XML enviado y recibido.
- Mientras escribes el WSDL, `'cache_wsdl' => WSDL_CACHE_NONE` en los dos lados; si no, PHP puede seguir usando
  una copia vieja.

### Ampliaciones opcionales

- Una operación `buscarPlatos(texto)` que devuelva los platos cuyo nombre contiene el texto.
- Un tipo `Categoria` (nombre y número de platos) en lugar de una lista de textos.
- Una operación `getPrecioPedido` que reciba una lista de códigos y devuelva el total (con un tipo complejo de
  entrada).
- Autenticación sencilla de la empresa de reparto con un `SoapHeader` (usuario y clave).

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. WSDL: `types` con `Plato`, `ListaPlatos` y `ListaCategorias` correctos (R2). | 1,50 |
| 2. WSDL: `message`, `portType`, `binding` rpc/literal y `service` de las tres operaciones (R2). | 1,25 |
| 3. Clase `Plato` con sus propiedades y métodos; clase `CartaBaio` con las tres operaciones y la forma de los tipos del WSDL (R3, R4). | 1,50 |
| 4. `SoapFault` `Client` y `Server` con los mensajes pedidos (R5). | 1,00 |
| 5. `servicio.php`: `SoapServer` con `classmap`, `?wsdl` con la dirección cambiada y página para otros GET (R6). | 1,00 |
| 6. `crearCliente()` con las opciones pedidas y `URL_SERVICIO` configurable (R7). | 0,75 |
| 7. La carta por categorías con los métodos de `Plato`, precios formateados y platos agotados (R8). | 1,00 |
| 8. Filtro por categoría y consulta de precio con validación del código (R9, R10). | 1,00 |
| 9. Captura de los Fault con mensajes para el usuario sin detalles técnicos (R11). | 0,50 |
| 10. Explorar el servicio; `htmlspecialchars` en toda salida, sin avisos de PHP, comentarios y presentación (R12). | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO; el WSDL, solo con sus partes), `paso2`
(el servicio: datos, `Plato`, `CartaBaio`, WSDL de `getCategorias` y `getPlatos` y `servicio.php`), `paso3` (el
cliente: `SoapClient` con `classmap` y la carta por categorías) y `paso4` (`getPrecio`, los `SoapFault`, el filtro,
la consulta de precio y Explorar el servicio = solución completa). Con `SOAP_LOCAL=1`, pon un punto de ruptura en la
llamada a `getPlatos()` de `index.php` y entra con F11: llegarás hasta `CartaBaio::getPlatos()`.
