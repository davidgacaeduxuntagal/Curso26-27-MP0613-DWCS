/*
 * horarios.js — Cliente de la API del bus: elegir una parada y ver los próximos autobuses (fetch + JSON).
 * Las URL son relativas a horarios.html ("api/v1/..."): funcionan con php -S y en una subcarpeta de XAMPP.
 */
'use strict';

// TODO: constantes: dirección de la API, nombres de los tipos de día y atajo para buscar elementos por id

// TODO: función pedir(ruta): fetch a la API; si la respuesta no es 2xx, lanza un Error con el detail del problem+json

// TODO: función mostrarMensaje(texto, esError): avisos al usuario con textContent (nunca innerHTML con datos)

// TODO: función conAviso(funcion): la misma función, pero si falla (red, 404, 400...) muestra el error en la página

// TODO: función rellenarParadas(paradas): pone las paradas en el desplegable

// TODO: función cambiarLinea(): GET /lineas/{id}/paradas, o GET /paradas si se elige "Todas las paradas"

// TODO: función buscarParadas(): GET /paradas?nome=texto (URLSearchParams codifica las tildes y los espacios)

// TODO: función textoFalta(minutos): 9 -> "9 min", 69 -> "1 h 9 min"

// TODO: función dibujarProximos(respuesta): título y una fila por autobús, creando los elementos con textContent

// TODO: función verProximos(evento): GET /paradas/{id}/proximos?dia=&desde= sin recargar la página

// TODO: al cargar la página: el día y la hora de ahora, las líneas, todas las paradas y los eventos
