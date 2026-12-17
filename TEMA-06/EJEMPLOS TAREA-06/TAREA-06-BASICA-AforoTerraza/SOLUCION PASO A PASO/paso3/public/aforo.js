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

// TODO: el número de los botones («Entra un grupo de 4») sigue al campo de las personas

// TODO: «Entra» y «Sale»: validar el formulario en el navegador (HTML5) y llamar a la función de PHP

// TODO: recortarHistorial(maximo): la llama el servidor ($respuesta->call) para dejar solo los últimos movimientos
