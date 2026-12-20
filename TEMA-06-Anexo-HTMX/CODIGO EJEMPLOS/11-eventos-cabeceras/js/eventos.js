/*
 * 11-eventos-cabeceras/js/eventos.js
 * El lado JavaScript de htmx: escuchar sus eventos con addEventListener (lo mismo que hx-on, pero en un
 * fichero aparte y para toda la página). Los eventos de htmx suben (bubbling) desde el elemento que hace la
 * petición, o desde el destino, hasta document: por eso basta con escucharlos en document.
 *
 * Se carga en el <head>, después de htmx.min.js; como los escuchadores se ponen en document, no hace falta
 * esperar a que se cargue la página.
 */

// 1. htmx:configRequest — antes de enviar cada petición: aquí se pueden cambiar cabeceras y parámetros.
//    Se añade el token CSRF que la página dejó en <meta name="csrf-token"> (alternativa a hx-headers en <body>).
document.addEventListener('htmx:configRequest', (evento) => {
    evento.detail.headers['X-CSRF-Token'] = document.querySelector('meta[name="csrf-token"]').content;
});

// 2. htmx:beforeSwap — antes de intercambiar la respuesta. htmx 2 no intercambia las respuestas 4xx / 5xx;
//    aquí se le dice que el 422 (error de validación, p. ej. un cupón que no existe) sí se intercambie y que no
//    lo trate como error. (Lo mismo se puede conseguir sin JavaScript con responseHandling en
//    <meta name="htmx-config">.)
document.addEventListener('htmx:beforeSwap', (evento) => {
    if (evento.detail.xhr.status === 422) {
        evento.detail.shouldSwap = true;
        evento.detail.isError = false;
    }
});

// 3. Errores globales: htmx:responseError (el servidor responde 4xx / 5xx y no se intercambia) y
//    htmx:sendError (no se ha podido contactar con el servidor: red caída, servidor parado...).
document.addEventListener('htmx:responseError', (evento) => {
    mostrarAviso(`El servidor ha respondido con un error (${evento.detail.xhr.status}).`, true);
});
document.addEventListener('htmx:sendError', () => {
    mostrarAviso('No se puede conectar con el servidor.', true);
});

// 4. Un evento PROPIO que lanza el servidor con la cabecera HX-Trigger: {"aviso": {"texto": "..."}}.
//    Los datos del JSON llegan en evento.detail.
document.addEventListener('aviso', (evento) => {
    mostrarAviso(evento.detail.texto, false);
});

// 5. htmx:afterSwap — después de cada intercambio (aquí solo para verlo en la consola: F12 → Consola).
document.addEventListener('htmx:afterSwap', (evento) => {
    console.log('htmx:afterSwap en', evento.detail.target.id || evento.detail.target.tagName);
});

let temporizadorAviso = null;

/** Muestra un aviso unos segundos en la esquina (textContent: nunca se interpreta como HTML). */
function mostrarAviso(texto, esError) {
    const caja = document.getElementById('avisos');
    caja.textContent = texto;
    caja.className = esError ? 'mensaje-error' : 'mensaje-ok';
    caja.hidden = false;
    clearTimeout(temporizadorAviso);
    temporizadorAviso = setTimeout(() => { caja.hidden = true; }, 4000);
}
