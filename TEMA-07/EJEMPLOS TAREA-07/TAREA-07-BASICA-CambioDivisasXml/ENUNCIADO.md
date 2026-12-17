# TAREA-07 (nivel BÁSICO): Conversor de divisas Erasmus+

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

## Caso práctico

La **oficina de movilidad Erasmus+ del IES de Rodeira** prepara cada curso las estancias del alumnado de FP en
empresas de Cracovia, Praga, Budapest, Estocolmo o Estambul. Sabela, la coordinadora, pasa media mañana con la
calculadora: "¿cuántos eslotis son los 450 € del alojamiento?", "¿y en coronas checas?"... Y cada vez usa un cambio
distinto, sacado de una web cualquiera.

**María**, de BK Programación, le propone usar los **cambios de referencia del Banco Central Europeo** (BCE), que
se publican cada día laborable en un fichero XML público, y ofrecerlos como un **servicio web SOAP**: la aplicación
de gestión de becas de la secretaría (antigua, pero que habla SOAP) podrá usarlo, y también una pequeña página web
para la oficina. **Carlos** se encarga de programarlo.

—El XML del BCE tiene truco —le avisa **Juan**—: usa **espacios de nombres**, y uno de ellos es el de por defecto,
así que con SimpleXML tendrás que usar `children()` con el espacio de nombres o registrarlo para XPath. Y como el
servicio no tendrá WSDL, **valida todo lo que te llegue**: sin WSDL el cliente te puede mandar cualquier cosa. Los
errores, con un `SoapFault` y un mensaje que se entienda.

## Enunciado

Programa en PHP un **servicio web SOAP sin WSDL** que ofrezca los cambios del BCE y una **página cliente** que lo use
para convertir importes entre monedas.

Restricciones:

- **Sin base de datos** y **sin Composer**: solo la extensión **soap** de PHP y **SimpleXML**.
- El servicio se crea con `new SoapServer(null, ['uri' => ...])` y `setClass()`: **sin WSDL**.
- La página cliente usa `new SoapClient(null, ['location' => ..., 'uri' => ..., 'trace' => true])`: **sin WSDL**.
- La conversión **no cambia datos**: el formulario va por **GET**.
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | Constantes: dirección del XML del BCE, copia guardada, espacios de nombres, nombres de las monedas, `uri` del servicio, importe máximo. |
| `funciones.php` | `e()`, `textoDe()`, `cargarTabla()`, `nombreMoneda()`, formatos, `crearCliente()`... |
| `TablaCambios.php` | Clase que lee el XML del BCE con SimpleXML. |
| `ServicioDivisas.php` | Clase con las operaciones del servicio. |
| `servidor.php` | El servicio SOAP (`SoapServer`). |
| `index.php` | La página cliente (`SoapClient`). |
| `ClienteSoapLocal.php` | **Se da hecho** en la solución: cliente para probar con `php -S` (ver las pistas). |
| `datos/eurofxref-daily.xml` | Copia guardada del XML del BCE (la tienes en la solución; también la puedes descargar tú). |

### Bloque 1: leer el XML del BCE con SimpleXML

El BCE publica cada día laborable <https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml>:

```xml
<gesmes:Envelope xmlns:gesmes="http://www.gesmes.org/xml/2002-08-01"
                 xmlns="http://www.ecb.int/vocabulary/2002-08-01/eurofxref">
    <gesmes:subject>Reference rates</gesmes:subject>
    <gesmes:Sender>
        <gesmes:name>European Central Bank</gesmes:name>
    </gesmes:Sender>
    <Cube>
        <Cube time='2026-12-14'>
            <Cube currency='USD' rate='1.0754'/>
            <Cube currency='JPY' rate='174.07'/>
            ...
```

Cada `rate` es cuántas unidades de esa moneda vale **1 euro** (1 EUR = 1,0754 USD). El euro no aparece.

- **R1. Tabla de cambios.** Una clase `TablaCambios` con un método estático `desdeXml(string $xml)` que lee con
  **SimpleXML** la **fecha** (atributo `time`), el **emisor** (`<gesmes:name>`, en el espacio de nombres `gesmes`) y
  los **cambios**: un array `código => cambio` (float) con todas las monedas del XML **más `EUR` => 1**, ordenado por
  código. Hay que usar las dos técnicas de los espacios de nombres: `registerXPathNamespace()` + `xpath()` para
  encontrar el cubo con la fecha y `children($espacioDeNombres)` para recorrer los cubos de las monedas.
- **R2. XML incorrecto.** Si el texto no es XML bien formado, no tiene el cubo con la fecha o no trae ningún cambio,
  `desdeXml()` lanza una `RuntimeException`, **sin avisos de PHP** (`libxml_use_internal_errors(true)`). Los cubos
  con un código que no son tres letras mayúsculas o con un cambio que no es mayor que 0 se ignoran.
- **R3. De dónde salen los datos.** Una función `cargarTabla()`:
  - si existe la variable de entorno `MODO_SIN_RED=1`, usa **siempre** la copia guardada en `datos/`;
  - si no, usa la descarga de **hoy** si ya la hay (caché en `datos/cache/`, que se crea sola); si no, **descarga** el
    XML del BCE (con un tiempo límite de 5 s y un `User-Agent` que identifique la aplicación) y lo guarda en la caché
    solo si es un XML válido; si la descarga falla, usa la copia guardada.
- **R4. Comprobación provisional.** Mientras no tengas el servicio, `index.php` puede mostrar la tabla de cambios leída
  directamente (moneda con su nombre, `1 EUR = 4,4663 PLN`...) para comprobar que lees bien el XML.

### Bloque 2: el servicio SOAP sin WSDL

- **R5. El servidor.** `servidor.php`:
  - si la petición es **POST**, crea un `SoapServer` **sin WSDL** con la `uri` `urn:ies-rodeira:divisas`, publica la
    clase `ServicioDivisas` con `setClass()` y llama a `handle()`;
  - si no (alguien lo abre en el navegador), muestra una página que explica las operaciones, la `uri` y de qué día son
    los cambios. Sin WSDL, es la única "documentación" que tiene quien quiera usar el servicio.
- **R6. Las operaciones** (métodos **públicos** de `ServicioDivisas`; lo auxiliar, en métodos **privados**):

  | Operación | Devuelve |
  |---|---|
  | `monedas()` | Lista de los códigos de las monedas, en orden alfabético, con `EUR`. |
  | `fecha()` | Fecha de los cambios, `AAAA-MM-DD`. |
  | `cambio($moneda)` | Unidades de esa moneda por 1 euro (`cambio('HUF')` → `368.15`). Acepta minúsculas. |
  | `convertir($importe, $de, $a)` | El importe convertido **pasando por el euro** (`importe / cambio(de) * cambio(a)`) y **redondeado a 2 decimales solo al final**. |

- **R7. Validación y `SoapFault`.** Sin WSDL, los parámetros pueden llegar con cualquier tipo o no llegar: se validan
  en el servicio y, si algo no vale, se lanza un `SoapFault` con el código **`Client`** y uno de estos mensajes:

  | Caso | Mensaje |
  |---|---|
  | El importe no es un número (`abc`, vacío, falta, `NaN`, `true`, un array...). Se acepta la **coma decimal** (`150,50`) | El importe debe ser un número (por ejemplo, 150,50). |
  | El importe es `0`, negativo o mayor que 1.000.000 | El importe debe ser mayor que 0 y no puede pasar de 1.000.000. |
  | Falta la moneda (o no es un texto) | Falta el código de la moneda (por ejemplo, PLN). |
  | La moneda no está en la tabla | La moneda «XYZ» no está en la tabla de cambios del BCE. |

  Si no se pueden leer los cambios, `SoapFault` con el código **`Server`** y el mensaje "No se pueden leer los cambios
  del BCE. Inténtalo más tarde." (el detalle técnico, solo en el registro del servidor con `error_log()`).

### Bloque 3: la página cliente

- **R8. Formulario.** `index.php` tiene un formulario **GET** con el importe (texto: admite coma decimal; por defecto
  `100`), dos desplegables **De** y **A** (por defecto `EUR` y `PLN`) con las monedas que devuelve `monedas()`, cada
  una con su nombre (`PLN — Esloti polaco`), y un botón **Convertir**. El formulario es **pegajoso** (conserva lo que
  se ha elegido). El pie de la página dice de qué día son los cambios (`fecha()`): "Cambios de referencia del
  14/12/2026".
- **R9. Llamar al servicio.** La página crea un `SoapClient` **sin WSDL** (`location` = dirección de `servidor.php`,
  `uri`, `trace`) y, al pulsar **Convertir**, llama a `cambio()` para las dos monedas y a `convertir()`. Envía el
  importe **tal como lo ha escrito el usuario**: la validación es cosa del servicio.
- **R10. Resultado.** "100,00 EUR = **446,63 PLN**" (importes con 2 decimales, coma decimal y punto de miles) y debajo
  el cambio aplicado con 4 decimales: "Cambio aplicado: 1 EUR = 4,4663 PLN". Si ninguna de las dos monedas es el euro,
  se añade "(pasando por el euro: 1 EUR = 4,4663 PLN y 1 EUR = 368,1500 HUF)".
- **R11. Errores.** Las llamadas van en un `try/catch (SoapFault $fault)`: si el servicio responde con un Fault, la
  página muestra su mensaje (`getMessage()`) en lugar del resultado. Si el `faultcode` es `HTTP` (no se puede contactar
  con el servicio), un mensaje que lo diga.
- **R12. Ver los mensajes SOAP.** Después de pulsar **Convertir**, un `<details>` "Ver los mensajes SOAP de la última
  llamada" muestra la petición y la respuesta (`__getLastRequest()` y `__getLastResponse()`), con sangría y
  **escapadas** con `htmlspecialchars()` (son XML: sin escapar, el navegador se "comería" las etiquetas).

### Pistas

- **Espacio de nombres por defecto**: los `<Cube>` no llevan prefijo, pero están en el espacio de nombres
  `http://www.ecb.int/vocabulary/2002-08-01/eurofxref`. En XPath hay que darle un prefijo:
  `$raiz->registerXPathNamespace('bce', NS_BCE)` y después `$raiz->xpath('//bce:Cube[@time]')`; `//Cube` no encuentra
  nada. El emisor: `$raiz->children(NS_GESMES)->Sender->name`.
- **Atributos sin prefijo**: después de `$dia->children(NS_BCE)`, `$cubo['currency']` devuelve `""` (busca el atributo
  en ese espacio de nombres, y los atributos sin prefijo no tienen ninguno). Usa `$cubo->attributes()['currency']`.
- Los valores de SimpleXML son objetos: `(string) $cubo['time']`, `(float) (string) $atributos['rate']`.
- Para descargar: `file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 5, 'user_agent' =>
  '...']]))` devuelve `false` si falla (con `@` delante, sin aviso). ¿Es de hoy la caché?
  `date('Y-m-d', filemtime($fichero)) === date('Y-m-d')`.
- **No uses tipos en los parámetros del servicio** (`float $importe`): si el cliente envía `abc` (o `150,50`), el
  `SoapServer` responde con un Fault *Server* técnico ("Argument #1 ($importe) must be of type float, string given")
  que no ayuda al usuario y además dice que la culpa es del servidor. Recibe `mixed` y valida tú: `filter_var(str_replace(',', '.',
  $importe), FILTER_VALIDATE_FLOAT)`, `is_finite()`.
- `new SoapFault('Client', 'mensaje')` en el servidor llega al cliente como una excepción `SoapFault` con
  `faultcode` `SOAP-ENV:Client`. La respuesta HTTP de un Fault es un **500**.
- **`php -S` atiende una petición cada vez**: si `index.php` llama a `servidor.php` del mismo `php -S`, se queda
  esperando. Prueba con XAMPP (Apache), con dos `php -S` (el servicio en el puerto 8000 y la página en el 8001,
  diciéndole a la página la dirección del servicio) o con el `ClienteSoapLocal` que se da hecho en la solución
  (variable de entorno `SOAP_LOCAL=1`). El README de la solución lo explica.
- Para probar el servicio sin la página: ábrelo en el navegador (GET) o envíale un sobre con
  `curl -H "Content-Type: text/xml" --data-binary @peticion.xml http://127.0.0.1:8000/servidor.php`. El sobre lo
  puedes copiar del `<details>` de la página.
- Comprueba con datos manipulados en la URL: `?importe[]=1`, `?de=XYZ`, `?a=<script>alert(1)</script>`.

### Ampliaciones opcionales

- Escribir el **WSDL** del servicio a mano (o generarlo) y usarlo en el servidor y en el cliente: compara los
  mensajes (tipos en el WSDL en lugar de `xsi:type` en cada valor).
- Una operación `tabla()` que devuelva todos los cambios de una vez y una tabla con ellos en la página (ahora cada
  conversión son cinco llamadas SOAP: cada una es una petición HTTP).
- Autenticación sencilla con un `SoapHeader` (una clave para la aplicación de la secretaría).
- La misma operación como **API REST** (`GET /api/v1/cambios/PLN`) que responda JSON.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. `TablaCambios::desdeXml()`: fecha, emisor y cambios con SimpleXML, usando `xpath()` con espacio de nombres registrado y `children()` con espacio de nombres; EUR incluido y ordenado (R1). | 2,00 |
| 2. XML incorrecto sin avisos y `RuntimeException`; datos raros ignorados (R2). | 0,50 |
| 3. `cargarTabla()`: copia guardada con `MODO_SIN_RED`, caché del día, descarga con tiempo límite y `User-Agent`, copia si falla (R3). | 1,00 |
| 4. `servidor.php`: `SoapServer` sin WSDL con `uri`, `setClass()` y `handle()`; página informativa para GET (R5). | 1,00 |
| 5. Operaciones `monedas()`, `fecha()`, `cambio()` y `convertir()` (pasando por el euro, redondeo al final) (R6). | 1,50 |
| 6. Validación en el servicio y `SoapFault` *Client* y *Server* con los mensajes pedidos (R7). | 1,50 |
| 7. Página cliente: `SoapClient` sin WSDL, formulario GET pegajoso con las monedas del servicio, resultado con los formatos pedidos (R8, R9, R10). | 1,25 |
| 8. `try/catch (SoapFault)` con el mensaje del error y `<details>` con la petición y la respuesta escapadas (R11, R12). | 0,75 |
| 9. Seguridad (`htmlspecialchars` en toda salida, ningún aviso de PHP con ninguna entrada), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md), que cuenta también las tres formas
de probarla) y construida en 4 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO),
`paso2` (leer el XML con SimpleXML y enseñar la tabla de cambios provisional), `paso3` (el servicio SOAP sin WSDL con
su validación y sus `SoapFault`) y `paso4` (la página cliente con `SoapClient` = solución completa). Pon un punto de
ruptura en `TablaCambios::desdeXml()` y mira `$dia` y `$cubo` en el panel de variables del depurador; abre después el
`<details>` de la página con un importe correcto y con `abc` para comparar una respuesta normal con un Fault.
