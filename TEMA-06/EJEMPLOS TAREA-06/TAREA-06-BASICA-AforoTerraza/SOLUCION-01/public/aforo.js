/*
 * public/aforo.js: los botones de la página llaman a las funciones de PHP registradas con Jaxon
 * (jaxon_actualizar(), jaxon_reiniciar(), jaxon_entrarGrupo(...), jaxon_salirGrupo(...)).
 * Aquí no hay fetch ni JSON: Jaxon hace la petición y ejecuta las órdenes de la respuesta (assign, prepend,
 * alert...). Este fichero se carga DESPUÉS del JavaScript de Jaxon (al final de index.php).
 */
'use strict';

// «Actualizar»: pedir al servidor el estado (para ver lo que han hecho los otros camareros)
document.getElementById('actualizar').addEventListener('click', function () {
    jaxon_actualizar();
});

// «Reiniciar»: pedir confirmación y vaciar la terraza y el historial
document.getElementById('reiniciar').addEventListener('click', function () {
    if (confirm('¿Vaciar la terraza y borrar los movimientos? (al empezar el turno)')) {
        jaxon_reiniciar();
    }
});

// el número de los botones («Entra un grupo de 4») sigue al campo de las personas
const campoPersonas = document.getElementById('personas');
campoPersonas.addEventListener('input', function () {
    for (const span of document.querySelectorAll('.botones .n')) {
        span.textContent = campoPersonas.value;
    }
});

// «Entra» y «Sale»: validar el formulario en el navegador (HTML5) y llamar a la función de PHP
function moverGrupo(funcion) {
    const formulario = document.getElementById('grupo');
    if (!formulario.reportValidity()) {             // required, min y max: avisa en el propio campo
        return;
    }
    // .value es siempre un string ('4'): el servidor lo vuelve a validar
    funcion(document.getElementById('camarero').value, campoPersonas.value);
}

document.getElementById('entrar').addEventListener('click', function () {
    moverGrupo(jaxon_entrarGrupo);
});
document.getElementById('salir').addEventListener('click', function () {
    moverGrupo(jaxon_salirGrupo);
});

// recortarHistorial(maximo): la llama el servidor ($respuesta->call) para dejar solo los últimos movimientos
function recortarHistorial(maximo) {
    const lista = document.getElementById('historial');
    while (lista.children.length > maximo) {
        lista.lastElementChild.remove();            // el más antiguo está al final
    }
}
