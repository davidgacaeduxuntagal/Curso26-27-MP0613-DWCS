/*
 * js/alumno.js: la pantalla del alumno (alumno.php). Pide al servidor el estado de la partida y envía las respuestas.
 * Los botones de las opciones los crea el servidor (vistas/alumno-pregunta.php): por eso se escucha el clic en el
 * documento. Qué pregunta está abierta, si todavía se puede responder y los puntos los decide el servidor.
 */
// al cargar, pedir el estado de la partida (el servidor rellena #pregunta y #marcador)
JaxonPantallaAlumno.estado();

// clic en una opción: responder a la pregunta de ese número (data-numero) con esa opción (data-opcion)
document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('button[data-opcion]');
    if (boton === null) {
        return;
    }
    const numero = Number(boton.closest('[data-numero]').dataset.numero);
    document.querySelectorAll('button[data-opcion]').forEach((b) => {
        b.disabled = true;                          // un solo clic: la respuesta ya va de camino
    });
    JaxonPantallaAlumno.responder(numero, boton.dataset.opcion);
});

// botón Salir: dejar la partida
document.getElementById('salir').addEventListener('click', () => JaxonPantallaAlumno.salir());

// sondeo: cada 2 segundos se pregunta al servidor; detenerSondeo() la llama el servidor cuando termina la partida
const sondeo = setInterval(() => JaxonPantallaAlumno.estado(), 2000);

function detenerSondeo() {
    clearInterval(sondeo);
}
