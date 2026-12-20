/*
 * js/profesor.js: la página del profesorado (profesor.php): el formulario de acceso y los botones del panel.
 * El JavaScript solo dice QUÉ quiere hacer el profesor; si se puede hacer lo decide el servidor (PanelProfesor).
 */
// formulario de acceso: en vez de enviarlo, se llama a JaxonPanelProfesor.entrar() con sus valores
const formulario = document.getElementById('fLogin');
if (formulario !== null) {
    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();
        JaxonPanelProfesor.entrar(jaxon.getFormValues('fLogin'));      // si va bien, el servidor redirige
    });
}

// botones del panel: muchos los crea el servidor después, así que se escucha el clic en todo el documento y se mira su data-accion
document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('button[data-accion]');
    if (boton === null) {
        return;
    }
    switch (boton.dataset.accion) {
        case 'salir':
            JaxonPanelProfesor.salir();
            break;
        // empezar una partida con un cuestionario y llevar sus preguntas
        case 'empezar':
            JaxonPanelProfesor.crearPartida(boton.dataset.cuestionario);
            break;
        case 'abrir':
            JaxonPanelProfesor.abrir();
            break;
        case 'cerrar':
            JaxonPanelProfesor.cerrar();
            break;
        case 'siguiente':
            JaxonPanelProfesor.siguiente();
            break;
        case 'terminar':
            if (confirm('¿Seguro que quieres terminar la partida?')) {
                JaxonPanelProfesor.terminar();
            }
            break;
        case 'actualizar':
            JaxonPanelProfesor.estado();
            break;
    }
});

// en el panel, al cargar la página se pide su estado (el servidor rellena los bloques)
if (document.getElementById('panel') !== null) {
    JaxonPanelProfesor.estado();
    // TODO: sondeo: cada 2 segundos se pregunta al servidor; solo responde con lo que ha cambiado
}
