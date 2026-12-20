/*
 * >>> PASO 3 de 4: la primera API web: pedir la previsión a Open-Meteo desde PHP (URL, file_get_contents, json_decode), dibujar la tabla y avisar si el servicio no responde <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo
 *  public/tempo.js: cuando se elige un concello, pide la previsión al servidor con Jaxon (JaxonTempo.prever).
 *  Aquí no se dibuja la previsión: la dibujan los comandos (assign, html, clear) de la respuesta de Jaxon.
 *  Se carga después de getJs() y getScript(), que son los que crean el objeto JaxonTempo.
 */
// los elementos de la página: el desplegable de los concellos y el párrafo de avisos
const selector = document.querySelector('#concello');
const aviso = document.querySelector('#aviso');

// función pedirPrevision(): avisa de que se está consultando y llama al método prever() de la clase Tempo
function pedirPrevision() {
    aviso.className = 'aviso info';
    aviso.textContent = 'Consultando el tiempo de ' + selector.selectedOptions[0].text + '...';
    JaxonTempo.prever(selector.value);          // petición AJAX: mírala en F12 > Red
}

// pedir la previsión al cambiar de concello y nada más abrir la página (la de la próxima salida)
selector.addEventListener('change', pedirPrevision);
pedirPrevision();
