/*
 * public/tablon.js: los escuchadores de la página del tablón.
 *  No decide nada: recoge los datos y llama a los métodos de JaxonTablon (los crea getScript() de Jaxon). Lo que
 *  cambia en la página lo dice la respuesta del servidor (html, assign, prepend, remove, alert, call...).
 *  Las llamadas son asíncronas: la respuesta llega después, así que estas funciones no esperan ningún resultado.
 */
// filtrar: que el navegador no envíe el formulario y mandarlo con jaxon.getFormValues (usa el atributo name)
document.getElementById('fFiltro').addEventListener('submit', function (evento) {
    evento.preventDefault();
    JaxonTablon.filtrar(jaxon.getFormValues('fFiltro'));
});

// dar de alta: lo mismo con el formulario fNueva
document.getElementById('fNueva').addEventListener('submit', function (evento) {
    evento.preventDefault();
    JaxonTablon.crear(jaxon.getFormValues('fNueva'));
});

// botones de las filas: un único escuchador en el documento (las filas las cambia Jaxon y los botones son nuevos)
document.addEventListener('click', function (evento) {
    const boton = evento.target;
    const id = Number(boton.dataset.id);
    if (boton.dataset.accion === 'empezar') {
        JaxonTablon.cambiarEstado(id, 'en_curso', '');
    }
    if (boton.dataset.accion === 'resolver') {
        abrirResolver(id);
    }
    // borrar, después de confirmarlo
    if (boton.dataset.accion === 'borrar' && confirm('¿Seguro que quieres borrar la incidencia n.º ' + id + '?')) {
        JaxonTablon.borrar(id);
    }
});

// La ventana de resolver: el comentario es obligatorio
function abrirResolver(id) {
    document.getElementById('fResolver').reset();
    document.getElementById('error-comentario').textContent = '';
    document.getElementById('resolver-id').value = id;
    document.getElementById('resolver-numero').textContent = id;
    document.getElementById('dResolver').showModal();
}

document.getElementById('fResolver').addEventListener('submit', function (evento) {
    evento.preventDefault();
    const formulario = evento.target;
    JaxonTablon.cambiarEstado(Number(formulario.elements.incidencia.value), 'resuelta', formulario.elements.comentario.value);
});

// La llama el servidor con $respuesta->call('cerrarResolver') cuando la incidencia ya está resuelta
function cerrarResolver() {
    document.getElementById('dResolver').close();
}

document.getElementById('cancelarResolver').addEventListener('click', cerrarResolver);
