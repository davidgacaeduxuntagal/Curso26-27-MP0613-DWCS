# TAREA-07 MEDIA: Notas para las familias (secretaría por SOAP y por REST) — SOLUCIÓN-01

**Enfoque**: una **capa de servicio** (`ServicioNotas`, con PDO y clases de modelo) que no sabe nada de SOAP ni de
REST, y **dos envoltorios** que la publican: un `SoapServer` con un WSDL escrito a mano (`FachadaSoap`) y una API
REST `/api/v1` (`ApiRest`). La web de las familias es un **cliente**: no toca la base de datos, pide los datos a la
secretaría a través de una interfaz (`ClienteNotas`) con dos implementaciones, `ClienteSoap` y `ClienteRest`. Todo
entra por un único **controlador frontal** (`public/index.php`), que reparte las peticiones por la ruta. Las clases
están en el namespace `Secretaria\` y las carga el **autoload PSR-4 de Composer** (sin librerías externas).

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | `Secretaria\` → `src/` (PSR-4); pide PHP 8.2 y las extensiones `soap`, `curl` y `pdo`. `vendor/` se crea con `composer install`. |
| `config.php` | Conexión (`DB_*`), `TOKEN_MINUTOS`, `RUTA_WSDL` y, para el cliente, `URL_SERVICIO`, `SERVICIO_LOCAL`, `EVALUACIONES` y `CLIENTE_SERVICIO` (`'soap'` o `'rest'`, el servicio por defecto). |
| `arranque.php` | `config.php`, autoload, manejador de excepciones (500 sin datos técnicos) y las funciones `carpetaBase()`, `rutaPedida()`, `cabeceraAutorizacion()`, `e()`, `irA()` y `vista()`. |
| `public/index.php` | Controlador frontal: `/api/v1/...` → `ApiRest`; `/soap` → WSDL (`?wsdl`) o `SoapServer::handle()`; lo demás → `cliente.php`. |
| `public/.htaccess` | Para Apache: lo que no es un fichero va a `index.php`. |
| `src/Bd.php` | Una única conexión PDO (`static`). |
| `src/TipoError.php` | `enum` con los cuatro errores del servicio y su traducción a cada "idioma": `estadoHttp()` (401, 403, 404, 422), `titulo()` y `codigoSoap()` (`Client.Autenticacion`, `Client.Permiso`, `Client.Datos`). |
| `src/ErrorServicio.php` | Excepción de la capa de servicio: un `TipoError` y un mensaje para el usuario. |
| `src/Modelo/` | `Alumno` y `Nota`: propiedades públicas sin constructor (las rellena el `classmap` del `SoapClient` y las lee `json_encode()`), `desdeArray()`, `nombreCompleto()`, `aprobada()` y `Nota::media()`. |
| `src/ServicioNotas.php` | `login()` (con `password_verify`; token aleatorio, en la BD su SHA-256 y la caducidad), `alumnos()` y `notas()` (8 cifras, ¿es de la familia?, ¿existe la evaluación?). |
| `src/Rest/` | `RespuestaHttp` (estado, cabeceras y cuerpo **sin enviar**; `json()`, `problema()`, `enviar()`) y `ApiRest` (tabla de rutas, 404, 405 + `Allow`, `POST /tokens`, `GET /alumnos`, `GET /alumnos/{nia}/notas`, Bearer, problem+json). |
| `notas.wsdl` | El contrato SOAP (rpc/encoded): tipos `Alumno`, `Nota`, `ArrayOfAlumno`, `ArrayOfNota`; operaciones `login`, `getAlumnos` y `getNotas`. |
| `src/Soap/FachadaSoap.php` | Las tres operaciones del WSDL; traduce `ErrorServicio` a `SoapFault` con código propio y cualquier otro error a un Fault `Server` genérico. `crearServidor()` (WSDL + `classmap` + `setObject`) y `wsdl()` (cambia la `soap:address`). |
| `src/Cliente/` | `ClienteNotas` (interfaz), `ErrorCliente`, `ClienteSoap` (`__soapCall`, `classmap`, `trace`), `ClienteRest` (cURL), y los dos clientes "locales" para probar con `php -S` (ver más abajo). |
| `cliente.php` | La web: `GET /` (entrar, o hijos y notas), `POST /entrar` y `POST /salir`, con sesión, token CSRF y PRG. |
| `vistas/` | `cabecera`, `pie`, `entrar`, `notas` y `error`. |

## Cómo instalar y probar

1. Crea la base de datos con [`../secretaria.sql`](../secretaria.sql): `mysql -u root -p < secretaria.sql` o, en
   phpMyAdmin, *Importar*. Se puede volver a ejecutar para empezar de cero. Si tu MariaDB no está en el puerto 3306
   (en algunos XAMPP es el 3307), cámbialo en `config.php`.
2. Desde esta carpeta: `composer install` (solo crea el autoload).
3. Arranca **los servicios** con el controlador frontal:

   ```bash
   php -S localhost:8000 -t public public/index.php
   ```

   - API REST: `http://localhost:8000/api/v1/...` (pruébala con las órdenes `curl` de abajo o con la extensión
     *REST Client* de VS Code).
   - WSDL: http://localhost:8000/soap?wsdl
4. **La web de las familias** (el cliente). Aquí está la trampa de `php -S`: atiende **una petición cada vez**, así
   que si la página del cliente llama por SOAP o por HTTP a un servicio **del mismo** `php -S`, se queda esperando
   para siempre. Tres formas de verla:
   - **Otro servidor para el cliente** (lo más real): deja el de los servicios en el 8000 y arranca otro en el 8001
     (`URL_SERVICIO` ya apunta al 8000). Abre http://localhost:8001.

     ```bash
     php -S localhost:8001 -t public public/index.php
     ```

   - **Modo local** (sin red): `SERVICIO_LOCAL=1` hace que el cliente use `ClienteSoapLocal` y `ClienteRestLocal`,
     que llaman al `SoapServer` y a `ApiRest` **dentro del mismo proceso**. Es lo que usan las pruebas
     automáticas. En Git Bash: `SERVICIO_LOCAL=1 php -S localhost:8000 -t public public/index.php`; en PowerShell:
     `$env:SERVICIO_LOCAL='1'; php -S localhost:8000 -t public public/index.php`.
   - **Apache (XAMPP)**: copia la carpeta a `htdocs` (por ejemplo `htdocs/secretaria`), haz `composer install` y
     abre `http://localhost/secretaria/public/`. Apache atiende varias peticiones a la vez, así que no hay
     bloqueo; cambia `URL_SERVICIO` a `http://localhost/secretaria/public`. El `.htaccess` manda todo a
     `index.php` (hace falta `mod_rewrite`, activado en XAMPP).

Familias de prueba (contraseñas guardadas con `password_hash()`):

| Usuario | Contraseña | Hijos |
|---|---|---|
| `rosa.vilas` | `Rosa.2026` | Antía Barreiro Vilas (1º DAW, NIA 10230001) y Xoán Barreiro Vilas (2º DAW, NIA 10230002) |
| `manuel.barreiro` | `Manuel.2026` | los mismos (un alumno puede tener dos familias) |
| `carme.lago` | `Carme.2026` | Iria Novoa Lago (1º DAW, NIA 10230003) |
| `pilar.outeiro` | `Pilar.2026` | Brais Castro Outeiro (2º DAW, NIA 10230004) |

Sabela Fontán (NIA 10230005) no tiene familia en la aplicación: nadie puede ver sus notas. La 3ª evaluación existe
pero no tiene notas. Medias: Antía 5,80 y 6,80; Xoán 5,75 y 6,75; Iria 7,80 y 8,60; Brais 4,25 y 4,50. El token
`token-caducado-de-prueba` ya ha caducado (para probar el 401).

### La API REST con curl

```bash
curl -i -X POST http://localhost:8000/api/v1/tokens -H "Content-Type: application/json" -d '{"usuario":"rosa.vilas","clave":"Rosa.2026"}'
curl -i http://localhost:8000/api/v1/alumnos -H "Authorization: Bearer EL_TOKEN"
curl -i "http://localhost:8000/api/v1/alumnos/10230001/notas?evaluacion=2" -H "Authorization: Bearer EL_TOKEN"
curl -i "http://localhost:8000/api/v1/alumnos/10230005/notas?evaluacion=2" -H "Authorization: Bearer EL_TOKEN"   # 403
```

### El servicio SOAP con un sobre escrito a mano

```bash
curl -i http://localhost:8000/soap -H "Content-Type: text/xml; charset=utf-8" --data-binary @login.xml
```

con `login.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="urn:secretaria-rodeira"
    xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
    SOAP-ENV:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">
  <SOAP-ENV:Body>
    <ns1:login>
      <usuario xsi:type="xsd:string">rosa.vilas</usuario>
      <clave xsi:type="xsd:string">Rosa.2026</clave>
    </ns1:login>
  </SOAP-ENV:Body>
</SOAP-ENV:Envelope>
```

O con `SoapClient` desde un script: `new SoapClient('http://localhost:8000/soap?wsdl', ['trace' => true])`,
`$cliente->__getFunctions()`, `$cliente->login('rosa.vilas', 'Rosa.2026')`, `$cliente->__getLastRequest()`...

## SOAP frente a REST con este mismo servicio

Tamaño de los mensajes (bytes, sin las cabeceras HTTP; en REST se cuenta la línea `GET /api/v1/...` y, en la
respuesta, `HTTP 200`). Son las cifras que enseña la propia web en "Conectado por ...":

| Llamada | SOAP: petición / respuesta | REST: petición / respuesta |
|---|---:|---:|
| Entrar (`login` / `POST /tokens`) | 549 / 571 | 65 / 119 |
| Hijos (`getAlumnos` / `GET /alumnos`), 2 alumnos | 563 / 1006 | 19 / 178 |
| Notas (`getNotas` / `GET .../notas`), 5 módulos | 645 / 1490 | 47 / 417 |
| Error de permiso (Fault `Client.Permiso` / 403) | 645 / 310 | 47 / 127 |

| | SOAP | REST |
|---|---|---|
| Contrato | El WSDL: tipos, operaciones y dirección. `SoapClient` lo lee y sabe qué enviar (`__getFunctions()`, `__getTypes()`) y convierte los tipos (`classmap`). | No hay contrato obligatorio: se documenta aparte (un `openapi.yaml` sería la ampliación natural). El cliente construye las URL y convierte el JSON a mano (`desdeArray()`). |
| Mensajes | XML con sobre, espacios de nombres y `xsi:type` en cada dato: unas 3-4 veces más grande. Siempre `POST` a la misma URL. | JSON pequeño; el método y la URL dicen qué se pide (`GET /alumnos/10230001/notas`); las consultas se pueden guardar en caché. |
| Errores | `SoapFault` con `faultcode` propio (`Client.Permiso`) y `faultstring`; siempre HTTP 500. | Código de estado (401, 403, 404, 422) + `application/problem+json`. |
| Autenticación | El token es un parámetro más (o un `SoapHeader`). | Cabecera estándar `Authorization: Bearer`. |
| Herramientas | `SoapClient`/`SoapServer` (extensión `soap`), SoapUI, generadores (`wsdl2phpgenerator`). | Cualquier cliente HTTP: navegador, `curl`, cURL de PHP, `fetch`, Postman, REST Client de VS Code. |

Lo importante del diseño: `ServicioNotas` es **el mismo** para los dos. El token que da `POST /tokens` vale en
`getAlumnos` de SOAP y al revés; un `ErrorServicio(TipoError::Permiso)` sale como 403 por un lado y como
`Client.Permiso` por el otro.

## Qué mirar con las herramientas y con el depurador

- **Pestaña Red** del navegador: con el cliente en el 8001 y los servicios en el 8000, el navegador solo ve las
  peticiones a la web (`/`, `/entrar`, `/salir`, con la redirección 302 del PRG). Las llamadas a los servicios las
  hace **el servidor** del cliente: no salen en la pestaña Red; míralas en el bloque "Ver los mensajes" de la página
  o en la terminal del `php -S` del 8000.
- `http://localhost:8000/soap?wsdl` en el navegador: el WSDL con la `soap:address` cambiada por la de tu servidor.
- **Xdebug + VS Code**: un punto de ruptura en `ServicioNotas::notas()` y entra en la web por SOAP y luego por REST:
  la pila de llamadas cambia (`FachadaSoap::getNotas` frente a `ApiRest::verNotas`), pero se llega al mismo sitio.
  Con `SERVICIO_LOCAL=1` todo ocurre en el mismo proceso y puedes ir con F11 desde `ClienteSoap::llamar()` hasta el
  método del servicio. En `ClienteSoapLocal::__doRequest()` mira `$request`: es el sobre SOAP que ha construido el
  `SoapClient` a partir del WSDL.
- En `ApiRest::atender()`, el `catch (ErrorServicio $e)`: `$e->tipo` y `$e->tipo->estadoHttp()`.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (sin
`vendor/`) tal como queda al terminar cada paso; en cada paso hay que hacer `composer install` una vez antes de
probarlo.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada clase con sus métodos (firma y descripción), el WSDL por secciones, el controlador frontal, el cliente y las vistas con sus TODO, sin código PHP. |
| paso2 | La capa de servicio y la API mínima: `config.php`, `arranque.php` (autoload, manejador de excepciones, `rutaPedida()`), `Bd`, `TipoError` (`estadoHttp()`, `titulo()`), `ErrorServicio`, `ServicioNotas::login()` (token aleatorio con su SHA-256 en la BD), `RespuestaHttp` (JSON y problem+json), `ApiRest` (tabla de rutas, 404, 405 + `Allow`, `POST /tokens` con 400 / 422 / 401 / 201) y el controlador frontal. |
| paso3 | El token Bearer: modelos `Alumno` y `Nota`, `familiaDelToken()` (caducidad), `alumnos()`, `notas()` (8 cifras, permiso, evaluación), `tokenBearer()` con `WWW-Authenticate`, `GET /alumnos` y `GET /alumnos/{nia}/notas` con 401, 403, 404 y 422. |
| paso4 | El mismo servicio por SOAP: el WSDL escrito a mano (rpc/encoded, tipos complejos y arrays), `TipoError::codigoSoap()`, `FachadaSoap` (traducción a `SoapFault`, parámetros que faltan, Fault `Server` genérico), `crearServidor()` con `classmap` y `setObject()`, y la ruta `/soap` (`?wsdl` con la dirección real, 405 con GET). |
| paso5 | La web de las familias como cliente SOAP: `ClienteNotas`, `ErrorCliente`, `ClienteSoap` (traduce los `faultcode`), `ClienteSoapLocal`, `cliente.php` (sesión, CSRF, entrar con PRG, salir, 404, `?nia` y `?evaluacion` validados, token caducado → volver a entrar), las vistas y la tabla con la media. |
| **paso6 (último)** | **Solución completa.** `ClienteRest` (cURL, Bearer, problem+json → `ErrorCliente`) y `ClienteRestLocal`, elegir SOAP o REST al entrar (lista blanca, por defecto `CLIENTE_SERVICIO`) y el bloque que enseña el servicio usado y los mensajes de la última llamada con su tamaño. |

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

## Pruebas automáticas (para el profesorado)

Las peticiones de prueba están en un único fichero porque **todo entra por el mismo controlador frontal**: la API
REST (cuerpos JSON, cabecera `Authorization: Bearer`, códigos 201/400/401/403/404/405/422), el servidor SOAP
(sobres escritos a mano enviados por POST a `/soap`; los Fault llegan con HTTP 500 y se comprueba su `faultcode`) y
la web (formularios con cookies de sesión y el token CSRF). La web se prueba con `SERVICIO_LOCAL=1` por la trampa
de `php -S` explicada arriba.

## Propuesta de uso en clase

1. Entregar el enunciado, `secretaria.sql` y el **paso1**. Pedir que se completen los TODO en orden: primero la
   capa de servicio y REST (se prueba enseguida con `curl`), luego SOAP, y al final el cliente.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3: `ServicioNotas` frente a `ApiRest`: el servicio lanza `ErrorServicio(TipoError::Permiso)` y
     la API decide que eso es un 403. Por qué el 403 sale igual si el alumno existe y es de otra familia o si no
     existe.
   - paso3 → paso4: el WSDL leído de abajo arriba, y `FachadaSoap` como "la API REST en otro idioma": la misma
     llamada al servicio, otra traducción del error.
   - paso4 → paso5: `ClienteSoapLocal` y por qué hace falta con `php -S`; el `classmap` (llegan objetos `Nota`
     con `aprobada()`).
   - paso5 → paso6: `ClienteRest` cumple la misma interfaz que `ClienteSoap`, así que `cliente.php` casi no cambia;
     comparar en la página los mensajes de una misma consulta por SOAP y por REST.
