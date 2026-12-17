# Requisitos — TAREA-07 (BÁSICA): Conversor de divisas Erasmus+

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R12) del que procede cada uno. Los criterios de aceptación usan la
**copia guardada** del XML del BCE (`datos/eurofxref-daily.xml`, cambios del **14/12/2026**), es decir, la aplicación
funcionando con la variable de entorno `MODO_SIN_RED=1`. Algunos cambios de esa copia: 1 EUR = 1,0754 USD =
0,83538 GBP = 24,515 CZK = 4,4663 PLN = 368,15 HUF = 10,7695 NOK = 174,07 JPY.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| BCE | Banco Central Europeo. Publica cada día laborable los **cambios de referencia** del euro en un XML. |
| Cambio | Unidades de una moneda que vale 1 euro (`rate`): 1 EUR = 4,4663 PLN. |
| Espacio de nombres | URI que identifica un vocabulario XML. Con prefijo (`gesmes:name`) o **por defecto** (`xmlns="..."`: los elementos sin prefijo, como `<Cube>`, están en él). |
| SOAP | Protocolo de servicios web: petición y respuesta son **sobres** XML (`Envelope` → `Body` → operación o `Fault`) que viajan por HTTP POST. |
| WSDL | Documento XML que describe un servicio SOAP (operaciones, tipos, dirección). Esta tarea **no** lo usa. |
| `uri` | Sin WSDL, el espacio de nombres de los mensajes del servicio (`urn:ies-rodeira:divisas`). Cliente y servidor deben usar el mismo. |
| `location` | Sin WSDL, la dirección a la que el cliente envía las peticiones (la de `servidor.php`). |
| Fault | Respuesta SOAP de error (`faultcode` + `faultstring`), con código HTTP 500. En PHP: `SoapFault`. |

---

## 1. Requisitos funcionales

### RF-01. Leer el XML del BCE
| | |
|---|---|
| **Origen** | R1 |
| **Descripción** | `TablaCambios::desdeXml()` lee con SimpleXML la fecha (`time`), el emisor (`gesmes:Sender/gesmes:name`) y los cambios (`currency` → `rate`), usando `registerXPathNamespace()` + `xpath()` y `children()` con el espacio de nombres del BCE. Añade `EUR` => 1 y ordena por código. |
| **Criterios de aceptación** | Con la copia guardada: fecha `2026-12-14`, emisor `European Central Bank`, **30 monedas** (29 del XML + EUR), la primera `AUD` y `PLN` => 4.4663. La tabla provisional del paso 2 muestra `PLN — Esloti polaco` con `4,4663 PLN`, `368,1500 HUF`, `19.806,1800 IDR` y `1,0000 EUR`. |

### RF-02. XML incorrecto
| | |
|---|---|
| **Origen** | R2 |
| **Descripción** | Un XML mal formado, sin cubo con fecha o sin cambios lanza `RuntimeException` sin avisos de PHP. |
| **Criterios de aceptación** | `desdeXml('<a>')` y `desdeXml('no es xml')` → "El XML de los cambios no está bien formado."; un XML sin `Cube[@time]` → "El XML no tiene el cubo con la fecha (time)."; un cubo con fecha pero sin monedas → "El XML no trae ningún cambio.". Ninguno escribe avisos. |

### RF-03. Copia guardada, descarga y caché
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | `cargarTabla()` elige de dónde salen los datos. |
| **Criterios de aceptación** | Con `MODO_SIN_RED=1` los cambios son siempre los del 14/12/2026 y no se crea `datos/cache/`. Sin esa variable y con red, la primera petición crea `datos/cache/eurofxref-hoy.xml` y las siguientes del mismo día lo reutilizan (no descargan). Sin red (o si la descarga falla), los datos son los de la copia y no sale ningún aviso. |

### RF-04. Página del servicio
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | `GET servidor.php` muestra una página que explica el servicio. |
| **Criterios de aceptación** | Sale "Servicio SOAP de cambio de divisas", que **no tiene WSDL**, la `uri` `urn:ies-rodeira:divisas`, las operaciones `monedas()`, `fecha()`, `cambio(moneda)` y `convertir(importe, de, a)` y "Cambios del 14/12/2026 publicados por European Central Bank (30 monedas).". |

### RF-05. Operaciones del servicio
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | Un sobre SOAP enviado por POST a `servidor.php` llama a la operación y responde con otro sobre (HTTP 200). |
| **Criterios de aceptación** | `monedas()` → array de 30 `xsd:string` que empieza por `AUD`, `BRL` e incluye `EUR` y `PLN`. `fecha()` → `2026-12-14`. `cambio('huf')` → `368.15`; `cambio('EUR')` → `1`. `convertir(20, 'GBP', 'USD')` (importe `xsd:int`) → `25.75`; `convertir('1200', 'NOK', 'EUR')` → `111.43`; `convertir('100,5', 'EUR', 'PLN')` → `448.86`; `convertir(1000.0, 'CZK', 'EUR')` → `40.79`. |

### RF-06. Validación y Fault
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Los datos que no valen dan un Fault `SOAP-ENV:Client` (HTTP 500) con el mensaje de la tabla de R7. |
| **Criterios de aceptación** | `convertir` con importe `abc`, `NaN` (`xsd:double`), `true` (`xsd:boolean`) o sin parámetros → "El importe debe ser un número (por ejemplo, 150,50)."; con `0` o `1000001` → "El importe debe ser mayor que 0 y no puede pasar de 1.000.000."; con la moneda `BTC` → "La moneda «BTC» no está en la tabla de cambios del BCE.". `cambio('XYZ')` → "La moneda «XYZ» no está...". `cambio` sin parámetro o con un array → "Falta el código de la moneda (por ejemplo, PLN).". Una operación que no existe (`borrar`) o un método privado (`importe`) → Fault `SOAP-ENV:Server` ("Function 'borrar' doesn't exist", "Invalid callback..."). Un cuerpo que no es XML → Fault "Bad Request". |

### RF-07. Formulario de la página cliente
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Formulario GET con importe, De y A (con las monedas del servicio) y botón Convertir, pegajoso. |
| **Criterios de aceptación** | `index.php` sin parámetros: importe `100`, De `EUR` y A `PLN` elegidos, la opción `PLN — Esloti polaco`, el pie "Cambios de referencia del 14/12/2026", y ni resultado ni error ni mensajes SOAP. `?importe=50&de=czk&a=huf&convertir=1` deja `50`, `CZK` y `HUF` elegidos. `?importe=abc` (sin pulsar Convertir) no muestra ningún error. |

### RF-08. Conversión
| | |
|---|---|
| **Origen** | R9, R10 |
| **Descripción** | Al pulsar Convertir, la página llama al servicio y muestra el resultado y el cambio aplicado. |
| **Criterios de aceptación** | 100 EUR → PLN: "100,00 EUR = **446,63 PLN**" y "Cambio aplicado: 1 EUR = 4,4663 PLN" (sin "pasando por el euro"). 500 PLN → HUF: "**41.214,20 HUF**", "1 PLN = 82,4284 HUF" y "(pasando por el euro: 1 EUR = 4,4663 PLN y 1 EUR = 368,1500 HUF)". 1000 `czk` → `eur`: "1.000,00 CZK = **40,79 EUR**". `1,5` EUR → USD: "1,50 EUR = **1,61 USD**". 1200 NOK → EUR: **111,43 EUR**. 1000000 EUR → JPY: **174.070.000,00 JPY**. Sin el campo `de`: EUR (100 EUR = **83,54 GBP**). |

### RF-09. Errores en la página
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | El mensaje del `SoapFault` sustituye al resultado. |
| **Criterios de aceptación** | Importe `abc`, vacío o `importe[]=1` → "El importe debe ser un número (por ejemplo, 150,50)." (y el campo conserva `abc`); `0`, `-5` o `2000000` → "...mayor que 0 y no puede pasar de 1.000.000."; De `XYZ` → "La moneda «XYZ» no está en la tabla de cambios del BCE."; A `<script>alert(1)</script>` → el mensaje con `&lt;SCRIPT&gt;` escapado y **ningún** `<script>` en la página; `de[]=EUR` → "Falta el código de la moneda (por ejemplo, PLN).". En ningún caso hay avisos de PHP. |

### RF-10. Mensajes SOAP
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | Tras pulsar Convertir, un `<details>` con la petición y la respuesta de la última llamada, con sangría y escapadas. |
| **Criterios de aceptación** | 100 EUR → PLN: la petición (a `http://127.0.0.1:.../servidor.php`, o la dirección del servicio) contiene `<ns1:convertir>` con `<param0 xsi:type="xsd:string">100</param0>` y `<param2 ...>PLN</param2>`, y la respuesta `<ns1:convertirResponse>` con `<return xsi:type="xsd:float">446.63</return>` (en el código HTML de la página, escapados: `&lt;ns1:convertir&gt;`). Con importe `abc`, la respuesta es un `SOAP-ENV:Fault` con `faultcode` `SOAP-ENV:Client`. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 con las extensiones **soap** y SimpleXML; funciona en XAMPP o con `php -S`. Sin base de datos y sin Composer. | Enunciado |
| RNF-02 | El servicio es un `SoapServer` **sin WSDL** (`null` + opción `uri`) que publica una clase con `setClass()`; el cliente, un `SoapClient` **sin WSDL** (`location`, `uri`, `trace`). | R5, R9 |
| RNF-03 | Las pruebas no dependen de la red: con `MODO_SIN_RED=1` se usa la copia guardada. Las descargas se identifican con un `User-Agent`, tienen tiempo límite y se guardan en una caché diaria. | R3 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | La lectura del XML (`TablaCambios`), el servicio (`ServicioDivisas` + `servidor.php`) y el cliente (`index.php`) están separados; las constantes, en `config.php`; las funciones auxiliares, en `funciones.php` (no escriben nada). | Organización |
| RNF-05 | Solo los métodos que son operaciones del servicio son públicos; la validación va en métodos privados. | R6 |
| RNF-06 | Nada después de `$servidor->handle()` (cualquier salida estropearía el XML de la respuesta). | R5 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | El servicio valida todo lo que recibe (tipo, formato, rango y que la moneda exista), aunque la página ya ofrezca solo monedas válidas. | R7 |
| RNF-08 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`), también el mensaje del Fault y los mensajes SOAP. | R11, R12 |
| RNF-09 | Los Fault *Server* no revelan detalles internos (rutas, mensajes de libxml...): el detalle va a `error_log()`. La dirección del servicio no se construye con `$_SERVER['HTTP_HOST']`. | R7 |
| RNF-10 | La aplicación no produce avisos ni errores de PHP con ninguna entrada (arrays en la URL, campos que faltan, XML roto). | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-11 | Estilos en un `estilos.css` propio; el resultado y los errores se distinguen claramente. | R10, R11 |
| RNF-12 | Importes con dos decimales, coma decimal y punto de miles; cambios con cuatro decimales; fechas `DD/MM/AAAA`. | R8, R10 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-13 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- WSDL escrito a mano o generado, y servidor y cliente en modo WSDL.
- Una operación que devuelva toda la tabla de cambios en una sola llamada.
- Autenticación con `SoapHeader`.
- La misma consulta como API REST con respuesta JSON.
- Histórico de cambios (el BCE publica también los de los últimos 90 días en `eurofxref-hist-90d.xml`).
