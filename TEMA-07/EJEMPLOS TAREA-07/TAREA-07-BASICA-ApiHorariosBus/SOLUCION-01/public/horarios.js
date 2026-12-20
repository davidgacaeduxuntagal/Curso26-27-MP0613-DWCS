/*
 * horarios.js — Cliente de la API del bus: elegir una parada y ver los próximos autobuses (fetch + JSON).
 * Las URL son relativas a horarios.html ("api/v1/..."): funcionan con php -S y en una subcarpeta de XAMPP.
 */
'use strict';

// constantes: dirección de la API, nombres de los tipos de día y atajo para buscar elementos por id
const API = 'api/v1';
const NOMBRES_DIA = { laborable: 'laborable', sabado: 'sábado', festivo: 'domingo o festivo' };
const $ = (id) => document.getElementById(id);

// función pedir(ruta): fetch a la API; si la respuesta no es 2xx, lanza un Error con el detail del problem+json
async function pedir(ruta) {
  const respuesta = await fetch(API + ruta, { headers: { Accept: 'application/json' } });
  const datos = await respuesta.json();
  if (!respuesta.ok) {
    const errores = datos.errors ? ' (' + Object.values(datos.errors).join('; ') + ')' : '';
    throw new Error((datos.detail || datos.title || `Error ${respuesta.status}`) + errores);
  }
  return datos;
}

// función mostrarMensaje(texto, esError): avisos al usuario con textContent (nunca innerHTML con datos)
function mostrarMensaje(texto, esError = false) {
  const parrafo = $('mensaje');
  parrafo.textContent = texto;
  parrafo.classList.toggle('error', esError);
  parrafo.hidden = texto === '';
}

// función conAviso(funcion): la misma función, pero si falla (red, 404, 400...) muestra el error en la página
function conAviso(funcion) {
  return async (...argumentos) => {
    try {
      await funcion(...argumentos);
    } catch (error) {
      mostrarMensaje(`No se pudo consultar: ${error.message}`, true);
    }
  };
}

// función rellenarParadas(paradas): pone las paradas en el desplegable
function rellenarParadas(paradas) {
  const desplegable = $('parada');
  desplegable.replaceChildren();
  for (const parada of paradas) {
    desplegable.add(new Option(parada.nome, parada.id));    // new Option(texto, valor): el texto no se interpreta como HTML
  }
  if (paradas.length === 0) {
    desplegable.add(new Option('(ninguna parada)', ''));
  }
}

// función cambiarLinea(): GET /lineas/{id}/paradas, o GET /paradas si se elige "Todas las paradas"
async function cambiarLinea() {
  $('buscar').value = '';
  const id = $('linea').value;
  const respuesta = await pedir(id === '' ? '/paradas' : `/lineas/${encodeURIComponent(id)}/paradas`);
  rellenarParadas(respuesta.datos);
  mostrarMensaje('');
}

// función buscarParadas(): GET /paradas?nome=texto (URLSearchParams codifica las tildes y los espacios)
async function buscarParadas() {
  const texto = $('buscar').value.trim();
  if (texto === '') {
    await cambiarLinea();
    return;
  }
  if (texto.length < 2) {
    return;
  }
  $('linea').value = '';
  const respuesta = await pedir('/paradas?' + new URLSearchParams({ nome: texto }));
  rellenarParadas(respuesta.datos);
  mostrarMensaje(respuesta.total === 0 ? `Ninguna parada contiene «${texto}».` : '');
}

// función textoFalta(minutos): 9 -> "9 min", 69 -> "1 h 9 min"
function textoFalta(minutos) {
  if (minutos === 0) {
    return 'ahora';
  }
  const horas = Math.floor(minutos / 60);
  return horas === 0 ? `${minutos} min` : `${horas} h ${minutos % 60} min`;
}

// función dibujarProximos(respuesta): título y una fila por autobús, creando los elementos con textContent
function dibujarProximos(respuesta) {
  $('titulo-resultado').textContent =
    `${respuesta.parada.nome}: ${NOMBRES_DIA[respuesta.dia]}, desde las ${respuesta.desde}`;
  const filas = respuesta.datos.map((paso) => {
    const fila = document.createElement('tr');
    const linea = document.createElement('span');
    linea.className = 'linea';
    linea.textContent = paso.linea;
    linea.style.backgroundColor = paso.color;
    linea.title = paso.nome_linea;
    const celdas = [paso.hora, textoFalta(paso.minutos), linea, paso.destino];
    for (const contenido of celdas) {
      const celda = document.createElement('td');
      celda.append(contenido);            // append() de un texto crea un nodo de texto: no se interpreta como HTML
      fila.append(celda);
    }
    return fila;
  });
  $('proximos').replaceChildren(...filas);
  $('resultado').hidden = false;
  mostrarMensaje(respuesta.total === 0 ? 'No quedan autobuses en esta parada ese día a partir de esa hora.' : '');
}

// función verProximos(evento): GET /paradas/{id}/proximos?dia=&desde= sin recargar la página
async function verProximos(evento) {
  evento.preventDefault();
  const id = $('parada').value;
  if (id === '') {
    mostrarMensaje('Elige una parada.', true);
    return;
  }
  const consulta = new URLSearchParams({ dia: $('dia').value, desde: $('desde').value });
  dibujarProximos(await pedir(`/paradas/${encodeURIComponent(id)}/proximos?${consulta}`));
}

// al cargar la página: el día y la hora de ahora, las líneas, todas las paradas y los eventos
async function iniciar() {
  const ahora = new Date();
  $('dia').value = ahora.getDay() === 0 ? 'festivo' : ahora.getDay() === 6 ? 'sabado' : 'laborable';
  $('desde').value = ahora.toTimeString().slice(0, 5);     // "08:10"

  const [lineas, paradas] = await Promise.all([pedir('/lineas'), pedir('/paradas')]);
  for (const linea of lineas.datos) {
    $('linea').add(new Option(`${linea.codigo} · ${linea.nome}`, linea.id));
  }
  rellenarParadas(paradas.datos);

  let espera;                              // buscar 300 ms después de la última tecla, no en cada una
  $('buscar').addEventListener('input', () => {
    clearTimeout(espera);
    espera = setTimeout(conAviso(buscarParadas), 300);
  });
  $('linea').addEventListener('change', conAviso(cambiarLinea));
  $('consulta').addEventListener('submit', conAviso(verProximos));
}

conAviso(iniciar)();
