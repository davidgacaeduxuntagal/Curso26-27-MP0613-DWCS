# TAREA-07 BÁSICA: Conversor de divisas Erasmus+ — SOLUCIÓN-01

**Enfoque**: tres capas pequeñas, cada una en su fichero.

1. **Los datos** (`TablaCambios.php`): lee con **SimpleXML** el XML de los cambios de referencia del Banco Central
   Europeo (BCE) y lo convierte en un objeto con la fecha, el emisor y un array `código => unidades por 1 euro`.
2. **El servicio web** (`ServicioDivisas.php` + `servidor.php`): un `SoapServer` **sin WSDL** (solo la opción `uri`)
   publica con `setClass()` las operaciones `monedas()`, `fecha()`, `cambio($moneda)` y `convertir($importe, $de, $a)`.
   Valida todo lo que recibe y responde con un **`SoapFault`** si algo no vale.
3. **El cliente** (`index.php`): una página con un formulario GET que llama al servicio con un `SoapClient` **sin
   WSDL** (`location` + `uri` + `trace`) y muestra el resultado, el mensaje del `SoapFault` y, en un `<details>`, la
   petición y la respuesta SOAP de la última llamada.

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes: dirección del XML del BCE, copia guardada, caché, espacios de nombres (`NS_GESMES`, `NS_BCE`), nombres de las monedas, `URI_SERVICIO` (`urn:ies-rodeira:divisas`) e `IMPORTE_MAXIMO`. `MODO_SIN_RED` sale de la variable de entorno del mismo nombre. |
| `funciones.php` | `e()`, `textoDe()` (un campo GET sin avisos), `cargarTabla()` (caché de hoy → descarga → copia guardada), `nombreMoneda()`, formatos, `urlServicio()`, `crearCliente()` y `xmlConSangria()`. No escribe nada. |
| `TablaCambios.php` | Clase con `desdeXml()` (SimpleXML: `children()` con espacio de nombres, `registerXPathNamespace()` + `xpath()`, atributos `time`, `currency` y `rate`), `cambios()`, `monedas()`, `tiene()`, `cambio()` y `convertir()`. |
| `ServicioDivisas.php` | La clase que publica el servidor. Sus métodos públicos son las operaciones; los privados (`tabla()`, `moneda()`, `importe()`) validan y lanzan `SoapFault`. |
| `servidor.php` | `POST`: `new SoapServer(null, ['uri' => ...])`, `setClass()`, `handle()`. `GET` (abrirlo en el navegador): una página que explica las operaciones. |
| `index.php` | La página cliente (formulario, resultado, error y mensajes SOAP). |
| `ClienteSoapLocal.php` | **Se da hecho.** Un `SoapClient` que pasa la petición a un `SoapServer` del mismo proceso, para probar con `php -S` (ver más abajo). |
| `estilos.css` | Estilos propios, sin CDN. |
| `datos/eurofxref-daily.xml` | Copia guardada del XML del BCE (cambios del 14/12/2026) y su `LEEME.md`. |

Puntos clave:

- **El XML tiene dos espacios de nombres**: `gesmes:` (con prefijo) y el del BCE, que es el **espacio de nombres por
  defecto**: los `<Cube>` están en él aunque no lleven prefijo. Por eso en XPath hay que registrar un prefijo
  (`registerXPathNamespace('bce', NS_BCE)` y `//bce:Cube[@time]`): `//Cube` no encuentra nada.
- **Trampa de SimpleXML**: después de `$dia->children(NS_BCE)`, `$cubo['currency']` busca el atributo en ese espacio
  de nombres y devuelve `""`, porque los atributos sin prefijo no tienen espacio de nombres. Con
  `$cubo->attributes()['currency']` sí aparece. (Ponlo a prueba con el depurador: es el típico fallo que deja la
  tabla vacía sin ningún aviso.)
- **Sin WSDL no hay contrato de tipos**: el cliente envía cada parámetro con el tipo que tenga en PHP
  (`<param0 xsi:type="xsd:string">100</param0>`) y el servidor no comprueba nada. Por eso los métodos del servicio
  reciben `mixed` y validan: un importe que no es número (también `NaN`, `true` o un array), `0`, negativo o mayor
  que 1.000.000, o una moneda que no está en la tabla, dan un `SoapFault('Client', 'mensaje claro')`. Si no se puede
  leer el XML, `SoapFault('Server', ...)` con un mensaje que no da detalles internos (el detalle va a `error_log`).
- **Los Fault viajan con el código HTTP 500**, y `SoapClient` los convierte en una excepción `SoapFault`: la página
  los captura con `try/catch` y enseña `getMessage()`. Si el `faultcode` es `HTTP`, el problema es la conexión.
- **Convertir pasando por el euro**: el BCE da cuántas unidades de cada moneda vale 1 euro; para pasar de PLN a HUF
  se divide entre el cambio del PLN y se multiplica por el del HUF, y **se redondea solo al final** (2 decimales).
- **Descarga con caché diaria**: sin `MODO_SIN_RED`, `cargarTabla()` usa la caché de hoy (`datos/cache/`, se crea
  sola), o descarga el XML del día (5 s como mucho, con un `User-Agent` que nos identifica) y lo guarda, o, si no
  puede, usa la copia guardada. Así la aplicación funciona también sin red.

## Cómo probarla

No necesita base de datos ni Composer; sí la extensión **soap** de PHP (en XAMPP, quita el `;` de
`extension=soap` en `php.ini` y reinicia Apache) y, para la descarga, `openssl`.

La página `index.php` llama por HTTP a `servidor.php`, así que hacen falta **dos peticiones a la vez**. Hay tres
formas de probarla:

1. **XAMPP (Apache)**: copia la carpeta a `htdocs` y abre `http://localhost/<carpeta>/index.php`. Apache atiende
   varias peticiones a la vez y la página encuentra `servidor.php` en su misma carpeta (`urlServicio()`).
2. **Dos servidores `php -S`** (el integrado de PHP atiende **una petición cada vez**: si la página llama a un
   servicio del mismo `php -S`, se queda esperando hasta que salta el tiempo límite). En una terminal, el servicio:

   ```bash
   php -S 127.0.0.1:8000
   ```

   y en otra, la página, diciéndole dónde está el servicio (PowerShell):

   ```powershell
   $env:URL_SERVICIO = 'http://127.0.0.1:8000/servidor.php'; php -S 127.0.0.1:8001
   ```

   (en Git Bash o Linux: `URL_SERVICIO=http://127.0.0.1:8000/servidor.php php -S 127.0.0.1:8001`). Abre
   http://127.0.0.1:8001. Usa `127.0.0.1` en los dos sitios: con `localhost`, Windows prueba antes IPv6 y cada
   llamada SOAP puede tardar 2 segundos.
3. **Un solo `php -S` con `ClienteSoapLocal`** (es lo que hacen las pruebas automáticas):

   ```powershell
   $env:SOAP_LOCAL = '1'; php -S localhost:8000
   ```

   Con `SOAP_LOCAL=1`, `crearCliente()` devuelve un `ClienteSoapLocal`: el sobre SOAP es el mismo, pero en vez de
   enviarlo por HTTP se lo pasa a un `SoapServer` creado en el mismo proceso.

**Sin red** (o para tener siempre los mismos resultados): `MODO_SIN_RED=1` usa siempre la copia de `datos/`. Con
la copia guardada: 100 EUR = 446,63 PLN; 500 PLN = 41.214,20 HUF; 1.000 CZK = 40,79 EUR; 20 GBP = 25,75 USD.
Si con XAMPP la descarga falla con *certificate verify failed*, el `curl-ca-bundle.crt` de XAMPP está anticuado:
la aplicación sigue funcionando con la copia; para descargar, actualízalo con el de <https://curl.se/ca/cacert.pem>.

**El servicio solo**: abre `servidor.php` en el navegador (explica las operaciones) o envíale un sobre con curl:

```bash
curl -H "Content-Type: text/xml; charset=utf-8" --data-binary @peticion.xml http://127.0.0.1:8000/servidor.php
```

siendo `peticion.xml`, por ejemplo, el sobre que enseña la página en *Ver los mensajes SOAP*. Prueba también a
enviarle `<ns1:borrar/>` (operación que no existe) o `<ns1:importe>` (método privado): responde un Fault.

**Con las herramientas del navegador** (F12, pestaña *Red*): la página es un GET normal; las llamadas SOAP no se
ven, porque las hace el servidor (PHP), no el navegador. Para verlas está el `<details>` de la página.

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en
`TablaCambios::desdeXml()` y mira en el panel de variables `$dia`, `$cubo` y `$atributos`; otro en
`ServicioDivisas::convertir()` (con la opción 3, el servicio corre en el mismo proceso y el depurador entra en él);
y otro en el `catch (SoapFault $fault)` de `index.php` para ver `faultcode` y `faultstring`.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (clases con sus métodos y firmas, funciones, partes de la página) y el esqueleto HTML, sin código PHP. |
| paso2 | Los datos: constantes, `e()`, `textoDe()`, `TablaCambios::desdeXml()` con SimpleXML (espacios de nombres, XPath, atributos), `cargarTabla()` (copia guardada, descarga y caché del día), formatos y el formulario pegajoso. La página enseña, **provisionalmente**, la tabla de cambios leída directamente del XML. |
| paso3 | El servicio: `ServicioDivisas` (operaciones, validación con `SoapFault` *Client* y *Server*), `convertir()` en `TablaCambios` y `servidor.php` (`SoapServer` sin WSDL + `setClass()` + `handle()`, y la página informativa para GET). Se prueba enviándole sobres SOAP. |
| **paso4 (último)** | **Solución completa.** La página pasa a ser un cliente SOAP: `crearCliente()` (`SoapClient` sin WSDL o `ClienteSoapLocal`), las llamadas en un `try/catch (SoapFault)`, el resultado con el cambio aplicado, el error y los mensajes SOAP de la última llamada. La tabla provisional desaparece. |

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

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2 en `TablaCambios.php`: por qué `//Cube` no encuentra nada y `//bce:Cube` sí, y la trampa de
     `$cubo['currency']` después de `children()`;
   - paso2 → paso3 en `ServicioDivisas.php`: por qué los parámetros son `mixed` y se validan en el servidor, la
     diferencia entre un Fault *Client* y uno *Server*, y que los métodos privados no se pueden llamar;
   - paso3 → paso4 en `index.php`: la tabla provisional sustituida por las llamadas al servicio, y abrir el
     `<details>` con un importe correcto y con uno que no vale para comparar la respuesta normal con el Fault.
