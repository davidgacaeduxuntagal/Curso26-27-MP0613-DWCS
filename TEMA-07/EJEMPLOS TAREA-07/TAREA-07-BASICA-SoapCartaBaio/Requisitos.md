# Requisitos — TAREA-07 (BÁSICA): La carta del Bar Baio por SOAP

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R12) del que procede cada uno. Los criterios de aceptación usan
los datos de `datos/carta.json`. Los del servicio se comprueban enviando sobres SOAP por POST a `servicio.php`
(con `curl` o SoapUI); los del cliente, abriendo `index.php` (con dos servidores, XAMPP o `SOAP_LOCAL=1`).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Servicio web SOAP | Programa al que se le envían peticiones en XML (sobres SOAP) por HTTP POST y que responde con otro sobre. |
| Sobre (Envelope) | El mensaje SOAP: `Envelope` → (`Header`) → `Body` con la llamada, la respuesta o un `Fault`. |
| WSDL | Documento XML que describe el servicio: tipos, operaciones, parámetros, cómo se codifican y dónde está. |
| rpc/literal | Estilo del WSDL: el `Body` lleva un elemento con el nombre de la operación y un hijo por parámetro; los datos siguen tal cual el XML Schema de `types`. |
| Tipo complejo | Tipo con varios elementos definido en `types` con `xsd:complexType` (`Plato`, `ListaPlatos`...). |
| `classmap` | Opción de `SoapClient` y `SoapServer`: qué clase de PHP corresponde a cada tipo complejo del WSDL. |
| Fault | Respuesta de error de SOAP (`faultcode`, `faultstring`). En PHP se lanza y se captura como `SoapFault`. Viaja con HTTP 500. |
| Fault `Client` / `Server` | `Client`: la petición es incorrecta (la culpa es de quien llama). `Server`: el servicio ha fallado. |

---

## 1. Requisitos funcionales

### RF-01. Publicar el WSDL
| | |
|---|---|
| **Origen** | R2, R6 |
| **Descripción** | `GET servicio.php?wsdl` devuelve el WSDL escrito a mano con la `soap:address` cambiada por la URL del propio `servicio.php`. |
| **Criterios de aceptación** | Con el servicio en `php -S 127.0.0.1:8000`, `servicio.php?wsdl` contiene `<soap:address location="http://127.0.0.1:8000/servicio.php"/>`; en `php -S 127.0.0.1:8005`, `...:8005/servicio.php`, sin cambiar ningún fichero. Contiene `<xsd:complexType name="Plato">`, el elemento `alergeno` con `minOccurs="0" maxOccurs="unbounded"`, `style="rpc"`, `use="literal"` y las operaciones `getCategorias`, `getPlatos` y `getPrecio`. `GET servicio.php` (sin `?wsdl`) muestra "Servicio SOAP de la carta del Bar Baio" y un enlace a `servicio.php?wsdl`. |

### RF-02. Operación getCategorias
| | |
|---|---|
| **Origen** | R1, R2, R4 |
| **Descripción** | Devuelve los nombres de las categorías en el orden del JSON. |
| **Criterios de aceptación** | El sobre con `<b:getCategorias/>` (`xmlns:b="urn:bar-baio"`) recibe HTTP 200 con `getCategoriasResponse` y `<categoria>Raciones</categoria>`, `Platos`, `Postres` y `<categoria>Menú infantil</categoria>`. |

### RF-03. Operación getPlatos
| | |
|---|---|
| **Origen** | R1, R2, R3, R4, R5 |
| **Descripción** | Devuelve los platos de una categoría (tipo `ListaPlatos`) o un Fault `Client` si la categoría no existe. |
| **Criterios de aceptación** | `<b:getPlatos><categoria>Raciones</categoria></b:getPlatos>` → 5 `<plato>`; el primero es `<codigo>RAC01</codigo><nombre>Pulpo á feira</nombre><precio>14.5</precio><alergeno>moluscos</alergeno><disponible>true</disponible>`; el de `RAC03` no lleva ningún `<alergeno>`; el de `RAC02` lleva `<disponible>false</disponible>`; el de `RAC04`, tres `<alergeno>`. `Menú infantil` → un solo `<plato>` (`INF01`). `Bebidas` o `postres` (en minúsculas) → HTTP 500, `faultcode` `SOAP-ENV:Client` y "No existe la categoría «Bebidas» en la carta.". Una categoría con `<script>` vuelve escapada en el Fault. |

### RF-04. Operación getPrecio
| | |
|---|---|
| **Origen** | R2, R4, R5 |
| **Descripción** | Devuelve el precio (float) de un plato disponible o un Fault `Client`. |
| **Criterios de aceptación** | `RAC01` → `<return>14.5</return>`; `PLA02` → `<return>16</return>`. `RAC02` → Fault "Zamburiñas a la plancha (RAC02) no está disponible hoy."; `POS99` o `rac01` → Fault "No hay ningún plato con el código POS99." (el servicio no cambia mayúsculas: lo hace el cliente). |

### RF-05. Peticiones incorrectas al servicio
| | |
|---|---|
| **Origen** | R5, R6 |
| **Descripción** | El servicio responde siempre con un sobre SOAP (nunca con un error de PHP en HTML). |
| **Criterios de aceptación** | `getPlatos` sin `<categoria>` → Fault `Client` "Missing parameter". Una operación que no está en el WSDL (`borrarCarta`) o el método privado de la clase (`leerCarta`) → Fault `Server` "Procedure '...' not present". XML mal formado o un cuerpo que no es XML → Fault `Client` "Bad Request". Si `carta.json` no se puede leer → Fault `Server` "La carta no está disponible en este momento." (sin la ruta del fichero ni detalles de PHP). |

### RF-06. La carta en el cliente
| | |
|---|---|
| **Origen** | R7, R8 |
| **Descripción** | `index.php` consulta el servicio con `SoapClient`, el WSDL y el `classmap`, y muestra una tabla por categoría. |
| **Criterios de aceptación** | Salen los títulos *Raciones*, *Platos*, *Postres* y *Menú infantil* (con su único plato, *Milanesa con patatas*, `7,50 €`). *Pulpo á feira*: `moluscos` y `14,50 €`; *Pimientos de Padrón*: `sin alérgenos`; *Croquetas caseras de lacón*: `gluten, lácteos, huevo`; *Zamburiñas a la plancha* con la etiqueta `agotado` y su fila con otro estilo. Al pie, `Servicio: http://127.0.0.1:8000/servicio.php`. No hay avisos de PHP (en particular, ningún `TypeError` por los alérgenos de un plato con uno solo). |

### RF-07. Filtro por categoría
| | |
|---|---|
| **Origen** | R9, R11 |
| **Descripción** | `?categoria=` muestra solo la categoría elegida; si no existe, el mensaje del Fault. |
| **Criterios de aceptación** | `?categoria=Postres` → solo *Postres* (*Tarta de Santiago* `4,50 €`), con `Postres` elegida en el desplegable. `?categoria=Bebidas` → "No existe la categoría «Bebidas» en la carta." y ninguna tabla, pero el desplegable sigue con todas las categorías. `?categoria=<script>alert(1)</script>` → el mensaje con el texto escapado (no se ejecuta nada). `?categoria[]=Postres` → se muestra toda la carta, sin avisos. |

### RF-08. Consulta del precio
| | |
|---|---|
| **Origen** | R10, R11 |
| **Descripción** | `?codigo=` valida el formato en el cliente y llama a `getPrecio`. |
| **Criterios de aceptación** | `?codigo=rac01` → "El plato RAC01 cuesta 14,50 €." (y el campo queda con `RAC01`). `?categoria=Postres&codigo=POS02` → "El plato POS02 cuesta 4,50 €." y solo los postres. `?codigo=RAC02` → "Zamburiñas a la plancha (RAC02) no está disponible hoy."; `POS99` → "No hay ningún plato con el código POS99.". `RAC1`, vacío, `<script>` o `codigo[]=RAC01` → "El código de un plato tiene 3 letras y 2 cifras (por ejemplo, RAC01)." sin llamar al servicio. |

### RF-09. Errores técnicos en el cliente
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | Si el servicio no responde o falla, un mensaje genérico. |
| **Criterios de aceptación** | Con el servicio parado (o `URL_SERVICIO` apuntando a otro sitio), o si el servicio responde con un Fault `Server`: "Ahora mismo no se puede consultar la carta. Inténtalo más tarde.", sin "SOAP-ERROR", rutas ni nombres de funciones, y sin avisos de PHP. |

### RF-10. Explorar el servicio
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | Sección con `__getFunctions()`, `__getTypes()` y los mensajes de la última llamada. |
| **Criterios de aceptación** | Aparecen `ListaCategorias getCategorias()`, `ListaPlatos getPlatos(string $categoria)`, `float getPrecio(string $codigo)`, `struct Plato {` (con `boolean disponible;`) y `struct ListaPlatos {`. Después de `?codigo=RAC01`, los mensajes muestran `<ns1:getPrecio>` y `<return>14.5</return>` (escapados en el HTML). |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 con la extensión SOAP; funciona con `php -S` y en XAMPP. Sin base de datos y sin Composer. | Enunciado |
| RNF-02 | `SoapServer` y `SoapClient` **con WSDL**; el WSDL está escrito a mano en estilo rpc/literal. | R2, R6, R7 |
| RNF-03 | Servidor y cliente usan la clase `Plato` con `classmap`; en el cliente, la carta se muestra con los métodos de `Plato`. | R3, R8 |
| RNF-04 | La dirección del servicio para el cliente está en una constante de `config.php` (que también se puede dar con la variable de entorno `URL_SERVICIO`); el WSDL no obliga a cambiar ningún fichero para otro puerto. | R6, R7 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-05 | La lógica del servicio está en la clase `CartaBaio`, que no sabe nada de HTTP ni de XML (solo lanza `SoapFault`). | R4 |
| RNF-06 | La creación del servidor y del cliente está en funciones (`crearServidor()`, `crearCliente()`) que no escriben nada. | R6, R7 |
| RNF-07 | Las propiedades de `Plato` tienen el mismo nombre que los elementos del tipo del WSDL, son públicas y tienen valor por defecto. | R3 |
| RNF-08 | En `servicio.php` no se escribe nada después de `handle()`; en `index.php`, primero la lógica y después el HTML. | R6, R8 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Todo texto que se escribe en la página pasa por `htmlspecialchars()` (función `e()`), también los que llegan del servicio (nombres de platos, mensajes de los Fault, mensajes SOAP). | R8 – R12 |
| RNF-10 | Se valida todo lo que llega por la URL (que sea texto; el formato del código) y el servicio valida sus parámetros (categoría y código contra la carta). | R5, R9, R10 |
| RNF-11 | El usuario no ve mensajes técnicos: solo los Fault `Client` del servicio, pensados para él. El servicio no revela rutas ni errores internos. | R5, R11 |
| RNF-12 | La URL que `servicio.php` escribe en el WSDL (sale de la cabecera `Host`) se escapa para XML. | R6 |
| RNF-13 | La aplicación no produce avisos ni errores de PHP con ninguna entrada (`?categoria[]=`, `?codigo[]=`, sobres incompletos o mal formados). | Calidad |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | Estilos en un `estilos.css` propio; los platos agotados y los mensajes de éxito y error se distinguen. | R8 |
| RNF-15 | Precios con dos decimales, coma decimal y `€` (`14,50 €`). | R8, R10 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-16 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Operación `buscarPlatos(texto)`.
- Tipo complejo `Categoria` en lugar de una lista de textos.
- Operación `getPrecioPedido` con una lista de códigos como parámetro.
- Autenticación con `SoapHeader`.
- Generar el WSDL a partir de la clase (php2wsdl) o las clases del cliente a partir del WSDL (wsdl2phpgenerator).
